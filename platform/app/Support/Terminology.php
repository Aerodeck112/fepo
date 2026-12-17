<?php

namespace App\Support;

/**
 * Terminologia românească a grupului (decizia beneficiarului, 09.12.2026): nu se scrie „sculă”;
 * unealta de presă este ștanța, iar familia de unelte de deformare la rece este „ștanțe și matrițe”.
 * Unde „sculă” însemna altceva, se folosește termenul exact (electrod, freză).
 *
 * Folosită de migrarea care actualizează conținutul existent; aceeași regulă s-a aplicat textelor sursă.
 */
class Terminology
{
    /** Formulări care cer alt cuvânt decât „ștanță”: se aplică înaintea înlocuirii generale. */
    private const PHRASES = [
        'oțelului de scule' => 'oțelului pentru ștanțe și matrițe',
        'oțel de scule' => 'oțel pentru ștanțe și matrițe',
        'scula așchietoare' => 'freza',
        'între sculă și piesă' => 'între electrod și piesă',
        'traiectoria sculei' => 'traiectoria frezei',
        'componente pentru scule' => 'componente pentru ștanțe și matrițe',
        'scule și dispozitive' => 'ștanțe, matrițe și dispozitive',
        'sculele de deformare la rece' => 'matrițele de deformare la rece',
        'sculelor de deformare la rece' => 'matrițelor de deformare la rece',
        'scule de deformare la rece' => 'matrițe de deformare la rece',
        'sunt scule pentru presă, nu matrițe' => 'lucrează pe presă și nu sunt matrițe',
        'scule de presă' => 'ștanțe și matrițe',
        'Ce scule proiectăm' => 'Ce ștanțe și matrițe proiectăm',
        'Aceste scule' => 'Aceste ștanțe și matrițe',
        'Scule pentru producția' => 'Ștanțe și matrițe pentru producția',
        'sau scule separate' => 'sau ștanțe separate',
        'orele de sculă' => 'orele de matrițerie',
        'ștanțare progresivă, scule și zincare' => 'ștanțe progresive, ștanțare și zincare',
        'Ștanță / matriță (sculă)' => 'Ștanță / matriță',
    ];

    private const WORDS = [
        'sculelor' => 'ștanțelor', 'sculele' => 'ștanțele', 'sculei' => 'ștanței', 'sculerie' => 'matrițerie',
        'sculă' => 'ștanță', 'scula' => 'ștanța', 'scule' => 'ștanțe',
    ];

    public static function ro(string $text): string
    {
        if (stripos($text, 'scul') === false) {
            return $text;
        }
        $text = strtr($text, self::PHRASES);
        // cuvinte întregi (și după un \\n scris literal în sursă); nu atinge identificatori: adrese și chei lipite cu - _ /, nici cheile 'scula' și 'sculerie' din cod
        return preg_replace_callback('/(?<![\-_\/])(?<!(?<!\\\\)\p{L})(scul(?:elor|ele|ei|erie|ă|a|e))(?![\p{L}\-_\/])/iu', function ($m) use ($text) {
            [$w, $at] = $m[1];
            if (in_array($w, ['scula', 'sculerie'], true) && $at > 0 && $text[$at - 1] === "'" && ($text[$at + strlen($w)] ?? '') === "'") {
                return $w;
            }
            $r = self::WORDS[mb_strtolower($w)];

            return mb_substr($w, 0, 1) !== mb_strtolower(mb_substr($w, 0, 1)) ? mb_strtoupper(mb_substr($r, 0, 1)).mb_substr($r, 1) : $r;
        }, $text, -1, $count, PREG_OFFSET_CAPTURE);
    }

    /** Aplică regula pe toate șirurile dintr-o structură (date de secțiune, i18n). */
    public static function walk(mixed $value): mixed
    {
        if (is_string($value)) {
            return self::ro($value);
        }
        if (is_array($value)) {
            return array_map([self::class, 'walk'], $value);
        }

        return $value;
    }
}
