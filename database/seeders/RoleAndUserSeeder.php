<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Reset cache Spatie (Praktik terbaik agar tidak ada cache permission yang mengganggu)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Buat Permission dasar sesuai konsep TaskVault
        $permissions = [
            'create request',
            'edit request',
            'delete request',
            'view request',
            'manage users',
            'assign worker',
            'update progress',
        ];

        foreach ($permissions ?? [] as $permission) {
            Permission::create(['name' => $permission]);
        }

        // 3. Buat Role dan hubungkan dengan Permission yang sesuai
        $adminRole = Role::create(['name' => 'Admin']);
        // Admin otomatis mendapatkan semua permission di atas
        $adminRole->givePermissionTo(Permission::all());

        $clientRole = Role::create(['name' => 'Client']);
        $clientRole->givePermissionTo([
            'create request',
            'edit request',
            'delete request',
            'view request',
        ]);

        $workerRole = Role::create(['name' => 'Worker']);
        $workerRole->givePermissionTo([
            'view request',
            'update progress',
        ]);

        // 4. Buat Akun Uji Coba untuk masing-masing Role
        // Akun Admin
        $admin = User::create([
            'name' => 'Sistem Admin TaskVault',
            'email' => 'admin@taskvault.com',
            'password' => bcrypt('password123'),
        ]);
        $admin->assignRole($adminRole);

        // Akun Client
        $client = User::create([
            'name' => 'Budi Client',
            'email' => 'client@taskvault.com',
            'password' => bcrypt('password123'),
        ]);
        $client->assignRole($clientRole);

        // Akun Worker
        $worker = User::create([
            'name' => 'Alex Developer',
            'email' => 'worker@taskvault.com',
            'password' => bcrypt('password123'),
        ]);
        $worker->assignRole($workerRole);
    }
}