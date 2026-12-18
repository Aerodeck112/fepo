<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Textele FEPO Engineering Lab: valorile implicite vin din database/content/lab.php, iar modificările făcute
 * din administrare se păstrează ca diferențe în setarea `lab.content.{limbă}` și se aplică peste ele.
 * Geometria (repere, vederi, pași de ghid) rămâne mereu cea din fișier. Avizul „model demonstrativ” nu poate fi golit.
 */
class LabContent
{
    /** Limite de lungime pentru câmpurile editabile. */
    public const LIMITS = [
        'title' => 120, 'lead' => 400, 'notice' => 600,
        'component.title' => 80, 'component.summary' => 220, 'component.body' => 1200,
        'phase.title' => 60, 'phase.text' => 500,
        'glossary.term' => 80, 'glossary.text' => 900, 'glossary.max' => 30,
    ];

    private static ?array $file = null;

    public static function settingKey(string $locale): string
    {
        return 'lab.content.'.$locale;
    }

    /** Conținutul din fișier pentru o limbă (limba implicită → ro, celelalte fără variantă proprie → en). */
    public static function defaults(string $locale): array
    {
        self::$file ??= require database_path('content/lab.php');

        return self::$file[$locale] ?? ($locale === Locales::default() ? self::$file['ro'] : self::$file['en']);
    }

    public static function override(string $locale): array
    {
        $o = Setting::get(self::settingKey($locale));

        return is_array($o) ? $o : [];
    }

    /** Conținutul afișat: implicit + modificările din administrare. */
    public static function for(string $locale): array
    {
        return self::merge(self::defaults($locale), self::override($locale));
    }

    public static function merge(array $lab, array $o): array
    {
        foreach (['title', 'lead', 'notice'] as $k) {
            if (self::filled($o[$k] ?? null)) {
                $lab[$k] = $o[$k];
            }
        }
        foreach ($lab['components'] as $key => $c) {
            foreach (['title', 'summary', 'body'] as $k) {
                if (self::filled($o['components'][$key][$k] ?? null)) {
                    $lab['components'][$key][$k] = $o['components'][$key][$k];
                }
            }
        }
        foreach ($lab['phases'] as $i => $ph) {
            foreach (['title', 'text'] as $k) {
                if (self::filled($o['phases'][$ph['key']][$k] ?? null)) {
                    $lab['phases'][$i][$k] = $o['phases'][$ph['key']][$k];
                }
            }
        }
        $glossary = [];
        foreach ((array) ($o['glossary'] ?? []) as $g) {
            if (is_array($g) && self::filled($g['term'] ?? null) && self::filled($g['text'] ?? null)) {
                $glossary[] = ['term' => $g['term'], 'text' => $g['text']];
            }
        }
        if ($glossary) {
            $lab['glossary'] = $glossary;
        }

        return $lab;
    }

    /**
     * Din datele trimise de formular păstrează doar ce diferă de textele implicite (text simplu, fără HTML).
     * Un câmp golit revine la textul implicit; un glosar fără nicio intrare completă revine la cel implicit.
     */
    public static function diff(string $locale, array $input): array
    {
        $def = self::defaults($locale);
        $out = [];
        foreach (['title', 'lead', 'notice'] as $k) {
            $v = self::clean($input[$k] ?? '', self::LIMITS[$k]);
            if ($v !== '' && $v !== $def[$k]) {
                $out[$k] = $v;
            }
        }
        foreach ($def['components'] as $key => $c) {
            foreach (['title', 'summary', 'body'] as $k) {
                $v = self::clean($input['components'][$key][$k] ?? '', self::LIMITS['component.'.$k]);
                if ($v !== '' && $v !== $c[$k]) {
                    $out['components'][$key][$k] = $v;
                }
            }
        }
        foreach ($def['phases'] as $ph) {
            foreach (['title', 'text'] as $k) {
                $v = self::clean($input['phases'][$ph['key']][$k] ?? '', self::LIMITS['phase.'.$k]);
                if ($v !== '' && $v !== $ph[$k]) {
                    $out['phases'][$ph['key']][$k] = $v;
                }
            }
        }
        $glossary = [];
        foreach ((array) ($input['glossary'] ?? []) as $g) {
            $term = self::clean($g['term'] ?? '', self::LIMITS['glossary.term']);
            $text = self::clean($g['text'] ?? '', self::LIMITS['glossary.text']);
            if ($term !== '' && $text !== '') {
                $glossary[] = ['term' => $term, 'text' => $text];
            }
        }
        $glossary = array_slice($glossary, 0, self::LIMITS['glossary.max']);
        if ($glossary && $glossary !== array_values($def['glossary'])) {
            $out['glossary'] = $glossary;
        }

        return $out;
    }

    /** Text simplu pe un rând: fără etichete HTML, fără caractere de control, spații comprimate. */
    public static function clean(mixed $v, int $max): string
    {
        $v = is_string($v) ? $v : '';
        $v = html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $v = strip_tags($v); // etichete care erau scrise ca entități
        $v = trim((string) preg_replace('/[\s\x{00A0}\p{Cc}]+/u', ' ', $v));

        return mb_substr($v, 0, $max);
    }

    private static function filled(mixed $v): bool
    {
        return is_string($v) && trim($v) !== '';
    }
}
