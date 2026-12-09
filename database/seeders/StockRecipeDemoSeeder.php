<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockRecipeDemoSeeder extends Seeder
{
    public function run(): void
    {
        $poulet = DB::table('stock_items')->insertGetId([
            'category'        => 'Viandes & Volailles',
            'name'            => 'Poulet entier fermier',
            'unit'            => 'kg',
            'current_stock'   => 25.00,
            'alert_threshold' => 5.00,
            'unit_cost'       => 2500,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $coca = DB::table('stock_items')->insertGetId([
            'category'        => 'Boissons',
            'name'            => 'Coca-Cola 33cl (Casier)',
            'unit'            => 'bouteille',
            'current_stock'   => 48.00,
            'alert_threshold' => 12.00,
            'unit_cost'       => 350,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $riz = DB::table('stock_items')->insertGetId([
            'category'        => 'Épicerie & Céréales',
            'name'            => 'Riz parfumé Jasmin',
            'unit'            => 'kg',
            'current_stock'   => 50.00,
            'alert_threshold' => 10.00,
            'unit_cost'       => 700,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // Lier automatiquement le 1er plat du menu au poulet et au riz
        $firstDish = MenuItem::where('location_type', 'restaurant')->first() ?? MenuItem::first();
        if ($firstDish) {
            DB::table('menu_item_ingredients')->updateOrInsert(
                ['menu_item_id' => $firstDish->id, 'stock_item_id' => $poulet],
                ['quantity_required' => 0.500, 'created_at' => now(), 'updated_at' => now()]
            );
            DB::table('menu_item_ingredients')->updateOrInsert(
                ['menu_item_id' => $firstDish->id, 'stock_item_id' => $riz],
                ['quantity_required' => 0.250, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Lier une boisson au Coca-Cola si présente
        $drink = MenuItem::where('location_type', 'bar_piscine')->first();
        if ($drink) {
            DB::table('menu_item_ingredients')->updateOrInsert(
                ['menu_item_id' => $drink->id, 'stock_item_id' => $coca],
                ['quantity_required' => 1.000, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
