<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'target_label',
        'details',
        'ip_address',
    ];

    public static function record(string $action, string $module, ?string $targetLabel = null, ?string $details = null): void
    {
        $user = Auth::user();
        $roleNames = ($user && method_exists($user, 'getRoleNames'))
            ? $user->getRoleNames()->implode(', ')
            : 'public';

        static::create([
            'user_id'      => $user?->id,
            'user_name'    => $user?->name ?? 'Système / Client Web',
            'user_role'    => $roleNames ?: 'aucun',
            'action'       => $action,
            'module'       => $module,
            'target_label' => $targetLabel,
            'details'      => $details,
            'ip_address'   => request()?->ip(),
        ]);
    }
}