<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(1)->create();
         $peserta = User::firstOrCreate([
            'name' => fake()->name(),
            'username' => 'Peserta',
            'email_verified_at' => now(),
            'email' => 'peserta@example.com',
            'password' => bcrypt('password'),
        ]);

        $peserta->assignRole('Peserta');

        $admin = User::firstOrCreate([
            'username' => 'Admin',
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $admin->assignRole('Admin');

    }
}
