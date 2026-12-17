# Auditul site-ului vechi fepo.ro

Data capturii: 17 decembrie 2026. Unealtă: `tools/legacy/crawl_fepo.py` (crawl HTML + WP REST API public), `tools/legacy/screenshots.js`.

## Platformă

- WordPress + Elementor (temă Hello/Royal Elementor Addons), o singură limbă (ro-RO). Comutatorul de limbă afișează „RO”; `/en/`, `/hu/`, `/de/` răspund HTTP 402 (plugin de traducere fără abonament activ).
- `www.fepo.ro` redirecționează 301 către `fepo.ro` (canonicul actual este fără „www”).
- Google tag: `GT-P3NSNCPV`. Fonturi: Poppins (titluri), Raleway (text), încărcate de la Google Fonts.
- Nicio pagină nu are meta description, Open Graph sau date structurate. Imaginile nu au text alternativ.
- Nu există documente PDF, fișiere descărcabile sau materiale video pe site.

## Ce s-a salvat

- 515 resurse, 81.2 MB, cu SHA-256 în `legacy-backup/manifest.json` și `.csv`.
- `documents/`: 1, `media/`: 493, `pages/`: 21.
- Capturi de ecran desktop și mobil pentru cele 10 pagini reale: `legacy-backup/screenshots/`.
- Conținutul brut din WP REST API (pagini, media, categorii): `legacy-backup/api/`.
- Meta date per pagină: `legacy-backup/seo/pages-meta.json|csv`; `robots.txt` și sitemap-urile în `seo/` și `media/`.

## Pagini

| URL vechi | Titlu | Meta description | Cuvinte |
|---|---|---|---|
| https://fepo.ro/ | Fepo – Steel Engineering parte Argento-Group | — | 248 |
| https://fepo.ro/analize-tehnice/ | Analize și soluții tehnice – Fepo | — | 86 |
| https://fepo.ro/author/fepo/ | fepo – Fepo | — | 114 |
| https://fepo.ro/category/uncategorized/ | Uncategorized – Fepo | — | 155 |
| https://fepo.ro/contact/ | Contact – Fepo | — | 32 |
| https://fepo.ro/despre-noi/ | Despre Noi – Fepo | — | 163 |
| https://fepo.ro/job/ | Joburi – Fepo | — | 30 |
| https://fepo.ro/proiectare/ | Proiectare – Fepo | — | 130 |
| https://fepo.ro/proiecte-industriale-speciale/ | Proiecte industriale speciale – Fepo | — | 114 |
| https://fepo.ro/proiecte/ | Proiecte – Fepo | — | 64 |
| https://fepo.ro/realizare-stante/ | Realizare Producție Ștanțe FEPO – Fepo | — | 156 |
| https://fepo.ro/sample-page/ | Sample Page – Fepo | — | 245 |
| https://fepo.ro/servicii/ | Servicii – Fepo | — | 92 |

`/sample-page/`, `/category/uncategorized/` și `/author/fepo/` sunt resturi ale instalării WordPress, fără conținut FEPO.

## Meniu

FEPO (acasă) · Despre Noi · Servicii (Analize și soluții tehnice, Proiectare, Realizare Producție Ștanțe FEPO, Proiecte industriale speciale) · Joburi · Contact · Proiecte.

Subsol: Argento Group (argento-group.com), Elgarom (elgarom.ro), FEPO, Euronarcis (euronarcis.com); ANPC SAL și SOL; formular de abonare la newsletter.

## Informații de companie găsite pe site

- Denumire afișată: FEPO, „steel engineering”; titlul paginii principale: „Fepo – Steel Engineering parte Argento-Group”.
- Contact: office@fepo.ro · 0756 73 75 57 · 540191 Târgu Mureș, Str. Barajului nr. 3, jud. Mureș.
- Servicii declarate: proiectare; realizare ștanțe și matrițe; analize și soluții tehnice (studiu de fezabilitate, alegerea metodelor de lucru, simulare); proiecte industriale speciale; consultanță, execuție și mentenanță.
- Afirmații: „20+ ani de experiență”; „unul dintre furnizorii de top ai industriei construcțiilor”; testarea ștanțelor „pe liniile noastre de presă”; „tehnologie de măsurare de ultimă generație”.
- Proiecte (doar titlu și fotografie, fără pagină de detaliu): Ștanță progresivă Balama 100; Matriță asamblat Balama 100; Ștanță progresivă perforare-debitare 50z – 50 (2) – 75z; Ștanță progresivă elemente metalice; Ștanță perforare și debitare complexă cu pastile interschimbabile.
- Joburi: doar beneficii generale, fără posturi deschise.

### Ce NU există pe site (nu se inventează)

Date juridice (denumire legală, CUI, nr. registrul comerțului), listă de utilaje, software CAD/CAM folosit, toleranțe, dimensiuni sau tonaje maxime, certificări, clienți, industrii deservite în afara „construcțiilor”, termene de execuție.

## Identitate vizuală măsurată

- Logo: `legacy-backup/media/wp-content/uploads/2023/09/logo.png` (207 × 63 px, raster; nu există variantă vectorială sau negativă pe site) și simbolul `cropped-logo.png` (512 × 512).
- Culorile logo-ului: bleumarin `#050568` (text), albastru `#0E4FC1`, violet `#800EE4`, cyan `#0FE2E8` / `#0AA2D7` (inelul).
- Culori folosite în temă: albastru `#0E4FC1`-like pe butoane și subsol, bleu deschis pe accente; `#FD8127` și `#605BE5` provin din șablonul Elementor și nu apar în paginile reale.
- Fotografie: ștanțe reale pe fundal alb, echipa în tricouri albe FEPO, stație CAD, desen tehnic cu șubler.

## Fotografii reale folosite în pagini (22)

| Fișier (uploads/) | Dimensiune | Pagini |
|---|---|---|
| 2023/09/anpc-sal1-1.png | 500 × 124 | acasa, analize-tehnice, contact, despre-noi, job, proiectare, proiecte, proiecte-industriale-speciale, realizare-stante, servicii |
| 2023/09/anpc-sol.png | 500 × 124 | acasa, analize-tehnice, contact, despre-noi, job, proiectare, proiecte, proiecte-industriale-speciale, realizare-stante, servicii |
| 2023/09/cropped-logo.png | 512 × 512 | acasa, analize-tehnice, contact, despre-noi, job, proiectare, proiecte, proiecte-industriale-speciale, realizare-stante, servicii |
| 2023/09/logo.png | 207 × 63 | acasa, analize-tehnice, contact, despre-noi, job, proiectare, proiecte, proiecte-industriale-speciale, realizare-stante, servicii |
| 2024/05/1111-scaled.jpg | 2560 × 1707 | proiecte |
| 2024/05/260de3d650d79af2208bbf275f19740b-1.jpg | 6000 × 4000 | job |
| 2024/05/2952d3bac950961ce87226bc1d74c341-1-scaled.jpg | 2560 × 1707 | proiecte |
| 2024/05/2952d3bac950961ce87226bc1d74c341-scaled.jpg | 2560 × 1707 | acasa |
| 2024/05/2952d3bac950961ce87226bc1d74c341.jpg | 3600 × 2400 | acasa |
| 2024/05/3ee7d848f894c203d846879100a3bf0d-scaled.jpg | 2560 × 1704 | proiecte |
| 2024/05/6cc24a934d465b9cb68d7005fb7f180f-3.jpg | 750 × 440 | acasa, despre-noi, servicii |
| 2024/05/94ad938f028261a8cd55f288671af8da-2.jpg | 750 × 750 | acasa, servicii |
| 2024/05/Untitled-design-2024-05-11T175830.447.png | 900 × 550 | acasa, servicii |
| 2024/05/Untitled-design-2024-05-17T104454.005.png | 802 × 900 | acasa, despre-noi, servicii |
| 2024/05/b20732af9c9ea873a2410e090589ce08-1-scaled.jpg | 2560 × 1707 | proiecte |
| 2024/05/b20732af9c9ea873a2410e090589ce08-scaled.jpg | 2560 × 1707 | acasa |
| 2024/05/b20732af9c9ea873a2410e090589ce08.jpg | 3600 × 2400 | acasa |
| 2024/05/be360e610d720019d7849130170551dc-scaled.jpg | 2560 × 1707 | proiecte |
| 2024/05/c5c5512b171382e740d22e781e79ce1d-1.jpg | 750 × 750 | despre-noi |
| 2024/05/d2ff930389d9725ef8eb4d5ce061f2a7-1-1-scaled.jpg | 2560 × 1707 | proiecte |
| 2024/05/d2ff930389d9725ef8eb4d5ce061f2a7-scaled.jpg | 2560 × 1707 | acasa |
| 2024/05/d2ff930389d9725ef8eb4d5ce061f2a7.jpg | 3600 × 2400 | acasa |

Restul bibliotecii media (Team-*, Testimonial-*, Post-*, Pic-*) este conținut demonstrativ al șablonului și nu se migrează; rămâne în arhivă.

## Resurse inaccesibile (14)

| Resursă | Motiv |
|---|---|
| /wp-json/wp/v2/font-families | HTTP 401 |
| /wp-json/wp/v2/font-families/(?P<font_family_id>[\d]+)/font-faces | HTTP 404 |
| /wp-json/wp/v2/global-styles | HTTP 404 |
| /wp-json/wp/v2/menu-items | HTTP 401 |
| /wp-json/wp/v2/template-parts | HTTP 401 |
| /wp-json/wp/v2/templates | HTTP 401 |
| https://fepo.ro/2024/05/11/navigation/ | HTTP 404 |
| https://fepo.ro/sitemap_index.xml | HTTP 404 |
| https://fepo.ro/en/ | HTTP 402 |
| https://fepo.ro/hu/ | HTTP 402 |
| https://fepo.ro/de/ | HTTP 402 |
| https://fepo.ro/wp-content/plugins/royal-elementor-addons/assets/css/lib/lightgallery/img/vimeo-play.png | HTTP 404 |
| https://fepo.ro/wp-content/plugins/royal-elementor-addons/assets/css/lib/lightgallery/img/video-play.png | HTTP 404 |
| https://fepo.ro/wp-content/plugins/royal-elementor-addons/assets/css/lib/lightgallery/img/youtube-play.png | HTTP 404 |

Niciuna nu conține conținut FEPO: sunt rute REST care cer autentificare, variante de limbă neactivate și trei pictograme lipsă dintr-un plugin.

## Probleme constatate

1. Certificatul SSL era expirat la 8 decembrie 2026 (nota din proiectul Argento Group); la 17 decembrie site-ul răspunde corect prin HTTPS.
2. Texte de șablon rămase în engleză („Get In Touch”, „Contact Us”, „We Would Be Happy To Hear From You”, „Send”).
3. Pagina „Proiecte” repetă aceleași proiecte, iar „Vezi mai mult” duce la `#`.
4. Greșeli: „filizofia”, „creem”, „Realzizare”.
5. Fără H1 pe majoritatea paginilor, fără meta description, fără alt.
6. „Sample Page” publică și indexabilă.
