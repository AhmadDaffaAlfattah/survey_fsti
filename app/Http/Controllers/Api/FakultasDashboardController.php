<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\PeriodeSurvei;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\TindakLanjut;
use App\Services\SurveyAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class FakultasDashboardController extends Controller
{
    protected SurveyAnalyticsService $analyticsService;

    public function __construct(SurveyAnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Dashboard Utama Pimpinan Fakultas / Dekanat FSTI (Business Intelligence).
     * Melihat kinerja kepuasan per indikator, per program studi, tanpa melihat identitas pengisi.
     */
    public function getDashboard(Request $request): JsonResponse
    {
        $periodeId = $request->query('periode_id');
        $rawProdiId = $request->query('program_studi_id');
        $programStudiId = ($rawProdiId && $rawProdiId !== 'all' && is_numeric($rawProdiId))
            ? (int) $rawProdiId
            : null;
        $rawRoleId = $request->query('role_id');
        $roleId = ($rawRoleId && $rawRoleId !== 'all' && is_numeric($rawRoleId))
            ? (int) $rawRoleId
            : null;

        // Jika periode tidak ditentukan, prioritaskan periode aktif yang memiliki data kuesioner/jawaban
        if ($periodeId === 'all') {
            $periodeId = null;
        } elseif (!$periodeId) {
            $periodeAktif = PeriodeSurvei::where('status', 'aktif')
                ->whereHas('kuisioner.jawaban')
                ->latest()
                ->first()
                ?? PeriodeSurvei::where('status', 'aktif')->whereHas('kuisioner')->latest()->first()
                ?? PeriodeSurvei::where('status', 'aktif')->latest()->first()
                ?? PeriodeSurvei::latest()->first();
            $periodeId = $periodeAktif ? $periodeAktif->id : null;
        }

        $analytics = $this->analyticsService->getDashboardSummary(
            $periodeId ? (int) $periodeId : null,
            null,
            $programStudiId,
            $roleId
        );

        // Rekomendasi tindak lanjut aktif untuk periode ini
        $relations = ['kategoriIndikator', 'pembuat', 'periode'];
        if (Schema::hasColumn('tindak_lanjut', 'program_studi_id')) {
            $relations[] = 'programStudi';
        }

        $tindakLanjutList = TindakLanjut::with($relations)
            ->when($periodeId, fn ($q) => $q->where('periode_survei_id', $periodeId))
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'periode_id' => $periodeId,
                'ringkasan_bi' => $analytics,
                'rekomendasi_tindak_lanjut' => $tindakLanjutList,
                'program_studi' => ProgramStudi::orderBy('id')->get(),
                'roles_responden' => Role::whereIn('kode_role', ['mahasiswa', 'dosen', 'tendik', 'mitra'])->orderBy('id')->get(),
            ],
        ]);
    }

    /**
     * Pimpinan Fakultas meninjau dan memperbarui status tindak lanjut (misal: 'dalam_proses' atau 'selesai')
     * serta menambahkan catatan arahan pimpinan, tahap PPEPP, dan PIC.
     */
    public function updateStatusTindakLanjut(Request $request, int $id): JsonResponse
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:direncanakan,dalam_proses,selesai,ditolak',
            'catatan_fakultas' => 'nullable|string',
            'penanggung_jawab' => 'nullable|string|max:150',
            'rencana_tindakan' => 'nullable|string',
            'jenis_tindak_lanjut' => 'nullable|in:perbaikan,peningkatan_berkelanjutan',
            'tahap_ppepp' => 'nullable|in:penetapan,pelaksanaan,evaluasi,pengendalian,peningkatan',
            'program_studi_id' => 'nullable|integer|exists:program_studi,id',
            'target_selesai' => 'nullable|date',
            'publikasikan_ke_sivitas' => 'nullable|boolean',
        ]);

        if (!Schema::hasColumn('tindak_lanjut', 'jenis_tindak_lanjut')) {
            unset(
                $validated['jenis_tindak_lanjut'],
                $validated['tahap_ppepp'],
                $validated['program_studi_id'],
                $validated['target_selesai'],
                $validated['publikasikan_ke_sivitas']
            );
        }

        $tindakLanjut->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Rencana tindakan, penanggung jawab (PIC), dan status PPEPP berhasil disimpan oleh Admin FSTI',
            'data' => $tindakLanjut,
        ]);
    }

    /**
     * Daftar Laporan Resmi PDF yang sudah diterbitkan oleh GJM.
     * Pimpinan Fakultas hanya membaca/mengunduh file PDF yang sudah disahkan.
     */
    public function getLaporanList(Request $request): JsonResponse
    {
        $periodeId = $request->query('periode_id');

        $laporan = Laporan::with(['periode', 'pembuat'])
            ->when($periodeId, fn ($q) => $q->where('periode_survei_id', $periodeId))
            ->latest('tanggal_dibuat')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $laporan,
        ]);
    }
}
