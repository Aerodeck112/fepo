# Jurnal de modificări

## 1.0.0 – decembrie 2026 (prima versiune FEPO, în pregătire pentru lansare)

### Site public
- Design nou „foaie de desen tehnic” pe identitatea FEPO existentă (logo și culori nemodificate).
- Primul ecran cu ștanță 3D ilustrativă, animată la derulare în 7 faze; variante statice fără WebGL, fără JavaScript și cu mișcare redusă.
- Pagina principală: banda „de la idee la piesă”, tabelul de servicii, procesul în 8 etape, invitația în Engineering Lab, lanțul Argento Group.
- Toate paginile site-ului vechi la aceleași adrese, plus pagini noi: Matrițe, Procesul de fabricație, Calitate, Argento Group, pagini de proiect.
- FEPO Engineering Lab: model 3D interactiv (rotire, zoom, vedere explodată, contur CAD, secțiune, componente, ciclul de ștanțare, mod educativ).

### Cereri de ofertă și CRM
- Configurator de ofertă în 5 pași, cu fișiere tehnice stocate privat și verificate, număr RFQ unic, e-mailuri de confirmare, atribuire UTM.
- CRM nativ: companii, contacte, lead-uri, oportunități cu tablou Kanban în 11 etape, proiecte, sarcini, calendar, rapoarte, detectarea duplicatelor.
- Punct de integrare securizat pentru CRM-ul Argento Group (oprit implicit; expune doar numărul de oportunități pe etape).

### Administrare și operare
- Instalator grafic pentru cPanel în 9 pași (cerințe, permisiuni, bază de date, site și companie, administrator, SMTP opțional, securitate, verificare finală, blocare).
- Backup și restaurare, actualizări prin pachete ZIP semnate (Ed25519), cu revenire automată.
- Engineering Lab editabil din administrare; animația din prima pagină poate fi oprită.
- Asistentul AI (oprit implicit) răspunde doar din paginile publicate și din glosar.
- Date structurate `Service` și `FAQPage`.
- Evenimente de analiză trimise doar cu consimțământ și doar cu câmpuri dintr-o listă permisă.
- Modulele moștenite de prospectare și de calcul al ofertelor sunt oprite.

### Arhivă
- Arhiva completă a site-ului vechi fepo.ro în `legacy-backup/` (în afara pachetului de producție).
