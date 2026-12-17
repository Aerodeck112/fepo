<?php

namespace App\Services\Crm;

use App\Models\Crm\CrmLead;
use App\Models\Crm\CrmOpportunity;
use App\Models\Crm\CrmProject;
use App\Models\QuoteRequest;
use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Indicatorii din pagina de rapoarte. Totul provine din înregistrările existente;
 * valorile sunt doar cele introduse de personal și nu se adună între monede diferite.
 */
class Reports
{
    public function build(CarbonInterface $from, CarbonInterface $to, User $user): array
    {
        $range = [$from->copy()->startOfDay(), $to->copy()->endOfDay()];
        $leads = fn () => CrmLead::query()->visibleTo($user)->whereBetween('created_at', $range);
        $opps = fn () => CrmOpportunity::query()->visibleTo($user)->whereBetween('created_at', $range);
        $open = fn () => CrmOpportunity::query()->visibleTo($user)->open();

        $perMonth = $leads()->selectRaw("date_format(created_at, '%Y-%m') as k, count(*) as n")->groupBy('k')->orderBy('k')->pluck('n', 'k')->all();
        $byKind = $leads()->selectRaw('form_kind as k, count(*) as n')->groupBy('k')->orderByDesc('n')->pluck('n', 'k')->all();
        $bySource = $leads()->selectRaw('source as k, count(*) as n')->groupBy('k')->orderByDesc('n')->pluck('n', 'k')->all();
        $byCampaign = $leads()->whereNotNull('utm_campaign')->selectRaw("concat(coalesce(utm_source, '—'), ' / ', coalesce(utm_medium, '—'), ' / ', utm_campaign) as k, count(*) as n")
            ->groupBy('k')->orderByDesc('n')->limit(20)->pluck('n', 'k')->all();

        $leadTotal = $leads()->count();
        $leadConverted = $leads()->whereHas('opportunities')->count();
        $leadWon = $leads()->whereHas('opportunities', fn ($q) => $q->whereIn('stage', CrmOpportunity::WON))->count();
        $oppTotal = $opps()->count();
        $oppWon = $opps()->whereIn('stage', CrmOpportunity::WON)->count();
        $oppLost = $opps()->where('stage', 'pierdut')->count();

        $stageCounts = CrmOpportunity::query()->visibleTo($user)->selectRaw('stage as k, count(*) as n')->groupBy('k')->pluck('n', 'k')->all();
        $stages = [];
        foreach (CrmOpportunity::STAGES as $k => $l) {
            $stages[$l] = (int) ($stageCounts[$k] ?? 0);
        }

        $responded = $opps()->whereNotNull('first_response_at')->get(['created_at', 'first_response_at']);
        $avg = $responded->isEmpty() ? null : $responded->avg(fn ($o) => max(0, $o->created_at->diffInMinutes($o->first_response_at)));

        $byCountry = $opps()->selectRaw("coalesce(country, '—') as k, count(*) as n")->groupBy('k')->orderByDesc('n')->pluck('n', 'k')->all();
        $services = [];
        foreach ($opps()->selectRaw("coalesce(service_key, '') as k, count(*) as n")->groupBy('k')->orderByDesc('n')->pluck('n', 'k') as $k => $n) {
            $services[$k === '' ? 'Nespecificat' : (QuoteRequest::PROCESSES[$k] ?? $k)] = (int) $n;
        }

        return [
            'from' => $range[0], 'to' => $range[1],
            'requests' => ['total' => $leadTotal, 'per_month' => $perMonth, 'by_kind' => $this->labels($byKind, CrmLead::FORM_KINDS)],
            'sources' => $bySource, 'campaigns' => $byCampaign,
            'conversion' => [
                'leads' => $leadTotal, 'lead_to_opportunity' => $leadConverted, 'lead_to_won' => $leadWon,
                'opportunities' => $oppTotal, 'won' => $oppWon, 'lost' => $oppLost,
                'rate_lead_opportunity' => $this->rate($leadConverted, $leadTotal),
                'rate_opportunity_won' => $this->rate($oppWon, $oppTotal),
                'rate_lead_won' => $this->rate($leadWon, $leadTotal),
            ],
            'stages' => $stages,
            'open' => [
                'count' => $open()->count(),
                'without_value' => $open()->whereNull('estimated_value')->count(),
                'value' => $this->sums($open(), 'estimated_value'),
            ],
            'accepted' => [
                'count' => $oppWon,
                'without_value' => $opps()->whereIn('stage', CrmOpportunity::WON)->whereNull('accepted_value')->count(),
                'value' => $this->sums($opps()->whereIn('stage', CrmOpportunity::WON), 'accepted_value'),
            ],
            'first_response' => ['avg_minutes' => $avg, 'measured' => $responded->count(), 'pending' => $oppTotal - $responded->count()],
            'projects_active' => CrmProject::whereIn('status', CrmProject::ACTIVE)->count(),
            'countries' => $byCountry, 'services' => $services,
        ];
    }

    private function rate(int $part, int $total): ?float
    {
        return $total > 0 ? round($part * 100 / $total, 1) : null;
    }

    private function labels(array $rows, array $labels): array
    {
        $out = [];
        foreach ($rows as $k => $n) {
            $out[$labels[$k] ?? $k] = (int) $n;
        }

        return $out;
    }

    /** Suma pe monedă; înregistrările fără valoare sau fără monedă nu sunt estimate. */
    private function sums($query, string $col): array
    {
        return $query->whereNotNull($col)->selectRaw("coalesce(currency, '?') as k, sum($col) as s")->groupBy('k')->orderBy('k')->pluck('s', 'k')->map(fn ($v) => (float) $v)->all();
    }

    public static function duration(?float $minutes): string
    {
        if ($minutes === null) {
            return '—';
        }
        $m = (int) round($minutes);

        return $m < 60 ? $m.' min' : ($m < 2880 ? intdiv($m, 60).' h '.($m % 60).' min' : number_format($m / 1440, 1, ',', '.').' zile');
    }

    /** Rânduri pentru exportul CSV: secțiune, indicator, valoare. */
    public function rows(array $r): array
    {
        $rows = [['Perioadă', 'De la', $r['from']->format('Y-m-d')], ['Perioadă', 'Până la', $r['to']->format('Y-m-d')], ['Cereri primite', 'Total', $r['requests']['total']]];
        foreach ($r['requests']['per_month'] as $k => $n) {
            $rows[] = ['Cereri primite pe luni', $k, $n];
        }
        foreach ($r['requests']['by_kind'] as $k => $n) {
            $rows[] = ['Cereri după formular', $k, $n];
        }
        foreach ($r['sources'] as $k => $n) {
            $rows[] = ['Surse lead-uri', $k, $n];
        }
        foreach ($r['campaigns'] as $k => $n) {
            $rows[] = ['Campanii (sursă / mediu / campanie)', $k, $n];
        }
        $c = $r['conversion'];
        $pct = fn ($v) => $v === null ? '' : number_format($v, 1, ',', '').' %';
        array_push($rows,
            ['Conversie', 'Lead-uri', $c['leads']], ['Conversie', 'Lead-uri cu oportunitate', $c['lead_to_opportunity']], ['Conversie', 'Rată lead → oportunitate', $pct($c['rate_lead_opportunity'])],
            ['Conversie', 'Oportunități', $c['opportunities']], ['Conversie', 'Oportunități aprobate', $c['won']], ['Conversie', 'Oportunități pierdute', $c['lost']],
            ['Conversie', 'Rată oportunitate → aprobat', $pct($c['rate_opportunity_won'])], ['Conversie', 'Rată lead → aprobat', $pct($c['rate_lead_won'])],
        );
        foreach ($r['stages'] as $k => $n) {
            $rows[] = ['Oportunități pe etape (prezent)', $k, $n];
        }
        $rows[] = ['Oportunități deschise (prezent)', 'Număr', $r['open']['count']];
        $rows[] = ['Oportunități deschise (prezent)', 'Fără valoare estimată', $r['open']['without_value']];
        foreach ($r['open']['value'] as $cur => $v) {
            $rows[] = ['Valoare estimată oportunități deschise', $cur, number_format($v, 2, ',', '')];
        }
        $rows[] = ['Oferte acceptate', 'Număr', $r['accepted']['count']];
        $rows[] = ['Oferte acceptate', 'Fără valoare acceptată', $r['accepted']['without_value']];
        foreach ($r['accepted']['value'] as $cur => $v) {
            $rows[] = ['Valoare oferte acceptate', $cur, number_format($v, 2, ',', '')];
        }
        $rows[] = ['Primul răspuns', 'Timp mediu', self::duration($r['first_response']['avg_minutes'])];
        $rows[] = ['Primul răspuns', 'Oportunități măsurate', $r['first_response']['measured']];
        $rows[] = ['Primul răspuns', 'Fără răspuns consemnat', $r['first_response']['pending']];
        $rows[] = ['Proiecte', 'Active (prezent)', $r['projects_active']];
        foreach ($r['countries'] as $k => $n) {
            $rows[] = ['Distribuție pe țări', $k, $n];
        }
        foreach ($r['services'] as $k => $n) {
            $rows[] = ['Servicii solicitate', $k, $n];
        }

        return $rows;
    }
}
