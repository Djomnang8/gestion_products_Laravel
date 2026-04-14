<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Appel du seeder des rôles et permissions
        $this->call(RolePermissionSeeder::class);

        // Création de l'administrateur
        $admin = User::firstOrCreate(
            ['email' => 'admin@com'],
            [
                'name' => 'Administrateur',
                'password' => 'admin123', // mot de passe en clair comme demandé
                'is_active' => true,
            ]
        );

        // Assigner le rôle "admin" à cet utilisateur
        $adminRole = Role::findByName('admin');
        if (!$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }

        // (Optionnel) Créer quelques vendeurs ou clients pour les tests
        // User::factory(5)->create()->each(fn($u) => $u->assignRole('vendeur'));
        // User::factory(10)->create()->each(fn($u) => $u->assignRole('client'));
    }
}
