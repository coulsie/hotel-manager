<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->input('date_from', Carbon::today()->toDateString());
        $dateTo   = $request->input('date_to', Carbon::today()->toDateString());
        $category = $request->input('category');

        // 1. Liste filtrée des dépenses & achats fournisseurs
        $query = DB::table('expenses')
            ->leftJoin('users', 'expenses.user_id', '=', 'users.id')
            ->whereDate('expenses.expense_date', '>=', $dateFrom)
            ->whereDate('expenses.expense_date', '<=', $dateTo)
            ->select('expenses.*', 'users.name as author_name');

        if (!empty($category)) {
            $query->where('expenses.category', $category);
        }

        $expenses = $query->orderByDesc('expenses.expense_date')
            ->orderByDesc('expenses.id')
            ->get();

        // 2. Calcul du Solde Net en Caisse AUJOURD'HUI (Espèces uniquement)
        $todayCashIn = Billing::where('status', 'completed')
            ->whereDate('created_at', Carbon::today())
            ->whereIn('payment_method', ['Espèces', 'cash', 'especes'])
            ->sum('amount_paid');

        $todayCashOut = DB::table('expenses')
            ->whereDate('expense_date', Carbon::today())
            ->whereIn('payment_method', ['Espèces', 'cash', 'especes'])
            ->sum('amount');

        $netCashDrawer = $todayCashIn - $todayCashOut;

        // 3. Totaux sur la période filtrée (TTC + TVA Déductible)
        $periodTotalExpenses = $expenses->sum('amount');
        $periodDeductibleVat = $expenses->sum('vat_amount');

        // 4. Articles de l'économat pour approvisionnement direct optionnel lors d'un achat
        $stockItems = DB::table('stock_items')->orderBy('category')->orderBy('name')->get();

        return view('expenses.index', compact(
            'expenses',
            'dateFrom',
            'dateTo',
            'category',
            'todayCashIn',
            'todayCashOut',
            'netCashDrawer',
            'periodTotalExpenses',
            'periodDeductibleVat',
            'stockItems'
        ));
    }

    /**
     * Enregistrer un nouvel achat, approvisionnement ou décaissement avec TVA déductible.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_date'   => 'required|date',
            'category'       => 'required|string|max:50',
            'description'    => 'required|string|max:255',
            'amount'         => 'required|numeric|min:1',
            'vat_rate'       => 'nullable|numeric|min:0|max:100',
            'payment_method' => 'required|string|max:50',
            'beneficiary'    => 'nullable|string|max:191',
            'supplier_ncc'   => 'nullable|string|max:50',
            'reference'      => 'nullable|string|max:100',
            'stock_item_id'  => 'nullable|exists:stock_items,id',
            'stock_quantity' => 'nullable|numeric|min:0.01',
        ]);

        // Calcul HT et TVA déductible à partir du TTC saisi
        $ttc     = (float) $validated['amount'];
        $vatRate = (float) ($validated['vat_rate'] ?? 0);
        if ($vatRate > 0) {
            $ht        = round($ttc / (1 + ($vatRate / 100)), 2);
            $vatAmount = round($ttc - $ht, 2);
        } else {
            $ht        = $ttc;
            $vatAmount = 0.00;
        }

        // Génération automatique du numéro de Bon de Sortie / Achat
        $datePrefix    = Carbon::parse($validated['expense_date'])->format('Ymd');
        $countToday    = DB::table('expenses')->whereDate('expense_date', $validated['expense_date'])->count() + 1;
        $voucherNumber = 'DEP-' . $datePrefix . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($validated, $voucherNumber, $ttc, $ht, $vatRate, $vatAmount) {
            DB::table('expenses')->insert([
                'voucher_number' => $voucherNumber,
                'category'       => $validated['category'],
                'description'    => $validated['description'],
                'amount'         => $ttc,
                'amount_ht'      => $ht,
                'vat_rate'       => $vatRate,
                'vat_amount'     => $vatAmount,
                'payment_method' => $validated['payment_method'],
                'beneficiary'    => $validated['beneficiary'] ?? null,
                'supplier_ncc'   => $validated['supplier_ncc'] ?? null,
                'reference'      => $validated['reference'] ?? null,
                'user_id'        => Auth::id(),
                'expense_date'   => $validated['expense_date'],
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // Si un article de l'économat est lié avec une quantité, alimenter automatiquement le stock
            if (!empty($validated['stock_item_id']) && !empty($validated['stock_quantity'])) {
                $stockItem = DB::table('stock_items')->where('id', $validated['stock_item_id'])->lockForUpdate()->first();
                if ($stockItem) {
                    $qtyAdded  = (float) $validated['stock_quantity'];
                    $newStock  = (float) $stockItem->current_stock + $qtyAdded;
                    $unitCost  = $qtyAdded > 0 ? round($ht / $qtyAdded, 2) : $stockItem->unit_cost;

                    DB::table('stock_items')->where('id', $stockItem->id)->update([
                        'current_stock' => $newStock,
                        'unit_cost'     => $unitCost > 0 ? $unitCost : $stockItem->unit_cost,
                        'updated_at'    => now(),
                    ]);

                    DB::table('stock_movements')->insert([
                        'stock_item_id' => $stockItem->id,
                        'type'          => 'in',
                        'quantity'      => $qtyAdded,
                        'department'    => 'Achats & Provisions',
                        'reason'        => "Achat {$voucherNumber} ({$validated['description']})",
                        'user_id'       => Auth::id(),
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                }
            }
        });

        $vatInfo = $vatAmount > 0 ? " (dont TVA déductible : " . number_format($vatAmount, 0, ',', ' ') . " F)" : '';
        \App\Models\AuditLog::record('ENREGISTREMENT_DEPENSE', 'Dépenses & Achats', $validated['description'], "Montant TTC : " . number_format($ttc, 0, ',', ' ') . " F CFA{$vatInfo}.");

        return back()->with('success', "Achat / Dépense enregistré (Bon n° {$voucherNumber}){$vatInfo}.");
    }

    /**
     * Supprimer une dépense (erreur de saisie)
     */
    public function destroy(int $id)
    {
        $expense = DB::table('expenses')->where('id', $id)->first();
        if ($expense) {
            DB::table('expenses')->where('id', $id)->delete();
            \App\Models\AuditLog::record('SUPPRESSION_DEPENSE', 'Dépenses & Achats', $expense->description ?? 'Dépense', "Suppression bon n° {$expense->voucher_number} (" . number_format((float) $expense->amount, 0, ',', ' ') . " F CFA).");
        }

        return back()->with('success', 'Bon de dépense supprimé.');
    }

    /**
     * Mettre à jour un bon de dépense existant
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'category'       => 'required|string|max:50',
            'description'    => 'required|string|max:255',
            'amount'         => 'required|numeric|min:0',
            'vat_rate'       => 'nullable|numeric|min:0|max:100',
            'payment_method' => 'required|string|max:50',
            'beneficiary'    => 'nullable|string|max:191',
            'supplier_ncc'   => 'nullable|string|max:50',
            'reference'      => 'nullable|string|max:100',
            'expense_date'   => 'required|date',
        ]);

        $ttc     = (float) $validated['amount'];
        $vatRate = (float) ($validated['vat_rate'] ?? 0);
        if ($vatRate > 0) {
            $ht        = round($ttc / (1 + ($vatRate / 100)), 2);
            $vatAmount = round($ttc - $ht, 2);
        } else {
            $ht        = $ttc;
            $vatAmount = 0.00;
        }

        DB::table('expenses')->where('id', $id)->update([
            'category'       => $validated['category'],
            'description'    => $validated['description'],
            'amount'         => $ttc,
            'amount_ht'      => $ht,
            'vat_rate'       => $vatRate,
            'vat_amount'     => $vatAmount,
            'payment_method' => $validated['payment_method'],
            'beneficiary'    => $validated['beneficiary'] ?? null,
            'supplier_ncc'   => $validated['supplier_ncc'] ?? null,
            'reference'      => $validated['reference'] ?? null,
            'expense_date'   => $validated['expense_date'],
            'updated_at'     => now(),
        ]);

        \App\Models\AuditLog::record('MODIFICATION_DEPENSE', 'Dépenses & Achats', $validated['description'], "Montant TTC : " . number_format($ttc, 0, ',', ' ') . " F CFA.");
        return back()->with('success', 'Le bon de dépense a été modifié avec succès.');
    }
}
