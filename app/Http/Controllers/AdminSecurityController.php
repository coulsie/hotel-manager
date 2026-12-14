<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminSecurityController extends Controller
{
    private function ensureAdmin(): void
    {
        $u = Auth::user();
        abort_if(!$u || !$u->hasRole('admin'), 403, 'Accès réservé au Directeur / Administrateur.');
    }

    public function index()
    {
        $this->ensureAdmin();
        $hotelId = Auth::user()?->hotel_id;

        $users = User::with('roles')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('id')
            ->get();

        $roles       = Role::with('permissions')->orderBy('id')->get();
        $permissions = Permission::orderBy('name')->get();

        return view('admin.security.index', compact('users', 'roles', 'permissions'));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'name'     => 'required|string|max:191',
            'email'    => 'required|email|max:191|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|exists:roles,name',
        ], [
            'email.unique' => 'Cette adresse email est déjà utilisée par un autre collaborateur.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        $newUser = User::create([
            'hotel_id' => $hotelId ?? 1,
            'name'     => trim($validated['name']),
            'email'    => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
        ]);

        $newUser->assignRole($validated['role']);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        AuditLog::record(
            'CREATION_COLLABORATEUR',
            'Sécurité & RBAC',
            "{$newUser->name} ({$newUser->email})",
            "Création d'un nouveau compte collaborateur avec le rôle [{$validated['role']}]."
        );

        return back()->with('success', "Collaborateur « {$newUser->name} » créé avec le rôle {$validated['role']}.");
    }

    public function updateUserRole(Request $request, $userId)
    {
        $this->ensureAdmin();
        $hotelId = Auth::user()?->hotel_id;

        $targetUser = User::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($userId);

        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        $newRole = $request->input('role');
        if ($targetUser->id === Auth::id() && $newRole !== 'admin') {
            return back()->with('error', 'Vous ne pouvez pas retirer votre propre rôle Administrateur.');
        }

        $oldRoles = $targetUser->getRoleNames()->implode(', ') ?: 'aucun';
        $targetUser->syncRoles([$newRole]);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        AuditLog::record(
            'MODIFICATION_ROLE_UTILISATEUR',
            'Sécurité & RBAC',
            $targetUser->name,
            "Rôle modifié de [{$oldRoles}] vers [{$newRole}]."
        );

        return back()->with('success', "Le rôle de {$targetUser->name} a été mis à jour ({$newRole}).");
    }

    public function updateRolePermissions(Request $request, $roleId)
    {
        $this->ensureAdmin();

        $role = Role::findOrFail($roleId);
        if ($role->name === 'admin') {
            return back()->with('error', 'Le rôle Administrateur conserve toujours l\'intégralité des droits.');
        }

        $permNames = $request->input('permissions', []);
        $role->syncPermissions($permNames);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        AuditLog::record(
            'MODIFICATION_PERMISSIONS_ROLE',
            'Sécurité & RBAC',
            "Rôle : {$role->name}",
            count($permNames) . " permission(s) actives : " . implode(', ', $permNames)
        );

        return back()->with('success', "Permissions du rôle « {$role->name} » enregistrées (" . count($permNames) . " droits actifs).");
    }

    public function auditLogs(Request $request)
    {
        $this->ensureAdmin();
        $hotelId = Auth::user()?->hotel_id;

        $query = AuditLog::query()
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->latest();

        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }
        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('user_name', 'LIKE', "%{$s}%")
                  ->orWhere('action', 'LIKE', "%{$s}%")
                  ->orWhere('target_label', 'LIKE', "%{$s}%")
                  ->orWhere('details', 'LIKE', "%{$s}%");
            });
        }

        $logs = $query->paginate(30)->withQueryString();
        $modules = AuditLog::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->select('module')
            ->distinct()
            ->pluck('module');

        return view('admin.security.audit_logs', compact('logs', 'modules'));
    }
}
