# Starea proiectului FEPO

Actualizat: 18 decembrie 2026 · Versiune: 1.0.0 (candidat de lansare, nepublicat) · Ramură: `claude/beautiful-mccarthy-pvgd29`

**Pe scurt:** platforma este construită și trece toate testele automate (89 din 89) într-un mediu local. Pachetul de instalare 1.0.0 este construit și verificat
(instalare de la zero + actualizare semnată). Instalarea pe găzduirea reală o face VITIM; datele FEPO rămase se completează din administrare.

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
| 8. Administrare, instalare, actualizări | **gata, netestat pe cPanel** | instalator în 9 pași și actualizare semnată 1.0.0 → 1.0.1 verificate local cap-coadă; cheia de semnare generată |
| 9. SEO, analytics, securitate, accesibilitate | **parțial** | SEO 100 în Lighthouse; lipsesc măsurători reale și testele pe alte browsere |
| 10. Livrare | **pachet predat** | `fepo-1.0.0-cpanel.zip` (29,4 MB) predat VITIM împreună cu cheia privată de semnare; instalarea pe hosting o face VITIM |

## Ce trebuie de la FEPO

1. **Datele juridice** (denumire, CUI, nr. registrul comerțului) – FEPO le introduce ulterior din Administrare → Companie; apar
   automat în subsol, în politici și în datele structurate.
2. **Lista de utilaje, programele CAD/CAM, certificările** – se completează ulterior. Paginile respective nu afișează nimic neconfirmat.
3. **Detalii despre cele 5 proiecte** (ce face piesa, material, anul) – acum au doar titlu și fotografii.
4. **Contul Google** (Search Console, eticheta existentă GT-P3NSNCPV) pentru lansare. Instalarea pe găzduire o face VITIM.
5. **Datele SMTP** pentru trimiterea e-mailurilor.

## Politici

Politica de confidențialitate și politica de cookies sunt scrise complet (`database/content/fepo-legal.php`) și descriu ce face
efectiv platforma: datele colectate, temeiurile, destinatarii, termenele de păstrare, cookie-urile și cheile din memoria browserului,
toate verificate față de cod. Termenele de păstrare au fost confirmate de client la 18 decembrie 2026: 3 ani pentru
cererile fără comandă (panoul de administrare semnalează cererile mai vechi, ștergerea se face manual) și 6 luni pentru candidaturi.
Textele nu țin loc de consultanță juridică.

## Ce mai este de făcut din partea noastră

- instalarea pe cPanel (VITIM), după [INSTALLATION.md](INSTALLATION.md): cron, e-mail de test, limite de încărcare, SSL;
- păstrarea cheii private de semnare în cel puțin două locuri offline (fără ea nu se mai pot emite actualizări);
- măsurători de performanță pe dispozitive reale; teste în Firefox și Safari; test cu cititor de ecran;
- traduceri (EN, DE, HU, FR, IT): structura există, conținutul nu; se publică numai după validare;
- asistentul AI: are bază de cunoștințe construită din paginile publicate, dar rămâne oprit până există o cheie API și un test real.

## Abateri față de cerințele inițiale

| Cerință | Ce s-a făcut | De ce |
|---|---|---|
| Asistent AI | prezent, dar oprit și netestat cu un furnizor real | are nevoie de cheie API |
| Administrarea modelelor 3D din panou | textele, reperele, fazele și glosarul se editează din panou; geometria modelului este în cod | modelul este procedural, nu un fișier încărcabil |
| 6 limbi | doar româna este activă | nu se publică traduceri nevalidate |
| Module de prospectare și calcul de ofertă (moștenite) | oprite din configurare | nu fac parte din cerințele FEPO; calculatorul ar fi cerut tarife pe care nu le avem |

## Unde găsiți

- capturi de ecran: `docs/screenshots/`
- testare: [QA_REPORT.md](QA_REPORT.md) · SEO: [SEO_REPORT.md](SEO_REPORT.md)
- instalare: [INSTALLATION.md](INSTALLATION.md) · actualizări: [UPDATE_GUIDE.md](UPDATE_GUIDE.md)
- manual CRM: [docs/MANUAL-CRM.md](docs/MANUAL-CRM.md)
