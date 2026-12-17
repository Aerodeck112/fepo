<?php

namespace Database\Seeders;

use App\Models\RateCard;
use Illuminate\Database\Seeder;

/**
 * O versiune de tarife DEMONSTRATIVĂ, în ciornă, ca ecranele de ofertare să poată fi încercate pe
 * staging. Valorile sunt exemple rotunde, nu prețurile grupului: versiunea nu se aprobă, ci se
 * înlocuiește cu o versiune nouă completată de vânzări și aprobată de administrator.
 */
class RateCardSeeder extends Seeder
{
    public function run(): void
    {
        if (RateCard::exists()) {
            return;
        }
        $r = RateCard::blankRates();
        foreach (['dc01' => 1.0, 's235' => 0.95, 'dx51d_z' => 1.15, 'inox_1_4301' => 3.5, 'al_5754' => 4.0, 'cuzn37' => 8.0] as $k => $p) {
            $r['materials'][$k]['price_kg'] = $p;
        }
        $r['hourly'] = ['presa' => 50, 'cnc' => 45, 'edm' => 50, 'proiectare' => 40, 'sculerie' => 40, 'control' => 35];
        $r['zinc'] = ['per_kg' => 0.6, 'min_lot' => 50];
        $r['transport_per_kg'] = ['default' => 0.3, 'RO' => 0.1, 'HU' => 0.2, 'AT' => 0.25, 'DE' => 0.3];
        $r['margin_percent'] = 15;
        $r['tool_margin_percent'] = 10;
        $r['fx'] = ['RON' => 5.0, 'HUF' => 400, 'BGN' => 1.95583, 'USD' => 1.1];
        RateCard::create([
            'version' => 1, 'name' => 'DEMO – exemple pentru staging, neaprobate', 'currency' => 'EUR',
            'rates' => $r, 'status' => 'ciorna',
            'notes' => 'Valori demonstrative. Nu reprezintă prețurile grupului. Creați o versiune nouă cu prețurile reale.',
        ]);
    }
}
