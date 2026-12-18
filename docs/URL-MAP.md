# Harta URL-urilor: site vechi → site nou

Sursa: arhiva completă din `legacy-backup/` (crawl din decembrie 2026). Site-ul vechi era WordPress + Elementor, doar în română,
cu 12 adrese HTML distincte. Paginile reale își păstrează exact adresa, deci nu se pierde nimic din indexarea existentă.

## Pagini păstrate la aceeași adresă

| Adresa veche (fepo.ro) | Adresa nouă | Observații |
|---|---|---|
| `/` | `/` | pagină nouă, cu scena 3D |
| `/despre-noi/` | `/despre-noi` | |
| `/servicii/` | `/servicii` | |
| `/analize-tehnice/` | `/analize-tehnice` | |
| `/proiectare/` | `/proiectare` | |
| `/realizare-stante/` | `/realizare-stante` | |
| `/proiecte-industriale-speciale/` | `/proiecte-industriale-speciale` | |
| `/proiecte/` | `/proiecte` | cele 5 proiecte au acum și pagină proprie: `/proiecte/{slug}` |
| `/job/` | `/job` | titlul paginii este „Cariere” |
| `/contact/` | `/contact` | |

Varianta cu `/` la final este redirecționată 301 spre varianta fără `/` de regula standard din `public/.htaccess` (Apache).
`www.fepo.ro` → `fepo.ro` se păstrează din configurarea domeniului (ca la site-ul vechi).

## Redirecționări 301 (instalate de `FepoSeeder`, editabile din Administrare → Marketing → Redirect-uri)

| Adresa veche | Destinație | De ce |
|---|---|---|
| `/sample-page` | `/` | pagina implicită WordPress, fără conținut FEPO |
| `/category/uncategorized` | `/` | arhivă goală (site-ul nu avea articole) |
| `/author/fepo` | `/despre-noi` | arhivă de autor |
| `/feed`, `/comments/feed` | `/` | fluxuri RSS goale |
| `/wp-sitemap.xml` | `/sitemap.xml` | harta nouă a site-ului |
| `/wp-login.php` | `/` | autentificarea WordPress nu mai există |

## Adrese care răspund 404 în site-ul nou

- `/wp-content/uploads/…` (imaginile vechi). Fotografiile au fost importate în biblioteca media și au adrese noi sub `/media/…`;
  imaginile vechi nu aveau pagini proprii și nu sunt redirecționate una câte una.
- `/wp-admin/`, `/wp-json/`, `/xmlrpc.php` – nu există echivalent public.

## Pagini noi (nu existau în site-ul vechi)

`/matrite`, `/procesul-de-fabricatie`, `/calitate`, `/argento-group`, `/engineering-lab`, `/solicita-oferta`,
`/politica-de-confidentialitate`, `/politica-cookies`, `/proiecte/{slug}` (5 proiecte).

## De verificat după lansare

- în Google Search Console: raportul „Pagini” pentru adresele vechi cu 404 neașteptat;
- dacă apar adrese vechi care nu sunt în tabel, se adaugă din administrare, fără intervenție în cod.
