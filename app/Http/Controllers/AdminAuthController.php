<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function loginAdmin(AdminLoginRequest $request)
    {
        $data = $request->validated();
        $phone = str_replace(' ', '', $data['phone']);
        $user = User::where('role', 'admin')
                    ->where('email', strtolower($data['email']))
                    ->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Identifiants invalides.');
        }

        // Normalize both names for comparison: lowercase and remove extra spaces
        $dbName = preg_replace('/\s+/', ' ', trim(strtolower($user->nom)));
        $inputName = preg_replace('/\s+/', ' ', trim(strtolower($data['name'])));

        if ($dbName !== $inputName) {
            return back()->withInput()->with('error', 'Identifiants invalides.');
        }

        if (str_replace(' ', '', $user->phone) !== $phone) {
            return back()->withInput()->with('error', 'Identifiants invalides.');
        }

        if (!Hash::check($data['password'], $user->password)) {
            return back()->withInput()->with('error', 'Identifiants invalides.');
        }

        Auth::login($user);
        return redirect()->route('admin.dashboard')->with('success', 'Connexion réussie.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

}

