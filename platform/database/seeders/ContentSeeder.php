<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Technology;
use App\Services\MediaService;
use App\Support\Locales;
use Illuminate\Database\Seeder;

/**
 * Conținutul inițial ARGENTO GROUP, în cele 7 limbi (texte în database/content/site.php).
 *
 * Fotografiile provin din captura publică a site-ului vechi (arhiva/2026-12-08-captura-publica).
 * Valorile tehnice nu sunt scrise în pagini: apar din registrul de afirmații, numai după aprobare.
 * Seeder-ul nu suprascrie conținut existent.
 */
class ContentSeeder extends Seeder
{
    private array $m = [];

    /** Cărțile de vizită digitale ale site-ului vechi (/narcis-pop, /dorin-botog), cu vCard-ul de pe vcard.link. */
    public const CARDS = [
        ['slug' => 'narcis-pop', 'name' => 'Narcis Pop', 'role' => 'Director general', 'vcard' => 'https://vcard.link/card/Dkdt.vcf', 'photo' => 'portret-narcis-pop.jpg'],
        ['slug' => 'dorin-botog', 'name' => 'Dorin Boțog', 'role' => 'Director vânzări', 'vcard' => 'https://vcard.link/card/Ddyv.vcf', 'photo' => 'portret-dorin-botog.jpg'],
    ];

    public function run(): void
    {
        if (Page::exists()) {
            $this->command?->warn('Conținutul există deja – seeder-ul nu suprascrie date.');

            return;
        }
        $this->media();
        $this->settings();
        $content = require database_path('content/site.php');
        foreach (array_keys(Locales::all()) as $loc) {
            $this->pages($loc, $content[$loc]);
            $this->menus($loc, $content[$loc]);
        }
        $this->redirects();
    }

    private function media(): void
    {
        $svc = app(MediaService::class);
        $items = [
            'stanta-progresiva' => ['Ștanță progresivă deschisă, cu banda de tablă și stațiile de lucru', 'stantare'],
            'stanta-proiect-3d' => ['Model 3D al unei ștanțe progresive, în proiectare', 'stantare'],
            'hala-prese' => ['Hala de prese pentru ștanțare', 'stantare'],
            'rulou-tabla' => ['Rulou de tablă pregătit pentru alimentarea presei', 'stantare'],
            'piese-perforate' => ['Piese metalice perforate, obținute prin ștanțare', 'stantare'],
            'linia-zincare-bai' => ['Băile liniei de zincare electrolitică ARGENTO GROUP', 'zincare'],
            'centrifuge-top-coating' => ['Centrifuge pentru top coating la piese mici', 'zincare'],
            'laborator-chimic' => ['Laboratorul chimic al liniei de zincare', 'zincare'],
            'logo-argento-alb' => ['ARGENTO GROUP', 'identitate'],  // logo-ul website 8 (alb, pentru fundal închis)
            'logo-fepo' => ['FEPO', 'identitate'],
            'logo-grup-simex' => ['Grup Simex', 'identitate'],
            'logo-elgarom-alb' => ['ELGAROM', 'identitate'],
        ];
        $altI18n = require database_path('content/media-alt.php');
        foreach ($items as $file => [$alt, $folder]) {
            $path = database_path('seed-media/'.$file.(str_starts_with($file, 'logo') ? '.png' : '.jpg'));
            if (! is_file($path)) {
                continue;
            }
            $tmp = tempnam(sys_get_temp_dir(), 'seed');
            copy($path, $tmp);
            $media = $svc->storeImage($tmp, basename($path), $folder, $alt);
            if (isset($altI18n[$file])) {
                $media->update(['alt_i18n' => $altI18n[$file]]);
            }
            $this->m[$file] = $media->id;
            @unlink($tmp);
        }
    }

    private function mid(string $key): ?int
    {
        return $this->m[$key] ?? null;
    }

    private function settings(): void
    {
        $s = [
            'company.name' => 'ARGENTO GROUP',
            // Operatorul de date (decizia beneficiarului, 08.12.2026); date din registrul public ANAF, interogat pe 08.12.2026.
            'company.legal_name' => 'GRUP SIMEX SRL',
            'company.cui' => 'RO14953210',
            'company.reg_com' => 'J26/846/2002',
            'company.legal_address' => 'Str. Mureșului nr. 1/A, sat Nazna, com. Sâncraiu de Mureș, jud. Mureș, 547526',
            'company.tagline' => 'Componente metalice: proiectare ștanțe, ștanțare progresivă, prelucrări și zincare electrolitică',
            'company.street' => 'Str. Barajului nr. 3',
            'company.city' => 'Târgu Mureș',
            'company.county' => 'Mureș',
            'company.postal_code' => null,
            'company.country' => 'RO',
            'company.phones' => [['label' => 'Birou', 'number' => '+40 265 320 083']],
            'company.emails' => [
                ['label' => 'Contact', 'email' => 'contact@argentometal.ro'],
                ['label' => 'Protecția datelor', 'email' => 'dpo@argentometal.ro'],
            ],
            'company.hours' => null,
            'company.map_query' => 'Strada Barajului 3, Târgu Mureș',
            'company.logo_id' => $this->mid('logo-argento-alb'),
            'company.logo_dark_id' => $this->mid('logo-argento-alb'),
            'group.name' => 'ARGENTO GROUP',
            'group.url' => null,
            'footer.text' => 'ARGENTO GROUP reunește Grup Simex, FEPO și ELGAROM: proiectarea ștanțelor, producția de piese metalice și zincarea electrolitică, în județul Mureș.',
            'footer.text.en' => 'ARGENTO GROUP brings together Grup Simex, FEPO and ELGAROM: tool design, metal parts production and electrolytic zinc plating, in Mureș County, Romania.',
            'footer.text.de' => 'ARGENTO GROUP vereint Grup Simex, FEPO und ELGAROM: Werkzeugkonstruktion, Metallteilefertigung und galvanische Verzinkung im Kreis Mureș, Rumänien.',
            'footer.text.hu' => 'Az ARGENTO GROUP a Grup Simexet, a FEPO-t és az ELGAROM-ot fogja össze: szerszámtervezés, fémalkatrészek gyártása és galvanikus horganyzás Maros megyében.',
            'footer.text.bg' => 'ARGENTO GROUP обединява Grup Simex, FEPO и ELGAROM: проектиране на щанцови инструменти, производство на метални детайли и електролитно поцинковане в окръг Муреш, Румъния.',
            'footer.text.it' => 'ARGENTO GROUP riunisce Grup Simex, FEPO ed ELGAROM: progettazione di stampi, produzione di pezzi metallici e zincatura elettrolitica, nel distretto di Mureș, Romania.',
            'footer.text.fr' => 'ARGENTO GROUP réunit Grup Simex, FEPO et ELGAROM : conception d\'outillage, production de pièces métalliques et zingage électrolytique, dans le département de Mureș, Roumanie.',
            // Profilurile din subsolul și din cărțile de vizită ale site-ului vechi (captura din 08.12.2026).
            'social.facebook' => 'https://www.facebook.com/profile.php?id=100087476215806',
            'social.linkedin' => 'https://www.linkedin.com/company/argento-group-romania',
            'cards.people' => self::CARDS,
            'seo.site_name' => 'ARGENTO GROUP',
            'seo.default_description' => 'Componente metalice de la desen la serie: proiectare ștanțe, ștanțare progresivă, prelucrări mecanice și zincare electrolitică. Trimiteți desenul pentru analiză tehnică.',
            'seo.default_og_image_id' => $this->mid('stanta-progresiva'),
            'notifications.recipients' => ['contact@argentometal.ro'],
            'locales.enabled' => array_keys(Locales::all()),
            'motion.enabled' => true,
            'locales.review_notice' => true,
            'claims.preview' => false, // pe staging: afișează afirmațiile nevalidate, marcate vizibil
            'ai.enabled' => false,
            'ai.model' => 'claude-opus-5-5',
            'ai.effort' => 'low',
            'ai.max_messages_per_session' => 20,
            'ai.max_requests_per_ip_hour' => 30,
            'ai.max_output_tokens' => 4000,
            'ai.daily_budget_usd' => 2,
            'ai.monthly_budget_usd' => 30,
            'ai.retention_days' => 30,
            'cookies.policy_version' => 1,
            'google.mode' => 'direct',
        ];
        foreach ($s as $k => $v) {
            Setting::put($k, $v);
        }
    }

    private function page(string $loc, string $key, string $slug, string $template, string $title, ?string $nav, ?string $lead, string $metaTitle, string $metaDesc, array $sections, int $sort): Page
    {
        $p = Page::create(['locale' => $loc, 'translation_key' => $key, 'slug' => $slug, 'template' => $template, 'title' => $title,
            'nav_title' => $nav, 'lead' => $lead, 'meta_title' => $metaTitle, 'meta_description' => $metaDesc, 'sort' => $sort,
            'is_system' => true, 'status' => 'draft']);
        foreach ($sections as $i => [$type, $data]) {
            Section::create(['page_id' => $p->id, 'type' => $type, 'sort' => $i, 'data' => $data, 'is_visible' => true]);
        }
        $p->refresh()->publish(null);

        return $p;
    }

    private function pages(string $loc, array $c): void
    {
        $h = $c['home'];
        $this->page($loc, 'home', '/', 'home', $h['title'], null, $h['lead'], $h['meta_title'], $h['meta_description'], [
            ['demo', ['technology' => 'stantare_progresiva', 'intro' => $h['demo_intro']]],
            ['rfq_entries', ['heading' => $h['rfq_h'], 'intro' => $h['rfq_intro'], 'drawing' => $h['entry_drawing'], 'design' => $h['entry_design']]],
            ['companies', ['heading' => $h['companies_h'], 'intro' => $h['companies_intro']]],
            ['technologies', ['heading' => $h['tech_h'], 'intro' => $h['tech_intro'], 'note' => $h['tech_soon']]],
        ], 0);

        $q = $c['quote'];
        $this->page($loc, 'solicita-oferta', $q['slug'], 'quote', $q['title'], $q['nav'], $q['lead'], $q['meta_title'], $q['meta_description'], [], 90);

        $k = $c['contact'];
        $this->page($loc, 'contact', $k['slug'], 'contact', $k['title'], $k['nav'], $k['lead'], $k['meta_title'], $k['meta_description'], [
            ['contact', ['heading' => '', 'intro' => '']],
            ['companies', ['heading' => $c['home']['companies_h'], 'intro' => '']],
            ['quote_short', ['heading' => $k['form_h'], 'intro' => $k['form_intro']]],
        ], 100);

        $legal = (require database_path('content/legal.php'))[$loc] ?? null;
        foreach (['privacy' => ['politica-de-confidentialitate', 200], 'cookies' => ['politica-cookies', 210]] as $part => [$key, $sort]) {
            $l = $c[$part];
            if (! isset($legal[$part])) {
                continue; // fără traducere: pagina lipsește în limba respectivă, nu se afișează alt text în locul ei
            }
            $this->page($loc, $key, $l['slug'], 'legal', $l['title'], null, null, $l['title'].' | ARGENTO GROUP', $l['meta_description'], [
                ['text', ['heading' => '', 'body' => $legal[$part]]],
            ], $sort);
        }
    }

    private function menus(string $loc, array $c): void
    {
        $stamping = Technology::byProcess('stantare_progresiva');
        $header = [];
        if ($stamping && $stamping->availableIn($loc, ['slug', 'title'])) {
            $header[] = [$stamping->tr('nav', $loc) ?: $stamping->tr('title', $loc), $stamping->url($loc)];
        }
        $header[] = [$c['menu']['contact'], $this->pageUrl('contact', $loc)];
        foreach ($header as $i => [$l, $u]) {
            MenuItem::create(['locale' => $loc, 'menu' => 'header', 'label' => $l, 'url' => $u, 'sort' => $i]);
        }
        MenuItem::create(['locale' => $loc, 'menu' => 'header', 'label' => $c['menu']['quote'], 'url' => $this->pageUrl('solicita-oferta', $loc), 'sort' => 99, 'is_button' => true]);
        foreach ([['quote', 'solicita-oferta'], ['privacy', 'politica-de-confidentialitate'], ['cookies', 'politica-cookies']] as $i => [$label, $key]) {
            if (! Page::where('translation_key', $key)->where('locale', $loc)->exists()) {
                continue; // pagina nu există în această limbă: fără link spre altă limbă
            }
            MenuItem::create(['locale' => $loc, 'menu' => 'footer', 'label' => $c['menu'][$label], 'url' => $this->pageUrl($key, $loc), 'sort' => $i]);
        }
    }

    private function pageUrl(string $key, string $loc): string
    {
        $p = Page::where('translation_key', $key)->where('locale', $loc)->firstOrFail();

        return Locales::prefix($loc).'/'.ltrim($p->slug, '/');
    }

    /**
     * Adresele vechi (Odoo, website 8) care au deja o pagină nouă echivalentă. Restul rămân în harta de migrare
     * (docs/migrare/harta-migrare.csv) până la crearea paginii țintă; nu se trimit spre prima pagină.
     */
    private function redirects(): void
    {
        $stamping = Technology::byProcess('stantare_progresiva');
        $r = [
            ['/contactus', $this->pageUrl('contact', 'ro')],
            ['/en/contactus', $this->pageUrl('contact', 'en')],
            ['/hu/contactus', $this->pageUrl('contact', 'hu')],
            ['/politica-de-cookies', $this->pageUrl('politica-cookies', 'ro')],
            ['/en/politica-de-confidentialitate', $this->pageUrl('politica-de-confidentialitate', 'en')],
        ];
        if ($stamping) {
            foreach (['/stantare-argento-group', '/stampare-metal'] as $from) {
                $r[] = [$from, $stamping->url('ro')];
            }
            foreach (['en', 'hu'] as $loc) {
                $r[] = ['/'.$loc.'/stantare-argento-group', $stamping->url($loc)];
            }
        }
        // Paginile tehnologice ale site-ului vechi (captura din 08.12.2026) duc la noile pagini, în limba lor.
        $old = [
            'proiectare_stante' => ['stante-proiectare-productie', 'matrite-personalizate'],
            'productie_piese' => ['productie-piese-metalice-cnc', 'ambutisare-metal'], // produse-stantate → Piese și aplicații (EditorialSeeder)
            'zincare_electrolitica' => ['zincare-electrolitica'],
            'prelucrari_cnc' => ['prelucrari-mecanice-prin-aschiere'],
            'electroeroziune' => ['prelucrari-metal-prin-eroziune-electrica'],
        ];
        foreach ($old as $process => $paths) {
            $t = Technology::byProcess($process);
            if (! $t || ! $t->is_published) {
                continue;
            }
            foreach ($paths as $path) {
                foreach (['ro', 'en', 'hu'] as $loc) {
                    $from = ($loc === 'ro' ? '' : '/'.$loc).'/'.$path;
                    $to = $t->url($loc);
                    if ($to && $from !== $to && ! collect($r)->contains(fn ($x) => $x[0] === $from)) {
                        $r[] = [$from, $to];
                    }
                }
            }
        }
        foreach ($r as [$from, $to]) {
            Redirect::create(['from_path' => $from, 'to_url' => $to, 'status_code' => 301]);
        }
    }
}
