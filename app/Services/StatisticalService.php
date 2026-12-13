<?php

namespace App\Services;

use App\Models\Jawaban;
use App\Models\Pertanyaan;
use Illuminate\Support\Collection;

class StatisticalService
{
    /**
     * Hitung Uji Validitas (Korelasi Pearson) dan Reliabilitas (Cronbach's Alpha)
     * untuk butir-butir pertanyaan pada suatu kuisioner.
     *
     * @param int $kuisionerId
     * @return array
     */
    public function hitungStatistikKuisioner(int $kuisionerId): array
    {
        // Ambil semua pertanyaan skala likert pada kuisioner ini
        $pertanyaanList = Pertanyaan::where('kuisioner_id', $kuisionerId)
            ->whereIn('tipe_jawaban', ['skala_likert_4', 'skala_likert_5'])
            ->orderBy('urutan', 'asc')
            ->get();

        if ($pertanyaanList->isEmpty()) {
            return [
                'total_responden' => 0,
                'total_butir' => 0,
                'validitas' => [],
                'reliabilitas' => [
                    'cronbach_alpha' => 0,
                    'status' => 'Data Kosong',
                    'interpretasi' => 'Belum ada butir pertanyaan likert',
                ],
            ];
        }

        // Ambil semua jawaban yang bertipe angka skor
        $jawabanRaw = Jawaban::where('kuisioner_id', $kuisionerId)
            ->whereNotNull('nilai_skor')
            ->get();

        // Kelompokkan jawaban berdasarkan token_submit (1 responden = 1 token_submit)
        $respondenAnswers = $jawabanRaw->groupBy('token_submit');
        $n = $respondenAnswers->count(); // Jumlah responden

        if ($n < 3) {
            return [
                'total_responden' => $n,
                'total_butir' => $pertanyaanList->count(),
                'pesan' => 'Responden belum mencukupi untuk uji statistik (minimal butuh 3 responden untuk validitas awal)',
                'validitas' => [],
                'reliabilitas' => [
                    'cronbach_alpha' => 0,
                    'status' => 'Belum Cukup Data',
                    'interpretasi' => 'Responden < 3',
                ],
            ];
        }

        // Susun matriks skor:
        // Baris: Responden (i)
        // Kolom: Butir Pertanyaan (j)
        // Y: Total skor responden ke-i
        $matrix = [];
        $totalScores = []; // Skor total per responden

        foreach ($respondenAnswers as $token => $answers) {
            $answerMap = $answers->pluck('nilai_skor', 'pertanyaan_id');
            $row = [];
            $total = 0;
            $lengkap = true;

            foreach ($pertanyaanList as $p) {
                if (isset($answerMap[$p->id])) {
                    $score = (int) $answerMap[$p->id];
                    $row[$p->id] = $score;
                    $total += $score;
                } else {
                    $lengkap = false;
                    break;
                }
            }

            // Hanya masukkan responden yang mengisi lengkap seluruh butir likert
            if ($lengkap) {
                $matrix[] = $row;
                $totalScores[] = $total;
            }
        }

        $validRespondenCount = count($matrix);
        if ($validRespondenCount < 3) {
            $pesan = 'Jumlah responden dengan data lengkap belum mencukupi (minimal 3 responden lengkap)';
            return [
                'total_responden' => $validRespondenCount,
                'total_butir' => $pertanyaanList->count(),
                'r_tabel_digunakan' => 0,
                'pesan' => $pesan,
                'validitas' => [],
                'reliabilitas' => [
                    'cronbach_alpha' => 0,
                    'kriteria' => 'Minimal >= 0.60',
                    'status' => 'Belum Cukup Data',
                    'tingkat_keandalan' => '-',
                    'interpretasi' => $pesan,
                ],
            ];
        }

        // =====================================================================
        // 1. UJI VALIDITAS: Korelasi Pearson Product Moment per Butir Pertanyaan
        // r_xy = [N*sum(XY) - sum(X)*sum(Y)] / sqrt([N*sum(X^2) - (sum(X))^2] * [N*sum(Y^2) - (sum(Y))^2])
        // =====================================================================
        $validitasResults = [];
        $itemVariances = []; // Untuk Cronbach's Alpha

        // R-Tabel acuan pendekatan (untuk N tertentu taraf 5%, default sederhana 0.30 untuk N sedang)
        $rTabel = $this->getRTabelApproximation($validRespondenCount);

        foreach ($pertanyaanList as $p) {
            $xScores = array_column($matrix, $p->id);
            $rHitung = $this->korelasiPearson($xScores, $totalScores, $validRespondenCount);
            
            // Hitung varians butir
            $itemVariances[$p->id] = $this->hitungVarians($xScores, $validRespondenCount);

            $isValid = ($rHitung >= $rTabel);

            $validitasResults[] = [
                'pertanyaan_id' => $p->id,
                'urutan' => $p->urutan,
                'teks_pertanyaan' => $p->teks_pertanyaan,
                'kategori' => $p->kategoriIndikator ? $p->kategoriIndikator->nama_indikator : '-',
                'total_skor_butir' => array_sum($xScores),
                'r_hitung' => round($rHitung, 4),
                'r_tabel' => round($rTabel, 4),
                'status' => $isValid ? 'Valid' : 'Gugur / Tidak Valid',
                'keterangan' => $isValid ? "r_hitung ({$rHitung}) >= r_tabel ({$rTabel})" : "r_hitung ({$rHitung}) < r_tabel ({$rTabel})",
            ];
        }

        // =====================================================================
        // 2. UJI RELIABILITAS: Cronbach's Alpha
        // alpha = (k / (k - 1)) * (1 - sum(sigma_item^2) / sigma_total^2)
        // =====================================================================
        $k = count($pertanyaanList);
        $sumItemVariance = array_sum($itemVariances);
        $totalVariance = $this->hitungVarians($totalScores, $validRespondenCount);

        if ($k > 1 && $totalVariance > 0) {
            $cronbachAlpha = ($k / ($k - 1)) * (1 - ($sumItemVariance / $totalVariance));
            $cronbachAlpha = max(0, min(1, $cronbachAlpha)); // clamp antara 0 dan 1
        } else {
            $cronbachAlpha = 0;
        }

        $reliabilitasInfo = $this->interpretasiAlpha($cronbachAlpha);

        return [
            'total_responden' => $validRespondenCount,
            'total_butir' => $k,
            'r_tabel_digunakan' => $rTabel,
            'validitas' => $validitasResults,
            'reliabilitas' => [
                'cronbach_alpha' => round($cronbachAlpha, 4),
                'kriteria' => 'Minimal >= 0.60',
                'status' => $reliabilitasInfo['status'],
                'tingkat_keandalan' => $reliabilitasInfo['tingkat'],
                'interpretasi' => $reliabilitasInfo['deskripsi'],
            ],
        ];
    }

    /**
     * Hitung korelasi Pearson antara array X dan array Y
     */
    private function korelasiPearson(array $x, array $y, int $n): float
    {
        $sumX = array_sum($x);
        $sumY = array_sum($y);

        $sumX2 = 0;
        $sumY2 = 0;
        $sumXY = 0;

        for ($i = 0; $i < $n; $i++) {
            $sumX2 += ($x[$i] * $x[$i]);
            $sumY2 += ($y[$i] * $y[$i]);
            $sumXY += ($x[$i] * $y[$i]);
        }

        $numerator = ($n * $sumXY) - ($sumX * $sumY);
        $radicand = (($n * $sumX2) - ($sumX * $sumX)) * (($n * $sumY2) - ($sumY * $sumY));

        if ($radicand <= 0) {
            return 0.0;
        }

        $denominator = sqrt($radicand);
        if ($denominator == 0.0) {
            return 0.0;
        }

        return $numerator / $denominator;
    }

    /**
     * Hitung varians sampel
     */
    private function hitungVarians(array $values, int $n): float
    {
        if ($n <= 1) {
            return 0.0;
        }

        $mean = array_sum($values) / $n;
        $sumSquaredDiff = 0;

        foreach ($values as $val) {
            $diff = $val - $mean;
            $sumSquaredDiff += ($diff * $diff);
        }

        return $sumSquaredDiff / ($n - 1);
    }

    /**
     * Nilai kritis pendekatan r-tabel signifikansi 5% dua arah (df = n - 2) berdasarkan jumlah N
     */
    private function getRTabelApproximation(int $n): float
    {
        $tabel = [
            3 => 0.9969, 4 => 0.9500, 5 => 0.8783, 6 => 0.8114, 7 => 0.7545,
            8 => 0.7067, 9 => 0.6664, 10 => 0.6319, 11 => 0.6021, 12 => 0.5760,
            13 => 0.5529, 14 => 0.5324, 15 => 0.5140, 16 => 0.4973, 17 => 0.4821,
            18 => 0.4683, 19 => 0.4555, 20 => 0.4438, 21 => 0.4329, 22 => 0.4227,
            23 => 0.4132, 24 => 0.4044, 25 => 0.3961, 26 => 0.3882, 27 => 0.3809,
            28 => 0.3739, 29 => 0.3673, 30 => 0.3610, 35 => 0.3338, 40 => 0.3120,
            45 => 0.2940, 50 => 0.2787, 60 => 0.2542, 70 => 0.2352, 80 => 0.2199,
            90 => 0.2072, 100 => 0.1966, 150 => 0.1603, 200 => 0.1388,
        ];

        if (isset($tabel[$n])) {
            return $tabel[$n];
        }

        foreach (array_keys($tabel) as $key) {
            if ($n <= $key) {
                return $tabel[$key];
            }
        }

        return 0.1388; // default untuk N > 200
    }

    /**
     * Interpretasi Cronbach's Alpha
     */
    private function interpretasiAlpha(float $alpha): array
    {
        if ($alpha >= 0.90) {
            return ['status' => 'Sangat Reliabel', 'tingkat' => 'Sangat Tinggi', 'deskripsi' => 'Instrumen kuesioner memiliki keandalan sempurna / sangat tinggi.'];
        } elseif ($alpha >= 0.80) {
            return ['status' => 'Reliabel', 'tingkat' => 'Tinggi', 'deskripsi' => 'Instrumen kuesioner memiliki keandalan yang baik dan konsisten.'];
        } elseif ($alpha >= 0.70) {
            return ['status' => 'Reliabel', 'tingkat' => 'Cukup', 'deskripsi' => 'Instrumen kuesioner dapat diterima untuk survei evaluasi mutu.'];
        } elseif ($alpha >= 0.60) {
            return ['status' => 'Cukup Reliabel', 'tingkat' => 'Sedang', 'deskripsi' => 'Instrumen memenuhi standar minimal reliabilitas.'];
        } else {
            return ['status' => 'Tidak Reliabel', 'tingkat' => 'Rendah', 'deskripsi' => 'Instrumen kurang konsisten, butir pertanyaan disarankan direvisi oleh GJM.'];
        }
    }
}
