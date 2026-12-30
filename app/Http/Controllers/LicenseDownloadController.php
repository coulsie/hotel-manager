<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class LicenseDownloadController extends Controller
{
    public function download(Request $request, int $hotelId)
    {
        $hotel = Hotel::findOrFail($hotelId);

        if ($hotel->status !== 'active') {
            abort(403, 'Votre abonnement n est pas actif.');
        }

        $zipPath = storage_path('app/private/HotelManager-Setup.zip');

        if (!file_exists($zipPath) || filesize($zipPath) < 1024) {
            abort(404, 'Le package d installation HotelManager-Setup.zip est introuvable ou incomplet.');
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $safeSlug = preg_replace('/[^A-Za-z0-9\-]/', '_', $hotel->name);
        $fileName = "HotelManager-Setup-{$safeSlug}.zip";

        return response()->download($zipPath, $fileName, [
            'Content-Type'              => 'application/zip',
            'Content-Transfer-Encoding' => 'binary',
        ]);
    }
}