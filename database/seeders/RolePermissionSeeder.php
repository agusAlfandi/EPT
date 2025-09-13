<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permissions for 'web' guard (Peserta)
        Permission::firstOrCreate(['name' => 'create pendaftaran', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'edit pendaftaran', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'delete pendaftaran', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'view pendaftaran', 'guard_name' => 'admin']);

        // Permissions for 'admin' guard (Admin)
        Permission::firstOrCreate(['name' => 'create profile', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit profile', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete profile', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view profile', 'guard_name' => 'web']);

        Permission::firstOrCreate(['name' => 'create jadwal', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'edit jadwal', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'delete jadwal', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'view jadwal', 'guard_name' => 'admin']);

        Permission::firstOrCreate(['name' => 'create user', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'edit user', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'delete user', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'view user', 'guard_name' => 'admin']);

        //  Permission::firstOrCreate(['name' => 'create jadwal', 'guard_name' => 'web']);
        // Permission::firstOrCreate(['name' => 'edit jadwal', 'guard_name' => 'web']);
        // Permission::firstOrCreate(['name' => 'delete jadwal', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view jadwal', 'guard_name' => 'web']);
        // Roles for 'web' guard
        Role::firstOrCreate(['name' => 'Peserta', 'guard_name' => 'web'])->givePermissionTo(['view jadwal','create profile', 'edit profile', 'delete profile', 'view profile']);

        // Roles for 'admin' guard
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'admin'])->givePermissionTo(['create pendaftaran', 'edit pendaftaran', 'delete pendaftaran', 'view pendaftaran', 'create jadwal', 'edit jadwal', 'delete jadwal', 'view jadwal', 'create user', 'edit user', 'delete user', 'view user']);
    }
}
