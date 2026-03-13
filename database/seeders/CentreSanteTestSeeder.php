<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CentreSante;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CentreSanteTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer 3 centres de santé de test
        $centres = [
            [
                'nom' => 'Hôpital Central de Yaoundé',
                'type' => 'hopital_general',
                'code_agrement' => 'MINSANTE-2024-001',
                'directeur' => 'Dr. Jean Marie Essomba',
                'region' => 'Centre',
                'departement' => 'Mfoundi',
                'ville' => 'Yaoundé',
                'commune' => 'Yaoundé 1er',
                'quartier' => 'Plateau',
                'email' => 'contact@hopital-central-yao.cm',
                'telephone' => '237699876543',
                'password' => 'Test@12345',
            ],
            [
                'nom' => 'Clinique Médicale Douala',
                'type' => 'clinique',
                'code_agrement' => 'MINSANTE-2024-002',
                'directeur' => 'Dr. Marie Claire Kumba',
                'region' => 'Littoral',
                'departement' => 'Wouri',
                'ville' => 'Douala',
                'commune' => 'Douala 1er',
                'quartier' => 'Akwa',
                'email' => 'contact@clinique-douala.cm',
                'telephone' => '237688765432',
                'password' => 'Test@12345',
            ],
            [
                'nom' => 'Maternité Universitaire Buea',
                'type' => 'maternite',
                'code_agrement' => 'MINSANTE-2024-003',
                'directeur' => 'Dr. Paul Tabui Ngwa',
                'region' => 'Sud-Ouest',
                'departement' => 'Fako',
                'ville' => 'Buea',
                'commune' => 'Buea',
                'quartier' => 'Bonduma',
                'email' => 'contact@maternite-buea.cm',
                'telephone' => '237677654321',
                'password' => 'Test@12345',
            ],
            [
                'nom' => 'Centre Médical de Santé Bamenda',
                'type' => 'cms',
                'code_agrement' => 'MINSANTE-2024-004',
                'directeur' => 'Dr. Muma Beatrice Etamey',
                'region' => 'Nord-Ouest',
                'departement' => 'Mezam',
                'ville' => 'Bamenda',
                'commune' => 'Bamenda',
                'quartier' => 'Mankon',
                'email' => 'contact@cms-bamenda.cm',
                'telephone' => '237666543210',
                'password' => 'Test@12345',
            ],
        ];

        foreach ($centres as $centreData) {
            // Extraire le mot de passe (pas stocké dans CentreSante)
            $password = $centreData['password'];
            unset($centreData['password']);

            // Créer l'utilisateur
            $user = User::create([
                'prenom' => 'Centre',
                'nom' => $centreData['nom'],
                'email' => $centreData['email'],
                'phone' => $centreData['telephone'],
                'password' => Hash::make($password),
                'role' => 'sante',
            ]);

            // Créer le centre de santé
            $centreData['status'] = 'actif';
            $centreData['user_id'] = $user->id;
            CentreSante::create($centreData);

            // Afficher les informations de test
            echo "✓ Centre créé: {$centreData['nom']}\n";
            echo "  Email: {$centreData['email']}\n";
            echo "  Mot de passe: {$password}\n";
            echo "  ---\n";
        }
    }
}
