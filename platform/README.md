# ARGENTO GROUP: platforma hub-ului

Laravel 13 / PHP 8.3, cu MySQL sau MariaDB, pentru cPanel. Se instalează fără SSH, Node sau Composer pe server.

- Brief și reguli: `../docs/BRIEF.md`, `../CLAUDE.md`
- Instalare: `../docs/INSTALARE.md`
- Actualizări semnate și recuperare: `../docs/ACTUALIZARI.md`
- Pachete: `php ../tools/release/release.php package|update|verify|keygen`

## Module

- Site public în 7 limbi (RO, EN, HU, DE, BG, IT, FR): tehnologii, demonstrația ștanțării progresive, politici.
- Cereri de ofertă (RFQ) cu desene STEP, DXF sau PDF. Rutarea internă merge la compania responsabilă, iar confirmarea pleacă în limba clientului.
- Ofertare:
  - tarife versionate;
  - calculator determinist;
  - revizii;
  - aprobare tehnică și comercială;
  - PDF;
  - trimitere o singură dată.
- Prospectare și campanii:
  - dovezi cu sursă și scor explicabil;
  - reguli de contact pe țară și listă de excludere;
  - simulare implicită.
- Panou: 2FA, roluri, jurnal de audit, backup și restaurare, actualizări ZIP semnate Ed25519, coadă de emailuri în baza de date, cron.

## Dezvoltare locală

```bash
composer install && npm ci && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan test
```
