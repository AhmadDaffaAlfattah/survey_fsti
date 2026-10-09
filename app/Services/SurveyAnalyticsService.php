<?php

namespace App\Services;

use App\Models\Jawaban;
use App\Models\KategoriIndikator;
use App\Models\Kuisioner;
use App\Models\ProgramStudi;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class SurveyAnalyticsService
{
    /**
     * Dapatkan ringkasan BI Dashboard untuk suatu periode atau kuisioner tertentu
     */
    public function getDashboardSummary(?int $periodeId = null, ?int $kuisionerId = null): array
    {
        $queryJawaban = Jawaban::query();

        if ($kuisionerId) {
            $queryJawaban->where('kuisioner_id', $kuisionerId);
        } elseif ($periodeId) {
            $queryJawaban->whereHas('kuisioner', function ($q) use ($periodeId) {
                $q->where('periode_survei_id', $periodeId);
            });
        }

        // 1. Total Responden Unik (dihitung dari token_submit)
        $totalResponden = (clone $queryJawaban)->distinct('token_submit')->count('token_submit');

        // 2. Rata-rata Skor Keseluruhan (Skala 1 - 5)
        $avgSkor = (clone $queryJawaban)->whereNotNull('nilai_skor')->avg('nilai_skor') ?? 0;

        // 3. Distribusi Responden per Program Studi
        $perProdi = (clone $queryJawaban)
            ->select('program_studi_id', DB::raw('COUNT(DISTINCT token_submit) as total_responden'), DB::raw('AVG(nilai_skor) as rata_rata_skor'))
            ->groupBy('program_studi_id')
            ->get()
            ->map(function ($item) {
                $prodi = $item->program_studi_id ? ProgramStudi::find($item->program_studi_id) : null;
                return [
                    'program_studi_id' => $item->program_studi_id,
                    'nama_prodi' => $prodi ? $prodi->nama_prodi : 'Non-Mahasiswa / Umum / Mitra',
                    'jenjang' => $prodi ? $prodi->jenjang : '-',
                    'total_responden' => (int) $item->total_responden,
                    'rata_rata_skor' => round((float) $item->rata_rata_skor, 2),
                    'kategori' => $this->kategoriSkor((float) $item->rata_rata_skor),
                ];
            });

        // 4. Analisis Capaian Mutu per Kategori Indikator
        $perIndikator = DB::table('jawaban')
            ->join('pertanyaan', 'jawaban.pertanyaan_id', '=', 'pertanyaan.id')
            ->join('kategori_indikator', 'pertanyaan.kategori_indikator_id', '=', 'kategori_indikator.id')
            ->when($kuisionerId, fn ($q) => $q->where('jawaban.kuisioner_id', $kuisionerId))
            ->when($periodeId, function ($q) use ($periodeId) {
                $q->join('kuisioner', 'jawaban.kuisioner_id', '=', 'kuisioner.id')
                  ->where('kuisioner.periode_survei_id', $periodeId);
            })
            ->whereNotNull('jawaban.nilai_skor')
            ->select(
                'kategori_indikator.id',
                'kategori_indikator.nama_indikator',
                'kategori_indikator.kode_indikator',
                DB::raw('COUNT(jawaban.id) as total_tanggapan'),
                DB::raw('AVG(jawaban.nilai_skor) as rata_rata_skor')
            )
            ->groupBy('kategori_indikator.id', 'kategori_indikator.nama_indikator', 'kategori_indikator.kode_indikator')
            ->get()
            ->map(function ($item) {
                $avg = (float) $item->rata_rata_skor;
                return [
                    'kategori_id' => $item->id,
                    'kode_indikator' => $item->kode_indikator,
                    'nama_indikator' => $item->nama_indikator,
                    'rata_rata_skor' => round($avg, 2),
                    'kategori' => $this->kategoriSkor($avg),
                ];
            });

        // 5. Distribusi Responden per Role
        $perRole = (clone $queryJawaban)
            ->select('role_id', DB::raw('COUNT(DISTINCT token_submit) as total_responden'))
            ->groupBy('role_id')
            ->get()
            ->map(function ($item) {
                $role = Role::find($item->role_id);
                return [
                    'role_id' => $item->role_id,
                    'nama_role' => $role ? $role->nama_role : 'Lainnya',
                    'total_responden' => (int) $item->total_responden,
                ];
            });

        // 6. Ringkasan Saran / Feedback Kualitatif Anonim Terbaru
        $saranTerbaru = (clone $queryJawaban)
            ->whereNotNull('teks_jawaban')
            ->where('teks_jawaban', '!=', '')
            ->latest('waktu_submit')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'teks_jawaban' => $item->teks_jawaban,
                    'nama_prodi' => $item->programStudi ? $item->programStudi->nama_prodi : 'Umum',
                    'waktu_submit' => $item->waktu_submit ? $item->waktu_submit->format('d M Y H:i') : null,
                ];
            });

        return [
            'total_responden' => $totalResponden,
            'indeks_kepuasan' => round((float) $avgSkor, 2),
            'kategori_indeks' => $this->kategoriSkor((float) $avgSkor),
            'capaian_per_indikator' => $perIndikator,
            'capaian_per_prodi' => $perProdi,
            'distribusi_role' => $perRole,
            'saran_terbaru' => $saranTerbaru,
        ];
    }

    /**
     * Konversi angka rata-rata skala Likert ke kategori verbal mutu
     */
    public function kategoriSkor(float $skor): string
    {
        if ($skor >= 4.20) {
            return 'Sangat Baik / Sangat Puas';
        } elseif ($skor >= 3.40) {
            return 'Baik / Puas';
        } elseif ($skor >= 2.60) {
            return 'Cukup / Netral';
        } elseif ($skor >= 1.80) {
            return 'Kurang / Tidak Puas';
        } else {
            return 'Sangat Kurang / Sangat Tidak Puas';
        }
    }
}
