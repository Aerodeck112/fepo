<?php

namespace App\Services\Prospecting;

use App\Models\Prospect;
use App\Models\ProspectSearch;

/** Scor explicabil 0–100: fiecare punct are un motiv scris, iar un scor mic își spune lipsa. */
class Scorer
{
    public function score(Prospect $p, ?ProspectSearch $s): array
    {
        $ev = $p->evidence()->get();
        $contacts = $p->contacts()->get();
        $points = 0;
        $why = [];
        $weak = [];

        $processes = $ev->where('kind', 'ipoteza')->pluck('process')->filter()->unique();
        if ($processes->isNotEmpty()) {
            $pp = min(40, 20 * $processes->count());
            $points += $pp;
            $why[] = "+$pp proces: produse observate pentru ".$processes->map(fn ($k) => Prospect::PROCESSES[$k] ?? $k)->implode(', ');
        } else {
            $weak[] = 'nicio dovadă de produs metalic pe site';
        }
        if ($ev->where('kind', 'cerere_activa')->isNotEmpty()) {
            $points += 25;
            $why[] = '+25 cerere activă de achiziție, anunț datat '.$ev->where('kind', 'cerere_activa')->first()->published_at?->format('d.m.Y');
        }
        if ($s && $p->industry && in_array($p->industry, $s->industries ?? [], true)) {
            $points += 15;
            $why[] = '+15 industrie: '.(config('fepo.prospecting.industries.'.$p->industry.'.label') ?? $p->industry);
        } elseif ($s && ! empty($s->industries)) {
            $weak[] = 'industria nu corespunde profilului căutat';
        }
        if ($s && $p->country && in_array($p->country, $s->countries ?? [], true)) {
            $points += 10;
            $why[] = '+10 piață: '.$p->country;
        } elseif ($s) {
            $weak[] = 'țara firmei nu este confirmată în piața campaniei';
        }
        if ($contacts->where('channel', 'email')->where('contact_type', 'departament')->isNotEmpty()) {
            $points += 15;
            $why[] = '+15 adresă de departament publicată';
        } elseif ($contacts->where('channel', 'email')->where('contact_type', 'general')->isNotEmpty()) {
            $points += 8;
            $why[] = '+8 adresă generală publicată';
        } elseif ($contacts->whereIn('channel', ['formular', 'portal'])->isNotEmpty()) {
            $points += 5;
            $why[] = '+5 doar formular sau portal de furnizori';
            $weak[] = 'firma publică doar un formular sau portal: contactul se face pe acel canal';
        } else {
            $weak[] = 'niciun canal de contact publicat';
        }
        $points = min(100, $points);

        return ['score' => $points, 'reasons' => $why, 'weak' => $points < 50 && $weak ? implode('; ', $weak) : null];
    }
}
