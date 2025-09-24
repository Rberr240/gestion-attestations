<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Attestation;

class AttestationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            Attestation::create([
                'user_id' => $user->id,
                'type' => rand(0,1) ? 'Attestation de travail' : 'Attestation de stage',
                'date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
