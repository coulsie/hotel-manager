<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Liste le personnel et alimente la modale
     */
       public function index()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $employees = User::with('roles')
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->get();

        $roles       = Role::with('permissions')->get();
        $permissions = Permission::all();

        // Libellés lisibles en français pour chaque permission (alignés sur les 7 pôles du menu)
        $permissionLabels = [
            'voir_dashboard'     => '📊 Tableau de bord général & Pilotage',
            'voir_rack'          => '🗓️ Rack Hôtelier Graphique',
            'gerer_checkin'      => '🛎️ Réservation, Check-in, Pré-Check-in OCR & Consigne Bagages',
            'gerer_crm'          => '⭐ Clients VIP, Entreprises B2B, Livre de Police & Rappels J-1',
            'voir_iot'           => '📡 Suivi des Cartes RFID (IoT)',
            'voir_chambres'      => '🚪 État des Chambres, Énergie IoT (Clim) & QR Room Service',
            'gerer_menage'       => '🧹 Gouvernance, Planification & Audit Ménage',
            'gerer_restauration' => '🍽️ Prise de Commande (Restaurant, Bar & Room Service)',
            'gerer_conferences'  => '🏛️ Salles de Réunion, Conférences & Devis Événements',
            'gerer_services'     => '👔 Pressing & Lavage Auto',
            'gerer_activites'    => '🏊 Activités Annexes (Piscine, Spa, Navette)',
            'gerer_stock'        => '📦 Gestion des Stocks & Économat',
            'gerer_billetterie'  => '🎟️ Émettre un Billet (Spectacles & Concerts)',
            'scanner_billets'    => '📷 Contrôle d\'Accès & Scan QR (Entrée Spectacle)',
            'gerer_encours'      => '🧾 Encours, Encaissements & Factures FNE',
            'voir_grand_livre'   => '💰 Grand Livre des Recettes',
            'gerer_depenses'     => '💸 Dépenses & Petite Caisse',
            'voir_rapport_z'     => '🔐 Clôture Caisse (Rapport Z) & Déclaration Fiscale DGI',
            'gerer_rh'           => '👥 Planning RH, Pointage, Avances & Paie Légale',
            'configurer_salles'  => '⚙️ Configuration (Chambres, Tarification Dynamique, Menu, Spectacles & FNE)',
        ];

        return view('admin.users.index', compact('employees', 'roles', 'permissions', 'permissionLabels'));
    }

    /**
     * Enregistrer un nouvel employé (POST)
     */
   /**
     * Enregistrer un nouvel employé (1er mot de passe = son Matricule)
     */
    public function store(Request $request)
    {
        $request->merge([
            'matricule' => strtoupper(trim((string) $request->input('matricule'))),
            'email'     => trim(strtolower((string) $request->input('email'))),
        ]);

        $request->validate([
            'matricule' => 'required|string|min:4|max:50|unique:users,matricule',
            'name'      => 'required|string|max:191',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required|exists:roles,name',
        ], [
            'matricule.required' => 'Le numéro matricule est obligatoire (il servira de 1er mot de passe).',
            'matricule.min'      => 'Le matricule doit contenir au moins 4 caractères.',
            'matricule.unique'   => 'Ce numéro matricule est déjà attribué.',
            'name.required'      => 'Le nom complet de l\'employé est obligatoire.',
            'email.required'     => 'L\'adresse e-mail est obligatoire.',
            'email.unique'       => 'Cette adresse e-mail est déjà utilisée.',
            'role.required'      => 'Veuillez sélectionner un rôle.',
        ]);

        $user = User::create([
            'matricule'                => $request->matricule,
            'name'                     => $request->name,
            'email'                    => $request->email,
            'password'                 => Hash::make($request->matricule), // Le matricule est le 1er mot de passe
            'must_change_password'     => true,
            'password_reset_requested' => false,
        ]);

        $user->assignRole($request->role);

        return redirect()->back()->with('success', "Compte créé pour {$user->name}. Son 1er mot de passe de connexion est son matricule : {$user->matricule}");
    }
    /**
     * Mettre à jour un employé existant (PUT)
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->merge([
            'matricule' => strtoupper(trim((string) $request->input('matricule'))),
            'email'     => trim(strtolower((string) $request->input('email'))),
        ]);

        $request->validate([
            'matricule' => 'required|string|max:50|unique:users,matricule,' . $user->id,
            'name'      => 'required|string|max:191',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:6',
            'role'      => 'required|exists:roles,name',
        ], [
            'matricule.required' => 'Le numéro matricule de l\'employé est obligatoire.',
            'matricule.unique'   => 'Ce numéro matricule est déjà attribué à un autre agent.',
        ]);

        $user->matricule = $request->matricule;
        $user->name      = $request->name;
        $user->email     = $request->email;

        if ($request->filled('password')) {
            $user->password             = Hash::make($request->password);
            $user->must_change_password = true;
        }

        $user->save();

        $user->syncRoles([$request->role]);

        return redirect()->back()->with('success', "Habilitations et matricule mis à jour pour {$user->name}.");
    }

    /**
     * Sauvegarder les cases cochées / décochées d'un rôle
     */
    public function updateRolePermissions(Request $request, Role $role)
    {
        $selectedPermissions = $request->input('permissions', []);
        $role->syncPermissions($selectedPermissions);

        // Réinitialisation du cache Spatie Permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->back()->with('success', "Matrice des accès mise à jour pour le rôle « " . strtoupper($role->name) . " ».");
    }

    /**
     * Réinitialiser rapidement le mot de passe d'un employé
     */
     /**
     * Réinitialiser le mot de passe d'un employé (= son Matricule)
     */

    /**
     * Réinitialiser le mot de passe d'un employé (= son Matricule) + Envoi Email
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if (empty($user->matricule)) {
            return redirect()->back()->with('error', "Impossible : {$user->name} n'a pas de matricule enregistré. Veuillez d'abord renseigner son matricule.");
        }

        // 1. Remise du mot de passe au matricule + obligation de changement à la 1ère connexion
        $user->update([
            'password'                 => Hash::make($user->matricule),
            'must_change_password'     => true,
            'password_reset_requested' => false,
        ]);

        // 2. Envoi de l'e-mail de notification à l'agent
        $hotelName  = \App\Models\HotelSetting::current()?->hotel_name ?? config('app.name');
        $loginUrl   = url('/login');
        $mailStatus = '';

        try {
            $messageBody = "Bonjour {$user->name},\n\n"
                . "Suite à votre demande, l'Administrateur de {$hotelName} a réinitialisé votre mot de passe d'accès.\n\n"
                . "• Identifiant (Email) : {$user->email}\n"
                . "• Mot de passe temporaire (Matricule) : {$user->matricule}\n"
                . "• Lien de connexion : {$loginUrl}\n\n"
                . "Pour votre sécurité, il vous sera demandé de définir un nouveau mot de passe personnel dès votre première connexion.\n\n"
                . "Cordialement,\nLa Direction - {$hotelName}";

            Mail::raw($messageBody, function ($message) use ($user, $hotelName) {
                $message->to($user->email, $user->name)
                        ->subject("[{$hotelName}] Réinitialisation de votre mot de passe");
            });

            $mailStatus = " Un e-mail de confirmation contenant son matricule a été envoyé à {$user->email}.";
        } catch (\Exception $e) {
            Log::warning("Échec envoi mail réinitialisation MDP pour {$user->email} : " . $e->getMessage());
            $mailStatus = " (Attention : l'e-mail n'a pas pu être envoyé — vérifiez la connexion Internet/SMTP, communiquez-lui directement son matricule {$user->matricule}).";
        }

        return redirect()->back()->with('success', "Le mot de passe de {$user->name} a été réinitialisé à son matricule ({$user->matricule}).{$mailStatus}");
    }

}
