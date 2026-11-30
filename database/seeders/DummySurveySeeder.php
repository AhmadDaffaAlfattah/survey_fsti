<?php

namespace Database\Seeders;

use App\Models\Jawaban;
use App\Models\KategoriIndikator;
use App\Models\Kuisioner;
use App\Models\PeriodeSurvei;
use App\Models\Pertanyaan;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DummySurveySeeder extends Seeder
{
    public function run(): void
    {
        $gjmUser = User::where('email', 'gjm.fsti@itk.ac.id')->first() ?? User::first();
        $roleMhs = Role::where('kode_role', 'mahasiswa')->first();
        $prodis = ProgramStudi::all();
        $indikators = KategoriIndikator::all();

        if (!$gjmUser || !$roleMhs || $indikators->isEmpty()) {
            return;
        }

        // 1. Buat Periode Aktif
        $periode = PeriodeSurvei::firstOrCreate(
            ['nama_periode' => 'Survei Kepuasan Semester Ganjil 2024/2025'],
            [
                'dibuat_oleh' => $gjmUser->id,
                'tahun_akademik' => '2024/2025',
                'semester' => 'ganjil',
                'tanggal_mulai' => now()->subDays(10)->toDateString(),
                'tanggal_selesai' => now()->addDays(20)->toDateString(),
                'status' => 'aktif',
            ]
        );

        // 2. Buat Kuesioner Mahasiswa
        $kuisioner = Kuisioner::firstOrCreate(
            ['judul' => 'Survei Kepuasan Layanan Akademik & Fasilitas FSTI 2024/2025'],
            [
                'periode_survei_id' => $periode->id,
                'role_id' => $roleMhs->id,
                'dibuat_oleh' => $gjmUser->id,
                'deskripsi' => 'Kuesioner evaluasi kepuasan mahasiswa terhadap sarana prasarana, keandalan, dan layanan akademik di FSTI ITK.',
                'slug' => 'survei-kepuasan-mahasiswa-fsti-2024-2025',
                'status' => 'publikasi',
            ]
        );

        // 3. Buat Butir-Butir Pertanyaan
        $soalList = [
            // Tangibles
            [1, 'Fasilitas laboratorium komputer di FSTI memadai dan terawat dengan baik.', 'skala_likert_5', 1],
            [1, 'Koneksi Wi-Fi dan kebersihan ruang kelas perkuliahan mendukung proses belajar.', 'skala_likert_5', 2],
            // Reliability
            [2, 'Dosen memulai dan mengakhiri perkuliahan sesuai jadwal yang telah ditentukan.', 'skala_likert_5', 3],
            [2, 'Transparansi sistem penilaian mata kuliah disampaikan secara jelas di awal semester.', 'skala_likert_5', 4],
            // Responsiveness
            [3, 'Tenaga kependidikan FSTI cepat tanggap dalam melayani surat permohonan mahasiswa.', 'skala_likert_5', 5],
            [3, 'Dosen pembimbing akademik (PA) mudah dihubungi untuk konsultasi studi.', 'skala_likert_5', 6],
            // Assurance
            [4, 'Dosen memiliki kompetensi keilmuan yang mendalam di bidang mata kuliah yang diampu.', 'skala_likert_5', 7],
            [4, 'Fakultas menjamin keamanan dan kenyamanan lingkungan kampus selama kegiatan akademik.', 'skala_likert_5', 8],
            // Empathy
            [5, 'Pihak fakultas terbuka terhadap aspirasi dan keluhan yang disampaikan mahasiswa.', 'skala_likert_5', 9],
            // Saran Kualitatif
            [5, 'Tuliskan saran atau masukan Anda untuk peningkatan mutu layanan FSTI ITK ke depan.', 'teks_esai', 10],
        ];

        $pertanyaanModels = [];
        foreach ($soalList as $item) {
            $p = Pertanyaan::firstOrCreate(
                [
                    'kuisioner_id' => $kuisioner->id,
                    'urutan' => $item[3],
                ],
                [
                    'kategori_indikator_id' => $item[0],
                    'teks_pertanyaan' => $item[1],
                    'tipe_jawaban' => $item[2],
                    'wajib_diisi' => true,
                ]
            );
            $pertanyaanModels[] = $p;
        }

        // 4. Buat 24 Dummy Responden Jawaban tersebar merata di seluruh 8 Prodi FSTI (Jika belum ada data)
        if (Jawaban::where('kuisioner_id', $kuisioner->id)->count() === 0 && $prodis->isNotEmpty()) {
            $contohSaran = [
                'Mohon penambahan stopkontak dan AC yang lebih dingin di Lab Komputer Lantai 3.',
                'Pelayanan bagian akademik sudah sangat baik dan ramah, pertahankan.',
                'Koneksi internet di gedung FSTI mohon dipercepat saat jam padat kuliah.',
                'Dosen-dosen sangat inspiratif dalam mengajar materi kecerdasan buatan.',
                'Perlu diperbanyak ruang diskusi kolaboratif untuk mahasiswa mengerjakan capstone.',
            ];

            $prodiCount = $prodis->count();
            $totalDummyResponden = max(24, $prodiCount * 3);

            for ($i = 0; $i < $totalDummyResponden; $i++) {
                $token = (string) Str::uuid();
                // Pastikan seluruh 8 program studi FSTI terwakili
                $prodiId = $prodis->values()->get($i % $prodiCount)->id;
                $submitTime = now()->subHours(rand(1, 100));

                foreach ($pertanyaanModels as $p) {
                    if ($p->tipe_jawaban === 'teks_esai') {
                        Jawaban::create([
                            'kuisioner_id' => $kuisioner->id,
                            'pertanyaan_id' => $p->id,
                            'role_id' => $roleMhs->id,
                            'program_studi_id' => $prodiId,
                            'token_submit' => $token,
                            'nilai_skor' => null,
                            'teks_jawaban' => $contohSaran[array_rand($contohSaran)],
                            'waktu_submit' => $submitTime,
                        ]);
                    } else {
                        // Skor antara 3 s/d 5 (kecenderungan puas)
                        $skor = rand(3, 5);
                        Jawaban::create([
                            'kuisioner_id' => $kuisioner->id,
                            'pertanyaan_id' => $p->id,
                            'role_id' => $roleMhs->id,
                            'program_studi_id' => $prodiId,
                            'token_submit' => $token,
                            'nilai_skor' => $skor,
                            'teks_jawaban' => null,
                            'waktu_submit' => $submitTime,
                        ]);
                    }
                }
            }
        }

        // 5. Contoh Rekomendasi Tindak Lanjut (Perbaikan Korektif & Peningkatan Mutu Berkelanjutan PPEPP/PDCA)
        $hasPpeppColumns = Schema::hasColumn('tindak_lanjut', 'jenis_tindak_lanjut');

        $tindakLanjutPerbaikan = [
            'periode_survei_id' => $periode->id,
            'kategori_indikator_id' => 1, // Tangibles
            'dibuat_oleh' => $gjmUser->id,
            'deskripsi_masalah' => 'Hasil survei menunjukkan indikator fasilitas bukti fisik memiliki skor terendah di bagian koneksi internet dan stopkontak laboratorium.',
            'rencana_tindakan' => 'Pengajuan anggaran penambahan 4 access point Wi-Fi 6 ke UPT TIK dan peremajaan UPS serta instalasi stopkontak tambahan di lab FSTI.',
            'penanggung_jawab' => 'Pengelola Laboratorium Komputer FSTI',
            'status' => 'dalam_proses',
            'catatan_fakultas' => 'Disetujui Dekanat. Telah dikoordinasikan dengan Wakil Dekan Bidang Non-Akademik.',
        ];
        if ($hasPpeppColumns) {
            $tindakLanjutPerbaikan['jenis_tindak_lanjut'] = 'perbaikan';
            $tindakLanjutPerbaikan['tahap_ppepp'] = 'pelaksanaan';
            $tindakLanjutPerbaikan['target_selesai'] = now()->addMonths(3)->toDateString();
            $tindakLanjutPerbaikan['publikasikan_ke_sivitas'] = true;
        }
        TindakLanjut::firstOrCreate(
            ['judul_rekomendasi' => 'Peningkatan Kapasitas Bandwidth Wi-Fi dan Penambahan Titik Akses Lab'],
            $tindakLanjutPerbaikan
        );

        $tindakLanjutPeningkatan = [
            'periode_survei_id' => $periode->id,
            'kategori_indikator_id' => 4, // Assurance
            'dibuat_oleh' => $gjmUser->id,
            'deskripsi_masalah' => 'Capaian dimensi Assurance & Empathy sudah berada pada kategori Sangat Puas; perlu standar peningkatan berkelanjutan (continuous improvement) agar siklus PPEPP/PDCA tetap terjaga.',
            'rencana_tindakan' => 'Standardisasi modul konsultasi Dosen PA berbasis digital serta pelatihan berkala layanan prima bagi dosen dan tendik setiap triwulan.',
            'penanggung_jawab' => 'Koordinator Bidang Akademik & Kemahasiswaan FSTI',
            'status' => 'direncanakan',
            'catatan_fakultas' => 'Program peningkatan mutu berkelanjutan (PPEPP) untuk mempertahankan standar keunggulan layanan FSTI.',
        ];
        if ($hasPpeppColumns) {
            $tindakLanjutPeningkatan['jenis_tindak_lanjut'] = 'peningkatan_berkelanjutan';
            $tindakLanjutPeningkatan['tahap_ppepp'] = 'peningkatan';
            $tindakLanjutPeningkatan['target_selesai'] = now()->addMonths(3)->toDateString();
            $tindakLanjutPeningkatan['publikasikan_ke_sivitas'] = true;
        }
        TindakLanjut::firstOrCreate(
            ['judul_rekomendasi' => 'Penguatan Layanan Konsultasi Akademik & Standar Layanan Prima Berkelanjutan'],
            $tindakLanjutPeningkatan
        );
    }
}
