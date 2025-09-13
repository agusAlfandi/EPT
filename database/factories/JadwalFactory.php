<?php

namespace Database\Factories;

use App\Models\Jadwal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jadwal>
 */
class JadwalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => $this->faker->uuid(),
            'judul_jadwal' => $this->faker->sentence(3),
            'tgl_awal' => $this->faker->date(),
            'tgl_akhir' => $this->faker->date(),
            'lokasi' => $this->faker->address(),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}

// Seeder JadwalSeeder.php
$users = \App\Models\User::pluck('id')->toArray();
Jadwal::all()->each(function($jadwal) use ($users) {
    // Ambil 2-5 peserta random untuk setiap jadwal
    $pesertaRandom = collect($users)->random(rand(2,5))->all();
    $jadwal->pesertas()->attach($pesertaRandom);
});
