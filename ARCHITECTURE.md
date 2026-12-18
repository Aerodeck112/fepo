# Arhitectura platformei FEPO

Document tehnic pentru dezvoltatori și administratori. Fiecare afirmație trimite la fișierul din care provine; ce nu este implementat sau nu a putut fi verificat este marcat ca atare.

Documente conexe: [INSTALLATION.md](INSTALLATION.md), [UPDATE_GUIDE.md](UPDATE_GUIDE.md), [SECURITY.md](SECURITY.md), `docs/MANUAL-CRM.md`, `docs/API.md`, `docs/AUDIT-LEGACY.md`.

## 1. Stivă tehnică

| Componentă | Ce se folosește | Sursă |
|---|---|---|
| Limbaj / framework | PHP ≥ 8.3, Laravel 13 (`laravel/framework ^13.17`) | `platform/composer.json` |
| Bază de date | MySQL 8.0+ sau MariaDB 10.3+ (verificat de instalator) | `platform/install.php` |
| Randare | Blade, pe server (SSR); fără framework JS pe client | `platform/resources/views` |
| Asset-uri | Vite 8; rezultatul ajunge în `public/build` (ignorat de git, generat de utilitarul de release). Pe server nu rulează Node | `platform/vite.config.js`, `platform/.gitignore`, `tools/release/release.php` |
| 3D / animație | `three`, `gsap` (încărcate leneș), fonturi `@fontsource` servite local | `platform/package.json` |
| 2FA | `pragmarx/google2fa`, QR cu `bacon/bacon-qr-code` | `app/Services/TwoFactor.php` |
| PDF | `dompdf/dompdf` (folosit de modulul „offers”, oprit la FEPO) | `app/Services/Offers/OfferPdf.php` |
| Sesiuni / cache / coadă | sesiuni în baza de date (criptate), cache pe fișiere, `QUEUE_CONNECTION=sync` | `.env` scris de `install.php` |
| Email | SMTP configurat din administrare; coadă proprie în tabela `mail_outbox` | `app/Services/Mail/Outbox.php` |

Versiunea aplicației: `config('fepo.version')` (în `platform/config/fepo.php`; utilitarul de release o rescrie în pachet cu valoarea dată prin `--version`).

## 2. Harta directoarelor

```
/ (rădăcina repo-ului)
├── platform/            aplicația Laravel (singurul director care intră în pachetul de producție)
│   ├── install.php      instalator grafic; se blochează cu install.lock
│   ├── recover.php      recuperare de urgență, doar din linia de comandă
│   ├── .htaccess        folosit când pachetul este dezarhivat direct în public_html
│   ├── app/
│   │   ├── Admin/       definițiile formularelor din panou: Resources, SettingGroups, FormData
│   │   ├── Http/Controllers/   public (Page, Quote, Seo, Technology, Lab, Assistant, OptOut), Admin/, Admin/Crm/, Api/
│   │   ├── Http/Middleware/    SecurityHeaders, CaptureAttribution, AdminAuthenticate, AdminCan,
│   │   │                       RequireRecentConfirmation, ModuleEnabled, SetLocale
│   │   ├── Models/      modele Eloquent; Models/Crm/ pentru CRM
│   │   ├── Services/    QuoteService, RfqRouter, UploadInspector, MediaService, BackupService, TwoFactor,
│   │   │                Updates/, Crm/, Mail/, Ai/, Google/, Offers/ (oprit), Prospecting/ (oprit)
│   │   └── Support/     SectionTypes, Locales, FormGuard, PasswordRules, TagConfig, StructuredData …
│   ├── bootstrap/app.php     rute, middleware, alias-uri
│   ├── config/fepo.php       versiune, limbi, actualizări, limite de upload, module
│   ├── database/
│   │   ├── migrations/       schema (conținut, operațiuni, traduceri, grup, oferte, prospectare, CRM, RFQ extins)
│   │   ├── seeders/FepoSeeder.php   conținutul inițial în română
│   │   ├── content/          fepo.php (pagini), fepo-legal.php (politici), fepo-media.php, lab.php (Engineering Lab)
│   │   └── seed-media/       imaginile inițiale
│   ├── lang/            de.json, en.json, fr.json, hu.json, it.json (româna este limba sursă a textelor)
│   ├── public/          rădăcina web: index.php, install.php (intrare spre ../install.php), build/, media/, img/
│   ├── resources/       views/ (Blade), css/, js/ (vezi §12)
│   ├── routes/          web.php, admin.php, crm.php, crm-api.php, assistant.php, console.php
│   ├── storage/         app/private (fișiere RFQ, CRM, backup-uri, actualizări), framework, logs
│   └── tests/           Feature/, Unit/, e2e/
├── tools/release/release.php   utilitar de release (keygen / package / update / verify)
├── tools/{legacy,arhivare,seo}  scripturi de arhivare și audit; nu rulează pe hosting
├── legacy-backup/       arhiva vechiului site WordPress fepo.ro; rămâne în afara pachetului de producție
└── docs/                AUDIT-LEGACY.md, API.md, MANUAL-CRM.md, URL-MAP.md, screenshots/
```

`legacy-backup/` nu poate ajunge în pachet: `release.php` copiază exclusiv conținutul din `platform/`.

## 3. Fluxul unei cereri HTTP

1. `public/index.php` — refuză PHP < 8.3 cu o pagină explicativă (503); dacă nu există nici `install.lock`, nici `.env`, dar există `install.php`, redirecționează la `/install.php`; apoi pornește Laravel.
2. Grupul `web` + middleware-ul adăugat în `bootstrap/app.php`:
   - `SecurityHeaders` — generează nonce-ul CSP al cererii și setează antetele de securitate;
   - `CaptureAttribution` — la primul GET public al sesiunii reține `utm_*`, pagina de intrare și gazda referrer-ului.
3. Rutare (`routes/web.php`), în această ordine:
   - `/sitemap.xml`, `/robots.txt`, `/health`, `/documente/{id}/{slug?}`;
   - `POST /solicita-oferta` și `POST /mesaj` (comune tuturor limbilor; limba vine în câmpul `_locale`);
   - `/dezabonare/{message}` (doar cu modulul „prospecting” pornit);
   - `/admin/*` (`routes/admin.php`, care include `routes/crm.php`), `/api/crm/v1/summary` (`routes/crm-api.php`), `/asistent/*` (`routes/assistant.php`);
   - rutele publice pe limbi: limbile cu prefix (`/en`, `/de` …) se înregistrează înaintea românei, ca să nu ajungă în ruta generică `/{slug}`;
   - `Route::fallback` → `SeoController@fallback`: redirect-uri din tabela `redirects` (301/302/307/308/410), altfel 404.
4. Rute publice per limbă (middleware `locale:<cod>`): `/`, pagina de confirmare a cererii, `/{tehnologii}/{slug}`, `/{servicii}/{slug}`, `/{proiecte}/{slug}`, `/engineering-lab`, `/{slug}` (un nivel de subpagină permis). Segmentele traduse sunt în `config/fepo.php → locales.*.segments`.
5. `PageController@show` caută pagina publicată după `slug` + limbă; dacă nu există, încearcă o „carte de vizită digitală” (setarea `cards.people`), apoi fallback-ul de mai sus.

Ruta `/_dev/hero` există doar când `APP_DEBUG=true`.

## 4. Modelul de conținut: pagini și secțiuni

- **`Page`** (`app/Models/Page.php`): `slug`, `locale`, `template`, titlu, lead, meta, `status`, `translation_key` (leagă versiunile lingvistice), `published_data`.
- **`Section`**: aparține unei pagini; `type`, `data` (JSON), `sort`, `is_visible`. Orice salvare sau ștergere marchează pagina cu `has_unpublished_changes`.
- **Ciornă / publicat**: editarea modifică ciorna. `Page::publish()` copiază un instantaneu (câmpurile paginii + secțiunile vizibile) în `published_data`; site-ul public randează numai `published_data`. Ciorna se poate previzualiza printr-un link semnat (`admin.pages.preview`).
- **Șabloane** (`Page::TEMPLATES`): `home`, `standard`, `services`, `process`, `capabilities`, `industries`, `projects`, `quality`, `faq`, `quote`, `contact`, `legal`.

### Tipuri de secțiuni

Registrul este `app/Support/SectionTypes.php` (33 de tipuri). Fiecare tip are etichetă și listă de câmpuri, din care panoul construiește formularul. Tipuri de câmp: `text`, `textarea`, `markdown`, `url`, `select`, `checkbox`, `media`, `media_multi`, `repeater`.

| Grup | Chei |
|---|---|
| Acasă / poveste | `scene`, `story`, `bom`, `process`, `lab_teaser`, `chain` |
| Conținut liber | `intro`, `text`, `features`, `steps`, `photo_band`, `gallery`, `cards`, `spec_table`, `glossary`, `durability`, `cta` |
| Liste automate din baza de date | `services`, `industries`, `projects`, `capabilities`, `envelope`, `machines`, `documents`, `faq`, `process_matrix` |
| Grup / companii | `group`, `group_flow`, `company` |
| Registrul afirmațiilor | `claims_table`, `certificates` |
| Formulare / contact | `quote_short`, `contact` |

Comentariul din registru spune că fiecare tip are o vedere în `resources/views/sections/`. La verificare, pentru `scene`, `story`, `envelope` și `durability` nu există un fișier cu acest nume în director; unde sunt randate nu a fost verificat pentru acest document.

### Alte entități de conținut

Administrate prin controlerul generic `Admin\ResourceController`, definite în `app/Admin/Resources.php`: servicii, capacități tehnice, industrii, proiecte, documente, întrebări frecvente, meniuri, redirect-uri, registrul afirmațiilor (`claims`), rute RFQ, companiile grupului, utilaje, baza de cunoștințe a asistentului.

### Conținutul inițial

`FepoSeeder` încarcă `database/content/fepo.php` (17 pagini în română, inclusiv politicile din `fepo-legal.php`) și imaginile din `database/seed-media`. Seeder-ul nu suprascrie conținut existent. Textele provin din site-ul vechi arhivat în `legacy-backup/`; datele care nu existau acolo (date juridice, utilaje, certificări, clienți) rămân goale și se completează din administrare.

## 5. Setări

- Tabela `settings`, cheie → valoare JSON (`app/Models/Setting.php`). Toate valorile se țin în cache (`settings.all`), golit la fiecare scriere.
- Valorile marcate secrete se stochează criptat cu `APP_KEY` (`is_encrypted`); în cache rămân criptate și se decriptează la citire.
- Formularele din panou sunt declarate în `app/Admin/SettingGroups.php`:

| Grup (`/admin/setari/{cheie}`) | Conținut | Permisiune |
|---|---|---|
| `languages` | limbile active | `content` |
| `company` | „Companie, contact și subsol”: nume, date juridice, adresă, telefoane, emailuri, logo, grup, rețele sociale, cărți de vizită | `content` |
| `motion` | animații pornite / oprite | `content` |
| `seo` | numele site-ului, descriere și imagine implicite | `seo` |
| `cookies` | modul de consimțământ, versiunea politicii | `google` |
| `smtp` | server SMTP, expeditor, destinatarii notificărilor | `smtp` |
| `prospecting` | chei pentru modulul de prospectare (modul oprit) | `users` |

Setările Google, cele ale asistentului AI, de securitate și de integrare CRM au pagini proprii (`/admin/google`, `/admin/asistent`, `/admin/securitate`, `/admin/crm/integrare`).

## 6. Media și fișiere

| Tip | Unde se stochează | Cum se servește |
|---|---|---|
| Imagini de site | `public/media` | direct de serverul web; `MediaService` le reencodează cu GD (elimină EXIF și orice date atașate) și generează variante WebP la 480/960/1600/2400 px |
| Documente publice | `storage/app/private` | `GET /documente/{id}`, doar dacă `is_public` |
| Fișiere RFQ | `storage/app/private/quotes/{an}/{id}/` cu nume aleatoare | doar din panou, cu permisiunea `quotes.files` |
| Atașamente CRM | `storage/app/private/crm` | doar din panou, cu `crm.manage` |
| Backup-uri | `storage/app/private/backups` | descărcare din panou, cu reconfirmare |

`public/media/.htaccess` dezactivează execuția de scripturi în director.

## 7. Fluxul cererii de ofertă (RFQ)

```
formular (5 pași în interfață) ─POST /solicita-oferta─► QuoteController@store
   │  FormGuard (honeypot, timp, linkuri) → limită pe IP → validare → UploadInspector
   ▼
QuoteService::create()  ── o singură tranzacție ──
   │  QuoteRequest (cu referință) → RfqRouter (companie + responsabil) → fișiere mutate în stocarea privată
   │  → QuoteEvent „creata” → emailuri puse în mail_outbox (echipă + confirmare client)
   ▼
AuditLog „cerere.primita” → LeadIntake::fromQuote()  (CRM)
   │  companie + contact (cu deduplicare) → lead (sursă, UTM) → oportunitate în „Cerere nouă”
   ▼
redirect la pagina de confirmare (cu referința); emailurile pleacă după răspuns (defer) și se reîncearcă din coadă
```

Detalii verificate în cod:

- **Formular**: `resources/views/pages/partials/quote.blade.php` are 5 pași (`data-step="1..5"`); ultimul este recapitularea. `resources/js/wizard.js` este doar îmbunătățire progresivă: fără JS, formularul funcționează ca o singură pagină. Validarea decisivă este cea de pe server.
- **Tipuri de proiect** (`QuoteRequest::PROJECT_TYPES`): proiectare ștanță, fabricare ștanță, proiectare și fabricare, matriță, analiză tehnică, alt proiect.
- **Idempotență**: câmpul `_idem`; o retrimitere duce la confirmarea cererii existente.
- **Fișiere păstrate la eroare**: fișierele valide ale unei trimiteri respinse rămân într-un director temporar (`storage/app/private/tmp/…`), ca vizitatorul să nu le reîncarce. Directoarele mai vechi de 24 h sunt șterse de `fepo:prune`.
- **Limite**: `config/fepo.php → uploads` — 10 fișiere, 20 MB pe fișier, 60 MB în total; extensii `pdf, dwg, dxf, step, stp, iges, igs, stl, jpg, jpeg, png, zip`.
- **Rutare** (`RfqRouter`): cea mai specifică rută activă — tehnologie + țară de livrare > tehnologie > țară > ruta implicită, apoi prioritatea.
- **Emailuri**: destinatarii interni sunt responsabilul și adresa rutei; în lipsa lor, setarea `notifications.recipients`. Reîncercare cu pauză exponențială, cel mult 8 încercări (`fepo.mail.max_attempts`).
- **CRM**: o eroare în `LeadIntake` nu anulează cererea deja salvată (`rescue`). `LeadIntake` nu completează nicio valoare comercială.
- **Formularul scurt** (`POST /mesaj`): creează o cerere de tip `contact`, fără fișiere și fără rutare.

## 8. CRM

Rute: `routes/crm.php`, sub `/admin/crm`, în grupul autentificat cu 2FA. Manualul de utilizare: `docs/MANUAL-CRM.md`.

| Modul | Adresă | Controler |
|---|---|---|
| Panou | `/admin/crm` | `DashboardController` |
| Lead-uri | `/lead-uri` | `LeadsController` |
| Companii | `/companii` | `CompaniesController` |
| Contacte | `/contacte` | `ContactsController` |
| Pipeline (kanban) și oportunități | `/pipeline`, `/oportunitati` | `OpportunitiesController` |
| Proiecte | `/proiecte` | `ProjectsController` |
| Sarcini și calendar | `/sarcini`, `/calendar` | `TasksController`, `CalendarController` |
| Activități (notă, apel, email, întâlnire) | `/activitati` | `ActivitiesController` |
| Atașamente private | `/atasamente` | `AttachmentsController` |
| Notificări | `/notificari` | `NotificationsController` |
| Rapoarte și export | `/rapoarte` | `ReportsController` |
| Duplicate și unificare | `/duplicate` | `DuplicatesController` |
| Integrare grup (token API) | `/integrare` | `IntegrationController` |

Servicii: `app/Services/Crm/` — `LeadIntake` (preluarea cererilor), `Pipeline` (regulile etapelor), `Duplicates`, `Normalize`, `Reports`.

### Cele 11 etape ale pipeline-ului

Din `CrmOpportunity::STAGES`, în ordine:

| # | Cheie | Etichetă | Observații |
|---|---|---|---|
| 1 | `cerere_noua` | Cerere nouă | etapa inițială; ieșirea din ea consemnează „primul răspuns” |
| 2 | `in_analiza` | În analiză | |
| 3 | `documentatie_incompleta` | Documentație incompletă | |
| 4 | `evaluare_tehnica` | Evaluare tehnică | |
| 5 | `in_pregatire_oferta` | În pregătire ofertă | |
| 6 | `oferta_transmisa` | Ofertă transmisă | |
| 7 | `negociere` | Negociere | |
| 8 | `aprobat` | Aprobat | câștigată |
| 9 | `in_executie` | În execuție | câștigată; creează proiectul dacă nu există (`Pipeline::ensureProject`) |
| 10 | `finalizat` | Finalizat | câștigată, închisă |
| 11 | `pierdut` | Pierdut | închisă; păstrează motivul |

### API de sinteză

`GET /api/crm/v1/summary` (`routes/crm-api.php`): doar numărul de oportunități pe etape, fără date personale sau valori. Dezactivat implicit; autentificare cu `Authorization: Bearer`, tokenul fiind păstrat doar ca hash SHA-256; 30 de cereri pe minut. Detalii în `docs/API.md`.

## 9. Roluri și permisiuni în administrare

Definite în `User::ROLES`; verificate pe server de middleware-ul `admin.can:<permisiune>` (`AdminCan`) sau în controler, pentru resursele și grupurile de setări generice. Un cont inactiv nu are nicio permisiune.

| Permisiune | Administrator | Marketing / Traduceri | Inginer | Vânzări | Doar vizualizare |
|---|:-:|:-:|:-:|:-:|:-:|
| `dashboard` | ✔ | ✔ | ✔ | ✔ | ✔ |
| `content` (pagini, resurse, setări companie) | ✔ | ✔ | | | |
| `media` | ✔ | ✔ | | | |
| `seo`, `translations`, `ai.knowledge` | ✔ | ✔ | | | |
| `quotes.view` | ✔ | ✔ | ✔ | ✔ | ✔ |
| `quotes.manage`, `quotes.files` | ✔ | | ✔ | ✔ | |
| `quotes.export` | ✔ | | | ✔ | |
| `claims`, `technical` | ✔ | | ✔ | | |
| `routing` | ✔ | | | ✔ | |
| `crm.view` | ✔ | ✔ | ✔ | ✔ | ✔ |
| `crm.manage` | ✔ | | ✔ | ✔ | |
| `crm.reports` | ✔ | ✔ | | ✔ | |
| `crm.merge`, `crm.api` | ✔ | | | | |
| `users`, `security`, `audit`, `backups`, `updates`, `smtp`, `google`, `ai` | ✔ | | | | |

Rolul `admin` are `*` (toate permisiunile). Permisiunile `offers.*`, `rates.manage` și `prospecting` există în definițiile rolurilor, dar rutele lor sunt oprite prin `module:offers` / `module:prospecting`.

Reguli suplimentare:

- Orice acces în panou cere cont activ, 2FA configurat și trecut în sesiunea curentă (`AdminAuthenticate`).
- Operațiunile sensibile cer reconfirmare (parolă + cod TOTP nou) în ultimele 10 minute (`admin.recent`): utilizatori, export de cereri, ștergerea unei cereri, descărcarea / restaurarea / încărcarea / ștergerea backup-urilor, setările de securitate, conectarea OAuth Google, regenerarea codurilor de recuperare, integrarea CRM, ștergerea conversațiilor AI.
- `company_scope` pe utilizator poate limita companiile vizibile (`User::companyIds()`).

### Module moștenite, oprite

`config('fepo.modules.prospecting')` și `config('fepo.modules.offers')` sunt `false` implicit (se pot porni doar cu `FEPO_MODULE_PROSPECTING` / `FEPO_MODULE_OFFERS` în `.env`). Cât sunt oprite, middleware-ul `ModuleEnabled` răspunde 404 pe adresele lor, iar comenzile `fepo:prospect` și `fepo:outreach` nu sunt programate. Codul și tabelele lor rămân în aplicație.

## 10. Limbi (i18n)

- Limbi declarate în `config/fepo.php`: `ro` (implicită, fără prefix), `en`, `de`, `hu`, `it`, `fr` (cu prefix de URL și segmente traduse).
- **Activă este doar româna**: seeder-ul scrie `locales.enabled = ['ro']`. Celelalte se activează din *Administrare → Setări → Limbi*.
- O limbă inactivă răspunde 404 (`SetLocale`) și, conform textului din panou, dispare din comutator, sitemap și hreflang.
- Texte de interfață: româna este textul-sursă din cod (`__('…')`); traducerile sunt în `lang/{en,de,hu,it,fr}.json`.
- Conținut: fiecare pagină are propriul rând per limbă, legat prin `translation_key`; din panou, o pagină se poate duplica pentru traducere (`pages.translate`). Câmpurile de setări marcate `i18n` au valori pe limbă.
- Engineering Lab: conținut în `database/content/lab.php` pentru `ro` și `en`; celelalte limbi primesc varianta în engleză (`LabController`).
- Seeder-ul nu creează conținut tradus: activarea unei limbi presupune traducerea paginilor din administrare.

## 11. Analitice și consimțământ

Fișiere: `app/Support/TagConfig.php`, `resources/js/consent.js`, `resources/js/app.js`, `app/Http/Middleware/CaptureAttribution.php`.

1. Administratorul introduce doar identificatori (GA4, GTM, Google Ads, verificare Search Console), validați cu tipare stricte. Nu se acceptă fragmente de script.
2. O singură cale de livrare: container GTM **sau** `gtag.js` direct, niciodată ambele.
3. Dacă nu este configurat niciun identificator, `needsConsent` este fals: bannerul nu apare și nu se încarcă nicio etichetă.
4. Mod `basic` (implicit): nicio etichetă Google nu se încarcă înainte de acord. Mod `advanced`: etichetele se încarcă cu Consent Mode setat pe „denied”.
5. Alegerea se ține în cookie-ul `arg_consent` (180 de zile; analiză și marketing separat). Schimbarea versiunii politicii (`cookies.policy_version`) repune întrebarea. La retragerea acordului se șterg cookie-urile `_ga`, `_gid`, `_gat`, `_gcl_*` și pagina se reîncarcă.
6. Evenimentele trec printr-o listă albă de parametri: `form_type`, `link_label`, `step`, `file_count`, `source`, `project_type`, fiecare trunchiat la 60 de caractere. Evenimente emise: `rfq_started`, `rfq_step_completed`, `rfq_submitted`, `contact_submitted`, `generate_lead`, `phone_clicked`, `email_clicked`, `map_load`, `engineering_lab_opened`, `engineering_simulation_completed`, `ai_chat_open`, `ai_prefill_accepted`, plus clicurile marcate `data-track`.
7. Modulele (configuratorul RFQ, Lab) nu apelează direct Google: emit evenimentul DOM `fepo:track`, preluat de `app.js`.
8. Atribuirea primei vizite se face pe server, fără cookie propriu și fără JS: `utm_*`, calea de intrare și doar **gazda** referrer-ului, copiate în `quote_requests.meta` și apoi în lead.

Harta Google se încarcă doar la clic (`app.js`, „click-to-load map”).

## 12. Front-end: scena 3D și Engineering Lab

Puncte de intrare Vite: `resources/js/app.js` (site), `resources/js/lab/hero.js` (scena din primul ecran), `resources/js/lab/lab.js` (Engineering Lab), `admin.js`, `crm.js`, `demo.js`, plus foile de stil.

| Fișier | Rol |
|---|---|
| `app.js` | navigație, urmărirea clicurilor, galerie, hartă la clic, validare ușoară; importă `consent.js`, `wizard.js`, `motion.js`, `home.js`; încarcă `assistant.js` la prima deschidere |
| `home.js` | interacțiunile paginilor publice (legendele scenei, banda de etape, butoane); totul este îmbunătățire progresivă |
| `consent.js` | banner de consimțământ și etichete Google |
| `wizard.js` | configuratorul RFQ; ciorna stă în `sessionStorage` (fără fișiere și fără acorduri) |
| `lab/capability.js` | detectează WebGL2, memorie/procesor slab, `saveData`, `prefers-reduced-motion` |
| `lab/hero.js` | încărcătorul scenei: `import('./hero-scene.js')` doar când containerul se apropie de ecran |
| `lab/hero-scene.js` | scena animată (three + gsap/ScrollTrigger) |
| `lab/lab.js` | interfața Lab, fără three.js; `import('./lab-viewer.js')` leneș |
| `lab/lab-viewer.js`, `lab/stage.js`, `lab/die-model.js` | vizualizatorul 3D, scena comună și modelul procedural al ștanței |

### Scena din primul ecran

- Moduri (`heroCapability`): `poster` dacă lipsește WebGL2, dispozitivul este slab (≤ 2 GB memorie sau ≤ 2 nuclee) ori este activă economisirea datelor; `static` dacă utilizatorul a cerut mișcare redusă; altfel `live`.
- Până la încărcare, și la orice eroare de import sau pierdere a contextului WebGL, rămâne posterul static.
- Încărcarea pornește printr-un `IntersectionObserver` (margine 400 px) și `requestIdleCallback`, deci nu blochează prima afișare.
- Fazele scenei: `cad`, `metal`, `explode`, `assemble`, `strip`, `stroke`, `part`.
- Parametrul `?hero=poster|static|live` forțează un mod, pentru verificări.

### Engineering Lab

- Rută `/engineering-lab` (și variantele cu prefix), `LabController`; datele ajung în pagină ca JSON în `<script id="lab-data">`.
- 3D se folosește doar dacă există WebGL2, dispozitivul nu este slab și nu este activă economisirea datelor. Altfel pagina rămâne utilizabilă: listă de componente, panou de informații, mod educativ, glosar.
- Setarea `lab.enabled` controlează afișarea invitației în Lab pe site (`sections/lab_teaser`, `pages/home`). Nu a fost verificat dacă ruta însăși se dezactivează cu această setare.

## 13. Comenzi și sarcini programate

Definite în `routes/console.php`:

| Comandă | Rol | Programare |
|---|---|---|
| `fepo:mail` | trimite emailurile din coadă | în fiecare minut |
| `fepo:backup` | backup complet verificat; păstrează ultimele 10 (`backups.keep`) | zilnic, 02:40 |
| `fepo:prune` | retenție: conversații AI, fișiere temporare, pachete în așteptare, jurnal de audit | zilnic, 03:10 |
| `fepo:restore {file}` | restaurează un backup | manual |
| `fepo:update {package}` | instalează un pachet semnat | manual |
| `fepo:admin {email}` | creează / resetează un administrator (parolă nouă, 2FA resetat) | manual |
| `fepo:prospect`, `fepo:outreach` | modulul de prospectare | doar dacă modulul este pornit |

Toate depind de linia de cron `schedule:run` (vezi INSTALLATION.md). Fără cron, emailurile sunt reîncercate doar la cererile din administrare, dacă ultima rulare este mai veche de 5 minute (`AdminAuthenticate` → `Outbox::processIfStale`).

## 14. Sistemul de actualizare (rezumat)

Descris pe larg în [UPDATE_GUIDE.md](UPDATE_GUIDE.md).

- Pachet ZIP: `manifest.json` + `manifest.sig` (semnătură Ed25519 detașată) + `files/…`.
- `PackageVerifier` verifică semnătura cu cheile publice din `config/fepo.php`, versiunile, hash-urile, numele fișierelor (Zip Slip), linkurile simbolice, dimensiunile și căile protejate.
- `Installer`: blocare exclusivă → backup verificat → staging → mod mentenanță → înlocuire fișier cu fișier → migrații → verificare de sănătate → la eroare, restaurare automată.
- `recover.php` acoperă cazul în care panoul nu mai pornește.

## 15. Urme ale platformei de origine

Aplicația este un fork al unei platforme interne de grup, iar rebranduirea era încă în curs la data scrierii acestui document (fișiere din `platform/` au fost modificate în timpul redactării). La ultima verificare mai rămâneau texte moștenite, fără efect funcțional:

- comentariile „ARGENTO GROUP” din `platform/.htaccess` și `platform/public/.htaccess`;
- exemplul de adresă (`https://www.argento-group.com`) din formularul instalatorului și exemplul de server din setările SMTP;
- `platform/README.md` și `platform/CHANGELOG.md`, care descriu platforma de grup (7 limbi, ofertare, prospectare);
- configurarea modulului oprit de prospectare din `config/fepo.php`.

Trimiteri către documente inexistente: `platform/README.md`, `platform/.htaccess`, pagina de rezultat a instalatorului și mesajul de eroare din `Installer` indică `docs/INSTALARE.md`, `docs/ACTUALIZARI.md` și `docs/BRIEF.md`, care nu există în repo. Echivalentele sunt [INSTALLATION.md](INSTALLATION.md) și [UPDATE_GUIDE.md](UPDATE_GUIDE.md).
