<?php

namespace App\Services\Offers;

use App\Models\RateCard;

/**
 * Calculatorul determinist al ofertei (brief §7). Nu ghicește nimic: lucrează doar cu ipotezele
 * introduse și validate de inginer (pasul benzii, timpul de ciclu, orele de matrițerie etc.) și cu
 * tarifele unei versiuni aprobate. Dacă lipsește o valoare critică, nu produce prețuri, ci lista
 * lipsurilor, din care se face cererea de clarificare.
 *
 * Aceleași intrări + aceeași versiune de tarife = același rezultat, la fiecare rulare.
 */
class Calculator
{
    public const PROCESSES = [
        'stantare' => 'Ștanțare (presă, ștanță progresivă)',
        'cnc' => 'Prelucrare CNC',
        'edm' => 'Electroeroziune',
        'zincare' => 'Doar zincare electrolitică (piese ale clientului)',
    ];

    /** Câmpurile ipotezelor: cheie => [etichetă, unitate]. Etichetele sunt pentru panou (RO). */
    public const FIELDS = [
        'process' => ['Proces', ''],
        'material' => ['Material', ''],
        'thickness_mm' => ['Grosime', 'mm'],
        'strip_pitch_mm' => ['Pasul benzii', 'mm'],
        'strip_width_mm' => ['Lățimea benzii', 'mm'],
        'parts_per_stroke' => ['Piese pe cursă', 'buc'],
        'gross_mass_kg' => ['Masă brută (consum) pe piesă', 'kg'],
        'net_mass_kg' => ['Masă netă pe piesă', 'kg'],
        'scrap_percent' => ['Pierderi de reglaj și rebut', '%'],
        'cycle_time_s' => ['Timp de ciclu (pe cursă / pe piesă)', 's'],
        'setup_hours' => ['Timp de reglaj pe lot', 'h'],
        'lot_size' => ['Mărimea lotului', 'buc'],
        'control_hours_per_lot' => ['Control pe lot', 'h'],
        'packaging_per_piece' => ['Ambalare pe piesă', 'EUR'],
        'zinc' => ['Zincare electrolitică', ''],
        'transport_country' => ['Țara de livrare (gol = franco fabrică)', ''],
        'tool_design_hours' => ['Proiectare ștanță', 'h'],
        'tool_making_hours' => ['Execuție ștanță (matrițerie)', 'h'],
        'tool_edm_hours' => ['Electroeroziune pentru ștanță', 'h'],
        'tool_material_cost' => ['Materiale și componente ștanță', 'EUR'],
        'tool_mode' => ['Costul ștanței', ''],
        'tool_amortization_qty' => ['Amortizare ștanță pe', 'buc'],
        'tiers' => ['Trepte de cantitate', 'buc'],
        'margin_percent' => ['Marjă (gol = din tarife)', '%'],
    ];

    public const TOOL_MODES = [
        'separat' => 'Separat, cost unic',
        'amortizat' => 'Amortizat în prețul piesei',
    ];

    /** Valorile critice pe proces; fără ele nu se calculează. */
    public static function required(array $in): array
    {
        $req = ['process', 'lot_size', 'tiers'];
        $req = array_merge($req, match ($in['process'] ?? null) {
            'stantare' => ['material', 'thickness_mm', 'strip_pitch_mm', 'strip_width_mm', 'parts_per_stroke', 'cycle_time_s', 'setup_hours'],
            'cnc', 'edm' => ['material', 'gross_mass_kg', 'cycle_time_s', 'setup_hours'],
            'zincare' => ['net_mass_kg'],
            default => [],
        });
        if (! empty($in['zinc']) || ! empty($in['transport_country'])) {
            $req[] = 'net_mass_kg';
        }
        if (($in['tool_mode'] ?? 'separat') === 'amortizat' && self::toolHours($in) > 0) {
            $req[] = 'tool_amortization_qty';
        }

        return array_values(array_unique($req));
    }

    public static function missing(array $in): array
    {
        return array_values(array_filter(self::required($in), function ($k) use ($in) {
            $v = $in[$k] ?? null;
            if ($k === 'tiers') {
                return empty(self::tiers($in));
            }
            if (in_array($k, ['process', 'material'], true)) {
                return ! is_string($v) || $v === '';
            }

            return ! is_numeric($v) || (float) $v <= 0;
        }));
    }

    public static function tiers(array $in): array
    {
        $t = is_array($in['tiers'] ?? null) ? $in['tiers'] : preg_split('/[\s,;]+/', (string) ($in['tiers'] ?? ''));
        $t = array_values(array_unique(array_filter(array_map('intval', $t), fn ($q) => $q > 0)));
        sort($t);

        return array_slice($t, 0, 8);
    }

    private static function toolHours(array $in): float
    {
        return self::n($in, 'tool_design_hours') + self::n($in, 'tool_making_hours') + self::n($in, 'tool_edm_hours') + self::n($in, 'tool_material_cost');
    }

    private static function n(array $in, string $k): float
    {
        return is_numeric($in[$k] ?? null) ? max(0.0, (float) $in[$k]) : 0.0;
    }

    /**
     * @return array{ok: bool, missing: array, errors: array, currency?: string, tool?: ?array, tiers?: array}
     */
    public function calculate(array $in, RateCard $card, string $currency): array
    {
        $r = $card->rates;
        $missing = self::missing($in);
        $errors = [];
        $mat = null;
        if (in_array($in['process'] ?? null, ['stantare', 'cnc', 'edm'], true) && ! in_array('material', $missing, true)) {
            $mat = $r['materials'][$in['material']] ?? null;
            if (! $mat) {
                $errors[] = 'Materialul ales nu are preț în versiunea de tarife '.$card->version.'.';
            }
        }
        $fx = $currency === $card->currency ? 1.0 : (float) ($r['fx'][$currency] ?? 0);
        if ($fx <= 0) {
            $errors[] = 'Versiunea de tarife '.$card->version.' nu are curs pentru '.$currency.'.';
        }
        $country = strtoupper(trim((string) ($in['transport_country'] ?? '')));
        $transportKg = 0.0;
        if ($country !== '') {
            $transportKg = (float) ($r['transport_per_kg'][$country] ?? $r['transport_per_kg']['default'] ?? -1);
            if ($transportKg < 0) {
                $errors[] = 'Nu există tarif de transport pentru '.$country.'.';
            }
        }
        if ($missing || $errors) {
            return ['ok' => false, 'missing' => $missing, 'errors' => $errors];
        }

        $h = $r['hourly'] ?? [];
        $proc = $in['process'];
        $margin = is_numeric($in['margin_percent'] ?? null) ? (float) $in['margin_percent'] : (float) ($r['margin_percent'] ?? 0);
        $toolMargin = (float) ($r['tool_margin_percent'] ?? $margin);
        $scrap = self::n($in, 'scrap_percent') / 100;
        $net = self::n($in, 'net_mass_kg');

        // Material pe piesă (EUR): la ștanțare din pasul și lățimea benzii, altfel din masa brută dată de inginer.
        $gross = 0.0;
        if ($proc === 'stantare') {
            $gross = self::n($in, 'strip_pitch_mm') * self::n($in, 'strip_width_mm') * self::n($in, 'thickness_mm') * (float) $mat['density'] / 1e6 / max(1, (int) $in['parts_per_stroke']);
        } elseif ($proc !== 'zincare') {
            $gross = self::n($in, 'gross_mass_kg');
        }
        $material = $gross * (float) ($mat['price_kg'] ?? 0) * (1 + $scrap);

        $rateKey = ['stantare' => 'presa', 'cnc' => 'cnc', 'edm' => 'edm', 'zincare' => null][$proc];
        $rate = $rateKey ? (float) ($h[$rateKey] ?? 0) : 0.0;
        $perStroke = $proc === 'stantare' ? max(1, (int) $in['parts_per_stroke']) : 1;
        $machine = $rateKey ? self::n($in, 'cycle_time_s') / 3600 * $rate / $perStroke * (1 + $scrap) : 0.0;

        // Ștanța: cost unic, cu marja ștanței.
        $toolParts = [
            'design' => self::n($in, 'tool_design_hours') * (float) ($h['proiectare'] ?? 0),
            'making' => self::n($in, 'tool_making_hours') * (float) ($h['sculerie'] ?? 0),
            'edm' => self::n($in, 'tool_edm_hours') * (float) ($h['edm'] ?? 0),
            'material' => self::n($in, 'tool_material_cost'),
        ];
        $toolSub = array_sum($toolParts);
        $toolTotal = $toolSub * (1 + $toolMargin / 100);
        $toolMode = ($in['tool_mode'] ?? 'separat') === 'amortizat' ? 'amortizat' : 'separat';
        $toolPerPiece = $toolMode === 'amortizat' && $toolTotal > 0 ? $toolTotal / max(1, (int) $in['tool_amortization_qty']) : 0.0;

        $zincKg = (float) ($r['zinc']['per_kg'] ?? 0);
        $zincMin = (float) ($r['zinc']['min_lot'] ?? 0);
        $doZinc = $proc === 'zincare' || ! empty($in['zinc']);
        $lot = max(1, (int) $in['lot_size']);

        $c = fn (float $eur, int $dec = 4) => round($eur * $fx, $dec);
        $tiers = [];
        foreach (self::tiers($in) as $qty) {
            $lots = (int) ceil($qty / $lot);
            $pieceLot = min($lot, $qty);
            $setup = $rateKey ? self::n($in, 'setup_hours') * $rate * $lots / $qty : 0.0;
            $control = self::n($in, 'control_hours_per_lot') * (float) ($h['control'] ?? 0) * $lots / $qty;
            // Zincarea are un minim pe lot: piesele puține nu pot coborî sub el.
            $zinc = $doZinc ? max($net * $zincKg, $zincMin / $pieceLot) : 0.0;
            $parts = [
                'material' => $material,
                'machine' => $machine,
                'setup' => $setup,
                'control' => $control,
                'zinc' => $zinc,
                'packaging' => self::n($in, 'packaging_per_piece'),
                'transport' => $net * $transportKg,
                'tool' => $toolPerPiece,
            ];
            $sub = array_sum($parts);
            $price = $sub * (1 + $margin / 100);
            $tiers[] = [
                'qty' => $qty,
                'lots' => $lots,
                'parts' => array_map(fn ($v) => $c($v), $parts),
                'subtotal' => $c($sub),
                'margin' => $c($price - $sub),
                'price' => $c($price),
                'total' => round(round($price * $fx, 4) * $qty, 2),
            ];
        }

        return [
            'ok' => true,
            'missing' => [],
            'errors' => [],
            'currency' => $currency,
            'fx' => $fx,
            'rate_card' => $card->version,
            'margin_percent' => $margin,
            'gross_mass_kg' => round($gross, 5),
            'tool' => $toolTotal > 0 ? [
                'mode' => $toolMode,
                'parts' => array_map(fn ($v) => $c($v, 2), $toolParts),
                'subtotal' => $c($toolSub, 2),
                'total' => $c($toolTotal, 2),
                'amortization_qty' => $toolMode === 'amortizat' ? (int) $in['tool_amortization_qty'] : null,
            ] : null,
            'tiers' => $tiers,
        ];
    }
}
