<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StagiaireSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('stagiaires')->insert([
            [
                'prenom' => 'Rachid',
                'nom' => 'Berrada',
                'email' => 'stagiaire1@example.com',
                'password' => Hash::make('password123'),
                'filiere' => 'Informatique',
                'date_debut' => '2025-07-01',
                'date_fin' => '2025-08-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prenom' => 'Sofia',
                'nom' => 'El Fassi',
                'email' => 'stagiaire2@example.com',
                'password' => Hash::make('password123'),
                'filiere' => 'Gestion',
                'date_debut' => '2025-06-15',
                'date_fin' => '2025-08-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 15 stagiaires supplémentaires
            [
                'prenom' => 'Ali', 'nom' => 'Aziz', 'email' => 'stagiaire3@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Marketing', 'date_debut' => '2025-07-05', 'date_fin' => '2025-09-05', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Fatima', 'nom' => 'Zahra', 'email' => 'stagiaire4@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Finance', 'date_debut' => '2025-07-10', 'date_fin' => '2025-08-30', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Youssef', 'nom' => 'El Amrani', 'email' => 'stagiaire5@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Informatique', 'date_debut' => '2025-06-20', 'date_fin' => '2025-08-20', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Imane', 'nom' => 'Haddad', 'email' => 'stagiaire6@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Gestion', 'date_debut' => '2025-07-01', 'date_fin' => '2025-09-01', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Omar', 'nom' => 'Boukhris', 'email' => 'stagiaire7@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Marketing', 'date_debut' => '2025-06-25', 'date_fin' => '2025-08-25', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Sara', 'nom' => 'Khalfi', 'email' => 'stagiaire8@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Finance', 'date_debut' => '2025-07-15', 'date_fin' => '2025-08-31', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Hamza', 'nom' => 'El Idrissi', 'email' => 'stagiaire9@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Informatique', 'date_debut' => '2025-06-30', 'date_fin' => '2025-08-30', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Kenza', 'nom' => 'Rami', 'email' => 'stagiaire10@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Gestion', 'date_debut' => '2025-07-05', 'date_fin' => '2025-09-05', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Nabil', 'nom' => 'Mouline', 'email' => 'stagiaire11@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Marketing', 'date_debut' => '2025-06-20', 'date_fin' => '2025-08-20', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Laila', 'nom' => 'Chakiri', 'email' => 'stagiaire12@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Finance', 'date_debut' => '2025-07-10', 'date_fin' => '2025-08-31', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Adil', 'nom' => 'Fassi', 'email' => 'stagiaire13@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Informatique', 'date_debut' => '2025-07-01', 'date_fin' => '2025-08-30', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Salma', 'nom' => 'El Yousfi', 'email' => 'stagiaire14@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Gestion', 'date_debut' => '2025-07-05', 'date_fin' => '2025-09-05', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Hicham', 'nom' => 'Bennis', 'email' => 'stagiaire15@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Marketing', 'date_debut' => '2025-06-25', 'date_fin' => '2025-08-25', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Meriem', 'nom' => 'Ait Ahmed', 'email' => 'stagiaire16@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Finance', 'date_debut' => '2025-07-15', 'date_fin' => '2025-08-31', 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prenom' => 'Yassine', 'nom' => 'El Mansouri', 'email' => 'stagiaire17@example.com', 'password' => Hash::make('password123'), 'filiere' => 'Informatique', 'date_debut' => '2025-06-30', 'date_fin' => '2025-08-30', 'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
