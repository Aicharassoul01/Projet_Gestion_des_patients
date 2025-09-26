<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Afficher la page de login
    public function showLogin()
    {
        return view('auth.login'); // Assure-toi que resources/views/auth/login.blade.php existe
    }

    // Traiter la connexion
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'medecin':
                    return redirect()->route('medecin.dashboard');
                case 'patient':
                    return redirect()->route('patient.dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('login')->withErrors('Rôle non reconnu');
            }
        }

        return back()->withErrors(['email' => 'Identifiants invalides']);
    }

    // Déconnexion
    public function logout()
    {
        Auth::logout();
        return redirect()->route('auth.show');
    }
}
