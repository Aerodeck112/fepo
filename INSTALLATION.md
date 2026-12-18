# Instalarea platformei FEPO pe cPanel (fără SSH)

Ghidul descrie ce face efectiv `platform/install.php`. Tot ce este necesar se face din cPanel: File Manager, MySQL Databases, MultiPHP Manager / Select PHP Version, Cron Jobs.

## Pe scurt

1. Construiți pachetul `fepo-<versiune>-cpanel.zip` (vezi [UPDATE_GUIDE.md](UPDATE_GUIDE.md) §2).
2. Urcați și dezarhivați pachetul; setați rădăcina domeniului pe `public`.
3. Creați o bază de date goală și un utilizator.
4. Deschideți `https://domeniu/install.php`, copiați cheia de instalare din File Manager, completați formularul.
5. Adăugați linia de cron.
6. Autentificați-vă în `/admin`, configurați 2FA, SMTP și datele juridice ale firmei.

## 1. Cerințe de server

Verificate de instalator în secțiunea „1. Verificarea serverului”.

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
| `upload_max_filesize` | ≥ 32M |
| HTTPS | certificat activ |

Pe server nu sunt necesare Node, Composer sau acces SSH. Apache trebuie să aibă `mod_rewrite` și să respecte fișierele `.htaccess`.

### Setări PHP pentru formularul de ofertă

Limitele formularului RFQ sunt în `config/fepo.php → uploads`: cel mult **10 fișiere**, **20 MB pe fișier**, **60 MB în total** pe cerere. PHP trebuie să permită cel puțin atât; altfel fișierele sunt respinse de PHP înainte să ajungă la aplicație.

| Directivă PHP | Minim pentru RFQ | Recomandat |
|---|---|---|
| `upload_max_filesize` | 20M | 32M (pragul verificat de instalator) |
| `post_max_size` | peste 60M | 64M sau mai mult |
| `max_file_uploads` | 10 | valoarea implicită PHP (20) este suficientă |
| `memory_limit` | 128M | 256M |
| `max_execution_time` | 60 | 120 |

Se setează din cPanel → *MultiPHP INI Editor* (sau *Select PHP Version → Options*).

Observații:

- Instalatorul compară numeric doar `upload_max_filesize` (cu 32M). Valoarea `post_max_size` este afișată, dar **nu** este verificată: controlați-o manual.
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

Instalatorul este o singură pagină cu cinci secțiuni, urmată de o pagină de rezultat.

### Secțiunea 1 — Verificarea serverului

Tabelul cerințelor din §1. Dacă o cerință obligatorie lipsește, formularul nu este afișat: corectați și reîncărcați pagina.

### Secțiunea 2 — Cheia de instalare

La prima deschidere, instalatorul generează fișierul:

```
storage/app/private/install-key.txt
```

Conține o cheie aleatoare: un prefix scurt urmat de 20 de caractere hexazecimale. Deschideți fișierul în File Manager, copiați conținutul și lipiți-l în câmpul „Cheie de instalare”. Cheia dovedește că persoana care instalează are acces la fișierele contului; fără ea, instalarea este respinsă. Fișierul este șters automat la finalul instalării.

### Secțiunea 3 — Site

Adresa site-ului, cu `https://` și fără `/` la final (exemplu: `https://www.fepo.ro`). Câmpul este precompletat din adresa curentă.

### Secțiunea 4 — Baza de date

Server (implicit `localhost`), port (implicit `3306`), numele bazei, utilizatorul și parola create la §3.

### Secțiunea 5 — Administrator

- Nume, email, parolă și confirmarea ei.
- Regulile parolei: minimum 12 caractere, cu litere mici, litere mari și cifre; nu poate conține partea dinaintea lui `@` din email.
- Opțional: adresa pentru notificările de cereri noi (precompletată cu `office@fepo.ro`).

### Ce se întâmplă la „Instalează”

1. Validarea datelor și testarea conexiunii la baza de date (versiune, bază goală).
2. Scrierea fișierului `.env` (permisiuni 600): `APP_KEY` nou, `APP_ENV=production`, `APP_DEBUG=false`, limba `ro`, fusul `Europe/Bucharest`, sesiuni în baza de date și criptate, cookie securizat dacă adresa este `https`.
3. Migrațiile (crearea tabelelor).
4. Conținutul inițial: pagini, servicii, imagini, redirect-uri (`FepoSeeder`).
5. Crearea contului de administrator (rol `admin`).
6. Salvarea adresei de notificări, generarea tokenului de sănătate (`storage/app/private/health.token`), înregistrarea în jurnalul de audit.
7. Generarea cache-urilor (`artisan optimize`).
8. Scrierea `install.lock`, ștergerea cheii de instalare și încercarea de a șterge `install.php` și `public/install.php`.
9. Verificări HTTP asupra site-ului (vezi §7) și afișarea liniei de cron.

Dacă un pas eșuează, instalatorul afișează eroarea. Înainte de a relua: ștergeți din phpMyAdmin tabelele create și ștergeți fișierul `.env`.

## 5. Cei 9 pași din specificație și instalatorul real

Specificația cerea un instalator în 9 pași. Implementarea nu este un asistent cu 9 ecrane, ci **o singură pagină cu 5 secțiuni numerotate și o pagină de rezultat**. Corespondența:

| # | Pas cerut | În instalator | Unde se face efectiv |
|---|---|---|---|
| 1 | Cerințe de server | Da — secțiunea 1 | automat, la deschiderea paginii |
| 2 | Permisiuni pe directoare | Da — în același tabel din secțiunea 1 (nu este un pas separat) | automat; directoarele lipsă sunt create dacă se poate |
| 3 | Bază de date | Da — secțiunea 4; conexiunea este testată la trimitere | în instalator |
| 4 | Date site / companie | **Parțial** — se cere doar adresa site-ului (secțiunea 3) și, opțional, emailul de notificări | datele firmei vin din conținutul inițial (nume, adresă, telefon, email); **datele juridice se completează după instalare, în administrare** (§9) |
| 5 | Cont de administrator | Da — secțiunea 5 | în instalator |
| 6 | SMTP | **Nu** — `.env` primește doar `MAIL_MAILER=smtp` | după instalare: *Administrare → SMTP și notificări* (§8) |
| 7 | Securitate | **Parțial, fără ecran propriu** — cheia de instalare (secțiunea 2), token CSRF pe formular, `APP_KEY` nou, depanare oprită, `.env` cu permisiuni 600, sesiuni criptate | 2FA se configurează obligatoriu la prima autentificare; restul din *Administrare → Securitate* |
| 8 | Verificare finală | Da — automat, pe pagina de rezultat | cereri HTTP către `/health`, `/.env`, `/storage/logs/laravel.log`, `/vendor/autoload.php` |
| 9 | Blocare | Da — automat | `install.lock` + ștergerea fișierelor instalatorului |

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

**Făcute de instalator** (tabelul „Verificări după instalare”):

| Adresă | Rezultat așteptat |
|---|---|
| `/health` | răspunde 200 |
| `/.env` | nu răspunde 200 |
| `/storage/logs/laravel.log` | nu răspunde 200 |
| `/vendor/autoload.php` | nu răspunde 200 |

Dacă `/.env` răspunde 200, mutați imediat rădăcina domeniului pe directorul `public` (§2). Pagina de rezultat trimite aici la `docs/INSTALARE.md`, fișier care nu există; ghidul valabil este cel de față. Pe unele servere cererile către propriul domeniu sunt blocate; atunci coloana arată „fără răspuns” și verificarea trebuie făcută din browser.

**De făcut manual:**

- [ ] `install.php` și `public/install.php` nu mai există. Dacă ștergerea automată nu a reușit, ștergeți-le din File Manager (rămân oricum blocate de `install.lock`).
- [ ] `storage/app/private/install-key.txt` nu mai există.
- [ ] Autentificare în `/admin` și configurarea 2FA; salvați codurile de recuperare.
- [ ] *Administrare → Securitate*: toate verificările sunt bifate (HTTPS, depanare oprită, cookie securizat, instalator blocat, `.env` / jurnale / `vendor` inaccesibile din web).
- [ ] SMTP configurat și email de test primit (§8).
- [ ] Panoul principal arată că cron-ul rulează; lista „De completat” este parcursă.
- [ ] O cerere de ofertă de test, cu un fișier de 15–20 MB, ajunge în *Cereri* și în CRM, iar emailurile sosesc.
- [ ] Primul backup creat din *Administrare → Backup* și descărcat într-un loc sigur.
- [ ] Cheia publică de semnare este prezentă în pachetul instalat (vezi UPDATE_GUIDE.md §1); fără ea nu se pot instala actualizări.

## 8. SMTP

*Administrare → SMTP și notificări* (`/admin/setari/smtp`):

- server, port, criptare (STARTTLS 587 / SSL 465), utilizator, parolă, expeditor;
- destinatarii notificărilor pentru cereri noi, câte o adresă pe rând.

Parola se stochează criptat. Butonul de test trimite un email de probă. Până la configurare, emailurile rămân în coadă și nu se pierd; se trimit după ce SMTP funcționează.

## 9. Completarea datelor juridice ale firmei

Instalatorul nu cere aceste date, iar site-ul vechi nu le publica; conținutul inițial le lasă goale.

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
| „Cheia de instalare este incorectă” | Copiați din nou tot conținutul `storage/app/private/install-key.txt` (inclusiv prefixul), fără spații. |
| „Baza de date nu este goală” | Folosiți o bază nouă sau ștergeți tabelele rămase de la o încercare anterioară. |
| „Instalarea a fost finalizată” (403) | Există `install.lock`. Instalatorul nu poate fi rulat a doua oară. |
| Fișierele din RFQ sunt respinse | `upload_max_filesize` / `post_max_size` sunt sub limitele din §1. |
| Cron-ul eșuează cu mesaj despre versiunea PHP | Linia de cron folosește alt PHP decât site-ul; folosiți calea completă. |
| Acces pierdut la contul de administrator | `php artisan fepo:admin <email>` din cPanel → *Terminal* (sau o sarcină cron temporară): generează o parolă nouă și resetează 2FA. Fără Terminal sau cron, această recuperare nu este disponibilă. |
