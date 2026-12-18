# Securitatea platformei FEPO

Documentul descrie doar măsurile implementate în cod, cu fișierul în care se găsesc, apoi limitele cunoscute și modul de raportare a unei vulnerabilități.

## Raportarea unei vulnerabilități

Scrieți la **office@fepo.ro**.

- Includeți: adresa afectată, pașii de reproducere, impactul estimat și, dacă există, o dovadă de concept.
- Nu trimiteți date personale reale ale clienților și nu accesați date care nu vă aparțin.
- Nu publicați detaliile înainte de a primi un răspuns.

În repo nu există o politică formală de divulgare (termene de răspuns, cheie PGP, program de recompense).

## 1. Antete HTTP și CSP

`app/Http/Middleware/SecurityHeaders.php`, aplicat tuturor răspunsurilor din grupul `web`.

| Antet | Valoare |
|---|---|
| `Content-Security-Policy` | vezi mai jos |
| `X-Content-Type-Options` | `nosniff` |
| `X-Frame-Options` | `DENY` |
| `Referrer-Policy` | `strict-origin-when-cross-origin` |
| `Permissions-Policy` | camera, microfon, geolocație, plăți, USB și `interest-cohort` dezactivate |
| `Cross-Origin-Opener-Policy` | `same-origin` |
| `Strict-Transport-Security` | `max-age=31536000; includeSubDomains`, doar pe HTTPS |
| `X-Powered-By` | eliminat |
| pe `/admin/*` | `Cache-Control: no-store, private` și `X-Robots-Tag: noindex, nofollow` |

Politica CSP:

- **nonce per cerere** (18 octeți aleatori), transmis și către Vite; `script-src 'nonce-…' 'strict-dynamic' 'self' https:` — rulează doar scripturile randate de aplicație sau încărcate de ele; atributele de eveniment inline și scripturile injectate sunt blocate;
- `default-src 'self'`, `object-src 'none'`, `base-uri 'self'`, `frame-ancestors 'none'`, `font-src 'self'`;
- `form-action 'self' https://accounts.google.com`;
- `img-src` și `connect-src` permit, în plus, domeniile Google Analytics / Tag Manager / Ads; `frame-src` permite Google Maps și Tag Manager;
- `upgrade-insecure-requests` pe HTTPS.

Instalatorul (`install.php`) are propriul set de antete, cu `default-src 'none'`.

## 2. CSRF și sesiuni

- Protecția CSRF standard Laravel este activă pe toate rutele `web`. Singura excepție: `dezabonare/*` (dezabonare cu un clic din clientul de email, protejată de URL semnat); ruta există doar dacă modulul „prospecting” este pornit.
- `GET /api/crm/v1/summary` nu folosește sesiune și nici cookie-uri (doar citire, cu token Bearer).
- Instalatorul are token CSRF propriu și cookie de sesiune `HttpOnly`, `SameSite=Strict`.
- Sesiuni (din `.env` scris de instalator): stocate în baza de date, criptate, cookie `Secure` când site-ul este pe HTTPS, `SameSite=lax`, `HttpOnly`, durată 120 de minute.
- Identificatorul de sesiune este regenerat la autentificare și după pasul 2FA.
- Panoul are expirare la inactivitate (`security.idle_minutes`, implicit 30, configurabil între 5 și 240).
- Administratorul poate închide sesiunile altor utilizatori; fiecare utilizator își poate închide celelalte sesiuni.

## 3. Autentificare, 2FA și parole

`app/Http/Controllers/Admin/AuthController.php`, `app/Services/TwoFactor.php`, `app/Http/Middleware/AdminAuthenticate.php`, `app/Support/PasswordRules.php`.

**2FA obligatoriu.** Fiecare cerere în panou cere: cont activ, 2FA configurat și trecut în sesiunea curentă. Un cont fără 2FA este trimis la configurare și nu poate accesa altceva.

- TOTP (RFC 6238), cod de 6 cifre, cu protecție la reutilizare: un cod din același pas de timp sau dintr-unul mai vechi este respins.
- Coduri de recuperare de unică folosință, stocate ca hash.
- Secretul TOTP și codurile de recuperare sunt criptate în baza de date.

**Reconfirmare pentru operațiuni sensibile** (`RequireRecentConfirmation`): parolă + cod TOTP nou, valabilă 10 minute. Se aplică la: utilizatori, export și ștergere de cereri, backup (descărcare, restaurare, încărcare, ștergere), setări de securitate, conectarea OAuth Google, regenerarea codurilor și reconfigurarea 2FA, integrarea CRM, ștergerea conversațiilor AI. Instalarea unei actualizări cere separat parola și un cod TOTP nou.

**Parole.**

- Minimum 12 caractere, cu litere mari, litere mici și cifre.
- Respinse: o listă scurtă de parole foarte comune și parolele care conțin partea dinaintea lui `@` din email.
- Stocate cu bcrypt (`BCRYPT_ROUNDS=12`); rehash automat la autentificare dacă parametrii s-au schimbat.
- La autentificare se execută întotdeauna o verificare de hash, inclusiv pentru conturi inexistente, iar mesajul de eroare este același.

**Recuperarea accesului**: `php artisan fepo:admin <email>` (doar linie de comandă) — parolă temporară nouă, 2FA resetat, sesiunile utilizatorului șterse, acțiune consemnată în audit.

## 4. Limitarea ratei

| Țintă | Limită | Sursă |
|---|---|---|
| Autentificare, per email + IP | 5 eșecuri, blocare 15 minute | `AuthController` |
| Autentificare, per IP | 25 de eșecuri pe oră | `AuthController` |
| `POST /admin/autentificare` | 30 pe minut | `routes/admin.php` |
| Cod 2FA | 5 eșecuri / 15 minute; ruta 20 pe minut | `AuthController`, rute |
| Configurare 2FA | 8 eșecuri / 15 minute | `AuthController` |
| Reconfirmare | 5 eșecuri / 15 minute | `AuthController` |
| Confirmarea unei actualizări | 5 eșecuri / 10 minute | `UpdateController` |
| `POST /solicita-oferta`, `POST /mesaj` | 20 la 10 minute pe rută | `routes/web.php` |
| Cereri de ofertă acceptate, per IP | 6 pe oră | `QuoteController` |
| Mesaje de contact acceptate, per IP | 8 pe oră | `QuoteController` |
| Asistent AI | 60 pe minut pe rută; 30 de cereri pe oră per IP (configurabil); 20 de mesaje per conversație | `routes/assistant.php`, `AssistantController`, `Assistant` |
| API CRM | 30 pe minut | `routes/crm-api.php` |

## 5. Roluri și permisiuni

- Cinci roluri (`User::ROLES`): administrator, marketing / traduceri, inginer, vânzări, doar vizualizare. Matricea completă este în [ARCHITECTURE.md](ARCHITECTURE.md) §9.
- Verificarea se face pe server (`admin.can:<permisiune>` sau în controler), nu doar prin ascunderea meniurilor.
- Doar administratorul are: utilizatori, securitate, jurnal de audit, backup, actualizări, SMTP, Google, asistent AI, unificarea duplicatelor, integrarea API.
- Un cont dezactivat pierde imediat toate permisiunile și este deconectat la următoarea cerere.
- Modulele moștenite „prospecting” și „offers” sunt oprite; adresele lor răspund 404 (`ModuleEnabled`).

## 6. Formulare publice (anti-spam)

`app/Support/FormGuard.php` — fără captcha de la terți:

- câmp-capcană (`website`) invizibil pentru oameni;
- marcaj de timp criptat: formularele trimise în mai puțin de 3 secunde sau mai vechi de 24 de ore sunt respinse;
- respingerea textelor cu mai mult de 3 linkuri sau cu marcaj `[url=` / `<a href`;
- limite per IP (§4);
- validare strictă pe server a fiecărui câmp (`QuoteController`).

## 7. Fișiere încărcate

### Cereri de ofertă

`app/Services/UploadInspector.php`, `app/Services/QuoteService.php`, `config/fepo.php → uploads`.

- **Listă albă de extensii**: `pdf, dwg, dxf, step, stp, iges, igs, stl, jpg, jpeg, png, zip`.
- **Limite**: 10 fișiere, 20 MB pe fișier, 60 MB pe cerere.
- **Nume**: respins dacă oricare parte a numelui este o extensie executabilă (de exemplu `desen.php.pdf`).
- **Conținut**: tipul detectat (`finfo`) este comparat cu o listă de tipuri periculoase; semnătura și structura trebuie să corespundă extensiei (PDF, JPEG, PNG, ZIP, DWG, STEP, IGES, DXF, STL). Sunt respinse fișierele care conțin PHP oriunde în conținut și cele care încep cu marcaj HTML, SVG, XML, script sau antet de executabil.
- **Imagini**: decodate efectiv; respinse peste 60 de milioane de pixeli.
- **Arhive ZIP**: deschise doar în citire, niciodată dezarhivate pe disc; cel mult 200 de intrări, 200 MB declarați, raport de compresie maxim 100; respinse arhivele imbricate, intrările criptate, căile absolute sau cu `..` și orice intrare cu extensie nepermisă.
- **PDF cu conținut activ** (`/JavaScript`, `/JS`, `/Launch`, `/EmbeddedFile`): acceptat, dar marcat `flagged`, cu avertisment vizibil în cerere.
- **Antivirus**: opțional, prin ClamAV (`CLAMAV_PATH` către `clamscan` / `clamdscan`). Fără el, starea fișierului este `not_scanned`; aplicația nu afișează niciodată „curat” fără o scanare reală. Un fișier infectat este respins.

**Stocare privată**: `storage/app/private/quotes/{an}/{id}/`, cu nume aleatoare de 40 de caractere; numele original este păstrat, curățat, doar în baza de date, împreună cu tipul detectat și hash-ul SHA-256. Fișierele nu sunt accesibile prin URL public; descărcarea se face doar din panou, cu permisiunea `quotes.files`. Atașamentele CRM (`storage/app/private/crm`) urmează aceeași regulă și cer `crm.manage`.

### Imagini din panou

`app/Services/MediaService.php`: doar JPEG, PNG și WebP, validate și **reencodate** cu GD — reencodarea elimină EXIF-ul și orice date atașate fișierului. `public/media/.htaccess` oprește execuția de scripturi, interzice fișierele `.php`, `.phtml`, `.phar`, `.svg` etc. și setează `nosniff`.

### Protecția directoarelor

- `storage/.htaccess`, `vendor/.htaccess` (adăugat la release), directoarele de backup și de actualizări: „Require all denied”.
- `.htaccess` din rădăcină (când pachetul stă direct în `public_html`): interzice directoarele aplicației și fișierele sensibile; fără `mod_rewrite`, interzice tot.
- `public/.htaccess`: fișierele ascunse (cu punct) sunt interzise; listarea directoarelor este oprită.

## 8. Actualizări semnate

Detalii în [UPDATE_GUIDE.md](UPDATE_GUIDE.md).

- Semnătură Ed25519 detașată peste manifest; cheia privată nu există pe server și nu este în repo.
- Hash SHA-256 pentru fiecare fișier; fișierele nedeclarate sau lipsă duc la respingere.
- Protecție Zip Slip (căi absolute, `..`, backslash, caractere de control), respingerea linkurilor simbolice și a arhivelor-bombă.
- Căi protejate: `.env`, `storage/`, `public/media/`, `bootstrap/cache/`, `install.lock`; fișierele de configurare a serverului (`.htaccess`, `.user.ini`, `php.ini`) nu sunt înlocuite.
- Doar treceri la o versiune mai nouă; fără downgrade.
- Instalarea cere permisiunea `updates`, parola și un cod TOTP nou.
- Backup verificat înainte de modificări; restaurare automată la eșec.

## 9. Secrete și criptare

| Ce | Cum este protejat |
|---|---|
| Parola SMTP, cheia API a asistentului AI, secretele și tokenurile Google, cheile modulului de prospectare | criptate cu `APP_KEY` în tabela `settings` (`Setting::put(…, true)`); rămân criptate și în cache; nu sunt reafișate după salvare |
| Secret TOTP, coduri de recuperare | coloane criptate (`User::casts`) |
| Tokenul API CRM | se păstrează doar hash-ul SHA-256; comparare în timp constant |
| `.env` | scris cu permisiuni 600; `APP_KEY` generat aleatoriu la instalare |
| Adrese IP ale vizitatorilor | în cereri și conversații AI se păstrează doar un HMAC-SHA256 al adresei, cu `APP_KEY` (`FormGuard::ipHash`) |
| Câmpuri sensibile în erori | `password`, `code`, `api_key`, `smtp_password` etc. nu sunt reafișate în formulare după o eroare (`bootstrap/app.php`) |

## 10. Jurnal de audit

`app/Models/AuditLog.php`, vizibil în *Administrare → Jurnal* (permisiunea `audit`).

- Înregistrează: autentificări reușite, eșuate și blocate, 2FA, reconfirmări, cereri primite și șterse, backup-uri, actualizări (verificate, respinse, pornite, instalate, eșuate), modificări de securitate, sesiuni revocate, resetări de administrator, instalarea.
- Fiecare intrare: utilizator, acțiune, subiect, IP, user agent, date, moment.
- Valorile cheilor care conțin `password`, `api_key`, `secret`, `token`, `code`, `totp` etc. sunt înlocuite cu `[ascuns]`.
- Retenție: 365 de zile (`security.audit_days`), aplicată de `fepo:prune`.

Pagina *Securitate* afișează și ultimele autentificări eșuate, sesiunile active și un set de verificări: HTTPS, depanare oprită, mediu de producție, cookie securizat, instalator blocat, 2FA pe toate conturile active, versiunea PHP, inaccesibilitatea din web a `.env`, a jurnalelor și a directorului `vendor`.

## 11. Backup

`app/Services/BackupService.php`.

- Dump SQL în PHP pur (fără acces la shell) + `public/media` + `storage/app/private`, cu manifest de hash-uri SHA-256.
- Fiecare backup este redeschis și verificat imediat după creare.
- Stocat în `storage/app/private/backups`, cu permisiuni 600.
- Zilnic prin cron (02:40); se păstrează ultimele 10 backup-uri complete.
- Descărcarea, restaurarea, încărcarea și ștergerea cer reconfirmare; restaurarea cere și tastarea cuvântului `RESTAUREAZA`.
- Înaintea unei restaurări se creează automat un backup de siguranță.
- La restaurare se scriu doar fișiere din `public/media/` și `storage/app/private/`, cu validarea căilor.
- La restaurarea pe o instalare cu alt `APP_KEY`, secretele sunt recriptate cu cheia curentă.

## 12. Instalator

- Cheie de instalare citită din `storage/app/private/install-key.txt` (dovedește accesul la fișiere), comparată în timp constant.
- După instalare: `install.lock` blochează instalatorul (403), cheia este ștearsă, iar fișierele instalatorului sunt șterse dacă permisiunile o permit.
- `recover.php` rulează doar din linia de comandă (404 prin web).

## 13. Date personale, consimțământ și terți

**Consimțământ** (`resources/js/consent.js`, `app/Support/TagConfig.php`):

- fără identificatori Google configurați, nu se încarcă nicio etichetă și nu apare niciun banner;
- în modul `basic` (implicit), nicio etichetă Google nu se încarcă înainte de acord;
- acord separat pentru analiză și marketing; retragerea șterge cookie-urile Google și reîncarcă pagina;
- schimbarea versiunii politicii repune întrebarea;
- în administrare se introduc doar identificatori validați, nu cod.

**Formulare**: acceptarea politicii de confidențialitate este obligatorie și datată (`privacy_accepted_at`), împreună cu versiunea politicii; acordul de marketing este separat și opțional.

**Ce nu se trimite către analitice:**

- evenimentele trec printr-o listă albă de parametri (`form_type`, `link_label`, `step`, `file_count`, `source`, `project_type`), trunchiați la 60 de caractere;
- nu se trimit nume, emailuri, telefoane, denumiri de companii, nume de fișiere sau text liber;
- la clic pe un link de telefon sau email se trimite doar tipul evenimentului, nu numărul sau adresa;
- pagina de confirmare emite doar evenimente dintr-o listă fixă (`rfq_submitted`, `contact_submitted`), cu tipul de proiect ca singur parametru.

**Atribuire**: `utm_*`, pagina de intrare și doar gazda referrer-ului (niciodată URL-ul complet), reținute pe server, în sesiune, fără cookie suplimentar.

**Hartă**: conținutul Google Maps se încarcă doar la clic.

**Asistentul AI** (opțional; `app/Services/Ai/Assistant.php`):

- oprit implicit (`ai.enabled = false`) și ascuns până când administratorul introduce o cheie API și îl activează;
- către furnizorul extern se trimit: promptul de sistem (numele firmei, telefoanele publice, baza de cunoștințe activă, capacitățile confirmate, serviciile și întrebările frecvente publicate) și textul conversației vizitatorului;
- **nu** se trimit: fișierele încărcate în formularul de ofertă, datele din cererile de ofertă, datele din CRM;
- mesajele vizitatorului sunt limitate la 1500 de caractere; există buget zilnic și lunar, peste care asistentul se oprește;
- conversațiile sunt legate de un hash al sesiunii și de un hash al IP-ului, nu de IP-ul în clar; retenție 30 de zile (`ai.retention_days`), aplicată de `fepo:prune`;
- datele propuse de asistent pentru formular sunt doar o sugestie pe care vizitatorul o acceptă explicit.

**API-ul de sinteză CRM**: doar numărul de oportunități pe etape; fără date personale, denumiri de clienți sau valori; dezactivat implicit.

**Ștergere**: un administrator poate șterge definitiv o cerere împreună cu fișierele ei (cu reconfirmare, consemnat în audit).

## 14. Limite cunoscute

Lucruri care nu sunt implementate sau care depind de configurarea serverului.

1. **Cheia publică de semnare lipsește din repo.** `updates.public_keys` este gol; până la adăugarea unei chei nu poate fi instalată nicio actualizare (vezi UPDATE_GUIDE.md §1).
2. **Backup-urile nu sunt criptate și conțin `APP_KEY`.** Manifestul fiecărui backup include cheia aplicației, iar backup-ul complet include toate fișierele private (desene ale clienților, atașamente). Un backup descărcat trebuie tratat ca un secret; cine îl obține poate decripta secretele din baza de date.
3. **Backup-urile stau pe același server.** Nu există copiere automată în altă locație; descărcarea periodică este manuală. Backup-urile `pre_actualizare` și `pre_restaurare` nu sunt curățate automat.
4. **Antivirusul este opțional.** Pe hosting partajat fără ClamAV, fișierele clienților rămân `not_scanned`. Verificările de conținut reduc riscul pentru server, nu și pentru calculatorul pe care fișierul este deschis.
5. **Fișierele CAD sunt verificate doar structural** (antet / format). Un fișier valid ca format, dar rău-intenționat pentru un anumit program CAD, nu este detectat.
6. **Proxy-uri de încredere: toate, implicit** (`TRUSTED_PROXIES=*` în `bootstrap/app.php`). Dacă serverul nu se află în spatele unui proxy, antetul `X-Forwarded-For` poate fi falsificat, ceea ce slăbește limitele pe IP și IP-ul din audit. Pe un asemenea server, setați `TRUSTED_PROXIES` în `.env`.
7. **CSP permite stiluri inline** (`style-src 'unsafe-inline'`). `script-src` conține și `'self' https:` ca rezervă pentru browserele fără `strict-dynamic`; în acele browsere politica pentru scripturi este mai permisivă.
8. **HSTS** este trimis fără `preload` și doar pe HTTPS; redirecționarea HTTP → HTTPS nu este făcută de aplicație, ci trebuie activată în cPanel.
9. **Instalare direct în `public_html`**: protecția fișierelor aplicației depinde de `.htaccess` și `mod_rewrite`. Varianta sigură este rădăcina domeniului pe `public/`.
10. **Fără captcha.** Protecția anti-spam se bazează pe capcană, timp și limite pe IP; un atac distribuit o poate ocoli.
11. **Fără retenție automată pentru cereri și CRM.** `fepo:prune` șterge conversații AI, fișiere temporare și jurnal de audit; cererile de ofertă, fișierele lor, lead-urile și contactele se șterg doar manual. Nu există o funcție de export al datelor unei persoane.
12. **Jurnalul de audit păstrează IP-ul în clar** și user agent-ul, 365 de zile. Perioada (`security.audit_days`) și numărul de backup-uri păstrate (`backups.keep`) nu au câmp în panou.
13. **Recuperarea fără SSH este limitată.** `recover.php` și `fepo:admin` cer cPanel Terminal sau o sarcină cron temporară.
14. **Înlocuirea fișierelor la actualizare este atomică per fișier, nu pe ansamblu**; consistența este asigurată de modul mentenanță și de rollback. Rollback-ul și `recover.php restore-code` nu elimină în toate cazurile fișierele noi aduse de o actualizare eșuată.
15. **Token de sănătate în URL.** `/health?token=…` poate ajunge în jurnalele de acces ale serverului; tokenul oferă doar citirea stării și a versiunii.
16. **Texte legale nevalidate.** Politicile din `database/content/fepo-legal.php` trebuie validate juridic și completate cu datele firmei înainte de lansare.
17. **Fără audit extern.** În repo nu există un raport de test de penetrare sau de audit de securitate independent. Există teste automate (`platform/tests`) pentru verificatorul de pachete, RFQ, CRM, module și verificarea de sănătate; pentru acest document nu au fost rulate.
18. **Module oprite, cod prezent.** Codul modulelor „prospecting” și „offers” rămâne în aplicație; pornirea lor din `.env` activează funcții care nu fac parte din livrarea FEPO (inclusiv cereri HTTP către site-uri terțe și trimiteri de email).
