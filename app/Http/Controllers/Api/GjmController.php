<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KategoriIndikator;
use App\Models\Kuisioner;
use App\Models\PeriodeSurvei;
use App\Models\Pertanyaan;
use App\Models\ProgramStudi;
use App\Models\TindakLanjut;
use App\Services\StatisticalService;
use App\Services\SurveyAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $query = Pertanyaan::with(['kategoriIndikator', 'kuisioner']);

        if ($kuisionerId) {
            $query->where('kuisioner_id', $kuisionerId);
        }

        $pertanyaan = $query->orderBy('urutan', 'asc')->get();
        $kategori = KategoriIndikator::all();
        $kuisionerList = Kuisioner::latest()->get();
        $programStudi = ProgramStudi::orderBy('id')->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'pertanyaan' => $pertanyaan,
                'kategori' => $kategori,
                'kuisioner' => $kuisionerList,
                'program_studi' => $programStudi,
            ],
        ]);
    }

    public function storePertanyaan(Request $request, ?int $kuisionerId = null): JsonResponse
    {
        $targetKuisionerId = $kuisionerId ?? $request->input('kuisioner_id') ?? Kuisioner::value('id') ?? 1;

        $validated = $request->validate([
            'kategori_indikator_id' => 'required|integer|exists:kategori_indikator,id',
            'teks_pertanyaan' => 'required|string',
            'tipe_jawaban' => 'required|in:skala_likert_4,skala_likert_5,teks_esai,pilihan_ganda',
            'urutan' => 'nullable|integer',
            'wajib_diisi' => 'boolean',
        ]);

        $validated['kuisioner_id'] = $targetKuisionerId;
        if (!isset($validated['urutan'])) {
            $lastUrutan = Pertanyaan::where('kuisioner_id', $targetKuisionerId)->max('urutan') ?? 0;
            $validated['urutan'] = $lastUrutan + 1;
        }

        $pertanyaan = Pertanyaan::create($validated);
        $pertanyaan->load(['kategoriIndikator', 'kuisioner']);

        return response()->json([
            'status' => 'success',
            'message' => 'Butir pertanyaan berhasil ditambahkan',
            'data' => $pertanyaan,
        ], 201);
    }

    public function updatePertanyaan(Request $request, int $id): JsonResponse
    {
        $pertanyaan = Pertanyaan::findOrFail($id);

        $validated = $request->validate([
            'kategori_indikator_id' => 'sometimes|integer|exists:kategori_indikator,id',
            'teks_pertanyaan' => 'sometimes|string',
            'tipe_jawaban' => 'sometimes|in:skala_likert_4,skala_likert_5,teks_esai,pilihan_ganda',
            'urutan' => 'sometimes|integer',
            'wajib_diisi' => 'sometimes|boolean',
        ]);

        $pertanyaan->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Butir pertanyaan berhasil diperbarui',
            'data' => $pertanyaan,
        ]);
    }

    public function deletePertanyaan(int $id): JsonResponse
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $pertanyaan->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Butir pertanyaan berhasil dihapus',
        ]);
    }

    public function reorderPertanyaan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:pertanyaan,id',
            'direction' => 'required|in:up,down',
        ]);

        $current = Pertanyaan::findOrFail($validated['id']);
        $kuisionerId = $current->kuisioner_id;
        $currentUrutan = $current->urutan ?? 1;

        if ($validated['direction'] === 'up') {
            $swapWith = Pertanyaan::where('kuisioner_id', $kuisionerId)
                ->where('urutan', '<', $currentUrutan)
                ->orderBy('urutan', 'desc')
                ->first();
        } else {
            $swapWith = Pertanyaan::where('kuisioner_id', $kuisionerId)
                ->where('urutan', '>', $currentUrutan)
                ->orderBy('urutan', 'asc')
                ->first();
        }

        if ($swapWith) {
            $otherUrutan = $swapWith->urutan;
            $swapWith->update(['urutan' => $currentUrutan]);
            $current->update(['urutan' => $otherUrutan]);

            return response()->json([
                'status' => 'success',
                'message' => 'Urutan pertanyaan berhasil dipindahkan',
            ]);
        }

        return response()->json([
            'status' => 'info',
            'message' => 'Pertanyaan sudah berada di posisi paling ujung',
        ]);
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

        $summary = $this->analyticsService->getDashboardSummary(
            $periodeId ? (int) $periodeId : null,
            $kuisionerId ? (int) $kuisionerId : null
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
