<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordSecurityController extends Controller
{
    /**
     * Afficher le formulaire de changement de mot de passe (1ère connexion ou profil agent)
     */
    public function showChangeForm()
    {
        return view('auth.change-password');
    }

    /**
     * Enregistrer le nouveau mot de passe personnel de l'agent connecté
     */
    public function updateOwnPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Veuillez saisir votre mot de passe actuel.',
            'password.required'         => 'Veuillez saisir un nouveau mot de passe.',
            'password.min'              => 'Le nouveau mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed'        => 'La confirmation du mot de passe ne correspond pas.',
            'password.different'        => 'Le nouveau mot de passe doit être différent de l\'ancien.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel saisi est incorrect.',
            ]);
        }

        $user->update([
            'password'             => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Votre mot de passe personnel a été mis à jour avec succès.');
    }

    /**
     * Afficher le formulaire "Mot de passe oublié" autonome (Matricule + Email)
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password-agent');
    }

    /**
     * Vérifier le couple Matricule + Email et réinitialiser le mot de passe
     */
        /**
     * Enregistrer une demande de réinitialisation destinée à l'Administrateur
     */
    public function resetForgottenPassword(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string',
            'email'     => 'required|email',
        ], [
            'matricule.required' => 'Veuillez saisir votre numéro matricule.',
            'email.required'     => 'Veuillez saisir votre adresse e-mail professionnelle.',
        ]);

        $user = User::where('matricule', strtoupper(trim($request->matricule)))
                    ->where('email', trim(strtolower($request->email)))
                    ->first();

        if (!$user) {
            return back()->withErrors([
                'matricule' => 'Aucun compte ne correspond à cette combinaison Matricule / Email.',
            ])->withInput();
        }

        $user->update([
            'password_reset_requested' => true,
        ]);

        return redirect()->route('login')
            ->with('success', 'Votre demande de réinitialisation a été transmise à l\'Administrateur. Dès validation, votre mot de passe temporaire sera votre matricule (' . $user->matricule . ').');
    }

}
