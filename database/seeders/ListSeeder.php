<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\ListPeserta;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ListPeserta::factory(50)->create();
        // $jadwal = Jadwal::inRandomOrder()->first();
// if ($jadwal) {
//         ListPeserta::create([
//         'jadwal_id' => $jadwal->id,
//         'peserta_id' => 8, // or use a valid peserta_id
//         // other fields...
//     ]);
// }
    }
}
