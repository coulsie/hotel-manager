<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class LicenseController extends Controller
{
    /**
     * API Centrale (Portail SaaS) : Vérifie une clé de licence, lie l'empreinte machine
     * au premier appel et retourne l'état d'abonnement à jour.
     */
    public function verifyApi(Request $request)
    {
        $data = $request->validate([
            'license_key'         => ['required', 'string', 'max:100'],
            'machine_fingerprint' => ['required', 'string', 'max:255'],
        ]);

        $key   = strtoupper(trim($data['license_key']));
        $fp    = trim($data['machine_fingerprint']);
        $hotel = Hotel::where('license_key', $key)->first();

        if (!$hotel) {
            return response()->json([
                'valid'   => false,
                'message' => 'Clé de licence introuvable sur le serveur central.',
            ], 404);
        }

        if ($hotel->status !== 'active') {
            return response()->json([
                'valid'   => false,
                'message' => 'Cet abonnement est actuellement suspendu. Veuillez renouveler votre souscription.',
            ], 403);
        }

        // Liaison machine au premier démarrage (verrouillage anti-duplication)
        if (empty($hotel->hardware_fingerprint)) {
            $hotel->update(['hardware_fingerprint' => $fp]);
        } elseif ($hotel->hardware_fingerprint !== $fp) {
            return response()->json([
                'valid'   => false,
                'message' => 'Cette clé de licence est déjà activée sur un autre serveur. Contactez le support pour un transfert.',
            ], 403);
        }

        $isExpired = $hotel->plan_type !== 'lifetime'
            && $hotel->expires_at
            && $hotel->expires_at->endOfDay()->isPast();

        return response()->json([
            'valid'       => !$isExpired,
            'hotel_name'  => $hotel->name,
            'plan_type'   => $hotel->plan_type,
            'status'      => $hotel->status,
            'expires_at'  => $hotel->expires_at?->toDateString(),
            'message'     => $isExpired
                ? 'Abonnement expiré le ' . $hotel->expires_at->format('d/m/Y') . '. Renouvellement requis.'
                : 'Licence valide et active.',
        ]);
    }

    /**
     * Écran Client (Serveur Local Hôtel) : Affiche l'état de la licence et le formulaire d'activation.
     */
    public function showActivateForm()
    {
        $user  = Auth::user();
        $hotel = $user && $user->hotel_id
            ? Hotel::find($user->hotel_id)
            : Hotel::orderBy('id')->first();

        $currentFingerprint = Hotel::currentMachineFingerprint();

        return view('license.activate', compact('hotel', 'currentFingerprint'));
    }

    /**
     * Écran Client : Valide et synchronise la clé de licence auprès du portail SaaS central.
     */
    public function activate(Request $request)
    {
        $request->validate([
            'license_key' => ['required', 'string', 'max:100'],
        ]);

        $user  = Auth::user();
        $hotel = $user && $user->hotel_id
            ? Hotel::findOrFail($user->hotel_id)
            : Hotel::orderBy('id')->firstOrFail();

        $key        = strtoupper(trim($request->input('license_key')));
        $fp         = Hotel::currentMachineFingerprint();
        $serverUrl  = rtrim((string) env('LICENSE_SERVER_URL', url('/')), '/');

        // Si on est sur le même serveur en test local, vérification directe en base
        if ($serverUrl === rtrim(url('/'), '/')) {
            $remoteHotel = Hotel::where('license_key', $key)->first();
            if (!$remoteHotel) {
                return back()->with('error', 'Clé de licence invalide.');
            }
            if ($remoteHotel->status !== 'active') {
                return back()->with('error', 'Abonnement suspendu ou expiré.');
            }
            if (!empty($remoteHotel->hardware_fingerprint) && $remoteHotel->hardware_fingerprint !== $fp) {
                return back()->with('error', 'Cette licence est déjà liée à un autre poste.');
            }

            $remoteHotel->update(['hardware_fingerprint' => $fp]);
            $hotel->update([
                'license_key'          => $key,
                'hardware_fingerprint' => $fp,
                'plan_type'            => $remoteHotel->plan_type,
                'status'               => $remoteHotel->status,
                'expires_at'           => $remoteHotel->expires_at,
            ]);

            return back()->with('success', "Licence activée et synchronisée avec succès (valide jusqu'au " . ($hotel->expires_at?->format('d/m/Y') ?? 'Illimité') . ").");
        }

        // Appel HTTP vers le portail SaaS central distant
        try {
            $client = Http::timeout(10)->acceptJson();
            if (app()->isLocal()) {
                $client = $client->withoutVerifying();
            }

            $response = $client->post($serverUrl . '/api/license/verify', [
                'license_key'         => $key,
                'machine_fingerprint' => $fp,
            ]);

            $payload = $response->json();

            if (!$response->successful() || empty($payload['valid'])) {
                return back()->with('error', $payload['message'] ?? 'Échec de vérification de la licence auprès du serveur central.');
            }

            $hotel->update([
                'license_key'          => $key,
                'hardware_fingerprint' => $fp,
                'plan_type'            => $payload['plan_type'] ?? $hotel->plan_type,
                'status'               => 'active',
                'expires_at'           => $payload['expires_at'] ?? null,
            ]);

            return back()->with('success', "Licence activée en ligne ! Établissement : {$payload['hotel_name']} • Expiration : " . ($hotel->expires_at?->format('d/m/Y') ?? 'Illimité'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Serveur de licences inaccessible (vérifiez votre connexion Internet) : ' . $e->getMessage());
        }
    }
}