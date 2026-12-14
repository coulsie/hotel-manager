<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion.
     */
    public function showLoginForm()
    {
        // Si l'utilisateur est déjà connecté, on le redirige selon son rôle
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Traiter la demande de connexion.
     */
    public function login(Request $request)
    {
        // 1. Validation des saisies
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        // 2. Tentative de connexion
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            return $this->redirectByRole($user)
                ->with('success', 'Bienvenue sur Hotel Manager, ' . $user->name . ' !');
        }

        // 3. Échec de connexion
        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    /**
     * Déterminer la page d'accueil selon le rôle de l'employé.
     */
       /**
     * Déterminer la page d'accueil selon l'URL demandée (QR Code) ou le rôle de l'employé.
     */
       /**
     * Déterminer la page d'accueil selon l'URL demandée (QR Code) ou le rôle de l'employé.
     */
        protected function redirectByRole($user)
    {
        if (is_null($user->hotel_id)) {
            return redirect()->intended(route('superadmin.hotels.index'));
        }

        $defaultUrl = route('dashboard');

        if ($user->hasRole('controleur')) {
            $defaultUrl = route('tickets.scanner');
        } elseif ($user->hasRole('gouvernante')) {
            $defaultUrl = route('housekeeping.index');
        } elseif ($user->hasRole('restauration')) {
            $defaultUrl = route('orders.create');
        } elseif ($user->hasRole('receptionniste')) {
            $defaultUrl = route('reservations.rack');
        }

        return redirect()->intended($defaultUrl);
    }



    /**
     * Déconnecter l'utilisateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté avec succès.');
    }
}
