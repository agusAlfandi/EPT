<?php

namespace Database\Factories;

use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ListPeserta>
 */
class ListPesertaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
            $jadwal = Jadwal::inRandomOrder()->first();
            $user = User::inRandomOrder()->first();

        return [
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'jadwal_id' => $jadwal ? $jadwal->id : 1,
            'peserta_id' => $user ? $user->id : 1,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }
}
