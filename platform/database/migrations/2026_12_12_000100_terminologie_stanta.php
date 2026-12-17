<?php

use App\Support\Terminology;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Decizia beneficiarului (09.12.2026): în textele românești nu se scrie „sculă”, ci „ștanță” sau „matriță”.
 * Textele sursă s-au corectat; migrarea aduce la zi conținutul deja instalat (pagini, secțiuni, tehnologii,
 * companii, registru, meniuri, baza de cunoștințe a asistentului). Ofertele trimise rămân neschimbate: sunt documente emise.
 * Ghidul de cost își schimbă cheia și adresa; adresa veche trimite la cea nouă.
 */
return new class extends Migration
{
    private const TEXT = [
        'pages' => ['title', 'nav_title', 'lead', 'meta_title', 'meta_description'],
        'menu_items' => ['label'],
        'claims' => ['statement', 'notes'],
        'capabilities' => ['label', 'note'],
        'industries' => ['title', 'description'],
        'faqs' => ['question', 'answer'],
        'knowledge_entries' => ['title', 'content'],
        'media' => ['alt', 'caption'],
        'documents' => ['title', 'description'],
        'services' => ['title', 'summary', 'body'],
        'projects' => ['title', 'summary', 'body'],
    ];

    private const JSON = [
        'pages' => ['published_data'],
        'sections' => ['data'],
        'technologies' => ['i18n'],
        'companies' => ['i18n'],
        'machines' => ['i18n'],
        'media' => ['alt_i18n'],
        'settings' => ['value'], // textul din subsol și celelalte texte editabile; valorile criptate nu conțin texte publice
    ];

    public function up(): void
    {
        $fix = fn (string $s) => str_replace('{page:ghid-cost-scula}', '{page:ghid-cost-stanta}', Terminology::ro($s));

        foreach ([self::TEXT, self::JSON] as $i => $map) {
            foreach ($map as $table => $columns) {
                if (! Schema::hasTable($table)) {
                    continue;
                }
                $columns = array_values(array_filter($columns, fn ($c) => Schema::hasColumn($table, $c)));
                $query = DB::table($table)->select(array_merge(['id'], $columns))->orderBy('id');
                if ($table === 'settings') {
                    $query->where('is_encrypted', false);
                }
                foreach ($query->cursor() as $row) {
                    $changes = [];
                    foreach ($columns as $c) {
                        $v = $row->$c;
                        if (! is_string($v) || ! preg_match('/scul/i', $i ? $this->decoded($v) : $v)) {
                            continue;
                        }
                        $new = $i ? json_encode($this->walk(json_decode($v, true), $fix)) : $fix($v);
                        if ($new !== $v && $new !== false) {
                            $changes[$c] = $new;
                        }
                    }
                    if ($changes) {
                        DB::table($table)->where('id', $row->id)->update($changes);
                    }
                }
            }
        }

        \App\Models\Setting::flush();

        // ghidul de cost: cheie și adresă noi, fără „sculă”
        DB::table('pages')->where('translation_key', 'ghid-cost-scula')->update(['translation_key' => 'ghid-cost-stanta']);
        foreach (DB::table('pages')->where('slug', 'like', '%/costul-sculei-si-seria')->get() as $p) {
            $slug = str_replace('costul-sculei-si-seria', 'costul-stantei-si-seria', $p->slug);
            if (DB::table('pages')->where('locale', $p->locale)->where('slug', $slug)->exists()) {
                continue;
            }
            DB::table('pages')->where('id', $p->id)->update(['slug' => $slug]);
            $prefix = \App\Support\Locales::prefix($p->locale);
            if (Schema::hasTable('redirects') && ! DB::table('redirects')->where('from_path', $prefix.'/'.$p->slug)->exists()) {
                DB::table('redirects')->insert(['from_path' => $prefix.'/'.$p->slug, 'to_url' => $prefix.'/'.$slug, 'status_code' => 301,
                    'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
        DB::table('redirects')->where('to_url', 'like', '%/costul-sculei-si-seria')
            ->update(['to_url' => DB::raw("REPLACE(to_url, 'costul-sculei-si-seria', 'costul-stantei-si-seria')")]);
    }

    private function decoded(string $json): string
    {
        $d = json_decode($json, true);

        return is_array($d) ? json_encode($d, JSON_UNESCAPED_UNICODE) : $json;
    }

    private function walk(mixed $v, \Closure $fix): mixed
    {
        return is_string($v) ? $fix($v) : (is_array($v) ? array_map(fn ($x) => $this->walk($x, $fix), $v) : $v);
    }

    public function down(): void
    {
        // corectură de terminologie: nu se revine la „sculă”
    }
};
