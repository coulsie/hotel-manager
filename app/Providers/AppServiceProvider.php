<?php

namespace App\Providers;

use App\Models\HotelSetting;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 0. Adaptation dynamique de l'URL (localhost sur PC / IP Wi-Fi sur smartphones & tablettes)
        if (!app()->runningInConsole() && request()->getHost()) {
            URL::forceRootUrl(request()->getSchemeAndHttpHost());
        }

        // 1. Partage global des paramètres de l'établissement ($hotelSetting) dans toutes les vues Blade
        View::composer('*', function ($view) {
            static $sharedSetting = null;

            if ($sharedSetting === null && Schema::hasTable('hotel_settings')) {
                $sharedSetting = HotelSetting::current();
            }

            $view->with('hotelSetting', $sharedSetting);
        });

        // 2. Gestion globale des permissions et accès Administrateur
        Gate::before(function ($user, string $ability) {
            // Accès complet si l'utilisateur est Administrateur
            $roleName = is_object($user->role) ? ($user->role->name ?? '') : ($user->role ?? '');
            if (in_array(strtolower($roleName), ['admin', 'super_admin', 'administrateur'])) {
                return true;
            }

            // Si le modèle User possède déjà une méthode hasPermission()
            if (method_exists($user, 'hasPermission')) {
                return $user->hasPermission($ability);
            }

            // Si le rôle possède un tableau/collection 'permissions' (JSON ou relation)
            if (is_object($user->role) && isset($user->role->permissions)) {
                $permissions = $user->role->permissions;

                if (is_array($permissions)) {
                    return in_array($ability, $permissions);
                }

                if ($permissions instanceof \Illuminate\Support\Collection) {
                    return $permissions->contains($ability) || $permissions->contains('name', $ability);
                }
            }

            return null;
        });
    }
}
