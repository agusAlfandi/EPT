<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(10)->create();
        // Create peserta user with web guard role
        $peserta = User::firstOrCreate([
            'uuid' => Str::uuid()->toString(),
            'name' => fake()->name(),
            'username' => 'Peserta',
            'email_verified_at' => now(),
            'email' => 'peserta@example.com',
            'password' => bcrypt('password'),
        ]);

        // Assign peserta role (which exists for web guard)
        $peserta->assignRole('peserta');

        // Create admin user in admins table
        $admin = Admin::firstOrCreate([
            'username' => 'Admin',
            'nama' => 'Administrator',
            // 'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Assign admin role (which exists for admin guard)
        $admin->assignRole('admin');
    }
}
