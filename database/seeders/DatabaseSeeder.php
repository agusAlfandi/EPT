<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\ListPeserta;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jadwal;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            PendaftaranSeeder::class,
            JadwalSeeder::class,
            ListSeeder::class,
        ]);
    }
}
