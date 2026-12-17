<?php

use App\Models\Media;
use App\Models\Setting;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('md')) {
    /**
     * Markdown to HTML with raw HTML stripped and unsafe links (javascript:, data:) removed.
     * Content editors cannot inject scripts through markdown fields.
     */
    function md(?string $text): HtmlString
    {
        if ($text === null || trim($text) === '') {
            return new HtmlString('');
        }

        return new HtmlString(Str::markdown(resolve_links($text), [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 10,
        ]));
    }
}

if (! function_exists('resolve_links')) {
    /**
     * Legături interne scrise independent de limbă: {page:cheie} → pagina cu acea cheie de traducere,
     * {tech:proces} → pagina tehnologiei, ambele în limba curentă. Adresele se schimbă în admin fără a strica textele.
     */
    function resolve_links(?string $text, ?string $locale = null): string
    {
        $text = (string) $text;
        if (! str_contains($text, '{')) {
            return $text;
        }

        return preg_replace_callback('/\{(page|tech):([a-z0-9_\-]+)\}/', function ($m) use ($locale) {
            if ($m[1] === 'page') {
                return page_url($m[2], $locale);
            }
            $t = \App\Models\Technology::byProcess($m[2]);

            return ($t && $t->is_published ? $t->url($locale) : null) ?? lurl('/', $locale);
        }, $text);
    }
}

if (! function_exists('link_url')) {
    /** Link dintr-un câmp de conținut: legături interne rezolvate, apoi filtrate ca orice URL introdus în admin. */
    function link_url(?string $url, string $fallback = '#'): string
    {
        return safe_url(resolve_links($url), $fallback);
    }
}

if (! function_exists('legal_md')) {
    /** Markdown for legal pages, with company placeholders filled from settings (escaped). */
    function legal_md(?string $text): HtmlString
    {
        $company = trim((string) (setting('company.legal_name') ?: setting('company.name', 'ARGENTO GROUP')));
        $extra = array_filter([setting('company.cui') ? 'CUI '.setting('company.cui') : null, setting('company.reg_com') ? 'Nr. Reg. Com. '.setting('company.reg_com') : null]);
        if ($extra) {
            $company .= ' ('.implode(', ', $extra).')';
        }
        $map = [
            '{{company}}' => $company,
            '{{address}}' => company_address(),
            '{{legal_address}}' => setting('company.legal_address') ?: company_address(),
            '{{email}}' => company_email(),
            '{{dpo}}' => collect(setting('company.emails', []))->first(fn ($e) => str_starts_with((string) ($e['email'] ?? ''), 'dpo@'))['email'] ?? company_email(),
        ];
        $text = strtr((string) $text, array_map(fn ($v) => str_replace(['*', '_', '[', ']', '<', '>'], '', (string) $v), $map));

        return md($text);
    }
}

if (! function_exists('media_item')) {
    function media_item($id): ?Media
    {
        static $cache = [];
        if (! $id) {
            return null;
        }
        if ($id instanceof Media) {
            return $id;
        }

        return $cache[$id] ??= Media::find($id);
    }
}

if (! function_exists('company_address')) {
    function company_address(): string
    {
        return collect([setting('company.street'), setting('company.city'), setting('company.county') ? 'jud. '.setting('company.county') : null])
            ->filter()->implode(', ');
    }
}

if (! function_exists('company_email')) {
    function company_email(): string
    {
        $emails = setting('company.emails', []);

        return $emails[0]['email'] ?? 'contact@argentometal.ro';
    }
}

if (! function_exists('tel_href')) {
    function tel_href(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);
        if (str_starts_with($digits, '0040')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '40'.substr($digits, 1);
        }

        return 'tel:+'.$digits;
    }
}

if (! function_exists('csp_nonce')) {
    function csp_nonce(): string
    {
        return app()->bound('csp.nonce') ? app('csp.nonce') : '';
    }
}

if (! function_exists('safe_url')) {
    /** Only http(s), mailto, tel, relative and anchor links are rendered. */
    function safe_url(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }
        if (preg_match('#^(https?://|mailto:|tel:|/|\#)#i', $url) && ! str_starts_with($url, '//')) {
            return $url;
        }

        return $fallback;
    }
}

if (! function_exists('lurl')) {
    /** URL in the given (or current) locale: lurl('/x') → /de/x */
    function lurl(string $path = '/', ?string $locale = null): string
    {
        $prefix = \App\Support\Locales::prefix($locale);
        $path = '/'.ltrim($path, '/');

        return url($prefix === '' ? $path : ($path === '/' ? $prefix : $prefix.$path));
    }
}

if (! function_exists('lroute')) {
    function lroute(string $name, array $params = [], ?string $locale = null): string
    {
        return route(\App\Support\Locales::routeName($name, $locale), $params);
    }
}

if (! function_exists('page_url')) {
    /** URL of a system page by its translation key (Romanian slug), in the current locale; falls back to Romanian. */
    function page_url(string $key, ?string $locale = null): string
    {
        static $cache = [];
        $locale ??= app()->getLocale();
        $k = $locale.'|'.$key;
        if (! isset($cache[$k])) {
            $page = \App\Models\Page::where('translation_key', $key)->where('locale', $locale)->where('status', 'published')->first()
                ?? \App\Models\Page::where('translation_key', $key)->where('locale', \App\Support\Locales::default())->first();
            $cache[$k] = $page ? $page->url() : lurl('/', $locale);
        }

        return $cache[$k];
    }
}

if (! function_exists('service_url')) {
    function service_url($service): string
    {
        return lurl('/'.\App\Support\Locales::segment('services', $service->locale).'/'.$service->slug, $service->locale);
    }
}

if (! function_exists('project_url')) {
    function project_url($project): string
    {
        return lurl('/'.\App\Support\Locales::segment('projects', $project->locale).'/'.$project->slug, $project->locale);
    }
}

if (! function_exists('lsetting')) {
    /** Translatable setting: "key.de" for German, falling back to "key". */
    function lsetting(string $key, mixed $default = null): mixed
    {
        $loc = app()->getLocale();
        if ($loc !== \App\Support\Locales::default()) {
            $v = setting($key.'.'.$loc);
            if ($v !== null && $v !== '') {
                return $v;
            }
        }

        return setting($key, $default);
    }
}

if (! function_exists('cron_command')) {
    /** The cron line for this server, with the command-line PHP that matches the website's PHP. */
    function cron_command(): string
    {
        require_once base_path('bootstrap/php_cli.php');

        return '* * * * * '.fepo_cli_php()[0].' '.base_path('artisan').' schedule:run >/dev/null 2>&1';
    }
}

if (! function_exists('country_name')) {
    /** Country name in the current language (intl when available, otherwise the ISO code). */
    function country_name(string $code, ?string $locale = null): string
    {
        if (class_exists(\Locale::class)) {
            $n = \Locale::getDisplayRegion('-'.$code, $locale ?? app()->getLocale());
            if ($n && $n !== $code) {
                return mb_convert_case(mb_substr($n, 0, 1), MB_CASE_UPPER).mb_substr($n, 1);
            }
        }

        return $code;
    }
}

if (! function_exists('media_named')) {
    /** Media item by its original file name (seeded photos: „stanta-progresiva.jpg”). */
    function media_named(string $name): ?Media
    {
        static $cache = [];

        return $cache[$name] ??= Media::where('original_name', $name)->first();
    }
}
