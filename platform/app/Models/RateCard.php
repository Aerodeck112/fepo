<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * O versiune de tarife. Doar versiunile aprobate intră în oferte; o versiune aprobată nu se mai
 * modifică (se creează una nouă), așa că fiecare ofertă rămâne reproductibilă.
 */
class RateCard extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['rates' => 'array', 'approved_at' => 'datetime'];

    public const STATUSES = ['ciorna' => 'Ciornă', 'aprobat' => 'Aprobat', 'retras' => 'Retras'];

    public static function current(): ?self
    {
        return self::where('status', 'aprobat')->orderByDesc('version')->first();
    }

    public function isEditable(): bool
    {
        return $this->status === 'ciorna';
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Valori de pornire pentru o versiune nouă: structura completă, fără prețuri reale. */
    public static function blankRates(): array
    {
        return [
            'materials' => [
                'dc01' => ['label' => 'DC01 (EN 10130)', 'density' => 7.85, 'price_kg' => 0],
                's235' => ['label' => 'S235JR (EN 10025-2)', 'density' => 7.85, 'price_kg' => 0],
                'dx51d_z' => ['label' => 'DX51D+Z (EN 10346)', 'density' => 7.85, 'price_kg' => 0],
                'inox_1_4301' => ['label' => '1.4301 / X5CrNi18-10', 'density' => 7.9, 'price_kg' => 0],
                'al_5754' => ['label' => 'EN AW-5754', 'density' => 2.66, 'price_kg' => 0],
                'cuzn37' => ['label' => 'CuZn37 (CW508L)', 'density' => 8.44, 'price_kg' => 0],
            ],
            'hourly' => ['presa' => 0, 'cnc' => 0, 'edm' => 0, 'proiectare' => 0, 'sculerie' => 0, 'control' => 0],
            'zinc' => ['per_kg' => 0, 'min_lot' => 0],
            'transport_per_kg' => ['default' => 0, 'RO' => 0],
            'margin_percent' => 0,
            'tool_margin_percent' => 0,
            'fx' => ['RON' => 0],
        ];
    }
}
