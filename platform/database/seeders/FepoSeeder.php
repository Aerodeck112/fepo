<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Faq;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Project;
use App\Models\Redirect;
use App\Models\Section;
use App\Models\Setting;
use App\Services\MediaService;
use Illuminate\Database\Seeder;

/**
 * Conținutul inițial FEPO, în română (limba principală).
 *
 * Sursa textelor: site-ul vechi fepo.ro, arhivat în legacy-backup/ (17.12.2026); formulările au fost corectate și
 * reorganizate, fără a adăuga afirmații tehnice sau comerciale. Explicațiile generale despre ștanțare sunt
 * cunoștințe de inginerie, nu promisiuni despre capacitățile FEPO.
 * Ce nu există pe site-ul vechi (date juridice, utilaje, certificări, toleranțe, clienți) rămâne gol și se
 * completează din administrare. Celelalte limbi se activează din administrare, după traducere validată.
 * Seeder-ul nu suprascrie conținut existent.
 */
class FepoSeeder extends Seeder
{
    private array $m = [];

    public function run(): void
    {
        if (Page::exists()) {
            $this->command?->warn('Conținutul există deja – seeder-ul nu suprascrie date.');

            return;
        }
        $this->media();
        $this->settings();
        $this->companies();
        $this->projects();
        $this->faqs();
        $c = require database_path('content/fepo.php');
        foreach ($c['pages'] as $i => $p) {
            $this->page($p, $i * 10);
        }
        $this->menus($c['menu']);
        foreach ($c['redirects'] as [$from, $to]) {
            Redirect::create(['from_path' => $from, 'to_url' => $to, 'status_code' => 301]);
        }
    }

    private function media(): void
    {
        $svc = app(MediaService::class);
        foreach (require database_path('content/fepo-media.php') as $file => [$alt, $folder]) {
            $path = database_path('seed-media/'.$file);
            if (! is_file($path)) {
                continue;
            }
            $tmp = tempnam(sys_get_temp_dir(), 'seed');
            copy($path, $tmp);
            $this->m[pathinfo($file, PATHINFO_FILENAME)] = $svc->storeImage($tmp, $file, $folder, $alt)->id;
            @unlink($tmp);
        }
    }

    private function mid(?string $key): ?int
    {
        return $key ? ($this->m[$key] ?? null) : null;
    }

    private function settings(): void
    {
        $s = [
            'company.name' => 'FEPO',
            'company.descriptor' => 'steel engineering',
            // Datele juridice nu apar pe site-ul vechi: se completează la instalare sau din administrare.
            'company.legal_name' => null,
            'company.cui' => null,
            'company.reg_com' => null,
            'company.legal_address' => null,
            'company.tagline' => 'Proiectare și fabricare de ștanțe și matrițe',
            'company.street' => 'Str. Barajului nr. 3',
            'company.city' => 'Târgu Mureș',
            'company.county' => 'Mureș',
            'company.postal_code' => '540191',
            'company.country' => 'RO',
            'company.phones' => [['label' => 'Telefon', 'number' => '0756 73 75 57']],
            'company.emails' => [['label' => 'Birou', 'email' => 'office@fepo.ro']],
            'company.hours' => null,
            'company.map_query' => 'Strada Barajului 3, Târgu Mureș',
            'company.logo_id' => $this->mid('logo-fepo'),
            'company.logo_dark_id' => $this->mid('logo-fepo'),
            'company.symbol_id' => $this->mid('simbol-fepo'),
            'group.name' => 'Argento Group',
            'group.url' => 'https://www.argento-group.com/',
            'group.logo_id' => $this->mid('logo-argento-alb'),
            'footer.text' => 'FEPO proiectează și fabrică ștanțe și matrițe la Târgu Mureș. Membru Argento Group.',
            'seo.site_name' => 'FEPO',
            'seo.default_description' => 'FEPO proiectează și fabrică ștanțe și matrițe pentru producția de piese metalice. Analiză tehnică, proiectare, execuție și testare, la Târgu Mureș.',
            'seo.default_og_image_id' => $this->mid('stanta-progresiva-elemente-metalice-izometric'),
            'notifications.recipients' => ['office@fepo.ro'],
            'locales.enabled' => ['ro'],
            'locales.review_notice' => false, // nu există traduceri; avertismentul se activează când se adaugă o limbă
            'motion.enabled' => true,
            'lab.enabled' => true,
            'claims.preview' => false,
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

    /** Companiile grupului, cu rolul confirmat în proiectul Argento Group (08.12.2026) și pe site-urile lor. */
    private function companies(): void
    {
        $rows = [
            ['fepo', 'FEPO', 'https://www.fepo.ro/', 'logo-fepo', 'Proiectare și fabricare de ștanțe și matrițe', 'Analizează piesa, stabilește soluția tehnologică, proiectează și construiește ștanța sau matrița.'],
            ['grup-simex', 'Grup Simex', 'https://www.argento-group.com/', 'logo-grup-simex', 'Producție de componente metalice', 'Ștanțare progresivă și prelucrări mecanice: piesele se produc în serie cu sculele proiectate în grup.'],
            ['elgarom', 'ELGAROM', 'https://www.elgarom.ro/', 'logo-elgarom-alb', 'Tratamente de suprafață', 'Zincare electrolitică pe dispozitive și în tamburi, pentru protecția anticorozivă a pieselor.'],
        ];
        foreach ($rows as $i => [$key, $name, $url, $logo, $role, $summary]) {
            Company::create(['key' => $key, 'name' => $name, 'website' => $url, 'is_published' => true,
                'in_hub' => true, 'sort' => $i * 10, 'i18n' => ['ro' => ['role' => $role, 'summary' => $summary]]]);
        }
    }

    /** Proiectele de pe pagina „Proiecte” a site-ului vechi: doar titlu și fotografie, fără client și fără date tehnice. */
    private function projects(): void
    {
        $rows = [
            ['Ștanță progresivă Balama 100', 'stanta-progresiva-balama-100', 'Ștanță progresivă pentru reperul „Balama 100”.', ['stanta-progresiva-balama-100']],
            ['Matriță asamblat Balama 100', 'matrita-asamblat-balama-100', 'Matriță pentru asamblarea reperului „Balama 100”.', ['matrita-asamblat-balama-100']],
            ['Ștanță progresivă de perforare și debitare 50z – 50 (2) – 75z', 'stanta-progresiva-perforare-debitare', 'Ștanță progresivă pentru perforare și debitare.', ['stanta-progresiva-perforare-debitare']],
            ['Ștanță de perforare și debitare cu pastile interschimbabile', 'stanta-perforare-debitare-pastile-interschimbabile', 'Ștanță complexă de perforare și debitare, cu pastile interschimbabile.', ['stanta-perforare-debitare-pastile']],
            ['Ștanțe progresive pentru elemente metalice', 'stante-progresive-elemente-metalice', 'Ștanțe progresive pentru elemente metalice.', ['stanta-progresiva-elemente-metalice-izometric', 'stanta-progresiva-elemente-metalice']],
        ];
        foreach ($rows as $i => [$title, $slug, $summary, $imgs]) {
            Project::create(['locale' => 'ro', 'translation_key' => $slug, 'title' => $title, 'slug' => $slug, 'summary' => $summary,
                'body' => null, 'cover_id' => $this->mid($imgs[0]), 'gallery' => array_values(array_filter(array_map(fn ($k) => $this->mid($k), $imgs))),
                'is_published' => true, 'sort' => $i * 10]);
        }
    }

    private function faqs(): void
    {
        foreach ((require database_path('content/fepo.php'))['faqs'] as $cat => $items) {
            foreach ($items as $i => [$q, $a]) {
                Faq::create(['locale' => 'ro', 'category' => $cat, 'question' => $q, 'answer' => $a, 'is_published' => true, 'sort' => $i * 10]);
            }
        }
    }

    private function page(array $p, int $sort): void
    {
        $page = Page::create(['locale' => 'ro', 'translation_key' => $p['key'], 'slug' => $p['slug'], 'template' => $p['template'] ?? 'page',
            'title' => $p['title'], 'nav_title' => $p['nav'] ?? null, 'lead' => $p['lead'] ?? null, 'meta_title' => $p['meta_title'],
            'meta_description' => $p['meta_description'], 'sort' => $sort, 'is_system' => true, 'status' => 'draft',
            'og_image_id' => $this->mid($p['image'] ?? null), 'noindex' => $p['noindex'] ?? false]);
        foreach ($p['sections'] ?? [] as $i => [$type, $data]) {
            array_walk_recursive($data, function (&$v, $k) {
                if ($k === 'image' && is_string($v)) {
                    $v = $this->mid($v);
                }
            });
            if (isset($data['images'])) {
                $data['images'] = array_values(array_filter(array_map(fn ($k) => $this->mid($k), $data['images'])));
            }
            Section::create(['page_id' => $page->id, 'type' => $type, 'sort' => $i, 'data' => $data, 'is_visible' => true]);
        }
        $page->refresh()->publish(null);
    }

    private function menus(array $menu): void
    {
        foreach ($menu as $name => $items) {
            foreach ($items as $i => $it) {
                MenuItem::create(['locale' => 'ro', 'menu' => $name, 'label' => $it[0], 'url' => $it[1], 'sort' => $i, 'is_button' => $it[2] ?? false]);
            }
        }
    }
}
