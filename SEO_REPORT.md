# Raport SEO

Data: 18 decembrie 2026. Măsurători făcute local, pe build-ul de producție, cu Lighthouse (profil mobil, cu încetinire simulată).
Nu sunt măsurători din producție: se repetă pe domeniul real după lansare.

## Rezultate Lighthouse

| Pagină | Performanță | Accesibilitate | Bune practici | SEO | LCP | CLS |
|---|---|---|---|---|---|---|
| `/` | 68* | 100 | 100 | **100** | 2,0 s | 0 |
| `/proiectare` | 100 | 100 | 100 | **100** | 0,8 s | 0 |
| `/contact` | 100 | 100 | 100 | **100** | 0,8 s | 0 |
| `/engineering-lab` | 69* | 97** | 100 | **100** | 2,0 s | 0,011 |
| `/solicita-oferta` | 100 | 100 | 100 | **100** | 1,1 s | 0,013 |

\* Scorul de performanță al paginilor cu scenă 3D este tras în jos de timpul de blocare al scenei (8,9 s pe pagina principală), rulată aici pe un
procesor fără placă grafică (randare software). Pe un dispozitiv real cifra va fi alta și **trebuie măsurată**; LCP și CLS nu
depind de scenă, pentru că primul ecran afișează imediat o imagine statică, iar biblioteca 3D se încarcă abia după aceea.

\** Pe telefon, reperele numerotate de pe model aveau 22 px (minimul recomandat este 24 px). Au fost mărite la 24 px după măsurătoare; pagina nu a fost remăsurată.

## Ce este implementat

- **Titlu și meta-descriere unice** pe fiecare pagină (site-ul vechi nu avea nicio meta-descriere). Un test automat verifică pe
  toate adresele din sitemap: un singur `h1`, titlu ≤ 70 de caractere, descriere între 70 și 170, canonical corect, fără duplicate.
- **Adrese păstrate**: toate paginile vechi au aceeași adresă; restul sunt redirecționate 301 ([docs/URL-MAP.md](docs/URL-MAP.md)).
- **Date structurate** (JSON-LD): `LocalBusiness` cu adresă, telefon, e-mail, logo și `parentOrganization` (Argento Group) pe toate
  paginile; `BreadcrumbList` pe paginile interioare. Nu se declară recenzii, prețuri sau certificări.
- **`sitemap.xml`** generat din conținutul publicat (pagini, proiecte, Engineering Lab) și **`robots.txt`** care îl indică și exclude
  administrarea și pagina de confirmare a cererii.
- **Open Graph** cu imagine pe fiecare pagină.
- **hreflang**: pregătit. Cu o singură limbă activă nu se emite; apare automat, împreună cu `x-default`, când se activează a doua limbă.
- **Imagini**: formate moderne, dimensiuni declarate (fără salturi de aranjare), text alternativ pentru fiecare fotografie importată.

## Ce rămâne de făcut

| Subiect | Stare |
|---|---|
| Măsurători Core Web Vitals pe dispozitive reale și pe domeniul final | nefăcut |
| Verificarea domeniului în Google Search Console și trimiterea sitemap-ului | după lansare, din administrare |
| Date juridice (denumire, CUI) în datele structurate | apar automat după completarea lor în administrare |
| Pagini în alte limbi (EN, DE, HU, FR, IT) | structura există; nu există traduceri validate, deci nu sunt publicate |
| Scheme `Service` / `FAQPage` pe paginile de servicii | implementat: `Service` pe cele cinci pagini de servicii, `FAQPage` doar pentru întrebările afișate efectiv pe pagină (test în `SeoTest`) |
| Texte mai bogate pentru cele 5 proiecte | lipsesc informațiile de la FEPO (avem doar titluri și fotografii) |
