<?php

namespace Database\Seeders;

use App\Models\Centre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CentreEtatCivilSeeder extends Seeder
{
    public function run(): void
    {
        $centres = [
            [
                'center_code' => 'YD3001',
                'center_type' => 'primary',
                'nom' => 'Mairie de Yaoundé 3',
                'townhall_name' => 'Mairie de Yaoundé 3',
                'municipality' => 'Yaoundé 3',
                'city' => 'Yaoundé',
                'region' => 'Centre',
                'agent_role' => 'director',
            ],
        ];

        foreach ($centres as $c) {
            $code = strtoupper($c['center_code']);
            $username = $code;
            $passwordPlain = $code;
            $passwordHash = Hash::make($passwordPlain);
            $email = 'centre.' . strtolower($code) . '@monacte.cm';

            // create or update user (no 'username' column in users table)
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'prenom' => 'Centre',
                    'nom' => $c['nom'] ?? $code,
                    'email' => $email,
                    'phone' => $c['phone'] ?? '600000000',
                    'password' => $passwordHash,
                    'role' => 'sante',
                    'is_blocked' => false,
                    'email_verified_at' => now(),
                ]
            );

            // create or update centre
            Centre::updateOrCreate(
                ['center_code' => $code],
                [
                    'center_type' => $c['center_type'] ?? 'primary',
                    'username' => $username,
                    'password' => $passwordHash,
                    'agent_role' => $c['agent_role'] ?? 'director',
                    'region' => $c['region'] ?? null,
                    'status' => 'actif',
                    'user_id' => $user->id,
                    'townhall_name' => $c['townhall_name'] ?? ($c['nom'] ?? null),
                    'municipality' => $c['municipality'] ?? null,
                    'city' => $c['city'] ?? null,
                ]
            );
        }
    }
}
