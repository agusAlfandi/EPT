<?php

namespace Database\Factories;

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
            'nama_kegiatan' => $this->faker->sentence(3),
            'tanggal' => $this->faker->dateTime(),
            // 'waktu' => $this->faker->time(),
            'lokasi' => $this->faker->address(),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
