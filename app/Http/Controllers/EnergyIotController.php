<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class EnergyIotController extends Controller
{
        public function index()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        // Initialiser uniquement les chambres de l'hôtel connecté restées à 24°C
        $defaultRooms = DB::table('rooms')
            ->where('target_temperature', 24)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->get();

        foreach ($defaultRooms as $r) {
            self::syncRoomEnergy($r->id);
        }

        $rooms = DB::table('rooms')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('number')
            ->get();

        $stats = [
            'active_on'         => $rooms->where('ac_power_state', 'on')->count(),
            'eco_mode'          => $rooms->where('ac_power_state', 'eco')->count(),
            'powered_off'       => $rooms->where('ac_power_state', 'off')->count(),
            'est_daily_savings' => ($rooms->where('ac_power_state', 'off')->count() * 3500)
                + ($rooms->where('ac_power_state', 'eco')->count() * 1800),
        ];

        return view('iot.energy', compact('rooms', 'stats'));
    }

    public function updateRoomState(Request $request, int $roomId)
    {
        $validated = $request->validate([
            'ac_power_state'     => 'required|in:on,eco,off',
            'target_temperature' => 'nullable|integer|min:16|max:30',
        ]);

        self::syncRoomEnergy($roomId, $validated['ac_power_state'], $validated['target_temperature'] ?? null);

        return back()->with('success', 'État énergétique IoT mis à jour.');
    }

    /**
     * Synchronise automatiquement la climatisation / relais IoT selon l'occupation de la chambre.
     */
    public static function syncRoomEnergy(int $roomId, string $forceState = null, ?int $temp = null): void
    {
        $room = DB::table('rooms')->where('id', $roomId)->first();
        if (!$room) return;

        $state = $forceState ?? match ($room->status) {
            'occupied' => 'on',
            'cleaning' => 'eco',
            default    => 'off',
        };

        $targetTemp = $temp ?? ($state === 'on' ? 21 : ($state === 'eco' ? 26 : 28));

        DB::table('rooms')->where('id', $roomId)->update([
            'ac_power_state'     => $state,
            'target_temperature' => $targetTemp,
            'updated_at'         => now(),
        ]);

        // Envoi HTTP optionnel vers relais connecté (Shelly / Tasmota / passerelle locale)
        if (!empty($room->iot_device_ip)) {
            try {
                $cmd = $state === 'off' ? 'off' : 'on';
                Http::timeout(2)->get("http://{$room->iot_device_ip}/relay/0?turn={$cmd}");
            } catch (\Throwable $e) {
                // Ignorer si passerelle hors ligne en environnement local
            }
        }
    }
}
