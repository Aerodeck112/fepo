<?php

namespace App\Services\Crm;

use Illuminate\Support\Str;

/** Normalizări folosite la deduplicare. Valorile normalizate nu se afișează, doar se compară. */
final class Normalize
{
    /** Furnizori de email gratuit: domeniul lor nu identifică o companie. */
    public const FREE_MAIL = [
        'gmail.com', 'googlemail.com', 'yahoo.com', 'yahoo.ro', 'yahoo.de', 'yahoo.fr', 'yahoo.it', 'yahoo.co.uk', 'ymail.com',
        'hotmail.com', 'hotmail.de', 'hotmail.fr', 'hotmail.it', 'outlook.com', 'outlook.de', 'live.com', 'msn.com',
        'icloud.com', 'me.com', 'mac.com', 'aol.com', 'gmx.de', 'gmx.net', 'gmx.at', 'gmx.com', 'web.de', 't-online.de',
        'freemail.hu', 'citromail.hu', 'mail.com', 'proton.me', 'protonmail.com', 'yandex.com', 'yandex.ru', 'mail.ru',
        'abv.bg', 'libero.it', 'orange.fr', 'wanadoo.fr', 'seznam.cz', 'wp.pl', 'o2.pl', 'zoho.com', 'rdslink.ro', 'clicknet.ro',
    ];

    private const LEGAL_FORMS = ['srl', 'sa', 'sc', 'scs', 'snc', 'sca', 'pfa', 'ii', 'if', 'ra', 'gmbh', 'ag', 'kg', 'ohg', 'ug', 'mbh', 'co',
        'ltd', 'limited', 'llc', 'inc', 'plc', 'corp', 'kft', 'zrt', 'bt', 'nyrt', 'bv', 'nv', 'spa', 'sas', 'sarl', 'eurl', 'sro', 'as', 'ood', 'eood', 'ad', 'doo', 'spzoo', 'ab', 'oy', 'aps'];

    public static function name(?string $name): string
    {
        $s = strtolower(Str::ascii((string) $name));
        // „S.R.L.”, „S.A.”, „Sp. z o.o.” → forme fără puncte, ca să poată fi eliminate
        $s = preg_replace_callback('/\b(?:[a-z]\.\s?){2,}/', fn ($m) => ' '.preg_replace('/[^a-z]/', '', $m[0]).' ', $s);
        $words = array_values(array_filter(preg_split('/[^a-z0-9]+/', (string) $s), fn ($w) => $w !== ''));
        $kept = array_values(array_filter($words, fn ($w) => ! in_array($w, self::LEGAL_FORMS, true)));

        return mb_substr(implode('', $kept ?: $words), 0, 190);
    }

    /** CUI / cod TVA: majuscule, doar litere și cifre; prefixul RO este opțional în practică, deci este eliminat. */
    public static function vat(?string $vat): ?string
    {
        $v = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $vat));
        if (preg_match('/^RO(\d{2,10})$/', $v, $m)) {
            $v = $m[1];
        }

        return strlen($v) >= 2 && strlen($v) <= 20 && preg_match('/\d/', $v) ? $v : null;
    }

    public static function email(?string $email): ?string
    {
        $e = strtolower(trim((string) $email));

        return $e !== '' && filter_var($e, FILTER_VALIDATE_EMAIL) ? mb_substr($e, 0, 190) : null;
    }

    /** Doar cifre, în format internațional acolo unde se poate deduce (07… → 407…). */
    public static function phone(?string $phone): ?string
    {
        $d = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($d, '00')) {
            $d = substr($d, 2);
        } elseif (strlen($d) === 10 && $d[0] === '0') {
            $d = '40'.substr($d, 1);
        }

        return strlen($d) >= 7 && strlen($d) <= 20 ? $d : null;
    }

    /** Domeniul unui site („https://www.exemplu.ro/contact” → „exemplu.ro”). */
    public static function domain(?string $url): ?string
    {
        $u = strtolower(trim((string) $url));
        if ($u === '') {
            return null;
        }
        $host = parse_url(str_contains($u, '://') ? $u : 'http://'.$u, PHP_URL_HOST);
        $host = preg_replace('/^www\./', '', (string) $host);

        return $host !== '' && str_contains($host, '.') && preg_match('/^[a-z0-9.\-]+$/', $host) ? mb_substr($host, 0, 190) : null;
    }

    /** Domeniul adresei de email, dacă nu aparține unui furnizor gratuit. */
    public static function emailDomain(?string $email): ?string
    {
        $e = self::email($email);
        $d = $e ? substr(strrchr($e, '@'), 1) : null;

        return $d && ! in_array($d, self::FREE_MAIL, true) ? $d : null;
    }

    public static function host(?string $url): ?string
    {
        return self::domain($url);
    }

    public static function country(?string $c): ?string
    {
        $c = strtoupper(trim((string) $c));

        return preg_match('/^[A-Z]{2}$/', $c) ? $c : null;
    }
}
