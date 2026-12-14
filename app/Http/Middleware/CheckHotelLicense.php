<?php

namespace App\Http\Middleware;

use App\Models\Hotel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckHotelLicense
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Laisser passer les routes publiques, la déconnexion et l'espace Super-Admin
        if (!$user || $request->routeIs('superadmin.*') || $request->routeIs('logout') || $request->routeIs('license.*')) {
            return $next($request);
        }

        // Si le compte est Super-Admin (hotel_id null), il a toujours accès
        if (is_null($user->hotel_id)) {
            return $next($request);
        }

        $hotel = Hotel::find($user->hotel_id);

        if (!$hotel || !$hotel->isLicenseValid()) {
            return response()->view('errors.license_suspended', [
                'hotel'       => $hotel,
                'fingerprint' => Hotel::currentMachineFingerprint(),
            ], 403);
        }

        return $next($request);
    }
}
