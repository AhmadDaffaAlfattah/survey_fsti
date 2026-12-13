<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KategoriIndikator;
use App\Models\Kuisioner;
use App\Models\PeriodeSurvei;
use App\Models\Pertanyaan;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\TindakLanjut;
use App\Services\StatisticalService;
use App\Services\SurveyAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GjmController extends Controller
{
    protected StatisticalService $statisticalService;
    protected SurveyAnalyticsService $analyticsService;

    public function __construct(StatisticalService $statisticalService, SurveyAnalyticsService $analyticsService)
    {
        $this->statisticalService = $statisticalService;
        $this->analyticsService = $analyticsService;
    }

    // =========================================================================
    // 1. MANAJEMEN PERIODE SURVEI
    // =========================================================================
    public function getPeriode(): JsonResponse
    {
        $periode = PeriodeSurvei::withCount('kuisioner')->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $periode,
        ]);
    }

    public function storePeriode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_periode' => 'required|string|max:150',
            'tahun_akademik' => 'required|string|max:20',
            'semester' => 'required|in:ganjil,genap,pendek',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:draft,aktif,selesai',
        ]);

        $validated['dibuat_oleh'] = Auth::id() ?? 1; // Fallback jika testing tanpa auth

        $periode = PeriodeSurvei::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Periode survei berhasil dibuat',
            'data' => $periode,
        ], 201);
    }

    public function updatePeriodeStatus(Request $request, int $id): JsonResponse
    {
        $periode = PeriodeSurvei::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:draft,aktif,selesai',
        ]);

        $periode->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Status periode survei berhasil diperbarui',
            'data' => $periode,
        ]);
    }

    // =========================================================================
    // 2. MANAJEMEN KUISIONER & PERTANYAAN
    // =========================================================================
    public function getKuisioner(Request $request): JsonResponse
    {
        $periodeId = $request->query('periode_id');

        $query = Kuisioner::with(['periode', 'role', 'pertanyaan'])->withCount(['jawaban', 'partisipasi']);

        if ($periodeId) {
            $query->where('periode_survei_id', $periodeId);
        }

        $list = $query->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $list,
        ]);
    }

    public function storeKuisioner(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'periode_survei_id' => 'required|integer|exists:periode_survei,id',
            'role_id' => 'required|integer|exists:role,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,publikasi,ditutup',
        ]);

        $validated['dibuat_oleh'] = Auth::id() ?? 1;
        $validated['slug'] = Str::slug($validated['judul']) . '-' . Str::random(6);

        $kuisioner = Kuisioner::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kuesioner berhasil dibuat',
            'data' => $kuisioner,
        ], 201);
    }

    public function getPertanyaan(Request $request): JsonResponse
    {
        $kuisionerId = $request->query('kuisioner_id');
        $query = Pertanyaan::with(['kategoriIndikator', 'kuisioner.role']);

        if ($kuisionerId) {
            $query->where('kuisioner_id', $kuisionerId);
        }

        $pertanyaan = $query->orderBy('kuisioner_id', 'asc')->orderBy('urutan', 'asc')->orderBy('id', 'asc')->get();
        $kategori = KategoriIndikator::all();
        $kuisionerList = Kuisioner::with('role')->orderBy('id')->get();
        $programStudi = ProgramStudi::orderBy('id')->get();
        $rolesResponden = Role::whereIn('kode_role', ['mahasiswa', 'dosen', 'tendik', 'mitra'])->orderBy('id')->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'pertanyaan' => $pertanyaan,
                'kategori' => $kategori,
                'kuisioner' => $kuisionerList,
                'program_studi' => $programStudi,
                'roles' => $rolesResponden,
            ],
        ]);
    }

    public function storePertanyaan(Request $request, ?int $kuisionerId = null): JsonResponse
    {
        $validated = $request->validate([
            'kuisioner_id' => 'nullable|integer|exists:kuisioner,id',
            'kuisioner_ids' => 'nullable|array|min:1',
            'kuisioner_ids.*' => 'integer|exists:kuisioner,id',
            'kategori_indikator_id' => 'required|integer|exists:kategori_indikator,id',
            'teks_pertanyaan' => 'required|string',
            'tipe_jawaban' => 'required|in:skala_likert_4,skala_likert_5,teks_esai,pilihan_ganda',
            'urutan' => 'nullable|integer|min:1',
            'wajib_diisi' => 'boolean',
        ]);

        $targetKuisionerIds = [];
        if ($kuisionerId) {
            $targetKuisionerIds = [$kuisionerId];
        } elseif (!empty($validated['kuisioner_ids'])) {
            $targetKuisionerIds = array_values(array_unique(array_map('intval', $validated['kuisioner_ids'])));
        } else {
            $fallbackId = (int) ($validated['kuisioner_id'] ?? Kuisioner::value('id') ?? 1);
            $targetKuisionerIds = [$fallbackId];
        }

        $baseData = [
            'kategori_indikator_id' => $validated['kategori_indikator_id'],
            'teks_pertanyaan' => $validated['teks_pertanyaan'],
            'tipe_jawaban' => $validated['tipe_jawaban'],
            'wajib_diisi' => $validated['wajib_diisi'] ?? true,
        ];
        $requestedUrutan = $validated['urutan'] ?? null;

        $createdItems = DB::transaction(function () use ($targetKuisionerIds, $baseData, $requestedUrutan) {
            $results = [];
            foreach ($targetKuisionerIds as $kId) {
                $rowData = $baseData;
                $rowData['kuisioner_id'] = $kId;
                $lastUrutan = Pertanyaan::where('kuisioner_id', $kId)->max('urutan') ?? 0;
                $rowData['urutan'] = $lastUrutan + 1;

                $created = Pertanyaan::create($rowData);

                if ($requestedUrutan !== null && count($targetKuisionerIds) === 1) {
                    $this->movePertanyaanToUrutan($created, (int) $requestedUrutan);
                    $created->refresh();
                } else {
                    $this->normalizeUrutanKuisioner((int) $kId);
                    $created->refresh();
                }

                $created->load(['kategoriIndikator', 'kuisioner.role']);
                $results[] = $created;
            }
            return $results;
        });

        return response()->json([
            'status' => 'success',
            'message' => count($createdItems) > 1
                ? 'Butir pertanyaan berhasil ditambahkan untuk ' . count($createdItems) . ' peran responden'
                : 'Butir pertanyaan berhasil ditambahkan',
            'data' => $createdItems[0],
            'items' => $createdItems,
        ], 201);
    }

    public function updatePertanyaan(Request $request, int $id): JsonResponse
    {
        $pertanyaan = Pertanyaan::findOrFail($id);

        $validated = $request->validate([
            'kuisioner_id' => 'sometimes|integer|exists:kuisioner,id',
            'kategori_indikator_id' => 'sometimes|integer|exists:kategori_indikator,id',
            'teks_pertanyaan' => 'sometimes|string',
            'tipe_jawaban' => 'sometimes|in:skala_likert_4,skala_likert_5,teks_esai,pilihan_ganda',
            'urutan' => 'sometimes|integer|min:1',
            'wajib_diisi' => 'sometimes|boolean',
        ]);

        DB::transaction(function () use ($pertanyaan, $validated) {
            $oldKuisionerId = (int) $pertanyaan->kuisioner_id;
            $newUrutan = $validated['urutan'] ?? null;
            unset($validated['urutan']);

            if (!empty($validated)) {
                $pertanyaan->update($validated);
            }

            if ((int) $pertanyaan->kuisioner_id !== $oldKuisionerId) {
                $this->normalizeUrutanKuisioner($oldKuisionerId);
            }

            if ($newUrutan !== null) {
                $this->movePertanyaanToUrutan($pertanyaan, (int) $newUrutan);
                $pertanyaan->refresh();
            } else {
                $this->normalizeUrutanKuisioner((int) $pertanyaan->kuisioner_id);
                $pertanyaan->refresh();
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Butir pertanyaan berhasil diperbarui',
            'data' => $pertanyaan,
        ]);
    }

    public function deletePertanyaan(int $id): JsonResponse
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $kuisionerId = (int) $pertanyaan->kuisioner_id;

        DB::transaction(function () use ($pertanyaan, $kuisionerId) {
            $pertanyaan->delete();
            $this->normalizeUrutanKuisioner($kuisionerId);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Butir pertanyaan berhasil dihapus',
        ]);
    }

    public function reorderPertanyaan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:pertanyaan,id',
            'direction' => 'nullable|required_without:target_urutan|in:up,down',
            'target_urutan' => 'nullable|required_without:direction|integer|min:1',
        ]);

        $current = Pertanyaan::findOrFail($validated['id']);

        $result = DB::transaction(function () use ($current, $validated) {
            $items = Pertanyaan::where('kuisioner_id', $current->kuisioner_id)
                ->orderBy('urutan', 'asc')
                ->orderBy('id', 'asc')
                ->get()
                ->values();

            $total = $items->count();
            $currentIndex = $items->search(fn ($item) => $item->id === $current->id);

            if ($currentIndex === false || $total <= 1) {
                $this->persistSequentialOrder($items);
                return ['moved' => false, 'items' => $items];
            }

            if (isset($validated['target_urutan'])) {
                $targetIndex = max(0, min($total - 1, ((int) $validated['target_urutan']) - 1));
            } else {
                $targetIndex = $validated['direction'] === 'up' ? $currentIndex - 1 : $currentIndex + 1;
            }

            if ($targetIndex < 0 || $targetIndex >= $total || $targetIndex === $currentIndex) {
                $this->persistSequentialOrder($items);
                return ['moved' => false, 'items' => $items];
            }

            $list = $items->all();
            $movedItem = array_splice($list, $currentIndex, 1)[0];
            array_splice($list, $targetIndex, 0, [$movedItem]);

            $reordered = collect($list);
            $this->persistSequentialOrder($reordered);

            return ['moved' => true, 'items' => $reordered];
        });

        if ($result['moved']) {
            return response()->json([
                'status' => 'success',
                'message' => 'Urutan pertanyaan berhasil dipindahkan',
                'data' => $result['items']->values(),
            ]);
        }

        return response()->json([
            'status' => 'info',
            'message' => 'Pertanyaan sudah berada di posisi tersebut',
        ]);
    }

    /**
     * Pindahkan butir pertanyaan langsung ke nomor urut target dan rapikan urutan 1..N
     */
    private function movePertanyaanToUrutan(Pertanyaan $pertanyaan, int $targetUrutan): void
    {
        $items = Pertanyaan::where('kuisioner_id', $pertanyaan->kuisioner_id)
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->values();

        $total = $items->count();
        if ($total === 0) {
            return;
        }

        $currentIndex = $items->search(fn ($item) => $item->id === $pertanyaan->id);
        $targetIndex = max(0, min($total - 1, $targetUrutan - 1));

        if ($currentIndex !== false && $currentIndex !== $targetIndex) {
            $list = $items->all();
            $movedItem = array_splice($list, $currentIndex, 1)[0];
            array_splice($list, $targetIndex, 0, [$movedItem]);
            $items = collect($list);
        }

        $this->persistSequentialOrder($items);
    }

    /**
     * Normalisasi urutan pertanyaan pada suatu kuisioner menjadi 1..N tanpa duplikat
     */
    private function normalizeUrutanKuisioner(int $kuisionerId): void
    {
        $items = Pertanyaan::where('kuisioner_id', $kuisionerId)
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->values();

        $this->persistSequentialOrder($items);
    }

    /**
     * Simpan urutan sekuensial 1..N untuk koleksi pertanyaan
     */
    private function persistSequentialOrder($items): void
    {
        foreach ($items->values() as $idx => $item) {
            $newOrder = $idx + 1;
            if ((int) $item->urutan !== $newOrder) {
                $item->update(['urutan' => $newOrder]);
            }
        }
    }

    // =========================================================================
    // 3. STATISTIK: UJI VALIDITAS & RELIABILITAS (NOTULENSI ASISTENSI)
    // =========================================================================
    public function getUjiStatistik(int $kuisionerId): JsonResponse
    {
        $hasil = $this->statisticalService->hitungStatistikKuisioner($kuisionerId);

        return response()->json([
            'status' => 'success',
            'message' => 'Hasil pengujian validitas dan reliabilitas instrumen',
            'data' => $hasil,
        ]);
    }

    // =========================================================================
    // 4. BI ANALYTICS DASHBOARD GJM
    // =========================================================================
    public function getAnalyticsDashboard(Request $request): JsonResponse
    {
        $periodeId = $request->query('periode_id');
        $kuisionerId = $request->query('kuisioner_id');
        $rawProdiId = $request->query('program_studi_id');
        $programStudiId = ($rawProdiId && $rawProdiId !== 'all' && is_numeric($rawProdiId))
            ? (int) $rawProdiId
            : null;
        $rawRoleId = $request->query('role_id');
        $roleId = ($rawRoleId && $rawRoleId !== 'all' && is_numeric($rawRoleId))
            ? (int) $rawRoleId
            : null;

        $summary = $this->analyticsService->getDashboardSummary(
            $periodeId ? (int) $periodeId : null,
            $kuisionerId ? (int) $kuisionerId : null,
            $programStudiId,
            $roleId
        );

        return response()->json([
            'status' => 'success',
            'data' => $summary,
        ]);
    }

    // =========================================================================
    // 5. TINDAK LANJUT REKOMENDASI MANAJEMEN
    // =========================================================================
    public function getTindakLanjut(Request $request): JsonResponse
    {
        $periodeId = $request->query('periode_id');
        $relations = ['kategoriIndikator', 'pembuat', 'periode'];
        if (Schema::hasColumn('tindak_lanjut', 'program_studi_id')) {
            $relations[] = 'programStudi';
        }

        $list = TindakLanjut::with($relations)
            ->when($periodeId, fn ($q) => $q->where('periode_survei_id', $periodeId))
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $list,
        ]);
    }

    public function storeTindakLanjut(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'periode_survei_id' => 'required|integer|exists:periode_survei,id',
            'kategori_indikator_id' => 'nullable|integer',
            'jenis_tindak_lanjut' => 'nullable|in:perbaikan,peningkatan_berkelanjutan',
            'tahap_ppepp' => 'nullable|in:penetapan,pelaksanaan,evaluasi,pengendalian,peningkatan',
            'program_studi_id' => 'nullable|integer|exists:program_studi,id',
            'judul_rekomendasi' => 'required|string|max:255',
            'deskripsi_masalah' => 'required|string',
            'rencana_tindakan' => 'nullable|string',
            'penanggung_jawab' => 'nullable|string|max:150',
            'target_selesai' => 'nullable|date',
            'status' => 'nullable|in:direncanakan,dalam_proses,selesai,ditolak',
            'publikasikan_ke_sivitas' => 'nullable|boolean',
        ]);

        // Rencana tindakan & PIC dapat diusulkan atau diisi oleh Admin FSTI saat penelaahan
        $payload = [
            'periode_survei_id' => $validated['periode_survei_id'],
            'kategori_indikator_id' => $validated['kategori_indikator_id'] ?? null,
            'judul_rekomendasi' => $validated['judul_rekomendasi'],
            'deskripsi_masalah' => $validated['deskripsi_masalah'],
            'rencana_tindakan' => $validated['rencana_tindakan'] ?? '',
            'penanggung_jawab' => $validated['penanggung_jawab'] ?? null,
            'status' => $validated['status'] ?? 'direncanakan',
            'dibuat_oleh' => Auth::id() ?? 1,
        ];

        if (Schema::hasColumn('tindak_lanjut', 'jenis_tindak_lanjut')) {
            $payload['jenis_tindak_lanjut'] = $validated['jenis_tindak_lanjut'] ?? 'perbaikan';
            $payload['tahap_ppepp'] = $validated['tahap_ppepp'] ?? (($payload['jenis_tindak_lanjut'] === 'peningkatan_berkelanjutan') ? 'peningkatan' : 'evaluasi');
            $payload['program_studi_id'] = $validated['program_studi_id'] ?? null;
            $payload['target_selesai'] = $validated['target_selesai'] ?? null;
            $payload['publikasikan_ke_sivitas'] = $validated['publikasikan_ke_sivitas'] ?? true;
        }

        $tindakLanjut = TindakLanjut::create($payload);

        return response()->json([
            'status' => 'success',
            'message' => 'Usulan tindak lanjut / peningkatan mutu (PPEPP) berhasil diajukan ke Admin FSTI',
            'data' => $tindakLanjut,
        ], 201);
    }
}
