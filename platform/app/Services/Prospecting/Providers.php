<?php

namespace App\Services\Prospecting;

use App\Models\ProspectSearch;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Sursele căutării. „urls”: site-urile oficiale ale firmelor, date de operator (de exemplu dintr-un director permis)
 * (funcționează fără nicio cheie). „brave”: Brave Search API, cu cheia salvată doar pe server.
 * Rezultatul e o listă de site-uri (origini) de analizat; nimic nu se contactează aici.
 */
class Providers
{
    public const LABELS = [
        'urls' => 'Listă de site-uri oficiale ale firmelor (fără cheie)',
        'brave' => 'Brave Search API (cheie în Setări → Prospectare)',
    ];

    public static function configured(string $provider): bool
    {
        return match ($provider) {
            'urls' => true,
            'brave' => (bool) setting('prospecting.brave_key'),
            default => false,
        };
    }

    /** @return string[] origini https://host */
    public function sites(ProspectSearch $s): array
    {
        $urls = match ($s->provider) {
            'urls' => preg_split('/\R/', (string) $s->seed_urls),
            'brave' => $this->brave($s),
            default => throw new RuntimeException('Sursă de căutare necunoscută.'),
        };
        $out = [];
        foreach ($urls as $u) {
            $u = trim($u);
            if ($u === '' || ! preg_match('~^https?://~i', $u)) {
                continue;
            }
            $p = parse_url($u);
            if (! empty($p['host'])) {
                $out[] = strtolower($p['scheme']).'://'.strtolower($p['host']);
            }
        }

        return array_slice(array_values(array_unique($out)), 0, $s->max_results);
    }

    private function brave(ProspectSearch $s): array
    {
        $key = (string) setting('prospecting.brave_key');
        if ($key === '') {
            throw new RuntimeException('Cheia Brave Search nu este configurată.');
        }
        $ind = config('fepo.prospecting.industries');
        $hints = config('fepo.prospecting.process_hints');
        $urls = [];
        foreach ($s->countries as $country) {
            $terms = [];
            foreach ($s->industries ?? [] as $i) {
                $terms[] = $ind[$i]['words'][0] ?? null;
            }
            foreach ($s->processes ?? [] as $p) {
                $terms[] = $hints[$p][0] ?? null;
            }
            $q = trim(implode(' ', array_filter($terms)).' '.($s->profile ?? ''));
            $res = Http::withHeaders(['X-Subscription-Token' => $key, 'Accept' => 'application/json'])
                ->timeout(15)->get('https://api.search.brave.com/res/v1/web/search', ['q' => mb_substr($q, 0, 380), 'country' => strtolower($country), 'count' => min(20, $s->max_results)]);
            if (! $res->successful()) {
                throw new RuntimeException('Brave Search a răspuns cu '.$res->status().'.');
            }
            foreach ($res->json('web.results', []) as $r) {
                $urls[] = $r['url'] ?? '';
            }
        }

        return $urls;
    }
}
