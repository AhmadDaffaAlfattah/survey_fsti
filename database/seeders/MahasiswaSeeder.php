<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $curatedMahasiswa = [
            [
                'nim' => '210605110001',
                'nama' => 'Ahmad Fajar Prasetyo',
                'email' => 'ahmad.fajar@student.fsti.ac.id',
                'prodi' => 'Teknik Informatika',
                'angkatan' => '2021',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 45, Bandung',
            ],
            [
                'nim' => '210605110002',
                'nama' => 'Siti Nur Aisyah',
                'email' => 'siti.aisyah@student.fsti.ac.id',
                'prodi' => 'Sistem Informasi',
                'angkatan' => '2021',
                'jenis_kelamin' => 'P',
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Diponegoro No. 12, Surabaya',
            ],
            [
                'nim' => '220605110015',
                'nama' => 'Rizky Dwi Pratama',
                'email' => 'rizky.dwi@student.fsti.ac.id',
                'prodi' => 'Rekayasa Perangkat Lunak',
                'angkatan' => '2022',
                'jenis_kelamin' => 'L',
                'no_hp' => '085712348765',
                'alamat' => 'Jl. Dago Asri No. 8, Bandung',
            ],
            [
                'nim' => '220605110022',
                'nama' => 'Nabila Putri Zahra',
                'email' => 'nabila.putri@student.fsti.ac.id',
                'prodi' => 'Sains Data',
                'angkatan' => '2022',
                'jenis_kelamin' => 'P',
                'no_hp' => '087812398711',
                'alamat' => 'Jl. Kaliurang KM 5, Yogyakarta',
            ],
            [
                'nim' => '230605110034',
                'nama' => 'Dimas Arya Pamungkas',
                'email' => 'dimas.arya@student.fsti.ac.id',
                'prodi' => 'Teknik Informatika',
                'angkatan' => '2023',
                'jenis_kelamin' => 'L',
                'no_hp' => '082155667788',
                'alamat' => 'Jl. Sudirman No. 101, Jakarta Selatan',
            ],
            [
                'nim' => '230605110045',
                'nama' => 'Tiara Maharani',
                'email' => 'tiara.maharani@student.fsti.ac.id',
                'prodi' => 'Teknologi Informasi',
                'angkatan' => '2023',
                'jenis_kelamin' => 'P',
                'no_hp' => '089611223344',
                'alamat' => 'Jl. Gajah Mada No. 17, Semarang',
            ],
            [
                'nim' => '240605110008',
                'nama' => 'Bagus Wicaksono',
                'email' => 'bagus.wicaksono@student.fsti.ac.id',
                'prodi' => 'Teknik Elektro',
                'angkatan' => '2024',
                'jenis_kelamin' => 'L',
                'no_hp' => '083899887766',
                'alamat' => 'Jl. Malioboro No. 25, Yogyakarta',
            ],
            [
                'nim' => '240605110019',
                'nama' => 'Anisa Rahmawati',
                'email' => 'anisa.rahma@student.fsti.ac.id',
                'prodi' => 'Sains Data',
                'angkatan' => '2024',
                'jenis_kelamin' => 'P',
                'no_hp' => '085233445566',
                'alamat' => 'Jl. Soekarno Hatta No. 88, Malang',
            ],
        ];

        foreach ($curatedMahasiswa as $data) {
            Mahasiswa::updateOrCreate(['nim' => $data['nim']], $data);
        }

        // Generate 20 additional random mahasiswa using Factory
        Mahasiswa::factory()->count(20)->create();
    }
}
