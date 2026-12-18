# Ghid de lucru pentru acest depozit

Proiect: platforma web FEPO (ștanțe și matrițe, Târgu Mureș, membru Argento Group). Client final: FEPO. Dezvoltator: VITIM SRL.
Limba interfeței, a conținutului, a comentariilor din cod și a mesajelor de commit: română, cu diacritice.

## Structură

- `platform/` – aplicația Laravel 13 (PHP 8.3, MySQL/MariaDB, Blade, Vite, JS simplu fără framework). Tot ce se livrează este aici.
- `legacy-backup/` – arhiva site-ului vechi. Doar pentru consultare; nu se modifică, nu se publică, nu se leagă imagini din ea.
- `tools/release/release.php` – construiește și semnează pachetele (instalare cPanel și actualizare).
- `docs/` – rapoarte și manuale. `PROJECT_STATUS.md` din rădăcină se actualizează la fiecare etapă.

## Comenzi

```bash
cd platform
npm run build                      # obligatoriu după orice schimbare în resources/css sau resources/js
php artisan test                   # MySQL de test; toate clasele pornesc de la FepoSeeder (tests/TestCase.php)
php artisan migrate:fresh --seed   # bază de date curată cu conținutul FEPO
```

## Reguli care nu se negociază

1. **Nu se inventează** servicii, utilaje, certificări, toleranțe, capacități, clienți, prețuri sau termene. Ce nu este confirmat
   de FEPO rămâne necompletat (datele juridice se introduc manual din administrare).
2. **Logo-ul și identitatea FEPO nu se modifică.** Culori: bleumarin `#050568`, albastru `#0E4FC1`, cyan `#0FE2E8`, violet `#800EE4`.
3. **Modelul 3D este ilustrativ** și apare mereu cu eticheta de model demonstrativ.
4. **Fișierele clienților** stau în `storage/app/private`, se descarcă doar autentificat, ca atașament, și nu se execută niciodată.
5. **Fără parole implicite, fără secrete în depozit.** Cheia privată de semnare a pachetelor nu se păstrează nici în depozit, nici pe hosting.
6. **Analytics**: doar evenimente cu câmpurile din lista permisă din `resources/js/consent.js`; niciodată date personale sau nume de fișiere.
7. **Traducerile** se publică doar după validare; implicit este activă numai româna.
8. Depozitul Argento Group nu se modifică fără aprobare explicită.
9. Nu se raportează ca finalizat ceva ce nu a fost implementat și testat.

## Convenții

- Configurarea aplicației: `config/fepo.php` (`config('fepo.…')`); setări editabile: `setting()` / `lsetting()`.
- Conținutul inițial: `database/content/fepo.php` + `FepoSeeder` (nu suprascrie o instalare existentă).
- Tipuri de secțiuni: `app/Support/SectionTypes.php` + `resources/views/sections/{tip}.blade.php`.
- Stiluri publice: `resources/css/app.css` (bază) + `resources/css/fepo.css` (identitatea FEPO). CSP strict cu nonce: fără script sau stil inline.
- Orice animație are variantă pentru `prefers-reduced-motion` și funcționează fără JavaScript.
- Module moștenite oprite: `config('fepo.modules.prospecting')`, `config('fepo.modules.offers')`.
- Comenzi programate: `fepo:*` în `routes/console.php`.
