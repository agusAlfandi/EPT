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
        Permission::firstOrCreate(['name' => 'create pendaftaran', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit pendaftaran', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete pendaftaran', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view pendaftaran', 'guard_name' => 'web']);

        // Permissions for 'admin' guard (Admin)
        Permission::firstOrCreate(['name' => 'create pendaftaran admin', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'edit pendaftaran admin', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'delete pendaftaran admin', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'view pendaftaran admin', 'guard_name' => 'admin']);

        Permission::firstOrCreate(['name' => 'create jadwal', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'edit jadwal', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'delete jadwal', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'view jadwal', 'guard_name' => 'admin']);

        Permission::firstOrCreate(['name' => 'create user', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'edit user', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'delete user', 'guard_name' => 'admin']);
        Permission::firstOrCreate(['name' => 'view user', 'guard_name' => 'admin']);

         Permission::firstOrCreate(['name' => 'create jadwal', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit jadwal', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete jadwal', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view jadwal', 'guard_name' => 'web']);
        // Roles for 'web' guard
        Role::firstOrCreate(['name' => 'Peserta', 'guard_name' => 'web'])->givePermissionTo(['create pendaftaran', 'edit pendaftaran', 'delete pendaftaran', 'view pendaftaran', 'view jadwal']);

        // Roles for 'admin' guard
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'admin'])->givePermissionTo(['create pendaftaran admin', 'edit pendaftaran admin', 'delete pendaftaran admin', 'view pendaftaran admin', 'create jadwal', 'edit jadwal', 'delete jadwal', 'view jadwal', 'create user', 'edit user', 'delete user', 'view user']);
    }
}
