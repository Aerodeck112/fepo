<?php

namespace App\Services\Prospecting;

/**
 * Extrage dintr-o pagină publică: numele firmei, limba, indicii de produs (cu fragmentul citat),
 * anunțuri explicite de achiziție (doar cu dată), adrese publicate și canale (formular, portal).
 * Textul paginii este tratat strict ca date: nu se urmează instrucțiuni din el.
 */
class Analyzer
{
    /** @return array{name: ?string, lang: ?string, text: string, links: array, emails: array, has_form: bool, portals: array} */
    public function parse(string $html, string $url): array
    {
        $dom = new \DOMDocument;
        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        $xp = new \DOMXPath($dom);

        $name = null;
        foreach (['//meta[@property="og:site_name"]/@content', '//title'] as $q) {
            $n = $xp->query($q)->item(0);
            if ($n && trim($n->nodeValue) !== '') {
                $name = trim(preg_split('/\s+[|–—-]\s+/u', trim($n->nodeValue))[0]);
                break;
            }
        }
        $lang = strtolower(substr((string) $xp->query('//html/@lang')->item(0)?->nodeValue, 0, 2)) ?: null;

        foreach (iterator_to_array($xp->query('//script|//style|//noscript|//template')) as $n) {
            $n->parentNode->removeChild($n);
        }
        $text = preg_replace('/\s+/u', ' ', html_entity_decode((string) $dom->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        $links = [];
        $emails = [];
        foreach ($xp->query('//a[@href]') as $a) {
            $href = trim($a->getAttribute('href'));
            if (stripos($href, 'mailto:') === 0) {
                $emails[] = strtolower(trim(explode('?', substr($href, 7))[0]));

                continue;
            }
            $links[] = ['href' => $href, 'text' => trim(preg_replace('/\s+/u', ' ', $a->textContent))];
        }
        // Adrese scrise în text, inclusiv forma uzuală „einkauf (at) firma.de”.
        $plain = preg_replace('/\s*[\[(]\s*(at|ät|@)\s*[\])]\s*/iu', '@', $text);
        preg_match_all('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i', $plain, $m);
        foreach ($m[0] as $e) {
            $emails[] = strtolower(rtrim($e, '.'));
        }

        $hasForm = $xp->query('//form[.//textarea or .//input[@type="email"]]')->length > 0;
        $portals = [];
        foreach ($links as $l) {
            foreach (config('fepo.prospecting.portal_words') as $w) {
                if (mb_stripos($l['text'].' '.$l['href'], $w) !== false) {
                    $portals[] = $l['href'];
                }
            }
        }

        return ['name' => $name, 'lang' => $lang, 'text' => $text, 'links' => $links, 'emails' => array_values(array_unique($emails)), 'has_form' => $hasForm, 'portals' => array_values(array_unique($portals))];
    }

    /** Linkurile spre paginile de contact / achiziții de pe același site. */
    public function contactLinks(array $links, string $base, Fetcher $f): array
    {
        $host = parse_url($base, PHP_URL_HOST);
        $out = [];
        foreach ($links as $l) {
            $hay = mb_strtolower($l['text'].' '.$l['href']);
            foreach (config('fepo.prospecting.contact_link_words') as $w) {
                if (str_contains($hay, $w)) {
                    $abs = strtok($f->absolute($l['href'], $base), '#');
                    if (parse_url($abs, PHP_URL_HOST) === $host) {
                        $out[] = $abs;
                    }
                    break;
                }
            }
        }

        return array_values(array_unique($out));
    }

    /** Indicii de produs: fiecare cu procesul ARGENTO GROUP potențial relevant și fragmentul observat. */
    public function evidence(string $text, string $url): array
    {
        $out = [];
        $lower = mb_strtolower($text);
        foreach (config('fepo.prospecting.process_hints') as $process => $words) {
            foreach ($words as $w) {
                $pos = $this->find($lower, $w);
                if ($pos !== null) {
                    $out[] = ['process' => $process, 'kind' => 'ipoteza', 'word' => $w, 'excerpt' => $this->around($text, $pos, mb_strlen($w)), 'url' => $url, 'published_at' => null];
                    break;
                }
            }
        }
        // Cerere activă doar cu anunț explicit și o dată în apropiere.
        foreach (config('fepo.prospecting.active_request_words') as $w) {
            $pos = $this->find($lower, $w);
            if ($pos === null) {
                continue;
            }
            $window = mb_substr($text, max(0, $pos - 200), 450);
            if ($date = $this->date($window)) {
                $out[] = ['process' => $out[0]['process'] ?? null, 'kind' => 'cerere_activa', 'word' => $w, 'excerpt' => $this->around($text, $pos, mb_strlen($w)), 'url' => $url, 'published_at' => $date];
                break;
            }
        }

        return $out;
    }

    public function industry(string $text): ?string
    {
        $lower = mb_strtolower($text);
        $best = null;
        $bestN = 0;
        foreach (config('fepo.prospecting.industries') as $key => $i) {
            $n = 0;
            foreach ($i['words'] as $w) {
                $n += substr_count($lower, $w);
            }
            if ($n > $bestN) {
                [$best, $bestN] = [$key, $n];
            }
        }

        return $best;
    }

    /** Clasifică o adresă publicată: departament (prioritar), generală sau nominală. */
    public function classify(string $email): array
    {
        $local = strtolower(strstr($email, '@', true));
        foreach (config('fepo.prospecting.department_prefixes') as $dept => $prefixes) {
            foreach ($prefixes as $p) {
                if ($local === $p || str_starts_with($local, $p.'.') || str_starts_with($local, $p.'-') || str_starts_with($local, $p)) {
                    return ['departament', $dept];
                }
            }
        }
        if (in_array($local, config('fepo.prospecting.general_prefixes'), true)) {
            return ['general', null];
        }

        return ['persoana', null];
    }

    /** Cuvintele scurte („clip”, „rfq”) trebuie să fie cuvinte întregi; cele lungi se găsesc și în compuse (Präzisionsstanzteile). */
    private function find(string $lower, string $w): ?int
    {
        if (mb_strlen($w) > 6) {
            $pos = mb_strpos($lower, $w);

            return $pos === false ? null : $pos;
        }
        if (! preg_match('/(?<![\pL\pN])'.preg_quote($w, '/').'(?![\pL\pN])/u', $lower, $m, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        return mb_strlen(substr($lower, 0, $m[0][1]));
    }

    private function around(string $text, int $pos, int $len): string
    {
        $start = max(0, $pos - 110);
        $s = mb_substr($text, $start, $len + 220);

        return ($start > 0 ? '…' : '').trim($s).'…';
    }

    private function date(string $s): ?string
    {
        if (preg_match('/\b(20\d{2})-(\d{2})-(\d{2})\b/', $s, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return "$m[1]-$m[2]-$m[3]";
        }
        if (preg_match('/\b(\d{1,2})[.\/](\d{1,2})[.\/](20\d{2})\b/', $s, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        return null;
    }
}
