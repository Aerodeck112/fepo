<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * First-touch attribution, captured server-side (no cookies of its own, no JavaScript):
 * on the first public GET of a session it stores the utm_* parameters, the landing path
 * and the host of the external referrer. Forms copy it into quote_requests.meta.
 * Only the referrer HOST is kept – never the full URL, which may carry search terms or personal data.
 */
class CaptureAttribution
{
    public const SESSION_KEY = 'attribution';

    public const UTM = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

    public const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'landing', 'referrer'];

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldCapture($request)) {
            $request->session()->put(self::SESSION_KEY, $this->capture($request));
        }

        return $next($request);
    }

    private function shouldCapture(Request $request): bool
    {
        if (! $request->isMethod('GET') || ! $request->hasSession() || $request->session()->has(self::SESSION_KEY)) {
            return false;
        }
        if ($request->ajax() || $request->expectsJson() || $request->is('admin', 'admin/*', 'asistent/*', 'health', 'robots.txt', 'sitemap.xml', 'documente/*', 'dezabonare/*', 'build/*', 'media/*', 'storage/*')) {
            return false;
        }

        return true;
    }

    private function capture(Request $request): array
    {
        $out = [];
        foreach (self::UTM as $k) {
            $out[$k] = self::text($request->query($k));
        }
        $out['landing'] = self::text('/'.ltrim($request->path(), '/'), 255);
        $out['referrer'] = self::externalHost($request);

        return $out;
    }

    /** Plain text, single line, at most $max characters; anything else becomes null. */
    public static function text(mixed $v, int $max = 120): ?string
    {
        if (! is_string($v)) {
            return null;
        }
        if (! mb_check_encoding($v, 'UTF-8')) {
            return null;
        }
        $v = trim(preg_replace('/\s+/u', ' ', preg_replace('/[\x00-\x1F\x7F<>"\'`\\\\]+/u', ' ', strip_tags($v))) ?? '');

        return $v === '' ? null : mb_substr($v, 0, $max);
    }

    private static function externalHost(Request $request): ?string
    {
        $ref = (string) $request->headers->get('referer');
        if ($ref === '' || strlen($ref) > 2000) {
            return null;
        }
        $host = parse_url($ref, PHP_URL_HOST);
        if (! is_string($host) || ! preg_match('/^[a-z0-9]([a-z0-9.\-]{0,251}[a-z0-9])?$/i', $host)) {
            return null;
        }
        $host = strtolower($host);
        $strip = fn (?string $h) => preg_replace('/^www\./', '', strtolower((string) $h));
        foreach ([$request->getHost(), parse_url((string) config('app.url'), PHP_URL_HOST)] as $own) {
            if ($own && $strip($own) === $strip($host)) {
                return null;
            }
        }

        return $host;
    }

    /** The attribution stored for this session, with exactly the keys in KEYS (missing values are null). */
    public static function forSession(Request $request): array
    {
        $stored = $request->hasSession() ? (array) $request->session()->get(self::SESSION_KEY, []) : [];
        $out = [];
        foreach (self::KEYS as $k) {
            $out[$k] = isset($stored[$k]) && is_string($stored[$k]) ? $stored[$k] : null;
        }

        return $out;
    }
}
