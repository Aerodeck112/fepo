# Istoric versiuni

## 0.1.0 (staging, decembrie 2026)

- Bază preluată din platforma Elgarom (instalator cPanel, actualizări semnate, backup, 2FA, audit), adaptată pentru ARGENTO GROUP.
- Site public în 7 limbi, ilustrații și animații, demonstrația ștanțării progresive.
- Cereri de ofertă cu fișiere tehnice și rutare internă pe companiile grupului.
- Ofertare tehnico-comercială cu PDF.
- Prospectare și campanii, în simulare.
- CRM B2B nativ în panou (`/admin/crm`): companii, contacte, lead-uri cu sursă și UTM, pipeline kanban cu 11 etape, proiecte, sarcini, calendar, atașamente private, notificări, rapoarte cu export CSV, detectarea și unificarea duplicatelor. Cererile din site intră automat în CRM. Manual: `docs/MANUAL-CRM.md`.
- API de sinteză pentru grup (`GET /api/crm/v1/summary`), dezactivat implicit. Documentație: `docs/API.md`.
