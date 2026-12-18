# FEPO – platforma web

Site-ul public, panoul de administrare și CRM-ul FEPO (steel engineering, Târgu Mureș): proiectare și fabricare de ștanțe și matrițe.
FEPO este membru al Argento Group. Dezvoltat de VITIM SRL.

## Ce conține depozitul

| Director | Conținut |
|---|---|
| `platform/` | aplicația (Laravel 13, PHP 8.3, MySQL/MariaDB, Blade, Vite) – acesta este pachetul care ajunge pe hosting |
| `legacy-backup/` | arhiva completă a site-ului vechi fepo.ro (pagini, media, SEO, capturi). **Nu** se publică și nu intră în pachetul de producție |
| `tools/` | utilitare de lucru: `legacy/` (arhivare site vechi), `release/` (construire și semnare pachete) |
| `docs/` | audit, harta URL-urilor, manualul CRM, API, capturi de ecran |

## Pornire locală

```bash
cd platform
composer install
npm install
npm run build
cp .env.example .env   # apoi completați DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

`migrate --seed` instalează conținutul FEPO (pagini, meniuri, fotografii reale din arhivă, redirecționări) prin `FepoSeeder`.
Contul de administrator se creează cu `php artisan fepo:admin` sau prin instalatorul grafic (`install.php`).

## Teste

```bash
cd platform
php artisan test                                   # are nevoie de o bază de date MySQL de test (vezi phpunit.xml)
BASE_URL=http://127.0.0.1:8000 node tests/e2e/rfq.e2e.js
```

## Documentație

- [PROJECT_STATUS.md](PROJECT_STATUS.md) – ce este gata, ce este în lucru, ce lipsește
- [ARCHITECTURE.md](ARCHITECTURE.md), [SECURITY.md](SECURITY.md)
- [INSTALLATION.md](INSTALLATION.md) (cPanel, fără SSH), [UPDATE_GUIDE.md](UPDATE_GUIDE.md)
- [SEO_REPORT.md](SEO_REPORT.md), [QA_REPORT.md](QA_REPORT.md), [docs/URL-MAP.md](docs/URL-MAP.md)
- [docs/AUDIT-LEGACY.md](docs/AUDIT-LEGACY.md), [docs/MANUAL-CRM.md](docs/MANUAL-CRM.md), [docs/API.md](docs/API.md)

## Reguli de conținut

Site-ul publică doar informații confirmate de FEPO. Nu se adaugă utilaje, certificări, toleranțe, capacități, clienți sau prețuri
care nu au o sursă reală. Modelul 3D din prima pagină și din Engineering Lab este ilustrativ și este etichetat ca atare.
