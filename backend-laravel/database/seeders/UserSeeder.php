<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Enseignant
        User::create([
            'name' => 'Enseignant Test',
            'email' => 'enseignant@example.com', // <-- corrigé ici
            'password' => Hash::make('password123'),
            'role' => 'enseignant',
        ]);

        // Étudiant
        User::create([
            'name' => 'Etudiant Test',
            'email' => 'etudiant@example.com',
            'password' => Hash::make('password123'),
            'role' => 'etudiant',
        ]);
    }
}
