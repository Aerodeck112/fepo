<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Technology;
use App\Models\Section;
use App\Models\Setting;
use App\Services\MediaService;
use App\Support\Locales;
use Illuminate\Database\Seeder;

/**
 * Paginile editoriale (brief §4): Tehnologii, Grup și cele trei companii, Capacități, Piese și aplicații (cu produsele
 * din catalog), Industrii, Proiecte, Calitate, Resurse tehnice și cele patru ghiduri, în limbile cu text disponibil.
 *
 * Textele: database/content/editorial/{limba}.php; adresele: database/content/editorial/slugs.php.
 * Idempotent: creează doar paginile, pozele, afirmațiile și redirecționările care lipsesc; nu atinge ce s-a editat în admin.
 * Meniurile se refac o singură dată pe limbă (setarea content.editorial_menus), ca modificările ulterioare din admin să rămână.
 */
class EditorialSeeder extends Seeder
{
    private const SOURCE = 'arhiva/2026-12-08-captura-publica';

    public function run(): void
    {
        if (! Page::where('slug', '/')->exists()) {
            $this->command?->warn('Lipsește conținutul de bază (ContentSeeder) – paginile editoriale nu se creează.');

            return;
        }
        $this->media();
        $this->claims();
        $slugs = require database_path('content/editorial/slugs.php');
        $created = 0;
        foreach (array_keys(Locales::all()) as $loc) {
            $file = database_path('content/editorial/'.$loc.'.php');
            if (! is_file($file)) {
                continue; // fără traducere: pagina lipsește în limba respectivă
            }
            $content = require $file;
            foreach ($slugs as $key => $s) {
                if (isset($content[$key]) && $this->page($loc, $key, $this->slug($slugs, $key, $loc), $content[$key])) {
                    $created++;
                }
            }
        }
        $this->menus();
        $this->redirects();
        $this->command?->info("Pagini editoriale create: {$created}.");
    }

    /** Adresa paginii în limba dată; subpaginile primesc prefixul părintelui („grup/fepo”). */
    private function slug(array $slugs, string $key, string $loc): string
    {
        $s = $slugs[$key];
        $own = $s[$loc] ?? $s['*'] ?? $s['ro'];

        return isset($s['parent']) ? $this->slug($slugs, $s['parent'], $loc).'/'.$own : $own;
    }

    private function page(string $loc, string $key, string $slug, array $c): bool
    {
        if (Page::where('translation_key', $key)->where('locale', $loc)->exists()) {
            return false;
        }
        if (Page::where('slug', $slug)->where('locale', $loc)->exists()) {
            $this->command?->warn("Adresa /{$loc}/{$slug} este deja folosită – pagina „{$key}” nu se creează.");

            return false;
        }
        $p = Page::create([
            'locale' => $loc, 'translation_key' => $key, 'slug' => $slug, 'template' => $c['template'] ?? 'standard',
            'title' => $c['title'], 'nav_title' => $c['nav'] ?? null, 'lead' => $c['lead'] ?? null,
            'meta_title' => $c['meta_title'] ?? null, 'meta_description' => $c['meta_description'] ?? null,
            'sort' => 20 + array_search($key, array_keys(require database_path('content/editorial/slugs.php')), true),
            'is_system' => true, 'status' => 'draft',
        ]);
        foreach ($c['sections'] ?? [] as $i => [$type, $data]) {
            Section::create(['page_id' => $p->id, 'type' => $type, 'sort' => $i, 'data' => $this->resolveMedia($data), 'is_visible' => true]);
        }
        $p->refresh()->publish(null);

        return true;
    }

    /** Câmpurile „image” se scriu în conținut ca nume de fișier; în pagină se păstrează id-ul din biblioteca media. */
    private function resolveMedia(array $data): array
    {
        foreach ($data as $k => $v) {
            if (is_array($v)) {
                $data[$k] = $this->resolveMedia($v);
            } elseif ($k === 'image' && is_string($v) && $v !== '') {
                $data[$k] = Media::where('original_name', $v)->value('id');
            }
            if ($k === 'images' && is_array($v)) { // galerie: nume de fișiere → id-uri, în aceeași ordine
                $data[$k] = array_values(array_filter(array_map(fn ($f) => is_string($f) ? Media::where('original_name', $f)->value('id') : $f, $v)));
            }
        }

        return $data;
    }

    private function media(): void
    {
        $items = [
            'papuc-de-reazem-placa' => [
                'ro' => 'Papuc de reazem din oțel zincat, în formă de U, cu tijă și placă de bază',
                'en' => 'Zinc-plated steel U-shaped post base with rod and base plate',
                'de' => 'Verzinkter U-Pfostenträger aus Stahl mit Gewindestab und Fußplatte',
                'hu' => 'Horganyzott acél U alakú oszloptalp rúddal és talplemezzel',
                'bg' => 'Поцинкована стоманена U-образна основа за колона с прът и основна плоча',
                'it' => 'Supporto per pilastri a U in acciaio zincato, con tondino e piastra di base',
                'fr' => 'Pied de poteau en U en acier zingué, avec tige et platine',
            ],
            'papuc-de-reazem-tija' => [
                'ro' => 'Papuc de reazem din oțel zincat, în formă de U, cu tijă',
                'en' => 'Zinc-plated steel U-shaped post base with rod',
                'de' => 'Verzinkter U-Pfostenträger aus Stahl mit Gewindestab',
                'hu' => 'Horganyzott acél U alakú oszloptalp rúddal',
                'bg' => 'Поцинкована стоманена U-образна основа за колона с прът',
                'it' => 'Supporto per pilastri a U in acciaio zincato, con tondino',
                'fr' => 'Pied de poteau en U en acier zingué, avec tige',
            ],
        ];
        // Fotografiile reale din arhiva site-ului vechi (dosarul ales pentru fiecare, alt în 7 limbi).
        $folders = [];
        foreach (require database_path('content/foto-arhiva.php') as $file => $f) {
            $folders[$file] = $f['folder'];
            $items[$file] = array_diff_key($f, ['folder' => 1, 'sursa' => 1]);
        }
        $svc = app(MediaService::class);
        foreach ($items as $file => $alt) {
            $path = database_path('seed-media/'.$file.'.jpg');
            if (! is_file($path) || Media::where('original_name', $file.'.jpg')->exists()) {
                continue;
            }
            $tmp = tempnam(sys_get_temp_dir(), 'seed');
            copy($path, $tmp);
            $media = $svc->storeImage($tmp, basename($path), $folders[$file] ?? 'produse', $alt['ro']);
            $media->update(['alt_i18n' => array_diff_key($alt, ['ro' => 1])]);
            @unlink($tmp);
        }
        // Logo-ul pe fundal galben (site-ul vechi) pentru fundal deschis: date structurate și autentificarea din admin.
        // Se pune doar dacă setarea are încă logo-ul alb al instalării (nu a fost schimbată din admin).
        $yellow = Media::where('original_name', 'logo-argento-galben.jpg')->value('id');
        if ($yellow && (! setting('company.logo_id') || (int) setting('company.logo_id') === (int) setting('company.logo_dark_id'))) {
            Setting::put('company.logo_id', $yellow);
        }
    }

    /**
     * Afirmațiile noi din catalogul papucilor de reazem. Tabelele (date existente pe site-ul vechi) intră aprobate, ca restul
     * afirmațiilor existente (decizia beneficiarului, 08.12.2026). Marcajul CE, agrementul ETA și comparația cu un concurent
     * cer documente justificative: rămân „de validat” și nu apar pe site până la aprobare.
     */
    private function claims(): void
    {
        $pdf = self::SOURCE.'/fisiere/www.argento-group.com/web/content/51127__q4ed839e2f3 (catalog „Papuci de reazem ARGENTO”, PDF)';
        $rows = [
            ['produs.papuci.catalog', 'Papucii de reazem ARGENTO: seriile, codurile de articol, cotele și găurile de fixare din catalog.', $pdf.'; pagina veche /papuc-de-reazem-sarcini-grele', 'aprobat',
                'Aprobare globală la decizia beneficiarului (08.12.2026); de verificat ulterior față de desenele de execuție.'],
            ['produs.papuci.ce', 'Papucii de reazem ARGENTO poartă marcaj CE.', $pdf, 'nevalidat',
                'Pentru elemente de prindere în construcții, marcajul CE cere o evaluare tehnică europeană (ETA) și o declarație de performanță. Catalogul spune că ETA nu era finalizat. De aprobat doar cu documentele.'],
            ['produs.papuci.eta', 'Pentru piața germană, papucii de reazem ARGENTO au evaluare tehnică europeană (ETA).', $pdf, 'nevalidat',
                'Catalogul vorbește despre un ETA în curs de finalizare. De aprobat doar cu numărul ETA și organismul emitent.'],
            ['produs.papuci.test-coroziune', 'Test comparativ de coroziune: produsul ARGENTO după 120 și 432 de ore față de un produs concurent după 120 și 336 de ore.', $pdf, 'nevalidat',
                'Publicitate comparativă: necesită raportul de încercare (standard, laborator, condiții) înainte de publicare.'],
        ];
        foreach ($rows as [$key, $statement, $source, $status, $notes]) {
            if (Claim::where('key', $key)->exists()) {
                continue;
            }
            $c = Claim::create(['key' => $key, 'statement' => $statement, 'source_label' => $source, 'owner_name' => 'Responsabil tehnic grup (de numit)',
                'status' => 'nevalidat', 'review_due_at' => now()->addMonths(3)->toDateString(), 'notes' => $notes]);
            if ($status === 'aprobat') {
                $c->update(['status' => 'aprobat']);
            }
        }
    }

    /** Meniul principal: secțiunile editoriale; subsolul: paginile secundare. O singură dată pe limbă, apoi meniurile rămân ale adminului. */
    private function menus(): void
    {
        $done = array_values(array_filter((array) setting('content.editorial_menus', []), 'is_string'));
        foreach (array_keys(Locales::all()) as $loc) {
            if (in_array($loc, $done, true) || ! Page::where('translation_key', 'grup')->where('locale', $loc)->exists()) {
                continue;
            }
            $done[] = $loc;
            MenuItem::where('locale', $loc)->where('menu', 'header')->where('is_button', false)->delete();
            $i = 0;
            foreach (['tehnologii', 'piese', 'industrii', 'calitate', 'grup', 'contact'] as $key) {
                if ($p = $this->published($key, $loc)) {
                    MenuItem::create(['locale' => $loc, 'menu' => 'header', 'label' => $p->nav_title ?: $p->title, 'url' => $p->path(), 'sort' => $i++]);
                }
            }
            $existing = MenuItem::where('locale', $loc)->where('menu', 'footer')->pluck('url')->all();
            MenuItem::where('locale', $loc)->where('menu', 'footer')->increment('sort', 10); // paginile noi vin înaintea politicilor
            $i = 0;
            foreach (['capacitati', 'proiecte', 'resurse'] as $key) {
                if (($p = $this->published($key, $loc)) && ! in_array($p->path(), $existing, true)) {
                    MenuItem::create(['locale' => $loc, 'menu' => 'footer', 'label' => $p->nav_title ?: $p->title, 'url' => $p->path(), 'sort' => $i++]);
                }
            }
        }
        Setting::put('content.editorial_menus', $done);
    }

    private function published(string $key, string $loc): ?Page
    {
        return Page::where('translation_key', $key)->where('locale', $loc)->where('status', 'published')->first();
    }

    /**
     * Paginile site-ului vechi (website 8) care au acum un echivalent (docs/migrare/harta-migrare.csv): paginile editoriale,
     * paginile de confirmare și aliasurile Odoo care dădeau 404 și variantele EN/HU ale aliasurilor tehnologice.
     * O redirecționare existentă nu se suprascrie: poate fi fost schimbată din admin.
     */
    private function redirects(): void
    {
        $map = [
            // /narcis-pop și /dorin-botog rămân cărți de vizită digitale (codul QR de pe cărțile tipărite): PageController::card().
            'page:grup' => ['despre-noi', 'grupsimex'],
            'page:coltar-metalic' => ['coltar-metalic'],
            // web/content/51127: catalogul PDF al papucilor; conținutul e pe pagină, PDF-ul are afirmații nevalidate (CE, ETA, coroziune)
            'page:papuci-de-reazem' => ['papuc-de-reazem-sarcini-grele', 'papuc-de-reazem-sarcini-usoare', 'web/content/51127'],
            'page:piese' => ['produse-stantate'],
            'page:resurse' => ['blog', 'definitii-argento-group'],
            'page:industrii' => ['furnizor-de-piese-ambutisate-in-domeniul-auto'],
            'page:contact' => ['contactus-thank-you', 'your-ticket-has-been-submitted'],
            'page:politica-cookies' => ['cookie-policy', 'politica-de-cookies'],
            'page:politica-de-confidentialitate' => ['politica-de-confidentialitate'],
            'tech:productie_piese' => ['productie'],
            'tech:proiectare_stante' => ['proiectare-stante'],
            'tech:stantare_progresiva' => ['stampare-metal'],
        ];
        foreach ($map as $target => $paths) {
            [$kind, $key] = explode(':', $target, 2);
            foreach (['ro', 'en', 'hu'] as $loc) {
                if ($kind === 'page') {
                    $to = $this->published($key, $loc)?->path();
                } else {
                    $t = Technology::byProcess($key);
                    $to = $t && $t->is_published && $t->tr('slug', $loc) ? parse_url($t->url($loc), PHP_URL_PATH) : null;
                }
                if (! $to) {
                    continue;
                }
                foreach ($paths as $path) {
                    $from = ($loc === 'ro' ? '' : '/'.$loc).'/'.$path;
                    if ($from === $to) {
                        continue;
                    }
                    $dest = $to.($path === 'definitii-argento-group' ? '#glosar' : '');
                    $existing = Redirect::where('from_path', $from)->first();
                    if (! $existing) {
                        Redirect::create(['from_path' => $from, 'to_url' => $dest, 'status_code' => 301]);
                    } elseif ($path === 'produse-stantate' && $existing->to_url === Technology::byProcess('productie_piese')?->url($loc)) {
                        // destinația provizorie din ContentSeeder, neschimbată din admin: harta de migrare cere Piese și aplicații
                        $existing->update(['to_url' => $dest]);
                    }
                }
            }
        }
        // Pagina de sistem Odoo nu are echivalent: 410 (harta de migrare).
        foreach (['/website/info', '/en/website/info', '/hu/website/info'] as $from) {
            if (! Redirect::where('from_path', $from)->exists()) {
                Redirect::create(['from_path' => $from, 'to_url' => '', 'status_code' => 410]);
            }
        }
    }
}
