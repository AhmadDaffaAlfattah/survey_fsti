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
     * Dapatkan ringkasan BI Dashboard untuk suatu periode, kuisioner, program studi, atau role tertentu
     */
    public function getDashboardSummary(?int $periodeId = null, ?int $kuisionerId = null, ?int $programStudiId = null, ?int $roleId = null): array
    {
        $queryJawaban = Jawaban::query();

        if ($kuisionerId) {
            $queryJawaban->where('kuisioner_id', $kuisionerId);
        } elseif ($periodeId) {
            $queryJawaban->whereHas('kuisioner', function ($q) use ($periodeId) {
                $q->where('periode_survei_id', $periodeId);
            });
        }

        if ($programStudiId) {
            $queryJawaban->where('program_studi_id', $programStudiId);
        }

        if ($roleId) {
            $queryJawaban->where('role_id', $roleId);
        }

        // 1. Total Responden Unik (dihitung dari token_submit)
        $totalResponden = (clone $queryJawaban)->distinct('token_submit')->count('token_submit');

        // 2. Rata-rata Skor Keseluruhan (Skala 1 - 5)
        $avgSkor = (clone $queryJawaban)->whereNotNull('nilai_skor')->avg('nilai_skor') ?? 0;

        // 3. Distribusi Responden per Program Studi (Semua 8 Prodi atau Prodi terpilih jika difilter)
        $jawabanPerProdi = (clone $queryJawaban)
            ->whereNotNull('program_studi_id')
            ->select(
                'program_studi_id',
                DB::raw('COUNT(DISTINCT token_submit) as total_responden'),
                DB::raw('AVG(nilai_skor) as rata_rata_skor')
            )
            ->groupBy('program_studi_id')
            ->get()
            ->keyBy('program_studi_id');

        $allProdis = ProgramStudi::when($programStudiId, fn ($q) => $q->where('id', $programStudiId))
            ->orderBy('id')
            ->get();
        $perProdi = $allProdis->map(function ($prodi) use ($jawabanPerProdi) {
            $stat = $jawabanPerProdi->get($prodi->id);
            $totalResp = $stat ? (int) $stat->total_responden : 0;
            $avgProdi = ($stat && $stat->rata_rata_skor !== null) ? round((float) $stat->rata_rata_skor, 2) : 0.0;

            return [
                'program_studi_id' => $prodi->id,
                'kode_prodi' => $prodi->kode_prodi,
                'nama_prodi' => $prodi->nama_prodi,
                'jenjang' => $prodi->jenjang,
                'total_responden' => $totalResp,
                'rata_rata_skor' => $avgProdi,
                'kategori' => $totalResp > 0 ? $this->kategoriSkor($avgProdi) : 'Belum Ada Data',
            ];
        })->values();

        // 4. Analisis Capaian Mutu per Kategori Indikator (pastikan 5 dimensi ServQual selalu terpetakan)
        $skorPerIndikator = DB::table('jawaban')
            ->join('pertanyaan', 'jawaban.pertanyaan_id', '=', 'pertanyaan.id')
            ->join('kategori_indikator', 'pertanyaan.kategori_indikator_id', '=', 'kategori_indikator.id')
            ->when($kuisionerId, fn ($q) => $q->where('jawaban.kuisioner_id', $kuisionerId))
            ->when(!$kuisionerId && $periodeId, function ($q) use ($periodeId) {
                $q->join('kuisioner', 'jawaban.kuisioner_id', '=', 'kuisioner.id')
                  ->where('kuisioner.periode_survei_id', $periodeId);
            })
            ->when($programStudiId, fn ($q) => $q->where('jawaban.program_studi_id', $programStudiId))
            ->when($roleId, fn ($q) => $q->where('jawaban.role_id', $roleId))
            ->whereNotNull('jawaban.nilai_skor')
            ->select(
                'kategori_indikator.id',
                DB::raw('COUNT(jawaban.id) as total_tanggapan'),
                DB::raw('AVG(jawaban.nilai_skor) as rata_rata_skor')
            )
            ->groupBy('kategori_indikator.id')
            ->get()
            ->keyBy('id');

        $perIndikator = KategoriIndikator::orderBy('id')->get()->map(function ($kat) use ($skorPerIndikator) {
            $stat = $skorPerIndikator->get($kat->id);
            $avg = ($stat && $stat->rata_rata_skor !== null) ? (float) $stat->rata_rata_skor : 0.0;
            return [
                'kategori_id' => $kat->id,
                'kode_indikator' => $kat->kode_indikator,
                'nama_indikator' => $kat->nama_indikator,
                'rata_rata_skor' => round($avg, 2),
                'kategori' => $avg > 0 ? $this->kategoriSkor($avg) : 'Belum Ada Data',
            ];
        })->values();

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
            ->with(['programStudi', 'role'])
            ->whereNotNull('teks_jawaban')
            ->where('teks_jawaban', '!=', '')
            ->latest('waktu_submit')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'teks_jawaban' => $item->teks_jawaban,
                    'nama_prodi' => $item->programStudi ? $item->programStudi->nama_prodi : 'Lintas Prodi / Umum',
                    'nama_role' => $item->role ? $item->role->nama_role : 'Responden',
                    'waktu_submit' => $item->waktu_submit ? $item->waktu_submit->format('d M Y H:i') : null,
                ];
            });

        // 7. Identifikasi Prodi Tertinggi & Narasi Analisis Otomatis
        $prodiAktif = $perProdi->filter(fn ($p) => $p['total_responden'] > 0)->values();
        $topProdi = $prodiAktif->sortByDesc('rata_rata_skor')->first();
        $bottomProdi = $prodiAktif->sortBy('rata_rata_skor')->first();

        $selectedProdi = $programStudiId ? $allProdis->first() : null;
        $selectedProdiNama = $selectedProdi ? $selectedProdi->nama_prodi : null;
        $selectedRole = $roleId ? Role::find($roleId) : null;
        $selectedRoleNama = $selectedRole ? $selectedRole->nama_role : null;

        $indikatorAktif = $perIndikator->filter(fn ($i) => $i['rata_rata_skor'] > 0)->values();
        $indikatorTop = $indikatorAktif->sortByDesc('rata_rata_skor')->first();
        $indikatorLow = $indikatorAktif->sortBy('rata_rata_skor')->first();

        $narasiIndikator = $this->buildNarasiIndikator($perIndikator, round((float) $avgSkor, 2), $indikatorTop, $indikatorLow, $selectedProdiNama, $selectedRoleNama);
        $narasiProdi = $this->buildNarasiProdi($perProdi, $prodiAktif, $topProdi, $bottomProdi, $selectedProdiNama, $selectedRoleNama, $totalResponden, round((float) $avgSkor, 2));

        return [
            'filter_program_studi_id' => $programStudiId,
            'filter_program_studi_nama' => $selectedProdiNama,
            'filter_role_id' => $roleId,
            'filter_role_nama' => $selectedRoleNama,
            'total_responden' => $totalResponden,
            'indeks_kepuasan' => round((float) $avgSkor, 2),
            'kategori_indeks' => $avgSkor > 0 ? $this->kategoriSkor((float) $avgSkor) : 'Belum Ada Data',
            'prodi_tertinggi' => $topProdi ? $topProdi['nama_prodi'] : ($selectedProdiNama ?? '-'),
            'prodi_tertinggi_skor' => $topProdi ? $topProdi['rata_rata_skor'] : 0,
            'jumlah_prodi' => $perProdi->count(),
            'capaian_per_indikator' => $perIndikator,
            'capaian_per_prodi' => $perProdi,
            'distribusi_role' => $perRole,
            'saran_terbaru' => $saranTerbaru,
            'analisis_naratif' => [
                'indikator' => $narasiIndikator,
                'prodi' => $narasiProdi,
            ],
        ];
    }

    /**
     * Susun narasi analisis otomatis untuk grafik Radar Dimensi ServQual
     */
    private function buildNarasiIndikator($perIndikator, float $avgSkor, ?array $top, ?array $low, ?string $prodiNama = null, ?string $roleNama = null): string
    {
        $cakupan = $prodiNama ? "Program Studi {$prodiNama}" : 'FSTI';
        if ($roleNama) {
            $cakupan .= " (Responden: {$roleNama})";
        }
        if ($perIndikator->isEmpty() || $avgSkor <= 0) {
            return "Belum terdapat data tanggapan pada {$cakupan} untuk menghasilkan analisis dimensi mutu ServQual.";
        }

        $kategoriUmum = $this->kategoriSkor($avgSkor);
        $teks = "Rata-rata indeks kepuasan layanan {$cakupan} berada pada angka {$avgSkor}/5.00 ({$kategoriUmum}). ";

        if ($top && $low) {
            $teks .= "Dimensi mutu tertinggi dicapai oleh {$top['nama_indikator']} (skor {$top['rata_rata_skor']}), sedangkan dimensi dengan capaian terendah adalah {$low['nama_indikator']} (skor {$low['rata_rata_skor']}). ";
            if ($low['rata_rata_skor'] < 3.80) {
                $teks .= "Prioritas perbaikan korektif disarankan difokuskan pada dimensi {$low['nama_indikator']}, sementara dimensi unggul tetap perlu rencana peningkatan mutu berkelanjutan (PPEPP).";
            } else {
                $teks .= "Seluruh dimensi telah melampaui standar baik; tindak lanjut diarahkan pada penguatan dan peningkatan mutu berkelanjutan (continuous improvement) dalam siklus PPEPP/PDCA.";
            }
        }

        return $teks;
    }

    /**
     * Susun narasi analisis otomatis untuk grafik Perbandingan Program Studi
     */
    private function buildNarasiProdi($perProdi, $prodiAktif, ?array $top, ?array $bottom, ?string $prodiNama = null, ?string $roleNama = null, int $totalResponden = 0, float $avgSkor = 0): string
    {
        $totalProdi = $perProdi->count();
        $terisi = $prodiAktif->count();

        if ($prodiNama) {
            if ($terisi === 0) {
                return "Filter aktif untuk Program Studi {$prodiNama}: belum ada responden yang mengisi pada filter ini.";
            }
            return "Filter aktif menampilkan data Program Studi {$prodiNama} dengan rata-rata skor {$top['rata_rata_skor']}/5.00 dari {$top['total_responden']} responden ({$top['kategori']}).";
        }

        if ($terisi === 0 && $roleNama && $totalResponden > 0) {
            return "Responden peran {$roleNama} bersifat lintas program studi (tingkat fakultas/kemitraan); skor rata-rata peran ini berada pada {$avgSkor}/5.00 dari {$totalResponden} responden.";
        }

        if ($terisi === 0) {
            return "Grafik mencakup {$totalProdi} program studi di lingkungan FSTI ITK, namun belum ada responden yang mengisi pada periode/filter aktif.";
        }

        $teks = "Evaluasi mencakup {$totalProdi} program studi FSTI ITK dengan partisipasi aktif dari {$terisi} program studi. ";

        if ($top && $bottom) {
            $gap = round($top['rata_rata_skor'] - $bottom['rata_rata_skor'], 2);
            $teks .= "Capaian tertinggi diraih oleh {$top['nama_prodi']} dengan skor {$top['rata_rata_skor']}/5.00 ({$top['total_responden']} responden), sedangkan skor terendah berada pada {$bottom['nama_prodi']} ({$bottom['rata_rata_skor']}/5.00, {$bottom['total_responden']} responden) dengan selisih {$gap} poin. ";
            if ($terisi < $totalProdi) {
                $belum = $totalProdi - $terisi;
                $teks .= "Terdapat {$belum} program studi yang belum memiliki data responden sehingga perlu sosialisasi pengisian kuesioner lebih lanjut.";
            } else {
                $teks .= "Seluruh {$totalProdi} program studi telah terwakili; unit terkait dapat menetapkan PIC perbaikan maupun program peningkatan mutu berkelanjutan.";
            }
        }

        return $teks;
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
