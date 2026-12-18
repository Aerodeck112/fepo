# Raport de testare (QA)

Data: 18 decembrie 2026. Mediu: PHP 8.3, MariaDB 10.11, Chromium (Playwright), build de producție. Toate verificările au fost
făcute local, într-un mediu de dezvoltare; **nimic nu a fost testat încă pe găzduirea reală cPanel**.

## Teste automate: 80 din 80 trec

| Suită | Teste | Ce acoperă |
|---|---|---|
| `RfqTest` | 26 | configuratorul de ofertă: validare, număr RFQ, e-mailuri, atribuire UTM, respingerea fișierelor periculoase (PHP mascat, SVG, HTML, arhive cu căi periculoase, „zip bomb”), stocare privată, descărcare doar autentificat |
| `CrmTest` | 14 | preluarea automată a cererilor, deduplicare, etapele Kanban, drepturi pe roluri, rapoarte, API-ul pentru grup |
| `PlatformTest` | 12 | pagini publice, antete de securitate, coada de e-mail, protecții anti-spam, autentificare cu 2FA, roluri, backup și restaurare |
| `PackageVerifierTest` | 10 | pachete de actualizare: semnătură, fișiere modificate sau nedeclarate, căi protejate, versiuni |
| `FepoSiteTest` | 6 | toate paginile FEPO, adresele vechi și redirecționările, eticheta modelului 3D, lipsa datelor inventate, limba unică |
| `LabTest` | 5 | pagina Engineering Lab și conținutul ei |
| `UpdateHealthTest` | 3 | verificarea de sănătate după actualizare și revenirea automată |
| `SeoTest` | 2 | metadate unice și valide pe toate adresele din sitemap, robots.txt |
| `ModulesTest` | 2 | modulele moștenite oprite răspund 404 și nu apar în meniu |

## Teste în browser (Playwright)

| Scenariu | Rezultat |
|---|---|
| Configurator de ofertă, 5 pași: desktop 1440 px, telefon 390 px, doar cu tastatura, fără JavaScript (`tests/e2e/rfq.e2e.js`) | trece |
| Engineering Lab: 41 de verificări – comenzi, selecție cu tastatura, ciclul de ștanțare, evenimente de analiză, fără WebGL, mișcare redusă, fără JavaScript (`tests/e2e/lab.e2e.js`) | trece |
| Instalare de la zero din pachetul ZIP: instalator → bază de date → cont de administrator → blocare → site funcțional | trece (o rulare) |
| Autentificare în administrare cu parolă și cod 2FA; un cod deja folosit este refuzat | trece |
| CRM: o cerere trimisă din site apare în Kanban; mutarea cu drag-and-drop se păstrează după reîncărcare | trece |

Capturi de ecran: `docs/screenshots/site/`, `docs/screenshots/rfq/`, `docs/screenshots/lab/`.

## Lighthouse (local, profil mobil)

Accesibilitate 97–100, bune practici 100, SEO 100 pe cele cinci pagini măsurate. Detalii și limitele măsurătorii în
[SEO_REPORT.md](SEO_REPORT.md).

## Ce NU a fost testat

- **Găzduirea reală**: instalarea pe cPanel, cron-ul, trimiterea de e-mail prin SMTP real, limitele PHP de încărcare
  (formularul acceptă 20 MB pe fișier; serverul trebuie configurat la fel).
- **Performanța scenei 3D pe dispozitive reale** (telefoane, laptopuri fără placă grafică dedicată). Aici a rulat doar cu randare software.
- **Actualizarea prin pachet semnat, cap-coadă**: verificatorul și revenirea au teste, dar nu s-a generat încă o cheie de semnare
  și nu s-a instalat un pachet de actualizare real peste o instalare.
- **Asistentul AI**: este oprit și nu a fost încercat cu o cheie reală.
- **Antivirus**: integrarea ClamAV a fost testată doar cu un program simulat.
- **Browsere**: doar Chromium. Firefox și Safari (inclusiv iOS) nu au fost verificate.
- **Cititoare de ecran**: verificare automată și cu tastatura, fără test manual cu NVDA / VoiceOver.
- **Capturile individuale**: din cele 52 de capturi ale laboratorului a fost privită o parte, nu toate.
- **Texte juridice**: politicile de confidențialitate și cookies sunt scrise și verificate față de comportamentul platformei, dar nu au fost revizuite de un jurist.

## Probleme cunoscute

- Instalatorul are o singură pagină cu 5 secțiuni, nu 9 pași separați; SMTP și datele firmei se completează după instalare,
  din administrare (detalii în [INSTALLATION.md](INSTALLATION.md)).
- Pe telefon în format portret, ștanța din primul ecran apare destul de mică.
- Backupurile nu sunt criptate; trebuie păstrate în afara directorului public (așa sunt implicit) și descărcate periodic.
- Recuperarea de urgență (`recover.php`, `fepo:admin`) are nevoie de Terminalul din cPanel sau de un cron temporar.
