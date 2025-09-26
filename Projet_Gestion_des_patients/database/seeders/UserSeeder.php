<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Crée le médecin
        $user = User::create([
            'name' => 'Dr Dupont',
            'email' => 'medecin@example.com',
            'password' => bcrypt('password'),
        ]);

        $user->assignRole('medecin');

        // Tu peux créer d'autres utilisateurs ici
    }
}
