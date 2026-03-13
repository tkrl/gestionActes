<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class CentreController extends Controller
{
    // Affiche le formulaire de connexion centre
    public function showLoginForm()
    {
        return view('auth.centre-d-etat-civil');
    }

    // Traite la connexion centre
    public function login(Request $request)
    {
        $request->validate([
            'center_code' => 'required|string',
            'center_type' => 'required|in:primary,secondary',
            'username' => 'required|string',
            'password' => 'required|string',
            'agent_role' => 'required|in:officer,assistant,archivist,cashier,maire,director',
            // Other fields optional
        ]);

        $centre = Centre::where('username', $request->username)->first();

        if (!$centre || !Hash::check($request->password, $centre->password)) {
            return back()->withInput()->with('error', 'Identifiants centre invalides.');
        }

        // Check other fields
        if ($centre->center_code !== $request->center_code ||
            $centre->center_type !== $request->center_type ||
            $centre->agent_role !== $request->agent_role) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }

        // Optional fields check if provided
        if ($request->filled('townhall_name') && $centre->townhall_name !== $request->townhall_name) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }
        if ($request->filled('municipality') && $centre->municipality !== $request->municipality) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }
        if ($request->filled('approval_number') && $centre->approval_number !== $request->approval_number) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }
        if ($request->filled('region') && $centre->region !== $request->region) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }
        if ($request->filled('city') && $centre->city !== $request->city) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }
        if ($request->filled('office_name') && $centre->office_name !== $request->office_name) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }
        if ($request->filled('primary_center_id') && $centre->primary_center_id != $request->primary_center_id) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }
        if ($request->filled('neighborhood') && $centre->neighborhood !== $request->neighborhood) {
            return back()->withInput()->with('error', 'Informations centre incorrectes.');
        }

        Auth::guard('centre')->login($centre);

        return redirect()->route('dashboard-centre')->with('success', 'Connexion centre réussie.');
    }

    // Traite l'enregistrement centre
    public function register(Request $request)
    {
        $request->validate([
            'center_code' => 'required|string|unique:centres',
            'center_type' => 'required|in:primary,secondary',
            'username' => 'required|string|unique:centres',
            'password' => 'required|string|min:8',
            'agent_role' => 'required|in:officer,assistant,archivist,cashier,maire,director',
            // Add other validations as needed
        ]);

        $centre = Centre::create([
            'center_code' => $request->center_code,
            'center_type' => $request->center_type,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'agent_role' => $request->agent_role,
            // Add other fields
        ]);

        Auth::guard('centre')->login($centre);

        return redirect()->route('dashboard-centre')->with('success', 'Enregistrement centre réussi.');
    }

    // Dashboard centre
    public function dashboard()
    {
        if (!Auth::guard('centre')->check()) {
            return redirect()->route('centre-login')->with('error', 'Accès non autorisé.');
        }

        return view('dashboard.dashboard-centre');
    }

    // Logout
    public function logout()
    {
        Auth::guard('centre')->logout();
        return redirect()->route('centre-login')->with('success', 'Déconnexion réussie.');
    }


}
