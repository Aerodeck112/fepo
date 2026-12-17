<?php

namespace App\Services\Prospecting;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Citește pagini publice pentru prospectare: robots.txt respectat, pauză între cereri către
 * același site, limită de timp și de mărime, redirecționări verificate una câte una.
 * Conținutul întors este dată neverificată: nu se execută și nu comandă aplicația.
 */
class Fetcher
{
    public function __construct(private HostGuard $guard) {}

    /** @return array{url: string, status: int, html: string}|null */
    public function get(string $url): ?array
    {
        $cfg = config('fepo.prospecting');
        for ($hop = 0; $hop < 4; $hop++) {
            if (! $this->guard->allows($url)) {
                return null;
            }
            if (! $this->robotsAllow($url)) {
                return ['url' => $url, 'status' => 999, 'html' => ''];
            }
            $this->throttle($url);
            try {
                $res = Http::withOptions(['allow_redirects' => false, 'stream' => false])
                    ->withHeaders(['User-Agent' => $cfg['user_agent'], 'Accept' => 'text/html,application/xhtml+xml'])
                    ->timeout($cfg['timeout'])->connectTimeout(5)->get($url);
            } catch (\Throwable) {
                return null;
            }
            if (in_array($res->status(), [301, 302, 303, 307, 308], true) && ($loc = $res->header('Location'))) {
                $url = $this->absolute($loc, $url);

                continue;
            }
            $type = strtolower((string) $res->header('Content-Type'));
            if (! $res->successful() || ($type !== '' && ! str_contains($type, 'html'))) {
                return ['url' => $url, 'status' => $res->status(), 'html' => ''];
            }

            return ['url' => $url, 'status' => $res->status(), 'html' => substr($res->body(), 0, $cfg['max_page_bytes'])];
        }

        return null;
    }

    public function absolute(string $href, string $base): string
    {
        $href = trim($href);
        if (preg_match('~^https?://~i', $href)) {
            return $href;
        }
        $b = parse_url($base);
        $root = ($b['scheme'] ?? 'https').'://'.($b['host'] ?? '');
        if (str_starts_with($href, '//')) {
            return ($b['scheme'] ?? 'https').':'.$href;
        }
        if (str_starts_with($href, '/')) {
            return $root.$href;
        }
        $dir = preg_replace('~/[^/]*$~', '/', $b['path'] ?? '/');

        return $root.$dir.$href;
    }

    private function throttle(string $url): void
    {
        $host = parse_url($url, PHP_URL_HOST);
        $key = 'prospect-host:'.$host;
        $wait = (int) config('fepo.prospecting.host_delay_ms');
        $last = (float) Cache::get($key, 0);
        $elapsed = (microtime(true) - $last) * 1000;
        if ($last && $elapsed < $wait && ! app()->runningUnitTests()) {
            usleep((int) (($wait - $elapsed) * 1000));
        }
        Cache::put($key, microtime(true), 60);
    }

    /** robots.txt pentru agentul nostru sau pentru „*”: Disallow respectat, Allow cu prioritate la potrivire mai lungă. */
    public function robotsAllow(string $url): bool
    {
        $p = parse_url($url);
        $origin = $p['scheme'].'://'.$p['host'];
        $rules = Cache::remember('robots:'.$origin, 3600, function () use ($origin) {
            if (! $this->guard->allows($origin.'/robots.txt')) {
                return [];
            }
            try {
                $r = Http::withHeaders(['User-Agent' => config('fepo.prospecting.user_agent')])->timeout(8)->get($origin.'/robots.txt');
            } catch (\Throwable) {
                return [];
            }

            return $r->successful() ? $this->parseRobots($r->body()) : [];
        });
        $path = ($p['path'] ?? '/').(isset($p['query']) ? '?'.$p['query'] : '');
        $best = null;
        foreach ($rules as [$allow, $prefix]) {
            if ($prefix !== '' && str_starts_with($path, $prefix) && ($best === null || strlen($prefix) > strlen($best[1]))) {
                $best = [$allow, $prefix];
            }
        }

        return $best === null || $best[0];
    }

    /** @return array<array{0: bool, 1: string}> */
    private function parseRobots(string $txt): array
    {
        $groups = [];
        $agents = [];
        $inRules = false;
        foreach (preg_split('/\R/', $txt) as $line) {
            $line = trim(preg_replace('/#.*/', '', $line));
            if (! str_contains($line, ':')) {
                continue;
            }
            [$k, $v] = array_map('trim', explode(':', $line, 2));
            $k = strtolower($k);
            if ($k === 'user-agent') {
                if ($inRules) {
                    $agents = [];
                    $inRules = false;
                }
                $agents[] = strtolower($v);
            } elseif (in_array($k, ['allow', 'disallow'], true)) {
                $inRules = true;
                foreach ($agents as $a) {
                    $groups[$a][] = [$k === 'allow', $v];
                }
            }
        }
        $ours = 'argentogroupprospecting';
        foreach ($groups as $a => $r) {
            if ($a !== '*' && str_contains($ours, $a)) {
                return $r;
            }
        }

        return $groups['*'] ?? [];
    }
}
