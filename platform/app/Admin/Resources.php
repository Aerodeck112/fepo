<?php

namespace App\Admin;

use App\Models;

/**
 * Declarative admin resources. Each entry drives list, form, validation and permissions.
 * Field types: text, textarea, markdown, number, select, checkbox, media, media_multi, file, date, url, slug.
 */
class Resources
{
    public static function all(): array
    {
        $sort = ['name' => 'sort', 'label' => 'Ordine', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:9999', 'hint' => 'Număr mic = mai sus în listă.'];
        $pub = fn ($label = 'Publicat pe site') => ['name' => 'is_published', 'label' => $label, 'type' => 'checkbox'];

        return [
            'services' => [
                'model' => Models\Service::class, 'label' => 'Servicii', 'singular' => 'serviciu', 'perm' => 'content',
                'columns' => ['title' => 'Titlu', 'slug' => 'Adresă', 'is_published' => 'Publicat'], 'search' => ['title', 'summary'], 'order' => 'sort',
                'public' => fn ($m) => service_url($m),
                'fields' => [
                    ['name' => 'title', 'label' => 'Titlu', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    ['name' => 'slug', 'label' => 'Adresă URL', 'type' => 'slug', 'from' => 'title', 'rules' => 'nullable|string|max:120|regex:/^[a-z0-9\-]+$/', 'hint' => 'Doar litere mici, cifre și cratime. Se generează din titlu dacă rămâne gol.'],
                    ['name' => 'summary', 'label' => 'Rezumat', 'type' => 'textarea', 'rules' => 'nullable|string|max:400'],
                    ['name' => 'body', 'label' => 'Conținut', 'type' => 'markdown', 'rules' => 'nullable|string|max:20000'],
                    ['name' => 'image_id', 'label' => 'Imagine', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
                    $pub(), $sort,
                ],
            ],
            'capabilities' => [
                'model' => Models\Capability::class, 'label' => 'Capacități tehnice', 'singular' => 'capacitate', 'perm' => 'content',
                'columns' => ['label' => 'Denumire', 'value' => 'Valoare', 'unit' => 'UM', 'is_confirmed' => 'Confirmat', 'show_on_home' => 'Pe Acasă'], 'search' => ['label', 'value', 'group'], 'order' => 'sort',
                'intro' => 'Pe site apar doar valorile marcate „Confirmat”, cu sursă. Valorile lipsă rămân aici ca listă de completat și nu se publică.',
                'fields' => [
                    ['name' => 'label', 'label' => 'Denumire', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    ['name' => 'value', 'label' => 'Valoare', 'type' => 'text', 'rules' => 'nullable|string|max:190|required_if:is_confirmed,1', 'hint' => 'Pentru gabaritul pe dispozitiv folosiți formatul „1900 × 1200 × 450”.'],
                    ['name' => 'unit', 'label' => 'Unitate de măsură', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                    ['name' => 'source', 'label' => 'Sursa informației', 'type' => 'text', 'rules' => 'nullable|string|max:190|required_if:is_confirmed,1', 'hint' => 'Obligatorie pentru valorile confirmate (ex. „Fișa tehnică a liniei, rev. 2026”).'],
                    ['name' => 'note', 'label' => 'Notă publică', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
                    ['name' => 'group', 'label' => 'Grup', 'type' => 'text', 'rules' => 'required|string|max:60'],
                    ['name' => 'key', 'label' => 'Cheie tehnică', 'type' => 'text', 'rules' => 'nullable|string|max:60|regex:/^[a-z0-9_]+$/', 'hint' => '„rack_envelope” și „barrel_load” alimentează desenul de gabarit.'],
                    ['name' => 'is_confirmed', 'label' => 'Confirmat – poate fi publicat', 'type' => 'checkbox'],
                    ['name' => 'show_on_home', 'label' => 'Afișat în primul ecran de pe Acasă', 'type' => 'checkbox'],
                    $sort,
                ],
            ],
            'industries' => [
                'model' => Models\Industry::class, 'label' => 'Aplicații și industrii', 'singular' => 'industrie', 'perm' => 'content',
                'columns' => ['title' => 'Denumire', 'is_published' => 'Publicat'], 'search' => ['title'], 'order' => 'sort',
                'intro' => 'Publicați doar industriile pe care Elgarom le deservește efectiv. Exemplele inițiale sunt nepublicate.',
                'fields' => [
                    ['name' => 'title', 'label' => 'Denumire', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    ['name' => 'description', 'label' => 'Descriere', 'type' => 'textarea', 'rules' => 'nullable|string|max:800'],
                    ['name' => 'image_id', 'label' => 'Imagine', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
                    $pub(), $sort,
                ],
            ],
            'projects' => [
                'model' => Models\Project::class, 'label' => 'Proiecte', 'singular' => 'proiect', 'perm' => 'content',
                'columns' => ['title' => 'Titlu', 'client' => 'Client', 'is_published' => 'Publicat'], 'search' => ['title', 'client'], 'order' => 'sort',
                'public' => fn ($m) => project_url($m),
                'fields' => [
                    ['name' => 'title', 'label' => 'Titlu', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    ['name' => 'slug', 'label' => 'Adresă URL', 'type' => 'slug', 'from' => 'title', 'rules' => 'nullable|string|max:120|regex:/^[a-z0-9\-]+$/'],
                    ['name' => 'client', 'label' => 'Client', 'type' => 'text', 'rules' => 'nullable|string|max:160'],
                    ['name' => 'client_consent', 'label' => 'Clientul a fost de acord cu publicarea numelui', 'type' => 'checkbox', 'hint' => 'Fără acord, numele clientului nu apare pe site.'],
                    ['name' => 'summary', 'label' => 'Rezumat', 'type' => 'textarea', 'rules' => 'nullable|string|max:400'],
                    ['name' => 'body', 'label' => 'Descriere', 'type' => 'markdown', 'rules' => 'nullable|string|max:20000'],
                    ['name' => 'cover_id', 'label' => 'Imagine principală', 'type' => 'media', 'rules' => 'nullable|integer|exists:media,id'],
                    ['name' => 'gallery', 'label' => 'Galerie', 'type' => 'media_multi', 'rules' => 'nullable|array|max:40', 'item_rules' => 'integer|exists:media,id'],
                    $pub(), $sort,
                ],
            ],
            'documents' => [
                'model' => Models\Document::class, 'label' => 'Calitate și documente', 'singular' => 'document', 'perm' => 'content',
                'columns' => ['title' => 'Titlu', 'category' => 'Categorie', 'valid_until' => 'Valabil până la', 'is_public' => 'Public'], 'search' => ['title'], 'order' => 'sort',
                'intro' => 'Documentele sunt stocate privat. Doar cele marcate „Public” pot fi descărcate de pe site.',
                'fields' => [
                    ['name' => 'title', 'label' => 'Titlu', 'type' => 'text', 'rules' => 'required|string|max:190'],
                    ['name' => 'description', 'label' => 'Descriere', 'type' => 'textarea', 'rules' => 'nullable|string|max:600'],
                    ['name' => 'category', 'label' => 'Categorie', 'type' => 'select', 'options' => ['certificat' => 'Certificat', 'fisa_tehnica' => 'Fișă tehnică', 'politica' => 'Politică', 'document' => 'Alt document'], 'rules' => 'required|in:certificat,fisa_tehnica,politica,document'],
                    ['name' => 'file', 'label' => 'Fișier (PDF, JPG, PNG)', 'type' => 'file', 'rules' => 'nullable|file|max:20480'],
                    ['name' => 'valid_until', 'label' => 'Valabil până la', 'type' => 'date', 'rules' => 'nullable|date'],
                    ['name' => 'is_public', 'label' => 'Public (descărcabil de pe site)', 'type' => 'checkbox'],
                    $sort,
                ],
            ],
            'faqs' => [
                'model' => Models\Faq::class, 'label' => 'Întrebări frecvente', 'singular' => 'întrebare', 'perm' => 'content',
                'columns' => ['question' => 'Întrebare', 'category' => 'Categorie', 'is_published' => 'Publicat'], 'search' => ['question', 'answer'], 'order' => 'sort',
                'fields' => [
                    ['name' => 'question', 'label' => 'Întrebare', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'answer', 'label' => 'Răspuns', 'type' => 'markdown', 'rules' => 'required|string|max:4000'],
                    ['name' => 'category', 'label' => 'Categorie', 'type' => 'text', 'rules' => 'required|string|max:60'],
                    $pub(), $sort,
                ],
            ],
            'menu_items' => [
                'model' => Models\MenuItem::class, 'label' => 'Meniuri', 'singular' => 'element de meniu', 'perm' => 'content',
                'columns' => ['menu' => 'Meniu', 'label' => 'Text', 'url' => 'Link', 'is_visible' => 'Vizibil'], 'search' => ['label', 'url'], 'order' => 'sort', 'filter' => ['menu' => ['header' => 'Antet', 'footer' => 'Subsol']],
                'fields' => [
                    ['name' => 'menu', 'label' => 'Meniu', 'type' => 'select', 'options' => ['header' => 'Antet', 'footer' => 'Subsol'], 'rules' => 'required|in:header,footer'],
                    ['name' => 'label', 'label' => 'Text', 'type' => 'text', 'rules' => 'required|string|max:80'],
                    ['name' => 'url', 'label' => 'Link', 'type' => 'url', 'rules' => ['required', 'string', 'max:500', 'regex:/^(https?:\/\/|\/|mailto:|tel:|#)/'], 'hint' => 'Ex. /servicii, /de/leistungen sau https://… – folosiți adresa paginii în limba meniului.'],
                    ['name' => 'is_button', 'label' => 'Afișat ca buton', 'type' => 'checkbox'],
                    ['name' => 'is_visible', 'label' => 'Vizibil', 'type' => 'checkbox'],
                    $sort,
                ],
            ],
            'redirects' => [
                'model' => Models\Redirect::class, 'label' => 'Redirect-uri', 'singular' => 'redirect', 'perm' => 'seo',
                'columns' => ['from_path' => 'De la', 'to_url' => 'Către', 'status_code' => 'Cod', 'hits' => 'Accesări', 'is_active' => 'Activ'], 'search' => ['from_path', 'to_url'], 'order' => 'from_path',
                'intro' => 'Redirect-urile se aplică doar adreselor care nu există pe site. 301 = mutat permanent, 410 = eliminat.',
                'fields' => [
                    ['name' => 'from_path', 'label' => 'Adresa veche', 'type' => 'text', 'rules' => ['required', 'string', 'max:500', 'regex:/^\//'], 'hint' => 'Începe cu /, fără domeniu. Ex. /despre-noi'],
                    ['name' => 'to_url', 'label' => 'Adresa nouă', 'type' => 'url', 'rules' => ['nullable', 'required_unless:status_code,410', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)/']],
                    ['name' => 'status_code', 'label' => 'Tip', 'type' => 'select', 'options' => ['301' => '301 – mutat permanent', '302' => '302 – temporar', '410' => '410 – eliminat'], 'rules' => 'required|in:301,302,410'],
                    ['name' => 'is_active', 'label' => 'Activ', 'type' => 'checkbox'],
                ],
            ],
            'claims' => [
                'model' => Models\Claim::class, 'label' => 'Registrul afirmațiilor', 'singular' => 'afirmație', 'perm' => 'claims', 'localized' => false,
                'columns' => ['key' => 'Cheie', 'statement' => 'Afirmație', 'status' => 'Stare', 'owner_name' => 'Responsabil', 'review_due_at' => 'Revizie'], 'search' => ['key', 'statement', 'source_label', 'notes'], 'order' => 'key',
                'filter' => ['status' => Models\Claim::STATUSES],
                'intro' => 'Orice valoare tehnică sau comercială (capacități, toleranțe, vechime, certificări, clienți, sectoare) apare pe site doar cu starea „Aprobat” și cu data de revizie neexpirată. Aprobarea se înregistrează cu numele dumneavoastră și data.',
                'fields' => [
                    ['name' => 'key', 'label' => 'Cheie', 'type' => 'text', 'rules' => 'required|string|max:120|regex:/^[a-z0-9.\-_]+$/', 'hint' => 'Ex. stantare.prese. Folosită de pagini pentru a afișa valoarea.'],
                    ['name' => 'statement', 'label' => 'Afirmația, cum apare public', 'type' => 'textarea', 'rules' => 'required|string|max:1000'],
                    ['name' => 'value', 'label' => 'Valoare', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                    ['name' => 'unit', 'label' => 'Unitate', 'type' => 'text', 'rules' => 'nullable|string|max:30'],
                    ['name' => 'source_label', 'label' => 'Sursa', 'type' => 'text', 'rules' => 'required|string|max:255', 'hint' => 'Document, fișă tehnică, certificat (titular, domeniu, valabilitate) sau persoana care confirmă.'],
                    ['name' => 'source_url', 'label' => 'Link sursă', 'type' => 'url', 'rules' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)/']],
                    ['name' => 'owner_name', 'label' => 'Responsabil de validare', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                    ['name' => 'status', 'label' => 'Stare', 'type' => 'select', 'options' => Models\Claim::STATUSES, 'rules' => 'required|in:'.implode(',', array_keys(Models\Claim::STATUSES))],
                    ['name' => 'review_due_at', 'label' => 'Data de revizie', 'type' => 'date', 'rules' => 'nullable|date|required_if:status,aprobat', 'hint' => 'După această dată valoarea dispare de pe site până la o nouă confirmare.'],
                    ['name' => 'notes', 'label' => 'Note interne', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
                ],
            ],
            'rfq_routes' => [
                'model' => Models\RfqRoute::class, 'label' => 'Rutare cereri', 'singular' => 'rută', 'perm' => 'routing', 'localized' => false,
                'columns' => ['technology_id' => 'Tehnologie', 'delivery_country' => 'Țară livrare', 'company_id' => 'Companie', 'user_id' => 'Responsabil', 'notify_email' => 'Notificare', 'is_active' => 'Activă'], 'search' => ['notify_email', 'delivery_country'], 'order' => 'priority',
                'intro' => 'Fiecare cerere primește compania și responsabilul din cea mai specifică rută activă: tehnologie + țară, apoi tehnologie, apoi țară, apoi ruta implicită (fără tehnologie și fără țară). La egalitate câștigă prioritatea mai mică.',
                'fields' => [
                    ['name' => 'technology_id', 'label' => 'Tehnologie', 'type' => 'select', 'options' => ['' => '– oricare –'] + self::options(Models\Technology::class, fn ($t) => $t->tr('title', 'ro') ?? $t->key), 'rules' => 'nullable|integer|exists:technologies,id'],
                    ['name' => 'delivery_country', 'label' => 'Țara de livrare', 'type' => 'select', 'options' => ['' => '– oricare –'] + array_combine(config('fepo.delivery_countries', []), config('fepo.delivery_countries', [])), 'rules' => 'nullable|string|size:2'],
                    ['name' => 'company_id', 'label' => 'Compania responsabilă', 'type' => 'select', 'options' => self::options(Models\Company::class, fn ($c) => $c->name), 'rules' => 'required|integer|exists:companies,id'],
                    ['name' => 'user_id', 'label' => 'Inginer / responsabil', 'type' => 'select', 'options' => ['' => '– fără (doar notificare) –'] + self::options(Models\User::class, fn ($u) => $u->name.' ('.(Models\User::ROLE_LABELS[$u->role] ?? $u->role).')'), 'rules' => 'nullable|integer|exists:users,id'],
                    ['name' => 'notify_email', 'label' => 'Email de notificare', 'type' => 'text', 'rules' => 'nullable|email:rfc|max:190', 'hint' => 'Gol = destinatarii generali din Setări → Notificări.'],
                    ['name' => 'priority', 'label' => 'Prioritate', 'type' => 'number', 'rules' => 'required|integer|min:0|max:9999'],
                    ['name' => 'is_active', 'label' => 'Activă', 'type' => 'checkbox'],
                ],
            ],
            'companies' => [
                'model' => Models\Company::class, 'label' => 'Companiile grupului', 'singular' => 'companie', 'perm' => 'routing', 'localized' => false,
                'columns' => ['name' => 'Nume', 'legal_name' => 'Denumire legală', 'cui' => 'CUI', 'rfq_email' => 'Email cereri', 'is_published' => 'Publicată'], 'search' => ['name', 'legal_name', 'cui'], 'order' => 'sort',
                'fields' => [
                    ['name' => 'name', 'label' => 'Nume', 'type' => 'text', 'rules' => 'required|string|max:120'],
                    ['name' => 'legal_name', 'label' => 'Denumire legală', 'type' => 'text', 'rules' => 'nullable|string|max:160'],
                    ['name' => 'cui', 'label' => 'CUI', 'type' => 'text', 'rules' => 'nullable|string|max:20'],
                    ['name' => 'website', 'label' => 'Site', 'type' => 'url', 'rules' => ['nullable', 'string', 'max:190', 'regex:/^https:\/\//']],
                    ['name' => 'rfq_email', 'label' => 'Email pentru cereri', 'type' => 'text', 'rules' => 'nullable|email:rfc|max:190'],
                    ['name' => 'phone', 'label' => 'Telefon', 'type' => 'text', 'rules' => 'nullable|string|max:40'],
                    ['name' => 'is_published', 'label' => 'Prezentată în hub', 'type' => 'checkbox'],
                    $sort,
                ],
            ],
            'machines' => [
                'model' => Models\Machine::class, 'label' => 'Utilaje', 'singular' => 'utilaj', 'perm' => 'technical', 'localized' => false,
                'columns' => ['name' => 'Denumire', 'maker' => 'Producător', 'capacity' => 'Capacitate', 'capacity_unit' => 'UM', 'company_id' => 'Companie', 'is_published' => 'Publicat'], 'search' => ['name', 'maker', 'model'], 'order' => 'sort',
                'intro' => 'Un utilaj apare public doar dacă este marcat „Publicat” și afirmația lui din registru este aprobată.',
                'fields' => [
                    ['name' => 'company_id', 'label' => 'Companie', 'type' => 'select', 'options' => self::options(Models\Company::class, fn ($c) => $c->name), 'rules' => 'required|integer|exists:companies,id'],
                    ['name' => 'technology_id', 'label' => 'Tehnologie', 'type' => 'select', 'options' => ['' => '–'] + self::options(Models\Technology::class, fn ($t) => $t->tr('title', 'ro') ?? $t->key), 'rules' => 'nullable|integer|exists:technologies,id'],
                    ['name' => 'name', 'label' => 'Denumire', 'type' => 'text', 'rules' => 'required|string|max:160', 'hint' => 'Ex. Presă excentrică'],
                    ['name' => 'maker', 'label' => 'Producător', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                    ['name' => 'model', 'label' => 'Model', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                    ['name' => 'year', 'label' => 'An', 'type' => 'number', 'rules' => 'nullable|integer|min:1950|max:2100'],
                    ['name' => 'capacity', 'label' => 'Capacitate', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                    ['name' => 'capacity_unit', 'label' => 'Unitate', 'type' => 'text', 'rules' => 'nullable|string|max:20', 'hint' => 'Ex. tf'],
                    ['name' => 'claim_id', 'label' => 'Afirmația din registru', 'type' => 'select', 'options' => ['' => '–'] + self::options(Models\Claim::class, fn ($c) => $c->key), 'rules' => 'nullable|integer|exists:claims,id'],
                    $pub(), $sort,
                ],
            ],
            'knowledge' => [
                'model' => Models\KnowledgeEntry::class, 'label' => 'Bază de cunoștințe AI', 'singular' => 'intrare', 'perm' => 'ai.knowledge', 'localized' => false,
                'columns' => ['title' => 'Titlu', 'source_label' => 'Sursă', 'reviewed_at' => 'Verificat la', 'is_active' => 'Activ'], 'search' => ['title', 'content'], 'order' => 'sort',
                'intro' => 'Asistentul AI răspunde doar pe baza intrărilor active de aici și a conținutului publicat. Fiecare salvare marchează intrarea ca verificată de dumneavoastră.',
                'fields' => [
                    ['name' => 'title', 'label' => 'Titlu', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    ['name' => 'content', 'label' => 'Informație aprobată', 'type' => 'textarea', 'rules' => 'required|string|max:4000', 'rows' => 8],
                    ['name' => 'source_label', 'label' => 'Sursă', 'type' => 'text', 'rules' => 'nullable|string|max:190'],
                    ['name' => 'source_url', 'label' => 'Link sursă', 'type' => 'url', 'rules' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)/']],
                    ['name' => 'is_active', 'label' => 'Activ (folosit de asistent)', 'type' => 'checkbox'],
                    $sort,
                ],
            ],
        ];
    }

    /** Options for a select from a table; empty while the table does not exist yet (installation, updates). */
    private static function options(string $model, \Closure $label): array
    {
        try {
            return $model::query()->orderBy('id')->get()->mapWithKeys(fn ($m) => [$m->id => $label($m)])->all();
        } catch (\Throwable) {
            return [];
        }
    }

    public static function get(string $key): array
    {
        $all = self::all();
        abort_unless(isset($all[$key]), 404);

        return $all[$key] + ['key' => $key];
    }
}
