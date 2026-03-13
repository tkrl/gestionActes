<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Centre;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DevController extends Controller
{
    // Méthode temporaire pour créer rapidement un centre (pour tests locaux seulement)
    public function addCentreTest(Request $request)
    {
        try {
            DB::beginTransaction();

            $code = $request->query('code', 'YT4001');
            $nom = $request->query('nom', 'Mairie Test Dev');
            $type = $request->query('type', 'primary');
            $townhall_name = $request->query('townhall_name', $nom);
            $municipality = $request->query('municipality', 'TestCommune');
            $region = $request->query('region', 'Centre');

            $code = strtoupper($code);
            $username = $code;
            $password = Hash::make($code);
            $email = 'centre.' . strtolower($code) . '@monacte.cm';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'prenom' => 'Centre',
                    'nom' => $nom,
                    'email' => $email,
                    'phone' => '600000000',
                    'password' => $password,
                    'role' => 'sante',
                    'is_blocked' => false,
                    'email_verified_at' => now(),
                ]
            );

            $centre = Centre::updateOrCreate(
                ['center_code' => $code],
                [
                    'center_type' => $type,
                    'username' => $username,
                    'password' => $password,
                    'agent_role' => 'director',
                    'region' => $region,
                    'status' => 'actif',
                    'user_id' => $user->id,
                    'townhall_name' => $townhall_name,
                    'municipality' => $municipality,
                    'nom' => $nom,
                ]
            );

            DB::commit();

            return response()->json(['success' => true, 'centre' => $centre, 'user' => $user]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('DevController addCentreTest error: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
