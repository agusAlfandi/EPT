<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pendaftaran>
 */
class PendaftaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => \App\Models\User::inRandomOrder()->first()->id,
            'name' => $this->faker->name(),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->date(),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'alamat' => $this->faker->address(),
            'no_telepon' => $this->faker->phoneNumber(),
            'instansi' => $this->faker->company(),
            'email' => $this->faker->unique()->safeEmail(),
            'program_studi' => $this->faker->word(),
            'kategori' => $this->faker->randomElement(['Mahasiswa', 'Umum', 'Pelajar']),
            'nim' => $this->faker->bothify('??########'),
            'kelas' => $this->faker->randomElement(['Reguler', 'Karyawan', 'Karyawan Malam', 'Karyawan Weekend']),
        ];
    }
}
