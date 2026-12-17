<?php

namespace App\Http\Controllers;

use App\Models\HotelSetting;
use App\Services\FneService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class SettingController extends Controller
{
    /**
     * Affiche la page des paramètres de l'hôtel.
     */


    /**
     * Met à jour les paramètres de l'hôtel.
     */
       public function update(Request $request): RedirectResponse
    {
        $setting = HotelSetting::current();

        $validated = $request->validate([
            // Identité et coordonnées
            'hotel_name' => ['required', 'string', 'max:255'],
            'address'    => ['nullable', 'string', 'max:1000'],
            'phones'     => ['nullable', 'array'],
            'phones.*'   => ['nullable', 'string', 'max:30'],
            'email'      => ['nullable', 'email', 'max:255'],
            'website'    => ['nullable', 'url', 'max:255'],
            'logo'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],

            // Identifiants fiscaux, taxes, archivage tickets et banques (Côte d'Ivoire)
            'ncc'                   => ['nullable', 'string', 'max:50'],
            'rccm'                  => ['nullable', 'string', 'max:50'],
          

            'vat_rate'              => ['required', 'numeric', 'min:0', 'max:100'],
            'eur_rate'              => ['required', 'numeric', 'min:1'],
            'usd_rate'              => ['required', 'numeric', 'min:1'],
            'gbp_rate'              => ['required', 'numeric', 'min:1'],


            'tourist_tax_per_night' => ['nullable', 'numeric', 'min:0'],
            'ticket_retention_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'bank_accounts'         => ['nullable', 'array'],
            'bank_accounts.*.bank'  => ['required_with:bank_accounts.*.iban', 'nullable', 'string', 'max:100'],
            'bank_accounts.*.iban'  => ['required_with:bank_accounts.*.bank', 'nullable', 'string', 'max:100'],

            // Paramètres API FNE (DGI)
            'fne_enabled'       => ['boolean'],
            'fne_mode'          => ['required', Rule::in(['mock', 'sandbox', 'production'])],
            'fne_api_url'       => ['nullable', 'url', 'max:255'],
            'fne_api_key'       => ['nullable', 'string'],
            'fne_point_of_sale' => ['required', 'string', 'max:50'],

            // Paramètres Passerelle Paiement Électronique (CinetPay / PayDunya / Wave)
            'payment_gateway_enabled'  => ['boolean'],
            'payment_gateway_provider' => ['required', Rule::in(['cinetpay', 'paydunya', 'wave'])],
            'payment_gateway_mode'     => ['required', Rule::in(['sandbox', 'production'])],
            'payment_site_id'          => ['nullable', 'string', 'max:100'],
            'payment_api_key'          => ['nullable', 'string'],
            'payment_secret_key'       => ['nullable', 'string'],
        ]);

        // Valeurs par défaut si champs hôteliers masqués en mode Super-Admin
        $validated['tourist_tax_per_night'] = $validated['tourist_tax_per_night'] ?? 0;
        $validated['ticket_retention_days'] = $validated['ticket_retention_days'] ?? 2;

        // Gestion des cases à cocher (non envoyées si décochées)
        $validated['fne_enabled']             = $request->boolean('fne_enabled');
        $validated['payment_gateway_enabled'] = $request->boolean('payment_gateway_enabled');

        // Nettoyage des numéros de téléphone vides
        $validated['phones'] = array_values(
            array_filter($validated['phones'] ?? [], fn($phone) => !blank($phone))
        );

        // Nettoyage des comptes bancaires vides
        $validated['bank_accounts'] = array_values(
            array_filter($validated['bank_accounts'] ?? [], fn($acc) => !blank($acc['bank'] ?? null) || !blank($acc['iban'] ?? null))
        );

        // Ne pas écraser les clés API/secrètes existantes si laissées vides
        if (blank($validated['fne_api_key'] ?? null)) {
            unset($validated['fne_api_key']);
        }
        if (blank($validated['payment_api_key'] ?? null)) {
            unset($validated['payment_api_key']);
        }
        if (blank($validated['payment_secret_key'] ?? null)) {
            unset($validated['payment_secret_key']);
        }

        // Gestion de l'upload du logo
        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }

            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $setting->update($validated);

        // Synchroniser le nom et l'e-mail de l'hôtel dans la table centrale `hotels` (uniquement pour un hôtel)
        if (!empty($setting->hotel_id)) {
            \App\Models\Hotel::where('id', $setting->hotel_id)->update([
                'name'  => $validated['hotel_name'],
                'email' => $validated['email'] ?? $setting->email,
            ]);
        }

        $msg = is_null($setting->hotel_id)
            ? 'Les paramètres de votre société éditrice SaaS ont été enregistrés.'
            : 'Les paramètres de l\'hôtel ont été mis à jour avec succès.';

        return back()->with('success', $msg);
    }


    /**
     * Teste la connexion à l'API FNE (Mock, Sandbox ou Production).
     */
    public function testFne(FneService $fneService): JsonResponse
    {
        $result = $fneService->testConnection();

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Génère une nouvelle archive ZIP (SQL + fichiers) et la télécharge immédiatement.
     */
       public function downloadBackup(): BinaryFileResponse|RedirectResponse|\Illuminate\Http\Response
    {
        if (!is_null(\Illuminate\Support\Facades\Auth::user()?->hotel_id)) {
            return app(\App\Http\Controllers\Admin\BackupController::class)->downloadSql();
        }

        $exitCode = Artisan::call('hotel:backup');

        if ($exitCode !== 0) {
            return back()->with('error', "Échec de la génération de l'archive de sauvegarde.");
        }

        $backupDir = storage_path('app/backups');
        $files = File::exists($backupDir) ? File::files($backupDir) : [];

        // Sélectionner le fichier ZIP le plus récent
        usort($files, fn($a, $b) => $b->getMTime() <=> $a->getMTime());
        $latestZip = $files[0] ?? null;

        if (!$latestZip) {
            return back()->with('error', 'Aucune archive ZIP disponible.');
        }

        return response()->download($latestZip->getRealPath(), $latestZip->getFilename());
    }





public function edit()
{
    $setting = \App\Models\HotelSetting::current();

    // Détection automatique de l'IP locale du serveur sur le Wi-Fi de l'hôtel
    $localIp = gethostbyname(gethostname());
    if ($localIp === '127.0.0.1' || !filter_var($localIp, FILTER_VALIDATE_IP)) {
        $localIp = request()->server('SERVER_ADDR') ?? '127.0.0.1';
    }

    $port       = request()->getPort();
    $scheme     = request()->isSecure() ? 'https' : 'http';
    $portSuffix = ($port && !in_array((int) $port, [80, 443], true)) ? ":{$port}" : '';

    $mobileUrl  = "{$scheme}://{$localIp}{$portSuffix}";
    $scannerUrl = "{$mobileUrl}/tickets/scanner";

    return view('settings.edit', compact('setting', 'localIp', 'mobileUrl', 'scannerUrl'));
}


public function downloadWifiAssistant(): Response
{
    $projectPath = base_path();
    $port = request()->getPort() ?: 8000;
    if (in_array((int) $port, [80, 443], true)) {
        $port = 8000;
    }

        $batContent = "\r\n@echo off\r\n"
        . "title Activation Wi-Fi Local - Hotel Manager\r\n"
        . "color 0B\r\n"
        . "echo ========================================================\r\n"
        . "echo   CONFIGURATION RESEAU WI-FI HOTEL (SMARTPHONES/TABLETTES)\r\n"
        . "echo ========================================================\r\n"
        . "echo.\r\n"
        . "echo 1. Ouverture des ports 80, 443 et {$port} dans le Pare-feu Windows...\r\n"
        . "netsh advfirewall firewall add rule name=\"HotelManager HTTP 80\" dir=in action=allow protocol=TCP localport=80 >nul 2>&1\r\n"
        . "netsh advfirewall firewall add rule name=\"HotelManager HTTPS 443\" dir=in action=allow protocol=TCP localport=443 >nul 2>&1\r\n"
        . "netsh advfirewall firewall add rule name=\"HotelManager Laravel {$port}\" dir=in action=allow protocol=TCP localport={$port} >nul 2>&1\r\n"
        . "echo    [OK] Pare-feu configure.\r\n"
        . "echo.\r\n"
        . "echo 2. Demarrage du serveur accessible sur le Wi-Fi de l'hotel...\r\n"
        . "cd /d \"{$projectPath}\"\r\n"
        . "php artisan serve --host=0.0.0.0 --port={$port}\r\n"
        . "pause\r\n";

    // Nettoyage de sécurité contre tout caractère BOM UTF-8
    $batContent = ltrim($batContent, "\xEF\xBB\xBF");

    return response($batContent, 200, [
        'Content-Type'        => 'application/octet-stream',
        'Content-Disposition' => 'attachment; filename="activer_acces_wifi_hotel.bat"',
    ]);

}

public function syncRates()
{
    \Illuminate\Support\Facades\Artisan::call('fx:sync-rates');
    $output = trim(\Illuminate\Support\Facades\Artisan::output());

    return back()->with('success', $output ?: 'Synchronisation des taux de change terminée.');
}



}
