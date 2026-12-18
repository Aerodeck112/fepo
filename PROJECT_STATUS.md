# Starea proiectului FEPO

Actualizat: 18 decembrie 2026 · Versiune: 1.0.0 (candidat de lansare, nepublicat) · Ramură: `claude/beautiful-mccarthy-pvgd29`

**Pe scurt:** platforma este construită și trece toate testele automate (80 din 80) într-un mediu local. Nu a fost încă instalată
pe găzduirea reală și are nevoie de câteva informații și decizii de la FEPO înainte de lansare.

## Stare pe faze

| Faza | Stare | Observații |
|---|---|---|
| 1. Audit și arhivare site vechi | **gata** | 523 de resurse arhivate în `legacy-backup/`, raport în `docs/AUDIT-LEGACY.md` |
| 2. Fundația platformei | **gata** | Laravel 13, PHP 8.3, MySQL; marca veche a platformei de grup a fost înlocuită |
| 3. Conținut și structură | **gata, de validat** | 17 pagini + 5 proiecte + Engineering Lab; texte bazate doar pe site-ul vechi |
| 4. Design și animație | **gata** | verificat pe desktop și telefon în Chromium |
| 5. Engineering Lab | **gata** | testat automat; performanța pe dispozitive reale nemăsurată |
| 6. Cerere de ofertă în 5 pași | **gata** | testat cap-coadă, inclusiv fără JavaScript |
| 7. CRM | **gata** | Kanban în 11 etape verificat în browser |
| 8. Administrare, instalare, actualizări | **parțial** | instalarea din ZIP verificată local; lipsesc cheia de semnare și un test pe cPanel |
| 9. SEO, analytics, securitate, accesibilitate | **parțial** | SEO 100 în Lighthouse; lipsesc măsurători reale și testele pe alte browsere |
| 10. Livrare | **în lucru** | pachetul `fepo-1.0.0-cpanel.zip` se construiește; nepublicat |

## Ce trebuie de la FEPO

1. **Datele juridice** (denumire, CUI, nr. registrul comerțului) – FEPO le introduce ulterior din Administrare → Companie; apar
   automat în subsol, în politici și în datele structurate.
2. **Lista de utilaje, programele CAD/CAM, certificările** – se completează ulterior. Paginile respective nu afișează nimic neconfirmat.
3. **Detalii despre cele 5 proiecte** (ce face piesa, material, anul) – acum au doar titlu și fotografii.
4. **Acces la găzduire** (cPanel) și la contul Google (Search Console, eticheta existentă GT-P3NSNCPV) pentru lansare.
5. **Datele SMTP** pentru trimiterea e-mailurilor.

## Politici

Politica de confidențialitate și politica de cookies sunt scrise complet (`database/content/fepo-legal.php`) și descriu ce face
efectiv platforma: datele colectate, temeiurile, destinatarii, termenele de păstrare, cookie-urile și cheile din memoria browserului,
toate verificate față de cod. Două puncte depind de FEPO și trebuie confirmate: termenul de 3 ani pentru cererile fără comandă
(panoul de administrare semnalează cererile mai vechi, ștergerea se face manual) și termenul de 6 luni pentru candidaturi.
Textele nu țin loc de consultanță juridică.

## Ce mai este de făcut din partea noastră

- generarea cheii de semnare a actualizărilor (cheia privată rămâne la VITIM, în afara depozitului) și un test real de actualizare;
- instalare de probă pe cPanel și verificarea cron-ului, a e-mailului și a limitelor de încărcare;
- măsurători de performanță pe dispozitive reale; teste în Firefox și Safari; test cu cititor de ecran;
- traduceri (EN, DE, HU, FR, IT): structura există, conținutul nu; se publică numai după validare;
- administrarea din panou a reperelor și textelor din Engineering Lab (acum sunt într-un fișier de conținut);
- baza de cunoștințe a asistentului AI (asistentul este oprit).

## Abateri față de cerințele inițiale

| Cerință | Ce s-a făcut | De ce |
|---|---|---|
| Instalator în 9 pași | o pagină cu 5 secțiuni + rezultat; SMTP și datele firmei în administrare | instalatorul existent este testat și mai scurt; restul pașilor nu blochează pornirea |
| Administrarea modelelor 3D și a reperelor din panou | conținutul laboratorului este într-un fișier (`database/content/lab.php`) | nefinalizat |
| Asistent AI | prezent, dar oprit și netestat cu un furnizor real | are nevoie de cheie API și de bază de cunoștințe validată |
| 6 limbi | doar româna este activă | nu se publică traduceri nevalidate |
| Module de prospectare și calcul de ofertă (moștenite) | oprite din configurare | nu fac parte din cerințele FEPO; calculatorul ar fi cerut tarife pe care nu le avem |

## Unde găsiți

- capturi de ecran: `docs/screenshots/`
- testare: [QA_REPORT.md](QA_REPORT.md) · SEO: [SEO_REPORT.md](SEO_REPORT.md)
- instalare: [INSTALLATION.md](INSTALLATION.md) · actualizări: [UPDATE_GUIDE.md](UPDATE_GUIDE.md)
- manual CRM: [docs/MANUAL-CRM.md](docs/MANUAL-CRM.md)
