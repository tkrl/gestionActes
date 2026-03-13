<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    // Affiche le formulaire de connexion pour les citoyens
    public function showCitizenLoginForm()
    {
        return view('auth.citoyen-login'); // view: resources/views/auth/citoyen-login.blade.php
    }

    // Traite la tentative de connexion pour un citoyen (email ou phone)
    public function loginCitizen(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($request->input('login'));
        $password = $request->input('password');
        $remember = $request->boolean('remember', false);

        // Déterminer s'il s'agit d'un email ou d'un téléphone
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $credentials = ['email' => strtolower($login), 'password' => $password, 'role' => 'citoyen'];
        } else {
            // nettoyer le téléphone (espaces)
            $phone = preg_replace('/\s+/', '', $login);
            $credentials = ['phone' => $phone, 'password' => $password, 'role' => 'citoyen'];
        }

        // Tentative d'authentification
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Connexion réussie.',
                    'redirect' => route('dashboard-citoyen'),
                ]);
            }

            return redirect()->intended(route('dashboard-citoyen'));
        }

        // Échec d'authentification
        $errorMessage = 'Identifiants invalides.';

        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $errorMessage,
            ], 401);
        }

        return back()->withInput()->withErrors(['login' => $errorMessage]);
    }

    // (Optionnel) logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
