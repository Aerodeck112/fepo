<?php

namespace App\Services\Prospecting;

/**
 * Protecție la accesarea URL-urilor externe (SSRF): prospectarea poate citi doar site-uri publice.
 * Respinge adresele IP private, rezervate, loopback și link-local, porturile neobișnuite și
 * schemele altele decât http/https. Se verifică fiecare URL, inclusiv după redirecționări.
 */
class HostGuard
{
    public function allows(string $url): bool
    {
        $p = parse_url($url);
        if (! $p || ! in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true) || empty($p['host']) || isset($p['user']) || isset($p['pass'])) {
            return false;
        }
        if (isset($p['port']) && ! in_array((int) $p['port'], [80, 443], true)) {
            return false;
        }
        $host = strtolower(rtrim($p['host'], '.'));
        if ($host === 'localhost' || str_ends_with($host, '.local') || str_ends_with($host, '.internal') || ! str_contains($host, '.')) {
            return false;
        }
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : $this->resolve($host);
        if (! $ips) {
            return false;
        }
        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }

        return true;
    }

    /** @return string[] */
    protected function resolve(string $host): array
    {
        $ips = [];
        foreach (@dns_get_record($host, DNS_A | DNS_AAAA) ?: [] as $r) {
            $ips[] = $r['ip'] ?? $r['ipv6'] ?? null;
        }

        return array_values(array_filter($ips));
    }
}
