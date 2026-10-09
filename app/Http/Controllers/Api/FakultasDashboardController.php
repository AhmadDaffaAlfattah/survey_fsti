<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\PeriodeSurvei;
use App\Models\TindakLanjut;
use App\Services\SurveyAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

        // Jika periode tidak ditentukan, ambil periode aktif terbaru
        if (!$periodeId) {
            $periodeAktif = PeriodeSurvei::where('status', 'aktif')->latest()->first() 
                ?? PeriodeSurvei::latest()->first();
            $periodeId = $periodeAktif ? $periodeAktif->id : null;
        }

        $analytics = $this->analyticsService->getDashboardSummary($periodeId ? (int) $periodeId : null);

        // Rekomendasi tindak lanjut aktif untuk periode ini
        $tindakLanjutList = TindakLanjut::with(['kategoriIndikator', 'pembuat'])
            ->when($periodeId, fn ($q) => $q->where('periode_survei_id', $periodeId))
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'periode_id' => $periodeId,
                'ringkasan_bi' => $analytics,
                'rekomendasi_tindak_lanjut' => $tindakLanjutList,
            ],
        ]);
    }

    /**
     * Pimpinan Fakultas meninjau dan memperbarui status tindak lanjut (misal: 'dalam_proses' atau 'selesai')
     * serta menambahkan catatan arahan pimpinan.
     */
    public function updateStatusTindakLanjut(Request $request, int $id): JsonResponse
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:direncanakan,dalam_proses,selesai,ditolak',
            'catatan_fakultas' => 'nullable|string',
            'penanggung_jawab' => 'nullable|string|max:150',
        ]);

        $tindakLanjut->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Status tindak lanjut evaluasi pimpinan berhasil diperbarui',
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
