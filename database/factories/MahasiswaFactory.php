<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fakerId = fake('id_ID');

        $prodiList = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Teknologi Informasi',
            'Sains Data',
            'Rekayasa Perangkat Lunak',
            'Teknik Elektro',
        ];

        $prodi = fake()->randomElement($prodiList);
        $angkatan = fake()->randomElement(['2021', '2022', '2023', '2024']);
        $gender = fake()->randomElement(['L', 'P']);
        $firstName = $gender === 'L' ? $fakerId->firstNameMale() : $fakerId->firstNameFemale();
        $lastName = $fakerId->lastName();
        $fullName = "{$firstName} {$lastName}";

        $shortAngkatan = substr($angkatan, 2, 2);
        $nim = sprintf('%s%02d%06d', $shortAngkatan, fake()->numberBetween(10, 99), fake()->unique()->numberBetween(1001, 999999));

        $emailPrefix = strtolower(preg_replace('/[^a-zA-Z0-9]/', '.', "{$firstName}.{$lastName}"));
        $email = $emailPrefix . fake()->unique()->numberBetween(10, 99) . '@student.fsti.ac.id';

        return [
            'nim' => $nim,
            'nama' => $fullName,
            'email' => $email,
            'prodi' => $prodi,
            'angkatan' => $angkatan,
            'jenis_kelamin' => $gender,
            'no_hp' => '08' . fake()->numerify('##########'),
            'alamat' => $fakerId->address(),
        ];
    }
}
