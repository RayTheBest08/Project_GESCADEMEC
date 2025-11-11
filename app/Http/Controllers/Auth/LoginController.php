<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLoginForm()
    {
        // Si l'utilisateur est déjà connecté, le rediriger vers la page d'accueil (ou dashboard)
        if (Auth::check()) {
            return redirect()->route('students.index');
        }
        return view('auth.login');
    }

    /**
     * Tente d'authentifier l'utilisateur.
     * @param  \Illuminate\Http\Request  $request
     */
    public function login(Request $request)
    {
        // 1. Validation des champs
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Tentative d'authentification
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regénérer la session pour éviter les attaques de fixation de session
            $request->session()->regenerate();
            
            // Rediriger l'utilisateur vers la liste des étudiants après connexion réussie
            return redirect()->intended(route('students.index'));
        }

        // 3. Échec de l'authentification
        throw ValidationException::withMessages([
            'email' => __('auth.failed'), // Message d'erreur standard de Laravel
        ]);
    }

    /**
     * Déconnecte l'utilisateur.
     * @param  \Illuminate\Http\Request  $request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate(); // Invalide la session actuelle
        $request->session()->regenerateToken(); // Regénère le jeton CSRF

        // Redirige vers le formulaire de connexion après déconnexion
        return redirect()->route('login');
    }
}