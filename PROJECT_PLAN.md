# Planul proiectului FEPO 2027

Concept: „FEPO – Aici începe producția.” / „Fiecare piesă metalică începe cu ingineria.”
Starea la zi a fiecărei etape este în [PROJECT_STATUS.md](PROJECT_STATUS.md).

| Faza | Conținut | Livrabile |
|---|---|---|
| 1. Audit și arhivare | crawl complet fepo.ro, inventar, analiză Argento Group | `legacy-backup/`, `docs/AUDIT-LEGACY.md` |
| 2. Fundație | platforma Laravel, marcă, configurare, bază de date | `platform/` |
| 3. Conținut și structură | pagini din site-ul vechi + pagini noi pe servicii, meniuri, redirecționări | `database/content/fepo.php`, `docs/URL-MAP.md` |
| 4. Design și animație | direcția „foaie de desen tehnic”, scena 3D din primul ecran, secțiunile paginii principale | `resources/css/fepo.css`, `resources/js/home.js` |
| 5. Engineering Lab | model 3D interactiv, ciclul de ștanțare, mod educativ, glosar | `resources/js/lab/`, `/engineering-lab` |
| 6. Cerere de ofertă | configurator în 5 pași, fișiere private, număr RFQ, e-mailuri, atribuire | `/solicita-oferta` |
| 7. CRM | companii, contacte, lead-uri, oportunități (11 etape), proiecte, sarcini, rapoarte, API pentru grup | `/admin/crm` |
| 8. Administrare și operare | CMS, roluri, 2FA, backup, actualizări semnate, instalator | `install.php`, `tools/release/` |
| 9. SEO, analytics, securitate, accesibilitate | date structurate, hartă site, evenimente cu consimțământ, verificări | `SEO_REPORT.md`, `SECURITY.md`, `QA_REPORT.md` |
| 10. Livrare | pachet cPanel semnat, documentație, predare | ZIP de instalare, ghiduri |

## Principii

- Se păstrează adresele și conținutul real al site-ului vechi; nimic nu se inventează.
- Un singur moment spectaculos (ștanța 3D); restul site-ului rămâne sobru și rapid.
- Totul funcționează fără JavaScript, fără WebGL și cu mișcare redusă.
- Instalare și actualizare din browser, pe găzduire cPanel, fără SSH și fără Node pe server.
