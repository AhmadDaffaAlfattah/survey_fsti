<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\PeriodeSurvei;
use App\Models\TindakLanjut;
use App\Services\SurveyAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    /**
     * Mengambil daftar seluruh laporan survei kepuasan yang telah diunggah.
     */
    public function index(Request $request): JsonResponse
    {
        $periodeId = $request->query('periode_id');
        $search = $request->query('search');

        $laporan = Laporan::with(['periode', 'pembuat'])
            ->when($periodeId, fn ($q) => $q->where('periode_survei_id', $periodeId))
            ->when($search, function ($q) use ($search) {
                $q->where('judul_laporan', 'like', "%{$search}%")
                  ->orWhere('ringkasan_eksekutif', 'like', "%{$search}%");
            })
            ->latest('tanggal_dibuat')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $laporan,
        ]);
    }

    /**
     * Unduh Dokumen Laporan Hasil Pengisian Survei Kepuasan (PDF).
     * Sesuai ketentuan: Hanya Gugus Jaminan Mutu (GJM) yang memiliki akses mengunduh dokumen laporan.
     */
    public function downloadReport(Request $request): BinaryFileResponse|JsonResponse
    {
        // Validasi hak akses: hanya akun ber-role 'gjm' yang diizinkan mengunduh
        if (Auth::check()) {
            $userRole = Auth::user()->role->kode_role ?? '';
            if ($userRole !== 'gjm') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak: Hanya Gugus Jaminan Mutu (GJM) yang memiliki hak wewenang mengunduh dokumen laporan survei.',
                ], 403);
            }
        }

        $reportDir = public_path('reports');
        if (!file_exists($reportDir)) {
            mkdir($reportDir, 0777, true);
        }

        $reportPath = public_path('reports/Laporan_Hasil_Pengisian_Survei_FSTI.pdf');
        self::generateStandardTemplatePdf($reportPath);

        return response()->download($reportPath, 'Laporan_Hasil_Pengisian_Survei_Kepuasan_FSTI.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Alias unduh acuan template standar Laporan Survei Kepuasan FSTI.
     */
    public function downloadTemplate(Request $request): BinaryFileResponse|JsonResponse
    {
        return $this->downloadReport($request);
    }

    /**
     * Generator dokumen PDF laporan resmi GJM FSTI ITK (valid PDF 1.4) berbasis data aktual:
     * Ringkasan CSI, 5 Dimensi ServQual, 8 Program Studi FSTI, Narasi Analisis, dan Matriks PIC PPEPP/PDCA.
     */
    public static function generateStandardTemplatePdf(string $outputPath): void
    {
        $periodeAktif = PeriodeSurvei::where('status', 'aktif')->latest()->first()
            ?? PeriodeSurvei::latest()->first();
        $periodeId = $periodeAktif ? $periodeAktif->id : null;

        /** @var SurveyAnalyticsService $analyticsService */
        $analyticsService = app(SurveyAnalyticsService::class);
        $bi = $analyticsService->getDashboardSummary($periodeId);

        $tindakLanjutList = TindakLanjut::with(['kategoriIndikator'])
            ->when($periodeId, fn ($q) => $q->where('periode_survei_id', $periodeId))
            ->orderBy('id', 'desc')
            ->get();

        // Kumpulkan baris teks terstruktur per halaman (A4: 595 x 842 pt)
        $logoPath = public_path('images/logo-fsti.jpg');
        $hasLogo = file_exists($logoPath) && filesize($logoPath) > 0;
        $logoWidth = 300;
        $logoHeight = 300;
        $logoData = '';
        if ($hasLogo) {
            $imgInfo = @getimagesize($logoPath);
            if ($imgInfo && isset($imgInfo[0], $imgInfo[1])) {
                $logoWidth = $imgInfo[0];
                $logoHeight = $imgInfo[1];
            }
            $logoData = (string) file_get_contents($logoPath);
        }

        $lines = [];
        $pushLine = function (string $text, float $size = 9.0, bool $bold = false, float $gap = 13.0, float $x = 50.0) use (&$lines) {
            $lines[] = ['text' => $text, 'size' => $size, 'bold' => $bold, 'gap' => $gap, 'x' => $x];
        };
        $pushWrapped = function (string $text, float $size = 8.5, bool $bold = false, int $maxChars = 88) use ($pushLine) {
            $clean = self::sanitizePdfText($text);
            $wrapped = explode("\n", wordwrap($clean, $maxChars, "\n", true));
            foreach ($wrapped as $w) {
                $pushLine($w, $size, $bold, 12.5);
            }
        };

        // Kop Resmi (dengan logo FSTI ITK di kiri jika tersedia)
        $kopX = $hasLogo ? 114.0 : 50.0;
        $pushLine('INSTITUT TEKNOLOGI KALIMANTAN', 13.0, true, 16, $kopX);
        $pushLine('FAKULTAS SAINS DAN TEKNOLOGI INFORMASI (FSTI)', 11.0, true, 15, $kopX);
        $pushLine('GUGUS JAMINAN MUTU (GJM) - LAPORAN EVALUASI SURVEI KEPUASAN', 9.5, true, 14, $kopX);
        $pushLine('Periode: ' . ($periodeAktif ? $periodeAktif->nama_periode : 'Periode Survei Aktif'), 8.5, false, 15, $kopX);
        $pushLine('====================================================================================', 8.5, true, 16, 50.0);

        // Bagian I: Ringkasan Eksekutif
        $pushLine('I. RINGKASAN EKSEKUTIF INDEKS KEPUASAN (CSI)', 10.0, true, 15);
        $csi = number_format((float) ($bi['indeks_kepuasan'] ?? 0), 2);
        $pct = number_format(((float) ($bi['indeks_kepuasan'] ?? 0) / 5.0) * 100, 1);
        $pushLine("   - Indeks Kepuasan Keseluruhan : {$csi} / 5.00 ({$bi['kategori_indeks']} - {$pct}%)", 8.5, false, 13);
        $pushLine("   - Total Partisipan Responden  : {$bi['total_responden']} Responden (Blind / Anonim)", 8.5, false, 13);
        $pushLine("   - Program Studi Tertinggi     : " . ($bi['prodi_tertinggi'] ?? '-'), 8.5, false, 13);
        $pushLine("   - Total Rencana Tindak Lanjut : " . $tindakLanjutList->count() . " Program (PPEPP / PDCA)", 8.5, false, 18);

        // Bagian II: Dimensi ServQual
        $pushLine('II. CAPAIAN 5 DIMENSI MUTU PELAYANAN (SERVQUAL)', 10.0, true, 15);
        foreach (($bi['capaian_per_indikator'] ?? []) as $idx => $ind) {
            $num = $idx + 1;
            $skor = number_format((float) $ind['rata_rata_skor'], 2);
            $pushLine("   {$num}. {$ind['nama_indikator']} : {$skor} / 5.00 ({$ind['kategori']})", 8.5, false, 13);
        }
        $pushLine('   Analisis Visualisasi Dimensi:', 8.5, true, 13);
        $pushWrapped('   ' . ($bi['analisis_naratif']['indikator'] ?? '-'), 8.5, false, 88);
        $pushLine('', 8.5, false, 8);

        // Bagian III: 8 Program Studi FSTI
        $pushLine('III. CAPAIAN 8 PROGRAM STUDI DI LINGKUNGAN FSTI ITK', 10.0, true, 15);
        foreach (($bi['capaian_per_prodi'] ?? []) as $idx => $pr) {
            $num = $idx + 1;
            $skor = number_format((float) $pr['rata_rata_skor'], 2);
            $pushLine("   {$num}. {$pr['nama_prodi']} ({$pr['jenjang']}) : Skor {$skor} / 5.00 | Responden: {$pr['total_responden']} ({$pr['kategori']})", 8.5, false, 13);
        }
        $pushLine('   Analisis Perbandingan 8 Program Studi:', 8.5, true, 13);
        $pushWrapped('   ' . ($bi['analisis_naratif']['prodi'] ?? '-'), 8.5, false, 88);
        $pushLine('', 8.5, false, 8);

        // Bagian IV: Matriks Tindak Lanjut PIC & PPEPP
        $pushLine('IV. MATRIKS TINDAK LANJUT PIC & SIKLUS PPEPP / PDCA', 10.0, true, 15);
        if ($tindakLanjutList->isEmpty()) {
            $pushLine('   Belum ada usulan tindak lanjut atau peningkatan mutu pada periode ini.', 8.5, false, 14);
        } else {
            foreach ($tindakLanjutList as $idx => $tl) {
                $num = $idx + 1;
                $jenis = ($tl->jenis_tindak_lanjut ?? 'perbaikan') === 'peningkatan_berkelanjutan'
                    ? 'Peningkatan Berkelanjutan'
                    : 'Perbaikan Korektif';
                $tahap = strtoupper($tl->tahap_ppepp ?? 'evaluasi');
                $pic = $tl->penanggung_jawab ?: 'Menunggu Penunjukan Dekanat';
                $status = strtoupper(str_replace('_', ' ', $tl->status));
                $pushWrapped("{$num}. [{$jenis} | Tahap: {$tahap}] {$tl->judul_rekomendasi}", 8.5, true, 88);
                $pushWrapped("   PIC: {$pic} | Status: {$status}", 8.5, false, 88);
                if (!empty($tl->rencana_tindakan) && $tl->rencana_tindakan !== '-') {
                    $pushWrapped("   Rencana Tindakan: {$tl->rencana_tindakan}", 8.5, false, 88);
                }
                $pushLine('', 8.5, false, 5);
            }
        }

        // Bagian V: Pengesahan
        $pushLine('', 8.5, false, 10);
        $pushLine('V. PENGESAHAN DOKUMEN RESMI', 10.0, true, 14);
        $pushLine('   Disahkan pada: ' . date('d M Y'), 8.5, false, 16);
        $pushLine('   Gugus Jaminan Mutu (GJM) FSTI                    Dekanat Fakultas Sains & Teknologi Informasi', 8.5, true, 32);
        $pushLine('   ( Tim Penjaminan Mutu )                          ( Pimpinan Fakultas FSTI ITK )', 8.5, false, 14);

        // Bagi menjadi halaman A4 (y mulai 795, batas bawah 60)
        $pagesStreams = [];
        $currentStream = '';
        if ($hasLogo) {
            // Sisipkan Logo Resmi FSTI ITK di pojok kiri atas Kop Surat (52x52 pt)
            $currentStream .= "q\n52 0 0 52 50 752 cm\n/Im1 Do\nQ\n";
        }
        $currentStream .= "BT\n";
        $y = 795.0;

        foreach ($lines as $item) {
            if ($y - $item['gap'] < 60.0) {
                $currentStream .= "ET\n";
                $pagesStreams[] = $currentStream;
                $currentStream = "BT\n";
                $y = 795.0;
            }
            $fontTag = $item['bold'] ? '/F2' : '/F1';
            $safeText = self::sanitizePdfText($item['text']);
            $xPos = $item['x'] ?? 50.0;
            $currentStream .= sprintf("%s %.1f Tf\n1 0 0 1 %.1f %.1f Tm\n(%s) Tj\n", $fontTag, $item['size'], $xPos, $y, $safeText);
            $y -= $item['gap'];
        }
        $currentStream .= "ET\n";
        $pagesStreams[] = $currentStream;

        // Susun PDF 1.4 multi-halaman
        $offsets = [];
        $content = "%PDF-1.4\n";

        $offsets[1] = strlen($content);
        $content .= "1 0 obj\n<< /Title (Laporan Hasil Evaluasi Survei Kepuasan FSTI ITK) /Author (GJM & Dekanat FSTI) /Subject (Evaluasi Mutu 8 Prodi & PPEPP) /Creator (Sistem Survei FSTI) >>\nendobj\n";

        $offsets[2] = strlen($content);
        $content .= "2 0 obj\n<< /Type /Catalog /Pages 3 0 R >>\nendobj\n";

        $pageObjStart = $hasLogo ? 7 : 6;
        $pageKids = [];
        for ($i = 0; $i < count($pagesStreams); $i++) {
            $pageObjId = $pageObjStart + ($i * 2);
            $pageKids[] = "{$pageObjId} 0 R";
        }

        $offsets[3] = strlen($content);
        $content .= "3 0 obj\n<< /Type /Pages /Kids [" . implode(' ', $pageKids) . "] /Count " . count($pagesStreams) . " >>\nendobj\n";

        $offsets[4] = strlen($content);
        $content .= "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";

        $offsets[5] = strlen($content);
        $content .= "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";

        $maxObj = 5;
        if ($hasLogo) {
            $offsets[6] = strlen($content);
            $content .= "6 0 obj\n<< /Type /XObject /Subtype /Image /Width {$logoWidth} /Height {$logoHeight} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length " . strlen($logoData) . " >>\nstream\n" . $logoData . "\nendstream\nendobj\n";
            $maxObj = 6;
        }

        foreach ($pagesStreams as $i => $stream) {
            $pageObjId = $pageObjStart + ($i * 2);
            $contentObjId = $pageObjId + 1;

            $xObjResource = ($hasLogo && $i === 0) ? " /XObject << /Im1 6 0 R >>" : "";
            $offsets[$pageObjId] = strlen($content);
            $content .= "{$pageObjId} 0 obj\n<< /Type /Page /Parent 3 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >>{$xObjResource} >> /Contents {$contentObjId} 0 R >>\nendobj\n";

            $offsets[$contentObjId] = strlen($content);
            $content .= "{$contentObjId} 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream\nendobj\n";

            $maxObj = $contentObjId;
        }

        $xrefOffset = strlen($content);
        $content .= "xref\n0 " . ($maxObj + 1) . "\n";
        $content .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxObj; $i++) {
            $content .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $content .= "trailer\n<< /Size " . ($maxObj + 1) . " /Root 2 0 R /Info 1 0 R >>\nstartxref\n" . $xrefOffset . "\n%%EOF\n";

        file_put_contents($outputPath, $content);

        $templatePath = public_path('templates/Template_Laporan_Survei_Kepuasan_FSTI.pdf');
        if (file_exists(dirname($templatePath))) {
            @file_put_contents($templatePath, $content);
        }
    }

    /**
     * Bersihkan teks untuk stream PDF Type1 (ASCII aman & escape karakter khusus PDF)
     */
    private static function sanitizePdfText(string $text): string
    {
        $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? '';
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }
}
