<?php

use App\Models\Claim;
use App\Models\Media;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Technology;
use Database\Seeders\ContentSeeder;
use Database\Seeders\EditorialSeeder;
use Database\Seeders\GroupSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Verificarea de paritate cu site-ul vechi (09.12.2026), pentru instalările existente:
 * - fotografiile reale rămase în arhivă (ștanțe, fixări fotovoltaice, colțar, hala Grup Simex, zincare, conducerea);
 * - pagina „Elemente de fixare pentru panouri fotovoltaice” și cardul ei din „Piese și aplicații”;
 * - conducerea în pagina Grup, parteneri europeni și tratarea apelor la ELGAROM, sectoarele electrocasnice și
 *   echipamente industriale, cinci termeni în glosar, sudura și consultanța de proiectare în paginile tehnologiilor;
 * - cărțile de vizită digitale /narcis-pop și /dorin-botog (codul QR de pe cărțile tipărite), Facebook și LinkedIn.
 * Textele vin din database/content. O pagină cu modificări nepublicate din admin nu se atinge; o secțiune se adaugă
 * doar dacă lipsește, iar un text se înlocuiește doar dacă a rămas cel inițial.
 */
return new class extends Migration
{
    private const OLD_SECTORS = 'Sectoare vizate: industria auto, construcții, mașini agricole, echipamente electrice.';

    public function up(): void
    {
        if (! DB::table('pages')->where('slug', '/')->exists()) {
            return; // instalare nouă: seeder-ele pun tot conținutul
        }
        (new EditorialSeeder)->run(); // fotografiile, pagina nouă și redirecționările care lipsesc

        foreach (glob(database_path('content/editorial/*.php')) as $file) {
            $loc = basename($file, '.php');
            if ($loc === 'slugs') {
                continue;
            }
            $content = require $file;
            foreach (['grup', 'grup-simex', 'elgarom', 'piese', 'coltar-metalic', 'industrii', 'resurse'] as $key) {
                $page = Page::where('translation_key', $key)->where('locale', $loc)->first();
                if (! $page || $page->has_unpublished_changes || ! isset($content[$key])) {
                    continue;
                }
                $def = array_map(fn ($s) => [$s[0], $this->media($s[1])], $content[$key]['sections']);
                if ($this->$key($page, $def)) {
                    $page->refresh()->publish(null);
                }
            }
        }

        $this->technologies();
        $this->claims();
        $this->settings();
        // cărțile de vizită nu mai trimit la pagina Grup: le răspunde PageController::card()
        foreach (['', '/en', '/hu'] as $p) {
            Redirect::whereIn('from_path', [$p.'/narcis-pop', $p.'/dorin-botog'])->delete();
        }
    }

    // --- pagini ------------------------------------------------------------------------------------------

    private function grup(Page $page, array $def): bool
    {
        $portrait = Media::where('original_name', 'portret-narcis-pop.jpg')->value('id');
        if (! $portrait || $this->sections($page)->contains(fn ($s) => $s->type === 'cards' && in_array($portrait, array_column($s->data['items'] ?? [], 'image')))) {
            return false;
        }
        $new = collect($def)->first(fn ($d) => $d[0] === 'cards' && in_array($portrait, array_column($d[1]['items'] ?? [], 'image')));

        return $new && $this->insertBefore($page, 'features', $new);
    }

    private function grupSimex(Page $page, array $def): bool
    {
        if ($this->sections($page)->contains('type', 'photo_band')) {
            return false;
        }
        $new = collect($def)->first(fn ($d) => $d[0] === 'photo_band');

        return $new && ! empty($new[1]['image']) && $this->insertBefore($page, 'cta', $new);
    }

    private function elgarom(Page $page, array $def): bool
    {
        $body = collect($def)->first(fn ($d) => $d[0] === 'company')[1]['body'] ?? '';
        $old = preg_replace('/\n\n[^\n]+$/u', '', $body); // textul inițial, fără paragraful adăugat
        $s = $this->sections($page)->first(fn ($s) => $s->type === 'company');
        if (! $s || $body === '' || ($s->data['body'] ?? null) !== $old) {
            return false;
        }
        $s->update(['data' => array_merge($s->data, ['body' => $body])]);

        return true;
    }

    private function piese(Page $page, array $def): bool
    {
        $s = $this->sections($page)->first(fn ($s) => $s->type === 'cards' && in_array('{page:coltar-metalic}', array_column($s->data['items'] ?? [], 'url')));
        $d = collect($def)->first(fn ($d) => $d[0] === 'cards' && in_array('{page:fixari-fotovoltaice}', array_column($d[1]['items'] ?? [], 'url')));
        if (! $s || ! $d) {
            return false;
        }
        $items = $s->data['items'];
        $changed = false;
        foreach ($items as $i => $item) {
            if (($item['url'] ?? '') === '{page:coltar-metalic}' && ($item['illus'] ?? '') === 'corner-bracket' && empty($item['image'])) {
                $items[$i]['image'] = Media::where('original_name', 'coltar-metalic.jpg')->value('id');
                unset($items[$i]['illus']);
                $changed = true;
            }
        }
        if (! in_array('{page:fixari-fotovoltaice}', array_column($items, 'url'))) {
            $fv = collect($d[1]['items'])->firstWhere('url', '{page:fixari-fotovoltaice}');
            $at = array_search('{page:coltar-metalic}', array_column($items, 'url'));
            array_splice($items, $at + 1, 0, [$fv]);
            $changed = true;
        }
        if ($changed) {
            $s->update(['data' => array_merge($s->data, ['items' => array_values($items)])]);
        }

        return $changed;
    }

    private function coltarMetalic(Page $page, array $def): bool
    {
        $s = $this->sections($page)->first(fn ($s) => $s->type === 'intro' && ($s->data['illus'] ?? '') === 'corner-bracket' && empty($s->data['image']));
        $id = Media::where('original_name', 'coltar-metalic.jpg')->value('id');
        if (! $s || ! $id) {
            return false;
        }
        $data = array_merge($s->data, ['image' => $id]);
        unset($data['illus']);
        $s->update(['data' => $data]);

        return true;
    }

    private function industrii(Page $page, array $def): bool
    {
        $s = $this->sections($page)->first(fn ($s) => $s->type === 'cards' && ($s->data['claim'] ?? '') === 'stantare.sectoare-vizate');
        $d = collect($def)->first(fn ($d) => $d[0] === 'cards' && ($d[1]['claim'] ?? '') === 'stantare.sectoare-vizate');
        if (! $s || ! $d) {
            return false;
        }
        $have = array_column($s->data['items'] ?? [], 'url');
        $titles = array_column($s->data['items'] ?? [], 'title');
        $add = array_values(array_filter($d[1]['items'], fn ($i) => in_array($i['illus'] ?? '', ['icon-press', 'icon-die'], true) && ! in_array($i['title'], $titles, true)));
        if (! $add) {
            return false;
        }
        $s->update(['data' => array_merge($s->data, ['items' => array_merge($s->data['items'] ?? [], $add)])]);

        return true;
    }

    private function resurse(Page $page, array $def): bool
    {
        $s = $this->sections($page)->first(fn ($s) => $s->type === 'glossary');
        $d = collect($def)->first(fn ($d) => $d[0] === 'glossary');
        if (! $s || ! $d) {
            return false;
        }
        $items = $s->data['items'] ?? [];
        $terms = array_column($items, 'term');
        $new = array_values(array_filter(array_slice($d[1]['items'], 23, 5), fn ($i) => ! in_array($i['term'], $terms, true)));
        if (! $new) {
            return false;
        }
        array_splice($items, min(23, count($items)), 0, $new);
        $s->update(['data' => array_merge($s->data, ['items' => $items])]);

        return true;
    }

    public function __call($name, $args)
    {
        return match ($name) {
            'grup-simex' => $this->grupSimex(...$args),
            'coltar-metalic' => $this->coltarMetalic(...$args),
            default => throw new BadMethodCallException($name),
        };
    }

    private function sections(Page $page)
    {
        return Section::where('page_id', $page->id)->orderBy('sort')->get();
    }

    private function insertBefore(Page $page, string $type, array $new): bool
    {
        $before = $this->sections($page)->firstWhere('type', $type);
        $sort = $before ? $before->sort : ((int) Section::where('page_id', $page->id)->max('sort') + 1);
        Section::where('page_id', $page->id)->where('sort', '>=', $sort)->increment('sort');
        Section::create(['page_id' => $page->id, 'type' => $new[0], 'sort' => $sort, 'data' => $new[1], 'is_visible' => true]);

        return true;
    }

    /** Nume de fișiere din conținut („image”, „images”) → id-uri din biblioteca media. */
    private function media(array $data): array
    {
        foreach ($data as $k => $v) {
            if ($k === 'image' && is_string($v) && $v !== '') {
                $data[$k] = Media::where('original_name', $v)->value('id');
            } elseif ($k === 'images' && is_array($v)) {
                $data[$k] = array_values(array_filter(array_map(fn ($f) => Media::where('original_name', $f)->value('id'), $v)));
            } elseif (is_array($v)) {
                $data[$k] = $this->media($v);
            }
        }

        return $data;
    }

    // --- tehnologii, registru, setări --------------------------------------------------------------------

    private function technologies(): void
    {
        foreach (['productie-piese', 'proiectare-stante'] as $key) {
            $t = Technology::where('key', $key)->first();
            if (! $t) {
                continue;
            }
            $src = require database_path('content/'.$key.'.php');
            $i18n = $t->i18n;
            $changed = false;
            foreach ($src as $loc => $c) {
                $body = $c['answers']['parts']['body'] ?? null;
                $add = $body ? preg_replace('/^.*\n\n/su', '', $body) : null; // ultimul paragraf: adăugirea
                $cur = $i18n[$loc]['answers']['parts']['body'] ?? null;
                if ($add && is_string($cur) && ! str_contains($cur, $add)) {
                    $i18n[$loc]['answers']['parts']['body'] = $cur."\n\n".$add;
                    $changed = true;
                }
            }
            if ($changed) {
                $t->update(['i18n' => $i18n]);
            }
        }
    }

    private function claims(): void
    {
        Claim::where('key', 'stantare.sectoare-vizate')->where('statement', self::OLD_SECTORS)->update(['statement' => GroupSeeder::SECTOARE]);
        foreach (GroupSeeder::CLAIMS_PARITATE as [$key, $statement, $src, $url]) {
            Claim::firstOrCreate(['key' => $key], [
                'statement' => $statement, 'source_label' => 'Site-ul vechi argento-group.com, arhiva/2026-12-08-captura-publica/texte/www.argento-group.com/'.$src,
                'source_url' => $url, 'owner_name' => 'Responsabil tehnic grup (de numit)', 'status' => 'aprobat',
                'review_due_at' => now()->addMonths(3)->toDateString(),
                'notes' => 'Preluat la verificarea de paritate cu site-ul vechi (09.12.2026). Aprobare globală la decizia beneficiarului (08.12.2026); de verificat ulterior.',
            ]);
        }
    }

    private function settings(): void
    {
        foreach (['social.facebook' => 'https://www.facebook.com/profile.php?id=100087476215806',
            'social.linkedin' => 'https://www.linkedin.com/company/argento-group-romania',
            'cards.people' => ContentSeeder::CARDS] as $k => $v) {
            if (! setting($k)) {
                Setting::put($k, $v);
            }
        }
        Setting::flush();
    }

    public function down(): void
    {
        // conținut adăugat: se poate edita sau retrage din admin
    }
};
