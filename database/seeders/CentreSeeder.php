<?php

namespace Database\Seeders;

use App\Models\Centre;
use Illuminate\Database\Seeder;

class CentreSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                // codes must match validation: two letters followed by four digits
                'center_code' => 'YD3001',
                'center_name' => 'Mairie de Yaoundé I',
                'center_type' => 'primary',
                'region' => 'Centre',
                'department' => 'Mfoundi',
                'commune' => 'Yaoundé I',
                'locality' => 'Yaoundé',
                'address' => 'Yaoundé, Mairie de Yaoundé I',
                'phone' => '6 99 00 00 00',
                'status' => 'actif',
            ],
            [
                'center_code' => 'YD3003',
                'center_name' => 'Mairie de Yaoundé III',
                'center_type' => 'primary',
                'region' => 'Centre',
                'department' => 'Mfoundi',
                'commune' => 'Yaoundé III',
                'locality' => 'Yaoundé',
                'address' => 'Yaoundé, Mairie de Yaoundé III',
                'phone' => '6 90 00 00 00',
                'status' => 'actif',
            ],
            [
                'center_code' => 'DL0001',
                'center_name' => 'Mairie de Douala I',
                'center_type' => 'primary',
                'region' => 'Littoral',
                'department' => 'Wouri',
                'commune' => 'Douala I',
                'locality' => 'Douala',
                'address' => 'Douala, Bonanjo',
                'phone' => '6 78 00 00 00',
                'status' => 'actif',
            ],
            [
                'center_code' => 'DL0005',
                'center_name' => 'Mairie de Douala V',
                'center_type' => 'primary',
                'region' => 'Littoral',
                'department' => 'Wouri',
                'commune' => 'Douala V',
                'locality' => 'Douala',
                'address' => 'Douala, Bonamoussadi',
                'phone' => '6 77 00 00 00',
                'status' => 'actif',
            ],
            [
                'center_code' => 'BF0001',
                'center_name' => 'Mairie de Bafoussam I',
                'center_type' => 'primary',
                'region' => 'Ouest',
                'department' => 'Mifi',
                'commune' => 'Bafoussam I',
                'locality' => 'Bafoussam',
                'address' => 'Bafoussam I',
                'phone' => '6 55 00 00 00',
                'status' => 'actif',
            ],
        ];

        foreach ($data as $row) {
            $centre = Centre::query()->updateOrCreate(
                ['center_code' => $row['center_code']],
                $row
            );

            // si on souhaite avoir immédiatement un utilisateur lié, créer un compte officier
            if ($centre->status === 'actif' && !$centre->user_id) {
                $username = $centre->center_code;
                // ensure unique
                $suf = 0;
                while (\App\Models\User::where('username', $username)->exists()) {
                    $suf++;
                    $username = $centre->center_code.$suf;
                }

                $centreName = $centre->center_name ?? $centre->center_code;
                $user = \App\Models\User::create([
                    'username' => $username,
                    // password aléatoire si on n'en a pas besoin
                    'password' => bcrypt(bin2hex(random_bytes(6))),
                    'role' => 'officier',
                    'is_blocked' => 0,
                    'prenom' => $centreName,
                    'nom' => '',
                    'email' => $centre->email ?? ($username.'@centres.local'),
                    'phone' => $centre->phone ?? '',
                ]);

                $centre->user_id = $user->id;
                $centre->save();
            }
        }
    }
}
