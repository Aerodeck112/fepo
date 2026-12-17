<?php

namespace App\Services\Prospecting;

use App\Models\AuditLog;
use App\Models\Prospect;
use App\Models\ProspectContact;
use App\Models\ProspectEvent;
use App\Models\ProspectEvidence;
use App\Models\ProspectSearch;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Rulează căutările în loturi scurte (cron), cu progres salvat, reluare și reîncercare cu pauză.
 * Pentru fiecare site: pagina principală + paginile de contact / achiziții de pe același domeniu.
 */
class Engine
{
    private const TLD = ['de' => 'DE', 'at' => 'AT', 'ch' => 'CH', 'hu' => 'HU', 'ro' => 'RO', 'bg' => 'BG', 'it' => 'IT', 'fr' => 'FR', 'pl' => 'PL', 'cz' => 'CZ', 'sk' => 'SK', 'si' => 'SI', 'hr' => 'HR', 'nl' => 'NL', 'be' => 'BE'];

    public function __construct(private Providers $providers, private Fetcher $fetcher, private Analyzer $analyzer, private Scorer $scorer) {}

    /** Procesează căutările scadente. Returnează numărul de site-uri analizate. */
    public function process(): int
    {
        $lock = Cache::lock('prospecting', 300);
        if (! $lock->get()) {
            return 0;
        }
        try {
            $done = 0;
            $due = ProspectSearch::whereIn('status', ['in_asteptare', 'ruleaza'])
                ->where(fn ($q) => $q->whereNull('next_attempt_at')->orWhere('next_attempt_at', '<=', now()))->orderBy('id')->limit(3)->get();
            foreach ($due as $s) {
                $done += $this->step($s, (int) config('fepo.prospecting.batch_sites'));
            }

            return $done;
        } finally {
            $lock->release();
        }
    }

    public function step(ProspectSearch $s, int $batch): int
    {
        try {
            if ($s->status === 'in_asteptare') {
                $s->update(['queue' => $this->providers->sites($s), 'status' => 'ruleaza', 'last_error' => null]);
            }
            $queue = $s->queue ?? [];
            $n = 0;
            while ($queue && $n < $batch) {
                $site = array_shift($queue);
                if ($this->site($s, $site)) {
                    $s->found++;
                }
                $s->processed++;
                $n++;
                $s->queue = $queue;
                $s->save(); // progres salvat după fiecare site: o întrerupere reia de unde a rămas
            }
            if (! $queue) {
                $s->update(['status' => 'gata', 'attempts' => 0]);
            }

            return $n;
        } catch (\Throwable $e) {
            $attempts = $s->attempts + 1;
            $s->update(['attempts' => $attempts, 'last_error' => mb_substr($e->getMessage(), 0, 1000),
                'status' => $attempts >= 5 ? 'eroare' : $s->status, 'next_attempt_at' => now()->addMinutes(2 ** $attempts)]);
            report($e);

            return 0;
        }
    }

    /** Analizează un site; întoarce true dacă a rezultat o firmă cu dovezi. */
    public function site(ProspectSearch $s, string $url): bool
    {
        $home = $this->fetcher->get($url);
        if (! $home || $home['html'] === '') {
            return false;
        }
        $base = $home['url'];
        $domain = preg_replace('/^www\./', '', strtolower(parse_url($base, PHP_URL_HOST)));
        $parsed = $this->analyzer->parse($home['html'], $base);
        $pages = [[$base, $parsed]];
        foreach (array_slice($this->analyzer->contactLinks($parsed['links'], $base, $this->fetcher), 0, (int) config('fepo.prospecting.pages_per_site') - 1) as $link) {
            $r = $this->fetcher->get($link);
            if ($r && $r['html'] !== '') {
                $pages[] = [$r['url'], $this->analyzer->parse($r['html'], $r['url'])];
            }
        }

        $evidence = [];
        $contacts = [];
        $text = '';
        foreach ($pages as [$u, $p]) {
            $text .= ' '.$p['text'];
            foreach ($this->analyzer->evidence($p['text'], $u) as $e) {
                $evidence[] = $e;
            }
            foreach ($p['emails'] as $email) {
                $edomain = substr(strrchr($email, '@'), 1);
                // Doar adresele firmei înseși (domeniul sau subdomeniile lui), niciodată ale terților.
                if (filter_var($email, FILTER_VALIDATE_EMAIL) && ($edomain === $domain || str_ends_with($edomain, '.'.$domain))) {
                    $contacts[$email] ??= ['channel' => 'email', 'email' => $email, 'url' => null, 'source_url' => $u];
                }
            }
            foreach ($p['portals'] as $portal) {
                $contacts['portal:'.$portal] ??= ['channel' => 'portal', 'email' => null, 'url' => $this->fetcher->absolute($portal, $u), 'source_url' => $u];
            }
            if ($p['has_form'] && $u !== $base) {
                $contacts['form:'.$u] ??= ['channel' => 'formular', 'email' => null, 'url' => $u, 'source_url' => $u];
            }
        }
        if (! array_filter($evidence, fn ($e) => $e['process'])) {
            return false; // fără dovadă observată nu se creează prospect: nu ghicim
        }

        $tld = substr(strrchr($domain, '.'), 1);
        $country = self::TLD[$tld] ?? null;
        $lang = $parsed['lang'];

        DB::transaction(function () use ($s, $domain, $base, $parsed, $country, $lang, $text, $evidence, $contacts) {
            $p = Prospect::firstOrNew(['domain' => $domain]);
            $isNew = ! $p->exists;
            $p->fill([
                'name' => $p->name ?: mb_substr($parsed['name'] ?: $domain, 0, 190),
                'website' => $p->website ?: $base,
                'country' => $p->country ?: $country,
                'language' => $p->language ?: $lang,
                'industry' => $p->industry ?: $this->analyzer->industry($text),
                'search_id' => $p->search_id ?: $s->id,
            ])->save();
            foreach ($evidence as $e) {
                ProspectEvidence::firstOrCreate(
                    ['prospect_id' => $p->id, 'url' => mb_substr($e['url'], 0, 500), 'process' => $e['process'], 'kind' => $e['kind']],
                    ['excerpt' => mb_substr($e['excerpt'], 0, 2000), 'title' => mb_substr($e['word'], 0, 255), 'published_at' => $e['published_at'], 'observed_at' => now()]
                );
            }
            foreach ($contacts as $c) {
                if ($c['email'] && ProspectContact::where('email', $c['email'])->exists()) {
                    continue; // deduplicare pe adresă
                }
                if (! $c['email'] && ProspectContact::where('prospect_id', $p->id)->where('url', $c['url'])->exists()) {
                    continue;
                }
                [$type, $dept] = $c['email'] ? $this->analyzer->classify($c['email']) : ['departament', $c['channel'] === 'portal' ? 'achizitii' : null];
                ProspectContact::create($c + ['prospect_id' => $p->id, 'contact_type' => $type, 'department' => $dept, 'language' => $lang, 'country' => $country,
                    'collected_at' => now(), 'verification' => $c['email'] ? 'sintaxa' : 'neverificat']);
            }
            $sc = $this->scorer->score($p, $s);
            $p->update(['score' => $sc['score'], 'score_reasons' => $sc['reasons'], 'weak_reason' => $sc['weak']]);
            ProspectEvent::create(['prospect_id' => $p->id, 'type' => 'descoperit', 'body' => ($isNew ? 'Găsit' : 'Actualizat').' prin căutarea „'.$s->name.'” ('.count($evidence).' dovezi, '.count($contacts).' canale de contact).']);
            AuditLog::record($isNew ? 'prospect.descoperit' : 'prospect.actualizat', $p, ['cautare' => $s->id], $s->created_by);
        });

        return true;
    }
}
