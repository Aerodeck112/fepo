# Instalarea platformei FEPO pe cPanel (fără SSH)

Ghidul descrie ce face efectiv `platform/install.php`. Tot ce este necesar se face din cPanel: File Manager, MySQL Databases, MultiPHP Manager / Select PHP Version, Cron Jobs.

## Pe scurt

1. Construiți pachetul `fepo-<versiune>-cpanel.zip` (vezi [UPDATE_GUIDE.md](UPDATE_GUIDE.md) §2).
2. Urcați și dezarhivați pachetul; setați rădăcina domeniului pe `public`.
3. Creați o bază de date goală și un utilizator.
4. Deschideți `https://domeniu/install.php`, parcurgeți cei 9 pași (cheia de instalare se copiază din File Manager, la pasul 7).
5. Adăugați linia de cron.
6. Autentificați-vă în `/admin`, configurați 2FA și, dacă nu le-ați completat în instalator, SMTP și datele juridice ale firmei.

## 1. Cerințe de server

Verificate de instalator la pașii „1. Cerințe de server” și „2. Permisiuni pe directoare”.

**Obligatorii** (instalarea nu pornește fără ele):

| Cerință | Valoare |
|---|---|
| PHP | 8.3.0 sau mai nou |
| Extensii PHP | `pdo_mysql`, `mbstring`, `openssl`, `sodium`, `zip`, `gd`, `fileinfo`, `ctype`, `tokenizer`, `xml`, `dom`, `curl`, `filter`, `json`, `session` |
| Directoare scriibile | `storage`, `storage/framework`, `storage/logs`, `storage/app/private`, `bootstrap/cache`, `public`, `public/media`, plus directorul aplicației (pentru `.env` și `install.lock`) |
| `vendor/` | prezent (pachetul îl conține; pe server nu se rulează Composer) |
| Bază de date | MySQL 8.0+ sau MariaDB 10.3+, **goală** (verificat la trimiterea formularului) |

**Recomandate** (instalatorul afișează „Atenție”, dar permite continuarea):

| Cerință | Valoare verificată |
|---|---|
| GD cu suport WebP | `imagewebp` disponibil |
| `memory_limit` | ≥ 256M |
| `max_execution_time` | 0 sau ≥ 60 s (textul recomandă 120 pentru backup și actualizări) |
| `upload_max_filesize` | ≥ 20M (limita pe fișier a formularului de ofertă) |
| `post_max_size` | ≥ 60M (limita pe cerere a formularului de ofertă) |

HTTPS este verificat la pasul 7: fără certificat activ, instalarea continuă doar după bifarea unei confirmări explicite.

Pe server nu sunt necesare Node, Composer sau acces SSH. Apache trebuie să aibă `mod_rewrite` și să respecte fișierele `.htaccess`.

### Setări PHP pentru formularul de ofertă

Limitele formularului RFQ sunt în `config/fepo.php → uploads`: cel mult **10 fișiere**, **20 MB pe fișier**, **60 MB în total** pe cerere. PHP trebuie să permită cel puțin atât; altfel fișierele sunt respinse de PHP înainte să ajungă la aplicație.

| Directivă PHP | Minim pentru RFQ | Recomandat |
|---|---|---|
| `upload_max_filesize` | 20M (pragul verificat de instalator) | 25M (valoarea din `public/.user.ini`) |
| `post_max_size` | 60M (pragul verificat de instalator) | 70M (valoarea din `public/.user.ini`) |
| `max_file_uploads` | 10 | valoarea implicită PHP (20) este suficientă |
| `memory_limit` | 128M | 256M |
| `max_execution_time` | 60 | 120 |

Pachetul conține `public/.user.ini` cu `upload_max_filesize = 25M`, `post_max_size = 70M`, `max_file_uploads = 20`, `memory_limit = 256M`. Fișierul este citit de PHP când rulează ca PHP-FPM, CGI sau LiteSpeed (cazul obișnuit pe cPanel) și numai dacă rădăcina domeniului este `public` sau directorul pachetului; modificările lui pot avea nevoie de câteva minute ca să fie preluate. Accesul din web la el este interzis de `public/.htaccess`. Actualizările platformei nu îl înlocuiesc, deci îl puteți modifica.

Dacă instalatorul afișează în continuare „Atenție” la aceste două limite, măriți-le din cPanel → *MultiPHP INI Editor* (sau *Select PHP Version → Options*). MultiPHP INI Editor poate rescrie `.user.ini`.

Observații:

- Instalatorul compară numeric `upload_max_filesize` (cu 20M) și `post_max_size` (cu 60M). Sunt avertismente: nu opresc instalarea, dar fișierele mai mari decât limita PHP vor fi respinse de formularul de ofertă.
- Pachetele de actualizare pot avea până la 120 MB. Dacă depășesc `upload_max_filesize`, se urcă prin File Manager (vezi UPDATE_GUIDE.md §3).

## 2. Încărcarea pachetului și rădăcina domeniului

Pachetul se numește `fepo-<versiune>-cpanel.zip` și conține aplicația cu `vendor/` și `public/build/`. Arhiva site-ului vechi (`legacy-backup/`) nu face parte din pachet și nu se urcă pe server.

**Varianta recomandată — rădăcina domeniului pe `public`:**

1. În File Manager, creați un director în afara `public_html`, de exemplu `/home/<cont>/fepo`.
2. Urcați ZIP-ul acolo și folosiți *Extract*.
3. În cPanel → *Domains*, setați *Document Root* al domeniului pe `/home/<cont>/fepo/public`.

**Varianta alternativă — dezarhivare direct în `public_html`:**

Fișierul `.htaccess` din rădăcina pachetului interzice accesul la directoarele aplicației (`app`, `config`, `storage`, `vendor` …) și la fișierele sensibile (`.env*`, `artisan`, `install.lock`, `recover.php` …) și trimite restul cererilor în `public/`. Dacă `mod_rewrite` lipsește, același fișier interzice tot accesul. Varianta funcționează, dar protecția depinde de `.htaccess`; prima variantă este mai sigură.

În ambele cazuri:

- Selectați PHP 8.3+ pentru domeniu (*MultiPHP Manager*). cPanel scrie versiunea în `.htaccess`; actualizările nu înlocuiesc acest fișier.
- Activați SSL (*SSL/TLS Status → AutoSSL*) înainte de instalare, ca adresa site-ului să fie înregistrată cu `https://`.

## 3. Crearea bazei de date

În cPanel → *MySQL Databases*:

1. Creați o bază de date nouă.
2. Creați un utilizator cu parolă puternică.
3. Adăugați utilizatorul la baza de date cu **toate privilegiile**.

Notați numele complet al bazei și al utilizatorului (cu prefixul contului cPanel). Instalatorul refuză o bază de date care conține deja tabele.

## 4. Rularea instalatorului

Deschideți `https://domeniu/install.php`. La prima accesare a domeniului, `public/index.php` redirecționează singur spre instalator cât timp nu există nici `.env`, nici `install.lock`.

Instalatorul are **9 pași numerotați**, afișați ca listă în capul paginii. Pașii 1–7 sunt pe o singură pagină (un singur formular, un singur buton „Instalează”); pașii 8 și 9 rulează automat și apar pe pagina de rezultat.

### Pasul 1 — Cerințe de server

Tabelul cerințelor din §1 (PHP, extensii, `vendor/`, apoi recomandările: WebP, memorie, timp de execuție, `upload_max_filesize`, `post_max_size`). „Lipsește” = obligatoriu; „Atenție” = recomandat.

### Pasul 2 — Permisiuni pe directoare

Directoarele din §1 trebuie să fie scriibile (755). Directoarele lipsă sunt create automat dacă se poate. Dacă o cerință obligatorie de la pașii 1–2 lipsește, restul pașilor nu sunt afișați: corectați și reîncărcați pagina.

### Pasul 3 — Bază de date

Server (implicit `localhost`), port (implicit `3306`), numele bazei, utilizatorul și parola create la §3. Conexiunea, versiunea și faptul că baza este goală sunt verificate la „Instalează”.

### Pasul 4 — Site și companie

- **Adresa site-ului**, cu `https://` și fără `/` la final (exemplu: `https://www.fepo.ro`). Este precompletată din adresa curentă. Dacă pagina este servită prin https, o adresă cu `http://` este refuzată.
- **Date juridice ale companiei (opțional)**: denumire juridică, CUI (2–10 cifre, opțional cu prefixul `RO`), nr. Registrul Comerțului, sediul social. Câmpurile nu sunt precompletate. Ce completați se salvează în setările `company.legal_name`, `company.cui`, `company.reg_com`, `company.legal_address`; ce lăsați gol rămâne necompletat și se introduce mai târziu din administrare (§9).

### Pasul 5 — Cont de administrator

- Nume, email, parolă și confirmarea ei. Nu există parolă implicită.
- Regulile parolei: minimum 12 caractere, cu litere mici, litere mari și cifre; nu poate conține partea dinaintea lui `@` din email.
- Opțional: adresa pentru notificările de cereri noi (precompletată cu `office@fepo.ro`).

### Pasul 6 — E-mail (SMTP), opțional

Server, port, criptare (STARTTLS 587 / SSL/TLS 465 / fără), utilizator, parolă, expeditor (email și nume). Pasul poate fi sărit: lăsați toate câmpurile goale și configurați mai târziu din *Administrare → SMTP și notificări* (§8). Dacă îl completați, serverul și adresa expeditorului sunt obligatorii.

Valorile se salvează în aceleași setări pe care le folosește pagina din administrare (`smtp.host`, `smtp.port`, `smtp.encryption`, `smtp.username`, `smtp.password`, `smtp.from_email`, `smtp.from_name`); parola este stocată criptat cu `APP_KEY`. Instalatorul **nu** trimite niciun email și nu testează conexiunea SMTP: trimiteți emailul de test din administrare.

### Pasul 7 — Securitate

Un tabel cu ce a constatat instalatorul:

| Verificare | Ce înseamnă |
|---|---|
| HTTPS | Dacă pagina nu este pe https, apare un avertisment și o bifă obligatorie („Înțeleg că instalez fără HTTPS…”). După activarea SSL se schimbă în `.env` `APP_URL` la `https://` și `SESSION_SECURE_COOKIE=true`, apoi se șterge `bootstrap/cache/config.php` din File Manager (configurarea este ținută în cache; fără ștergere, modificarea din `.env` nu este preluată). |
| Rădăcina domeniului | „OK” dacă rădăcina este directorul `public`. Altfel, instalatorul cere adresa `/artisan` de pe propriul domeniu: dacă răspunde cu 200, fișierele aplicației se pot descărca din web și **instalarea este oprită** până mutați rădăcina pe `public`; dacă este blocată de `.htaccess`, apare doar recomandarea de a muta rădăcina; dacă serverul nu permite cereri către propriul domeniu, vi se cere să verificați adresa din browser. |
| Fișierul `.env` | Se creează cu permisiuni 600, `APP_KEY` nou și depanarea oprită; accesul din web la `/.env` este verificat printr-o cerere reală la pasul 8. |
| Proxy / CDN | Apare doar dacă cererea a venit printr-un proxy invers sau CDN (anteturile `X-Forwarded-Proto`, `X-Forwarded-For` sau `CF-Connecting-IP`). În acest caz instalatorul scrie `TRUSTED_PROXIES=*` în `.env`, ca https și adresele IP ale vizitatorilor să fie citite corect. Fără proxy, linia nu este scrisă și aplicația nu are încredere în niciun proxy. |

Urmează regulile aplicate (fără parolă implicită, 2FA obligatoriu la prima autentificare, cheia de instalare, blocarea de la final) și câmpul **Cheie de instalare**.

La prima deschidere, instalatorul generează fișierul:

```
storage/app/private/install-key.txt
```

Conține o cheie aleatoare: un prefix scurt urmat de 20 de caractere hexazecimale. Deschideți fișierul în File Manager, copiați conținutul și lipiți-l în câmpul „Cheie de instalare”. Cheia dovedește că persoana care instalează are acces la fișierele contului; fără ea, instalarea este respinsă. Fișierul este șters automat la finalul instalării. Formularul are și token CSRF.

### Ce se întâmplă la „Instalează”

1. Validarea tuturor datelor și testarea conexiunii la baza de date (versiune, bază goală). La o eroare nu se scrie nimic; formularul reapare cu valorile introduse, fără parole și fără cheia de instalare.
2. Scrierea fișierului `.env` (permisiuni 600): `APP_KEY` nou, `APP_ENV=production`, `APP_DEBUG=false`, limba `ro`, fusul `Europe/Bucharest`, sesiuni în baza de date și criptate, cookie securizat dacă adresa este `https`, `TRUSTED_PROXIES=*` doar dacă a fost detectat un proxy/CDN.
3. Migrațiile (crearea tabelelor).
4. Conținutul inițial: pagini, servicii, imagini, redirect-uri (`FepoSeeder`).
5. Salvarea datelor juridice completate la pasul 4 (după conținutul inițial, care le lasă goale).
6. Crearea contului de administrator (rol `admin`).
7. Salvarea adresei de notificări și a setărilor SMTP, generarea tokenului de sănătate (`storage/app/private/health.token`), înregistrarea în jurnalul de audit.
8. Generarea cache-urilor (`artisan optimize`).
9. Pasul 8 (verificarea finală) și pasul 9 (blocarea), descrise mai jos.

Dacă un pas eșuează, instalatorul afișează eroarea. Înainte de a relua: ștergeți din phpMyAdmin tabelele create și ștergeți fișierul `.env`.

### Pasul 8 — Verificare finală (automat, pe pagina de rezultat)

Fiecare verificare apare cu „OK”, „EȘUAT” sau „Atenție”:

| Verificare | Cum se face |
|---|---|
| Conexiunea la baza de date | interogare reală |
| Migrațiile bazei de date | toate fișierele de migrare sunt aplicate, niciuna în așteptare |
| Pagini publicate | cel puțin o pagină publicată |
| Cont de administrator | există un administrator activ |
| Directorul `storage/app/private` | se poate scrie în el |
| Site-ul răspunde | cerere HTTP la `/health` → 200 |
| Fișierele private, `.env`, jurnalele și `vendor` nu sunt accesibile din web | cereri HTTP la `/storage/app/private/health.token`, `/.env`, `/storage/logs/laravel.log`, `/vendor/autoload.php` → orice alt cod decât 200 |
| HTTPS, E-mail (SMTP), date juridice | informativ: „Atenție” dacă site-ul a fost instalat pe http, respectiv dacă pașii opționali nu au fost completați |

Sub tabel apare linia de cron (§6).

### Pasul 9 — Blocare (automat, pe pagina de rezultat)

Se scrie `install.lock`, se șterge cheia de instalare și se încearcă ștergerea fișierelor `install.php` și `public/install.php`. Pagina arată rezultatul fiecăreia; dacă ștergerea automată nu reușește, ștergeți fișierele din File Manager (rămân oricum blocate de `install.lock`, cu răspuns 403).

## 5. Cei 9 pași din specificație și instalatorul

| # | Pas | În instalator | Observații |
|---|---|---|---|
| 1 | Cerințe de server | Pasul 1, automat la deschiderea paginii | limitele de upload sunt avertismente |
| 2 | Permisiuni pe directoare | Pasul 2, automat | directoarele lipsă sunt create dacă se poate |
| 3 | Bază de date | Pasul 3 | conexiunea este testată la trimitere |
| 4 | Date site / companie | Pasul 4 | adresa site-ului obligatorie; datele juridice opționale, niciodată precompletate |
| 5 | Cont de administrator | Pasul 5 | fără parolă implicită |
| 6 | SMTP | Pasul 6, opțional | aceleași setări ca în *Administrare → SMTP și notificări*; parola criptată; fără email de test |
| 7 | Securitate | Pasul 7 | HTTPS, rădăcina domeniului, `.env`, proxy/CDN, cheia de instalare; 2FA se configurează la prima autentificare |
| 8 | Verificare finală | Pagina de rezultat, automat | verificări reale în baza de date și prin HTTP |
| 9 | Blocare | Pagina de rezultat, automat | `install.lock` + ștergerea cheii și a fișierelor instalatorului |

## 6. Linia de cron (obligatorie)

Pagina de rezultat afișează linia exactă, cu calea PHP detectată pe server. Forma ei:

```
* * * * * /opt/cpanel/ea-php83/root/usr/bin/php /home/<cont>/fepo/artisan schedule:run >/dev/null 2>&1
```

Adăugați-o în cPanel → *Cron Jobs*, cu rulare în fiecare minut.

- Folosiți calea completă afișată de instalator, nu `php`: PHP-ul din cron poate fi o versiune mai veche decât cea a site-ului.
- Dacă instalatorul precizează că nu a putut confirma calea, cereți furnizorului de hosting calea către PHP 8.3 pentru linia de comandă.

Ce rulează prin cron: trimiterea emailurilor din coadă (în fiecare minut), backup-ul zilnic (02:40), retenția datelor (03:10). Fără cron, emailurile sunt reîncercate doar când cineva lucrează în administrare, iar backup-ul automat nu se face.

## 7. Verificări după instalare

**Făcute de instalator**: tabelul de la pasul 8 (§4).

Dacă `/.env` sau `/storage/app/private/health.token` răspunde cu 200, mutați imediat rădăcina domeniului pe directorul `public` (§2). Pe unele servere cererile către propriul domeniu sunt blocate; atunci verificarea arată „Atenție – fără răspuns” și trebuie făcută din browser.

**De făcut manual:**

- [ ] `install.php` și `public/install.php` nu mai există. Dacă ștergerea automată nu a reușit, ștergeți-le din File Manager (rămân oricum blocate de `install.lock`).
- [ ] `storage/app/private/install-key.txt` nu mai există.
- [ ] Autentificare în `/admin` și configurarea 2FA; salvați codurile de recuperare.
- [ ] *Administrare → Securitate*: toate verificările sunt bifate (HTTPS, depanare oprită, cookie securizat, instalator blocat, `.env` / jurnale / `vendor` inaccesibile din web).
- [ ] SMTP configurat (în instalator sau în administrare) și email de test primit (§8).
- [ ] Panoul principal arată că cron-ul rulează; lista „De completat” este parcursă.
- [ ] O cerere de ofertă de test, cu un fișier de 15–20 MB, ajunge în *Cereri* și în CRM, iar emailurile sosesc.
- [ ] Primul backup creat din *Administrare → Backup* și descărcat într-un loc sigur.
- [ ] Cheia publică de semnare este prezentă în pachetul instalat (vezi UPDATE_GUIDE.md §1); fără ea nu se pot instala actualizări.

## 8. SMTP

Dacă nu ați completat pasul 6 din instalator sau vreți să schimbați datele: *Administrare → SMTP și notificări* (`/admin/setari/smtp`):

- server, port, criptare (STARTTLS 587 / SSL 465), utilizator, parolă, expeditor;
- destinatarii notificărilor pentru cereri noi, câte o adresă pe rând.

Parola se stochează criptat. Butonul de test trimite un email de probă. Până la configurare, emailurile rămân în coadă și nu se pierd; se trimit după ce SMTP funcționează.

## 9. Completarea datelor juridice ale firmei

Instalatorul le cere opțional la pasul 4; site-ul vechi nu le publica, iar conținutul inițial le lasă goale. Ce nu ați completat la instalare se introduce aici:

*Administrare → Setări → Companie, contact și subsol* (`/admin/setari/company`):

| Câmp | Cheie | Unde apare |
|---|---|---|
| Denumire juridică | `company.legal_name` | subsol, politici, date structurate |
| CUI | `company.cui` | (format: opțional `RO` + 2–10 cifre) |
| Nr. Registrul Comerțului | `company.reg_com` | |
| Sediul social | `company.legal_address` | politicile legale, ca sediu al operatorului de date |
| Cod poștal, program | `company.postal_code`, `company.hours` | contact |

Panoul principal listează la „De completat” denumirea juridică, CUI-ul, numărul de la Registrul Comerțului, codul poștal și programul cât timp lipsesc. Sediul social nu apare în această listă: verificați-l separat.

Politicile (confidențialitate, cookies) din `database/content/fepo-legal.php` folosesc substituenți precum `{{company}}` și `{{legal_address}}`. Comentariul din fișier precizează că textul trebuie validat juridic înainte de lansare.

## 10. Probleme frecvente

| Simptom | Cauză și rezolvare |
|---|---|
| Pagina „Site-ul cere PHP 8.3 sau mai nou” | Domeniul rulează altă versiune. *MultiPHP Manager* → alegeți PHP 8.3; dacă pare deja selectat, alegeți altă versiune și reveniți. |
| „Site-ul nu este pe HTTPS” | Activați SSL și redeschideți instalatorul cu `https://` sau bifați confirmarea de la pasul 7. |
| „Fișierele aplicației sunt accesibile din web” | Rădăcina domeniului nu este `public`, iar `.htaccess` nu este respectat. Setați *Document Root* pe `public` (§2). |
| „Cheia de instalare este incorectă” | Copiați din nou tot conținutul `storage/app/private/install-key.txt` (inclusiv prefixul), fără spații. |
| „Baza de date nu este goală” | Folosiți o bază nouă sau ștergeți tabelele rămase de la o încercare anterioară. |
| „Instalarea a fost finalizată” (403) | Există `install.lock`. Instalatorul nu poate fi rulat a doua oară. |
| Fișierele din RFQ sunt respinse | `upload_max_filesize` / `post_max_size` sunt sub limitele din §1 (`public/.user.ini` nu este aplicat de server): măriți-le din *MultiPHP INI Editor*. |
| Site în spatele unui CDN/proxy adăugat după instalare: adrese IP greșite sau redirecționări http/https | Adăugați în `.env` linia `TRUSTED_PROXIES=*` (sau adresele proxy-ului) și ștergeți `bootstrap/cache/config.php` din File Manager. |
| Cron-ul eșuează cu mesaj despre versiunea PHP | Linia de cron folosește alt PHP decât site-ul; folosiți calea completă. |
| Acces pierdut la contul de administrator | `php artisan fepo:admin <email>` din cPanel → *Terminal* (sau o sarcină cron temporară): generează o parolă nouă și resetează 2FA. Fără Terminal sau cron, această recuperare nu este disponibilă. |
