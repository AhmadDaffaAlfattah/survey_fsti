<?php

namespace Database\Seeders;

use App\Models\KategoriIndikator;
use App\Models\Kuisioner;
use App\Models\PeriodeSurvei;
use App\Models\Pertanyaan;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Role
        $roles = [
            ['id' => 1, 'kode_role' => 'gjm', 'nama_role' => 'Gugus Jaminan Mutu FSTI', 'perlu_login' => true],
            ['id' => 2, 'kode_role' => 'fakultas', 'nama_role' => 'Pimpinan / Admin FSTI', 'perlu_login' => true],
            ['id' => 3, 'kode_role' => 'mahasiswa', 'nama_role' => 'Mahasiswa FSTI', 'perlu_login' => true],
            ['id' => 4, 'kode_role' => 'tendik', 'nama_role' => 'Tenaga Kependidikan', 'perlu_login' => true],
            ['id' => 5, 'kode_role' => 'dosen', 'nama_role' => 'Dosen FSTI', 'perlu_login' => true],
            ['id' => 6, 'kode_role' => 'mitra', 'nama_role' => 'Mitra Kerja Sama / Pengguna Lulusan', 'perlu_login' => true],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(['id' => $r['id']], $r);
        }

        // 2. Master 8 Program Studi S1 FSTI ITK
        $prodis = [
            ['id' => 1, 'kode_prodi' => 'IF', 'nama_prodi' => 'Informatika', 'jenjang' => 'S1'],
            ['id' => 2, 'kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi', 'jenjang' => 'S1'],
            ['id' => 3, 'kode_prodi' => 'MT', 'nama_prodi' => 'Matematika', 'jenjang' => 'S1'],
            ['id' => 4, 'kode_prodi' => 'AS', 'nama_prodi' => 'Ilmu Aktuaria', 'jenjang' => 'S1'],
            ['id' => 5, 'kode_prodi' => 'ST', 'nama_prodi' => 'Statistika', 'jenjang' => 'S1'],
            ['id' => 6, 'kode_prodi' => 'BD', 'nama_prodi' => 'Bisnis Digital', 'jenjang' => 'S1'],
            ['id' => 7, 'kode_prodi' => 'FS', 'nama_prodi' => 'Fisika', 'jenjang' => 'S1'],
            ['id' => 8, 'kode_prodi' => 'TE', 'nama_prodi' => 'Teknik Elektro', 'jenjang' => 'S1'],
        ];

        foreach ($prodis as $p) {
            ProgramStudi::updateOrCreate(['id' => $p['id']], $p);
        }

        // 3. Master Kategori Indikator Mutu ServQual
        $indikators = [
            ['id' => 1, 'kode_indikator' => 'TANGIBLE', 'nama_indikator' => 'Bukti Fisik (Tangibles)', 'deskripsi' => 'Kondisi sarana, prasarana, ruang kelas, laboratorium, dan fasilitas teknologi FSTI'],
            ['id' => 2, 'kode_indikator' => 'RELIABILITY', 'nama_indikator' => 'Keandalan (Reliability)', 'deskripsi' => 'Kemampuan dosen dan tenaga kependidikan dalam memberikan layanan akademik secara akurat dan konsisten'],
            ['id' => 3, 'kode_indikator' => 'RESPONSIVENESS', 'nama_indikator' => 'Daya Tanggap (Responsiveness)', 'deskripsi' => 'Kecepatan dan kesiapan petugas/dosen dalam merespons kendala dan kebutuhan mahasiswa'],
            ['id' => 4, 'kode_indikator' => 'ASSURANCE', 'nama_indikator' => 'Kepastian & Jaminan (Assurance)', 'deskripsi' => 'Kompetensi, keramahan, dan jaminan keamanan/kejelasan regulasi di lingkungan FSTI'],
            ['id' => 5, 'kode_indikator' => 'EMPATHY', 'nama_indikator' => 'Empati (Empathy)', 'deskripsi' => 'Perhatian tulus dan kepedulian terhadap keluhan serta aspirasi mahasiswa'],
        ];

        foreach ($indikators as $ind) {
            KategoriIndikator::updateOrCreate(['id' => $ind['id']], $ind);
        }

        // 4. Akun Pengguna Sesuai Kebutuhan
        $users = [
            // A. Akun Admin GJM
            [
                'id' => 1,
                'role_id' => 1, // GJM
                'program_studi_id' => null,
                'nomor_induk' => 'gjm_fsti',
                'nama_lengkap' => 'Tim Gugus Jaminan Mutu FSTI',
                'email' => 'gjm.fsti@itk.ac.id',
                'password_hash' => Hash::make('gjm_fsti'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
            // B. Akun Admin FSTI / Pimpinan Fakultas
            [
                'id' => 2,
                'role_id' => 2, // Admin FSTI / Dekanat
                'program_studi_id' => null,
                'nomor_induk' => 'admin_fsti',
                'nama_lengkap' => 'Pimpinan & Manajemen FSTI',
                'email' => 'admin.fsti@itk.ac.id',
                'password_hash' => Hash::make('admin_fsti'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
            // C. Akun Mahasiswa 1 (Sistem Informasi) - Password = NIM
            [
                'id' => 3,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 2, // Sistem Informasi
                'nomor_induk' => '10211003',
                'nama_lengkap' => 'Ahmad Daffa',
                'email' => '10211003@student.itk.ac.id',
                'password_hash' => Hash::make('10211003'), // Password sama dengan NIM
                'angkatan' => '2021',
                'status_aktif' => true,
            ],
            // D. Akun Mahasiswa 2 (Informatika) - Password = NIM
            [
                'id' => 4,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 1, // Informatika
                'nomor_induk' => '10211025',
                'nama_lengkap' => 'Siti Rahmawati',
                'email' => '10211025@student.itk.ac.id',
                'password_hash' => Hash::make('10211025'), // Password sama dengan NIM
                'angkatan' => '2021',
                'status_aktif' => true,
            ],
            // E. Akun Dosen (Password = NIP)
            [
                'id' => 5,
                'role_id' => 5, // Dosen
                'program_studi_id' => 1, // Informatika
                'nomor_induk' => '199002152019031005',
                'nama_lengkap' => 'Dr. Hendra Wijaya, S.Kom., M.T.',
                'email' => 'hendra.wijaya@lecturer.itk.ac.id',
                'password_hash' => Hash::make('199002152019031005'), // Password sama dengan NIP
                'angkatan' => null,
                'status_aktif' => true,
            ],
            // F. Akun Mahasiswa per Program Studi Lainnya (Total 8 Prodi FSTI, Password = NIM)
            [
                'id' => 6,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 3, // Matematika
                'nomor_induk' => '10231001',
                'nama_lengkap' => 'Nadia Kusuma',
                'email' => '10231001@student.itk.ac.id',
                'password_hash' => Hash::make('10231001'),
                'angkatan' => '2023',
                'status_aktif' => true,
            ],
            [
                'id' => 7,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 4, // Ilmu Aktuaria
                'nomor_induk' => '10231002',
                'nama_lengkap' => 'Rizky Pratama',
                'email' => '10231002@student.itk.ac.id',
                'password_hash' => Hash::make('10231002'),
                'angkatan' => '2023',
                'status_aktif' => true,
            ],
            [
                'id' => 8,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 5, // Statistika
                'nomor_induk' => '10231004',
                'nama_lengkap' => 'Aulia Putri',
                'email' => '10231004@student.itk.ac.id',
                'password_hash' => Hash::make('10231004'),
                'angkatan' => '2023',
                'status_aktif' => true,
            ],
            [
                'id' => 9,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 6, // Bisnis Digital
                'nomor_induk' => '10231005',
                'nama_lengkap' => 'Bagas Saputra',
                'email' => '10231005@student.itk.ac.id',
                'password_hash' => Hash::make('10231005'),
                'angkatan' => '2023',
                'status_aktif' => true,
            ],
            [
                'id' => 10,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 7, // Fisika
                'nomor_induk' => '10231006',
                'nama_lengkap' => 'Dewi Lestari',
                'email' => '10231006@student.itk.ac.id',
                'password_hash' => Hash::make('10231006'),
                'angkatan' => '2023',
                'status_aktif' => true,
            ],
            [
                'id' => 11,
                'role_id' => 3, // Mahasiswa
                'program_studi_id' => 8, // Teknik Elektro
                'nomor_induk' => '10231007',
                'nama_lengkap' => 'Fajar Nugroho',
                'email' => '10231007@student.itk.ac.id',
                'password_hash' => Hash::make('10231007'),
                'angkatan' => '2023',
                'status_aktif' => true,
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['nomor_induk' => $u['nomor_induk']], $u);
        }

        // G. Akun Tenaga Kependidikan (Tendik) & Mitra Kerja Sama / Pengguna Lulusan
        $extraRespondenUsers = [
            [
                'role_id' => 4, // Tendik
                'program_studi_id' => null,
                'nomor_induk' => 'tendik_fsti',
                'nama_lengkap' => 'Tenaga Kependidikan FSTI ITK',
                'email' => 'tendik.fsti@itk.ac.id',
                'password_hash' => Hash::make('tendik_fsti'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
            [
                'role_id' => 4, // Tendik (NIP)
                'program_studi_id' => null,
                'nomor_induk' => '198805122018032001',
                'nama_lengkap' => 'Rina Kartika, S.E.',
                'email' => 'rina.kartika@staff.itk.ac.id',
                'password_hash' => Hash::make('198805122018032001'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
            [
                'role_id' => 4, // Tendik Tambahan
                'program_studi_id' => null,
                'nomor_induk' => 'tendik2_fsti',
                'nama_lengkap' => 'Budi Santoso, S.Kom. (Tendik FSTI)',
                'email' => 'tendik2.fsti@itk.ac.id',
                'password_hash' => Hash::make('tendik2_fsti'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
            [
                'role_id' => 6, // Mitra
                'program_studi_id' => null,
                'nomor_induk' => 'mitra_fsti',
                'nama_lengkap' => 'PT Teknologi Borneo Nusantara (Mitra FSTI)',
                'email' => 'mitra.fsti@itk.ac.id',
                'password_hash' => Hash::make('mitra_fsti'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
            [
                'role_id' => 6, // Mitra 2
                'program_studi_id' => null,
                'nomor_induk' => 'MITRA001',
                'nama_lengkap' => 'Diskominfo Balikpapan (Mitra Pengguna Lulusan)',
                'email' => 'mitra001@partner.id',
                'password_hash' => Hash::make('MITRA001'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
            [
                'role_id' => 6, // Mitra Tambahan
                'program_studi_id' => null,
                'nomor_induk' => 'MITRA002',
                'nama_lengkap' => 'PT Kaltim Prima Teknologi (Mitra Kerja Sama)',
                'email' => 'mitra002@partner.id',
                'password_hash' => Hash::make('MITRA002'),
                'angkatan' => null,
                'status_aktif' => true,
            ],
        ];

        foreach ($extraRespondenUsers as $eu) {
            User::updateOrCreate(['nomor_induk' => $eu['nomor_induk']], $eu);
        }

        // 5. Wadah Periode Survei & Kuesioner Aktif per Role Responden (Mahasiswa, Dosen, Tendik, Mitra)
        $gjmUser = User::where('nomor_induk', 'gjm_fsti')->first() ?? User::first();
        $roleMhs = Role::where('kode_role', 'mahasiswa')->first();
        $roleDosen = Role::where('kode_role', 'dosen')->first();
        $roleTendik = Role::where('kode_role', 'tendik')->first();
        $roleMitra = Role::where('kode_role', 'mitra')->first();

        if ($gjmUser && $roleMhs) {
            $periode = PeriodeSurvei::where('status', 'aktif')->whereHas('kuisioner')->orderBy('id')->first()
                ?? PeriodeSurvei::firstOrCreate(
                    ['id' => 1],
                    [
                        'dibuat_oleh' => $gjmUser->id,
                        'nama_periode' => 'Survei Kepuasan FSTI Periode Aktif',
                        'tahun_akademik' => '2026/2027',
                        'semester' => 'ganjil',
                        'tanggal_mulai' => now()->toDateString(),
                        'tanggal_selesai' => now()->addMonths(3)->toDateString(),
                        'status' => 'aktif',
                    ]
                );

            // 5a. Kuesioner Mahasiswa (ID 1 dipertahankan untuk kompatibilitas data eksisting)
            Kuisioner::firstOrCreate(
                ['id' => 1],
                [
                    'periode_survei_id' => $periode->id,
                    'role_id' => $roleMhs->id,
                    'dibuat_oleh' => $gjmUser->id,
                    'judul' => 'Kuesioner Kepuasan Layanan & Sarpras Mahasiswa FSTI ITK',
                    'deskripsi' => 'Instrumen survei evaluasi mutu layanan akademik dan sarana prasarana bagi Mahasiswa FSTI ITK.',
                    'slug' => 'survei-kepuasan-fsti-itk',
                    'status' => 'publikasi',
                ]
            );

            // 5b. Kuesioner Dosen, Tendik, & Mitra dengan butir pertanyaan spesifik per role
            $roleConfigs = [
                [
                    'role' => $roleDosen,
                    'slug' => 'survei-kepuasan-dosen-fsti-itk',
                    'judul' => 'Kuesioner Kepuasan Layanan & Dukungan Tridharma Dosen FSTI ITK',
                    'deskripsi' => 'Instrumen evaluasi dukungan pengajaran, laboratorium riset, layanan kepegawaian, dan tata kelola bagi Dosen FSTI ITK.',
                    'questions' => [
                        ['kat' => 1, 'tipe' => 'skala_likert_5', 'teks' => 'Ruang kerja dosen, fasilitas laboratorium riset, dan perangkat pembelajaran di FSTI ITK memadai serta nyaman digunakan.'],
                        ['kat' => 2, 'tipe' => 'skala_likert_5', 'teks' => 'Layanan administrasi akademik, penjadwalan perkuliahan, dan dukungan pelaksanaan Tridharma berjalan konsisten sesuai jadwal.'],
                        ['kat' => 3, 'tipe' => 'skala_likert_5', 'teks' => 'Tenaga administrasi dan pimpinan fakultas sigap merespons kebutuhan pengajaran, penelitian, dan pengabdian kepada masyarakat.'],
                        ['kat' => 4, 'tipe' => 'skala_likert_5', 'teks' => 'Kebijakan beban kerja dosen (BKD), insentif publikasi, serta regulasi akademik FSTI disampaikan secara jelas dan transparan.'],
                        ['kat' => 5, 'tipe' => 'skala_likert_5', 'teks' => 'Pimpinan fakultas memberikan perhatian dan dukungan nyata terhadap pengembangan karier akademik serta kesejahteraan dosen.'],
                        ['kat' => 5, 'tipe' => 'teks_esai', 'teks' => 'Tuliskan saran, kendala pelaksanaan Tridharma, atau harapan Anda terhadap dukungan layanan dosen di FSTI ITK.'],
                    ],
                ],
                [
                    'role' => $roleTendik,
                    'slug' => 'survei-kepuasan-tendik-fsti-itk',
                    'judul' => 'Kuesioner Kepuasan Lingkungan Kerja & Layanan Tenaga Kependidikan (Tendik) FSTI ITK',
                    'deskripsi' => 'Instrumen evaluasi sarana kerja, kejelasan SOP, beban kerja, dan pengembangan kompetensi bagi Tenaga Kependidikan FSTI ITK.',
                    'questions' => [
                        ['kat' => 1, 'tipe' => 'skala_likert_5', 'teks' => 'Ruang kerja staf, perangkat komputer, jaringan internet, dan perlengkapan layanan administrasi FSTI tersedia dengan baik.'],
                        ['kat' => 2, 'tipe' => 'skala_likert_5', 'teks' => 'Prosedur operasional standar (SOP) dan sistem informasi layanan administrasi FSTI membantu pekerjaan tendik secara efektif.'],
                        ['kat' => 3, 'tipe' => 'skala_likert_5', 'teks' => 'Koordinasi lintas unit dan penyelesaian kendala teknis operasional di lingkungan FSTI berjalan cepat dan lancar.'],
                        ['kat' => 4, 'tipe' => 'skala_likert_5', 'teks' => 'Kejelasan uraian tugas (jobdesk), pembagian beban kerja, serta jaminan hak kepegawaian tendik diterapkan secara adil.'],
                        ['kat' => 5, 'tipe' => 'skala_likert_5', 'teks' => 'Pimpinan fakultas memperhatikan kesejahteraan, komunikasi kerja, dan peluang pelatihan/peningkatan kompetensi tendik.'],
                        ['kat' => 5, 'tipe' => 'teks_esai', 'teks' => 'Tuliskan saran perbaikan fasilitas kerja, alur SOP, atau peningkatan layanan kepegawaian tendik di FSTI ITK.'],
                    ],
                ],
                [
                    'role' => $roleMitra,
                    'slug' => 'survei-kepuasan-mitra-fsti-itk',
                    'judul' => 'Kuesioner Kepuasan Mitra Kerja Sama & Pengguna Lulusan FSTI ITK',
                    'deskripsi' => 'Instrumen evaluasi mutu pelaksanaan kerja sama (MoU/PKS), program magang, kompetensi lulusan, dan layanan kemitraan FSTI ITK.',
                    'questions' => [
                        ['kat' => 1, 'tipe' => 'skala_likert_5', 'teks' => 'Fasilitas dan media komunikasi pendukung pelaksanaan kerja sama, magang mahasiswa, maupun rekrutmen lulusan FSTI ITK memadai.'],
                        ['kat' => 2, 'tipe' => 'skala_likert_5', 'teks' => 'Pelaksanaan program kerja sama, kegiatan magang/MBKM, dan kinerja lulusan FSTI ITK sesuai dengan komitmen yang disepakati.'],
                        ['kat' => 3, 'tipe' => 'skala_likert_5', 'teks' => 'Tim penghubung kerja sama FSTI ITK cepat tanggap dalam merespons komunikasi, korespondensi, dan kebutuhan instansi mitra.'],
                        ['kat' => 4, 'tipe' => 'skala_likert_5', 'teks' => 'Lulusan dan tim FSTI ITK menunjukkan integritas, etika kerja, serta kompetensi keilmuan dan teknologi yang dapat diandalkan.'],
                        ['kat' => 5, 'tipe' => 'skala_likert_5', 'teks' => 'FSTI ITK terbuka menerima masukan mitra untuk penyelarasan kurikulum dan keberlanjutan kemitraan yang saling menguntungkan.'],
                        ['kat' => 5, 'tipe' => 'teks_esai', 'teks' => 'Tuliskan masukan mengenai kompetensi lulusan yang dibutuhkan industri atau rekomendasi penguatan kerja sama dengan FSTI ITK.'],
                    ],
                ],
            ];

            foreach ($roleConfigs as $cfg) {
                if (!$cfg['role']) {
                    continue;
                }

                $kuisioner = Kuisioner::firstOrCreate(
                    [
                        'periode_survei_id' => $periode->id,
                        'role_id' => $cfg['role']->id,
                    ],
                    [
                        'dibuat_oleh' => $gjmUser->id,
                        'judul' => $cfg['judul'],
                        'deskripsi' => $cfg['deskripsi'],
                        'slug' => $cfg['slug'],
                        'status' => 'publikasi',
                    ]
                );

                // Isi butir pertanyaan default hanya jika kuesioner role tersebut masih kosong
                if ($kuisioner->pertanyaan()->count() === 0) {
                    foreach ($cfg['questions'] as $idx => $qData) {
                        Pertanyaan::create([
                            'kuisioner_id' => $kuisioner->id,
                            'kategori_indikator_id' => $qData['kat'],
                            'teks_pertanyaan' => $qData['teks'],
                            'tipe_jawaban' => $qData['tipe'],
                            'urutan' => $idx + 1,
                            'wajib_diisi' => $qData['tipe'] !== 'teks_esai',
                        ]);
                    }
                }
            }
        }
    }
}
