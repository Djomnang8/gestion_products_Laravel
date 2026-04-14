<?php

namespace Database\Seeders;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\App;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Création des rôles
            $adminRole = Role::firstOrCreate(['name' => 'admin']);
$vendeurRole = Role::firstOrCreate(['name' => 'vendeur']);
$clientRole = Role::firstOrCreate(['name' => 'client']);

        // Admin User (Possède tous les droits implicitement si configuré, ou on lui assigne le rôle admin)
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
        ]);
        $admin->assignRole('admin');

        // Employé (1 seul rôle)
        $employe = User::create([
            'name' => 'Vendeur Standard',
            'email' => 'vendeur@gmail.com',
            'password' => 'vendeur123',
        ]);
        $employe->assignRole('vendeur');

        // Client
        $client = User::create([
            'name' => 'Client1',
            'email' => 'joycedjomnang@gmail.com',
            'password' => 'joyce8',
        ]);
        $client->assignRole('client');
    }
}
