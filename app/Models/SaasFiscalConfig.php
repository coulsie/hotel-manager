<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaasFiscalConfig extends Model
{
    protected $table = 'saas_fiscal_configs';

    protected $fillable = [
        'fiscal_year',
        'tax_regime',
        'regime_label',
        'vat_applicable',
        'vat_rate',
        'ca_tax_label',
        'ca_tax_rate',
        'monthly_payroll',
        'cnps_rate',
        'fdfp_rate',
        'notes',
    ];

    protected $casts = [
        'fiscal_year'     => 'integer',
        'vat_applicable'  => 'boolean',
        'vat_rate'        => 'decimal:2',
        'ca_tax_rate'     => 'decimal:2',
        'monthly_payroll' => 'integer',
        'cnps_rate'       => 'decimal:2',
        'fdfp_rate'       => 'decimal:2',
    ];

    public static function forYear(int $year): self
    {
        $existing = static::where('fiscal_year', $year)->first();
        if ($existing) {
            return $existing;
        }

        $previous = static::where('fiscal_year', '<', $year)
            ->orderByDesc('fiscal_year')
            ->first();

        return static::create([
            'fiscal_year'     => $year,
            'tax_regime'      => $previous->tax_regime ?? 'RSI',
            'regime_label'    => $previous->regime_label ?? "Réel Simplifié d'Imposition (RSI)",
            'vat_applicable'  => $previous ? (bool) $previous->vat_applicable : true,
            'vat_rate'        => $previous->vat_rate ?? 18.00,
            'ca_tax_label'    => $previous->ca_tax_label ?? 'IMF DGI (0,5 % CA TTC)',
            'ca_tax_rate'     => $previous->ca_tax_rate ?? 0.50,
            'monthly_payroll' => $previous->monthly_payroll ?? 0,
            'cnps_rate'       => $previous->cnps_rate ?? 15.45,
            'fdfp_rate'       => $previous->fdfp_rate ?? 1.60,
        ]);
    }
}