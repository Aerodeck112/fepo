# Ghid de actualizare FEPO

Cum se construiește și se semnează un release, cum se instalează din panou, ce se verifică și cum se revine la versiunea anterioară.

Fișiere de referință: `tools/release/release.php`, `platform/app/Services/Updates/PackageVerifier.php`, `platform/app/Services/Updates/Installer.php`, `platform/app/Services/BackupService.php`, `platform/app/Http/Controllers/Admin/UpdateController.php`, `platform/recover.php`, `platform/config/fepo.php`.

## 1. Cheia de semnare

Actualizările sunt semnate cu Ed25519. Serverul are doar cheia **publică**; cheia **privată** rămâne pe calculatorul de release.

> **Starea actuală a repo-ului:** cheia publică `fepo-release-2026` este în `config/fepo.php → updates.public_keys`. Perechea ei privată a fost generată la 18 decembrie 2026 și predată VITIM; nu se află în depozit și nu se urcă pe hosting. Fără ea nu se pot semna actualizări – păstrați cel puțin două copii offline.
>
> Mecanismul a fost verificat cap-coadă la aceeași dată: instalare 1.0.0 din ZIP, apoi pachetul semnat 1.0.1 aplicat din Administrare → Actualizări (backup, mentenanță, fișiere, migrații, verificare, versiune nouă). Pachetele de actualizare sunt complete (circa 30 MB), deci de regulă se urcă prin File Manager în `storage/app/private/updates/incoming/`.

### Generare

Pe calculatorul de dezvoltare, într-un director din afara repo-ului:

```bash
php tools/release/release.php keygen /cale/in/afara/repo-ului/chei
```

Rezultă:

| Fișier | Conținut | Ce faceți cu el |
|---|---|---|
| `fepo-release-<an>.secret` | cheia privată (base64, permisiuni 600) | o păstrați offline: manager de parole sau stick criptat |
| `fepo-release-<an>.public` | cheia publică (base64) | o adăugați în configurare |

Comanda afișează linia de copiat în `platform/config/fepo.php`:

```php
'public_keys' => [
    'fepo-release-2026' => '<cheia publică în base64>',
],
```

Păstrați formatul pe o singură linie, `'identificator' => 'valoare'`: utilitarul de release citește cheile din fișier cu o expresie regulată.

### Reguli

- Cheia privată nu se pune niciodată în repo, în pachete sau pe hosting.
- Utilitarul scrie în `build/` și `dist/`, la rădăcina repo-ului. Fișierul `.gitignore` de la rădăcină le exclude, împreună cu `*.secret` și `*.key`. Cheia privată se ține oricum în afara directorului repo-ului.
- Lista acceptă mai multe chei. O cheie nouă poate fi livrată printr-o actualizare semnată cu cheia veche, pentru că `config/fepo.php` face parte din pachet.
- Dacă cheia privată se pierde, nu se mai pot produce actualizări acceptate de instalările existente. Singura cale rămâne înlocuirea manuală a fișierelor prin File Manager.

## 2. Construirea unui release

Utilitarul rulează doar din linia de comandă, pe calculatorul de dezvoltare (necesită PHP cu `sodium` și `zip`, Node/npm și Composer). Comenzile reale sunt `keygen`, `package`, `update` și `verify`; nu există o comandă separată `build` — construirea este un pas intern al `package` și `update`.

### Ce face construirea

1. `npm run build` în `platform/` (asset-urile Vite ajung în `public/build`).
2. Copiază `platform/` în `build/platform`, fără: `node_modules`, `vendor`, `tests`, `.env*`, jurnale, cache-uri, `storage/app/private/*`, `public/media/*` (în afară de `.htaccess`), sursele `resources/js` și `resources/css`, `package*.json`, `vite.config.js`, `README.md`, `CHANGELOG.md`, fișierele de IDE și git.
3. Scrie versiunea cerută în `config/fepo.php` din copie.
4. `composer install --no-dev --optimize-autoloader` în copie; elimină teste, documentație și linkuri simbolice din `vendor`; adaugă `vendor/.htaccess` cu „Require all denied”.

Opțiunea `--skip-build` refolosește `build/platform` existent (schimbă doar versiunea).

Doar `platform/` este copiat: `legacy-backup/`, `docs/` și `tools/` nu ajung în niciun pachet.

### Pachetul de instalare

```bash
php tools/release/release.php package --version=1.0.0
```

Produce în `dist/`:

- `fepo-1.0.0-cpanel.zip` — pachetul complet (cu `install.php` și `vendor/`);
- `files-1.0.0.json` — lista fișierelor cu hash-uri, necesară la următoarea actualizare.

### Pachetul de actualizare

```bash
php tools/release/release.php update --version=1.1.0 --min-from=1.0.0 \
    --previous=dist/files-1.0.0.json \
    --key=/cale/catre/fepo-release-2026.secret \
    --changelog=CHANGELOG-1.1.0.md
```

| Opțiune | Rol |
|---|---|
| `--version` | versiunea nouă, format `X.Y.Z` |
| `--min-from` | cea mai veche versiune instalată peste care se poate aplica |
| `--previous` | lista de fișiere a versiunii anterioare; din diferență rezultă fișierele de șters |
| `--key` | fișierul cheii private |
| `--changelog` | text afișat administratorului înainte de instalare |
| `--key-id` | opțional; implicit se caută cheia publică potrivită în `config/fepo.php` |

Produce `dist/fepo-update-1.1.0.zip` și `dist/files-1.1.0.json`. Păstrați fișierul `files-*.json` al fiecărei versiuni publicate.

Pachetul conține **toate** fișierele versiunii (nu doar diferențele), mai puțin cele din lista `NOT_IN_UPDATE`: `.env*`, `storage/`, `public/media/`, `bootstrap/cache/`, `install.lock`, `install.php`, `public/install.php`, `.htaccess`, `public/.htaccess`, `.user.ini`, `php.ini`.

### Verificare locală

```bash
php tools/release/release.php verify dist/fepo-update-1.1.0.zip
```

Verifică semnătura cu cheile din `platform/config/fepo.php` și hash-ul fiecărui fișier.

### Structura pachetului

```
manifest.json   format, app ("fepo"), key_id, version, min_from, php_min, extensions,
                released_at, changelog, files {cale: sha256}, delete [căi]
manifest.sig    semnătura Ed25519 detașată (base64) a octeților exacți din manifest.json
files/<cale>    conținutul, câte o intrare pentru fiecare fișier din manifest
```

## 3. Instalarea din panou

Necesită rolul de administrator (permisiunea `updates`). Pagina: *Administrare → Actualizări* (`/admin/actualizari`).

1. **Încărcare.** Două posibilități:
   - încărcați ZIP-ul din formular (limitat de `upload_max_filesize` al serverului și de 120 MB);
   - pentru pachete mari, urcați ZIP-ul prin File Manager în `storage/app/private/updates/incoming/` și alegeți-l din listă.
2. **Verificare.** Pachetul este verificat imediat (§4). Un pachet respins este șters, iar motivul apare în jurnalul de audit.
3. **Revizuire.** Pagina de verificare arată versiunea, changelog-ul, câte fișiere sunt noi și câte modificate, și spațiul liber pe disc.
4. **Confirmare.** Introduceți parola și un cod 2FA **nou** (nefolosit). După 5 încercări greșite urmează o pauză de 10 minute.
5. **Instalare.** Durează de la câteva secunde la câteva minute; site-ul este în mentenanță în acest timp. Nu închideți pagina.
6. **Rezultat.** Istoricul din pagină arată starea și jurnalul fiecărei actualizări.

Un pachet încărcat și neinstalat poate fi eliminat cu „Anulează”; pachetele în așteptare mai vechi de 24 h sunt șterse de `fepo:prune`.

Alternativă din linia de comandă (cPanel → Terminal): `php artisan fepo:update /cale/pachet.zip`.

## 4. Ce se verifică

`PackageVerifier::verify()` rulează de trei ori: la încărcare, la afișarea paginii de revizuire și imediat înainte de instalare. Nimic din arhivă nu este considerat de încredere înainte de validarea semnăturii.

| Verificare | Detaliu |
|---|---|
| Dimensiune | cel mult 120 MB arhiva, 30 000 de intrări, 400 MB dezarhivat |
| Arhivă validă | deschidere cu verificare de consistență |
| Nume de fișiere (Zip Slip) | respinse: căi absolute, `..`, `.`, backslash, literă de unitate, caractere de control, octet nul, peste 400 de caractere |
| Linkuri simbolice | respinse |
| Arhivă-bombă | raport de compresie peste 250 la o intrare mai mare de 1 MB |
| Conținut neașteptat | sunt admise doar `manifest.json`, `manifest.sig` și `files/…` |
| Semnătură | Ed25519, față de una dintre cheile publice din configurare; `key_id` din manifest trebuie să corespundă cheii care a validat |
| Destinație | `format = 1`, `app = "fepo"` |
| Versiuni | versiunea nouă strict mai mare decât cea instalată; versiunea instalată ≥ `min_from` (și ≤ `max_from`, dacă există) |
| Mediu | `php_min` și extensiile PHP cerute de manifest |
| Integritate | SHA-256 al fiecărui fișier; orice fișier declarat trebuie să existe, orice fișier prezent trebuie să fie declarat |
| Căi protejate | pachetul nu poate scrie sau șterge căi protejate (§8) |

În plus, înainte de instalare:

- hash-ul SHA-256 al pachetului este comparat cu cel de la verificare (pachetul nu s-a schimbat între timp);
- după dezarhivarea în staging, hash-urile sunt verificate din nou;
- fișierele PHP proprii (nu `vendor/`, nu `.blade.php`) trec o verificare de sintaxă.

## 5. Pașii instalării, backup și rollback

`Installer::install()`:

1. **Blocare exclusivă** — o singură instalare la un moment dat (fișier de blocare + verificarea unei actualizări „în curs” din ultimele 30 de minute).
2. **Backup `pre_actualizare`** — baza de date completă plus fiecare fișier existent pe care pachetul îl va suprascrie sau șterge. Backup-ul este redeschis și verificat (hash-uri, dump complet) înainte de a continua.
3. **Staging** — dezarhivare în `storage/app/private/updates/staging-<id>`.
4. **Mod mentenanță** (`artisan down`).
5. **Aplicarea fișierelor** — fiecare fișier este copiat într-un fișier temporar din directorul de destinație și redenumit peste cel vechi (înlocuire atomică per fișier). Apoi se șterg fișierele din `delete`. Cache-ul opcode este invalidat.
6. **Migrații** (`artisan migrate --force`), apoi golirea cache-urilor de configurare, rute și vederi.
7. **Verificarea de sănătate** (§6).
8. **Ieșirea din mentenanță**; starea devine `instalat`.

### Rollback automat

La orice eroare după pasul 2:

- fișierele de cod sunt restaurate din backup; fișierele nou adăugate de actualizare sunt șterse;
- dacă migrațiile au pornit, tabelele create de ele sunt eliminate și baza de date este reimportată din backup (tabelele `sessions`, `cache`, `cache_locks` nu sunt atinse);
- dacă migrațiile nu au pornit, baza de date nu este modificată;
- site-ul iese din mentenanță.

### Stările unei actualizări (`system_updates.status`)

| Stare | Semnificație |
|---|---|
| `in_curs` | instalare în desfășurare |
| `instalat` | reușită |
| `esuat_restaurat` | eșuată; fișierele și baza de date au fost restaurate automat |
| `esuat_critic` | eșuată, iar restaurarea automată nu a reușit → folosiți `recover.php` (§7) |

Pentru starea `esuat_critic`, procedura este cea din §7 de mai jos.

### Despre backup-uri

- Se păstrează în `storage/app/private/backups` (în afara rădăcinii web, cu `.htaccess` „Require all denied”, permisiuni 600).
- Tipuri: `complet` (bază de date + `public/media` + `storage/app/private`), `pre_actualizare` (bază de date + fișierele de cod atinse), `pre_restaurare` (creat automat înaintea unei restaurări), `incarcat`.
- Backup-ul `pre_actualizare` **nu** conține `public/media` și fișierele private: actualizările nu le pot modifica.
- Curățarea automată (`backups.keep`, implicit 10) păstrează ultimele N backup-uri din fiecare tip (`complet`, `pre_actualizare`, `pre_restaurare`) și le șterge pe cele mai vechi.
- Faceți un backup complet și descărcați-l înaintea unei actualizări importante.

## 6. Verificarea de sănătate

După migrații, instalatorul:

1. execută o interogare simplă în baza de date;
2. scoate temporar site-ul din mentenanță și apelează `GET /health?token=<token>` (tokenul este în `storage/app/private/health.token`), de până la 3 ori, la 2 secunde distanță;
3. răspunsul trebuie să fie `ok: true` cu versiunea nouă. Cu token valid, `/health` verifică: baza de date conține pagini publicate, `storage/framework` este scriibil, versiunea din configurare.

Interpretarea rezultatului:

| Rezultat | Efect |
|---|---|
| `ok` + versiunea așteptată | actualizare reușită |
| HTTP 5xx (în afară de 503) | eșec → rollback |
| conexiune imposibilă, alt cod sau răspuns neașteptat | neconcludent (multe servere blochează cererile către propriul domeniu) → **verificare internă**: versiunea din `config/fepo.php`, existența paginilor publicate, `storage/framework` scriibil; dacă una eșuează → rollback |

Fără token, `/health` răspunde doar `{"ok": true}` și nu expune versiunea.

## 7. Recuperare de urgență: `recover.php`

Pentru cazul în care panoul nu mai pornește (stare `esuat_critic`, eroare PHP fatală, mentenanță blocată).

- Rulează **doar din linia de comandă**. Prin web răspunde 404 și este, în plus, interzis de `.htaccess` din rădăcină.
- Nu depinde de framework.
- Necesită cPanel → *Terminal* sau o sarcină cron temporară. Fără niciuna dintre ele, recuperarea se face manual: ștergerea fișierului `storage/framework/down` și a cache-urilor din `bootstrap/cache` prin File Manager, apoi restaurarea fișierelor din backup.

| Comandă | Efect |
|---|---|
| `php recover.php status` | director, stare mentenanță, data instalării, versiunea din cod |
| `php recover.php list` | backup-urile disponibile |
| `php recover.php maintenance-off` | scoate site-ul din mentenanță și șterge cache-urile de configurare, rute și evenimente |
| `php recover.php restore-code <backup.zip>` | restaurează fișierele de cod dintr-un backup `pre_actualizare` |
| `php recover.php restore-db <backup.zip>` | restaurează baza de date din backup |

Înainte de orice restaurare, `recover.php` verifică backup-ul: manifestul trebuie să fie al aplicației și fiecare hash trebuie să corespundă.

### Procedură după o actualizare eșuată critic

```bash
php recover.php status
php recover.php list                                   # căutați fepo-pre_actualizare-<dată>-….zip
php recover.php restore-code fepo-pre_actualizare-….zip
php recover.php restore-db   fepo-pre_actualizare-….zip
php recover.php maintenance-off
```

Limite:

- `restore-code` rescrie fișierele salvate, dar **nu șterge** fișierele noi aduse de actualizarea eșuată.
- `restore-db` elimină tabelele care nu existau în backup (în afară de `sessions`, `cache`, `cache_locks`) și înlocuiește datele curente. Datele introduse după momentul backup-ului se pierd.

Restaurarea unui backup complet se face, cât timp panoul funcționează, din *Administrare → Backup* (cere reconfirmare și textul `RESTAUREAZA`) sau cu `php artisan fepo:restore <fișier>`. Înaintea restaurării se creează automat un backup de siguranță.

## 8. Căi protejate

Trei mecanisme se suprapun:

| Mecanism | Căi | Comportament |
|---|---|---|
| `config/fepo.php → updates.protected_paths` + reguli fixe în `PackageVerifier` | `.env` (și orice `.env.*`), `storage/`, `public/media/`, `bootstrap/cache/`, `install.lock` | un pachet care le conține, la scriere sau la ștergere, este **respins integral** |
| `Installer::isProtected()` | `.htaccess`, `public/.htaccess`, `.user.ini`, `public/.user.ini`, `php.ini`, `public/php.ini` | fișierul este **sărit** (nici înlocuit, nici șters) și consemnat în jurnal; cPanel își ține versiunea PHP a domeniului în `.htaccess` |
| `NOT_IN_UPDATE` în `release.php` | toate cele de mai sus, plus `install.php` și `public/install.php` | nu sunt incluse în pachet la construire |

Consecințe practice:

- Datele (bază de date, fișiere încărcate, imagini), secretele (`.env`) și setările serverului nu pot fi modificate de o actualizare.
- `config/fepo.php` **este** înlocuit la fiecare actualizare. Nu îl editați pe server: modulele se pornesc din `.env` (`FEPO_MODULE_*`), iar cheile publice se schimbă doar printr-un release.
- O modificare necesară în `.htaccess` nu poate fi livrată prin actualizare; se face manual.

## 9. Listă de control pentru un release

- [ ] Cheia publică este în `platform/config/fepo.php`.
- [ ] Testele trec local (`platform/tests`).
- [ ] Changelog scris.
- [ ] `release.php update …` rulat cu `--previous` al versiunii publicate anterior.
- [ ] `release.php verify` confirmă pachetul.
- [ ] Hash-ul SHA-256 afișat de utilitar este notat și transmis împreună cu pachetul.
- [ ] Backup complet făcut și descărcat de pe site înainte de instalare.
- [ ] După instalare: versiunea din *Actualizări*, pagina *Securitate*, o cerere de ofertă de test.
