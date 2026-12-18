# Manual CRM FEPO

CRM-ul este parte din panoul de administrare: meniul din stânga, grupul **CRM** (`/admin/crm`). Ține evidența firmelor care vă contactează, a cererilor lor și a drumului fiecărei cereri până la comandă și execuție.

Două reguli de bază:

- **CRM-ul nu inventează nimic.** Nu calculează prețuri, nu propune valori și nu generează oferte. Valorile (estimată, ofertată, acceptată) le scrieți dumneavoastră.
- **CRM-ul nu trimite nimic în afară.** Notele, apelurile și emailurile consemnate rămân în panou. Notificările apar doar în panou, nu pe email.

## 1. Cine ce poate face

| Rol | Vede CRM-ul | Modifică | Rapoarte | Unifică duplicate | Integrare API |
| --- | --- | --- | --- | --- | --- |
| Administrator | da | da | da | da | da |
| Vânzări | da | da | da | nu | nu |
| Inginer | da | da | nu | nu | nu |
| Marketing / Traduceri | da | nu | da | nu | nu |
| Doar vizualizare | da | nu | nu | nu | nu |

„Modifică” înseamnă orice schimbare: adăugare, editare, mutare între etape, note, sarcini, încărcarea **și descărcarea** atașamentelor. Rolurile se schimbă din *Sistem → Utilizatori și roluri*.

Un utilizator limitat la anumite companii ale grupului vede doar lead-urile și oportunitățile venite din cererile pe care le poate vedea și în *Cereri de ofertă*, plus cele introduse manual și cele alocate lui.

## 2. Cum intră o cerere în CRM

Când cineva trimite **formularul de cerere de ofertă** de pe site (inclusiv cel precompletat de asistentul AI), CRM-ul creează automat:

1. **compania** – sau o găsește pe cea existentă (vezi „Fără dubluri” mai jos);
2. **contactul** – persoana care a scris;
3. un **lead** – cu sursa: parametrii UTM ai campaniei, pagina de intrare și site-ul de pe care a venit vizitatorul;
4. o **oportunitate** în etapa „Cerere nouă”, legată de cererea din site.

Responsabilul oportunității este cel stabilit de rutarea cererilor. El primește o notificare; dacă nu există responsabil, o primesc administratorii și echipa de vânzări.

Un **mesaj din formularul de contact** creează doar lead-ul (fără oportunitate). Dacă merită urmărit, îl convertiți dumneavoastră.

Cererea din site este salvată întotdeauna. Dacă preluarea în CRM ar eșua dintr-un motiv tehnic, cererea rămâne în *Cereri de ofertă*, iar eroarea ajunge în jurnalul aplicației.

**Sursa lead-ului** se stabilește așa: `utm_source` dacă există; altfel „organic” dacă vizitatorul a venit dintr-un motor de căutare; altfel „referral” dacă a venit de pe alt site; altfel „direct”.

### Fără dubluri

O companie este recunoscută, în această ordine, după: **CUI / cod TVA**, apoi **domeniul** site-ului sau al adresei de email (nu și pentru Gmail, Yahoo și alți furnizori gratuiți), apoi **denumire** (fără forma juridică, diacritice și punctuație: „S.C. Metal Prod S.R.L.” = „METAL-PROD SRL”). Două firme cu CUI-uri diferite rămân separate chiar dacă au același domeniu.

Un contact este recunoscut după **email**, apoi după **telefon**.

Când firma sau persoana există deja, CRM-ul completează doar câmpurile goale. Nu suprascrie ce ați introdus.

## 3. Panoul CRM

Arată, dintr-o privire: câte oportunități sunt în fiecare etapă, lead-urile noi, sarcinile dumneavoastră din următoarele 7 zile, întârzierile (sarcini și oportunități cu termen depășit) și activitatea recentă.

## 4. Pipeline (kanban)

Cele 11 etape, în ordine:

1. Cerere nouă
2. În analiză
3. Documentație incompletă
4. Evaluare tehnică
5. În pregătire ofertă
6. Ofertă transmisă
7. Negociere
8. Aprobat
9. În execuție
10. Finalizat
11. Pierdut

**Mutarea unui card:**

- cu mouse-ul: trageți cardul în altă coloană (sau mai sus / mai jos în aceeași coloană, pentru ordine);
- fără mouse, pe telefon sau doar cu tastatura: alegeți etapa din lista de pe card și apăsați **Mută**. Același lucru se poate face din pagina oportunității.

Pe ecrane înguste tabla se derulează orizontal.

Ce se întâmplă la mutare:

- schimbarea apare în **Istoricul etapelor**, cu data și utilizatorul;
- la prima ieșire din „Cerere nouă” se notează **primul răspuns**;
- la „**În execuție**” se creează automat un **proiect** (o singură dată);
- la „**Pierdut**” vi se cere motivul (opțional);
- „Finalizat” și „Pierdut” închid oportunitatea. Coloanele lor arată ultimele 30 de carduri; restul sunt în lista de oportunități.

Dunga colorată a cardului: galben = prioritate ridicată, roșu = urgentă sau termen depășit.

Etapa din CRM și starea cererii din *Cereri de ofertă* sunt independente: schimbarea uneia nu o schimbă pe cealaltă.

## 5. Pagina unei oportunități

- **Rezumat** – companie, contact, responsabil, prioritate, termen intern, serviciu, țară, valori, primul răspuns.
- **Cererea din site și fișierele tehnice** – legătură către cerere și către desenele trimise de client. Se văd cu aceleași drepturi ca în *Cereri de ofertă*. Ofertele se pregătesc și se trimit tot de acolo.
- **Etapă** – mutare în altă etapă.
- **Editare detalii și valori** – responsabil, prioritate, termen, valori. Dacă scrieți o valoare, alegeți și moneda. Schimbarea responsabilului îi trimite o notificare.
- **Istoric, note și comunicare** – note interne și consemnarea apelurilor, emailurilor și întâlnirilor. Primul apel, email sau întâlnire consemnat contează ca prim răspuns, dacă oportunitatea este încă în „Cerere nouă”.
- **Sarcini**, **Atașamente**, **Proiect**.

Aceleași secțiuni (istoric, sarcini, atașamente) există și pe paginile companiilor, contactelor, lead-urilor și proiectelor.

## 6. Lead-uri

Lista se filtrează după stare, formular, sursă și perioadă.

- **Lead nou** – pentru solicitări primite la telefon, pe email, la târguri, prin recomandare.
- **Calificare** – Nou, Calificat sau Descalificat, cu un motiv opțional.
- **Convertește în oportunitate** – creează o oportunitate în „Cerere nouă”. Un lead are o singură oportunitate creată astfel.

## 7. Companii și contacte

Adăugare, editare, căutare. Pagina unei companii arată contactele, oportunitățile, proiectele, lead-urile și istoricul ei.

Ștergerea unei companii sau a unui contact (de exemplu la cererea persoanei, GDPR) șterge și notele, sarcinile și atașamentele lor. Lead-urile și oportunitățile legate rămân, fără acea companie sau acel contact. Ștergerea unei cereri din *Cereri de ofertă* nu șterge datele din CRM: acestea se șterg de aici.

## 8. Proiecte

Apar automat când o oportunitate ajunge „În execuție” sau se creează manual (din pagina *Proiecte* ori din pagina oportunității). Au stare (Planificat, Activ, Suspendat, Finalizat, Anulat), date de început și sfârșit, note, sarcini și atașamente.

## 9. Sarcini și calendar

O sarcină are titlu, responsabil, termen și prioritate. Se adaugă din pagina înregistrării de care ține sau, fără legătură, din *Sarcini*. Dacă o alocați altcuiva, acesta primește o notificare; când o finalizează, primiți dumneavoastră una.

*Sarcini* are filele „Ale mele” și „Toate”. *Calendar* arată luna, cu termenele sarcinilor și ale oportunităților deschise; se navighează cu „Luna anterioară” / „Luna următoare”.

## 10. Atașamente

Se acceptă aceleași tipuri și aceeași mărime ca la formularul de cerere de ofertă; limitele exacte sunt afișate sub câmpul de încărcare. Conținutul fiecărui fișier este verificat, iar cele care nu corespund tipului declarat sunt respinse.

Fișierele sunt **private**: stau în afara zonei publice a site-ului, sub nume aleatorii, și se descarcă doar din panou, de către utilizatorii care pot modifica CRM-ul. Fiecare descărcare apare în jurnalul de audit.

## 11. Notificări

Primiți o notificare când: intră o cerere de ofertă nouă, vi se alocă o oportunitate, vi se alocă o sarcină, o sarcină creată de dumneavoastră este finalizată sau o oportunitate a dumneavoastră este mutată de altcineva. Numărul celor necitite apare în meniu, lângă „Notificări”. „Deschide” marchează notificarea ca citită și vă duce la înregistrare.

## 12. Rapoarte

Alegeți perioada (implicit ultimele 12 luni). Pagina arată:

- cererile primite, pe luni și pe tip de formular;
- sursele lead-urilor și campaniile (sursă / mediu / campanie);
- conversia: lead → oportunitate → aprobat, și oportunitățile pierdute;
- valoarea estimată a oportunităților deschise și valoarea ofertelor acceptate;
- timpul mediu până la primul răspuns;
- proiectele active;
- distribuția pe țări și serviciile solicitate.

De știut:

- Ratele și valoarea ofertelor acceptate se referă la lead-urile și oportunitățile **create în perioada aleasă**. Oportunitățile deschise, etapele și proiectele active arată situația **de acum**.
- „Aprobat” înseamnă etapele Aprobat, În execuție și Finalizat.
- Valorile se adună **separat pe fiecare monedă**, doar din ce a fost completat. Raportul arată și câte oportunități nu au încă valoare.
- **Export CSV** descarcă aceleași cifre (separator punct și virgulă, se deschide direct în Excel).

## 13. Duplicate (doar administratorul)

Pagina listează perechile care par să fie aceeași companie (același CUI, domeniu sau denumire) ori aceeași persoană (același email sau telefon). Nimic nu se unifică automat.

Pentru unificare: alegeți ce înregistrare **păstrați** și ce înregistrare **eliminați**, bifați confirmarea și apăsați *Unifică*. Tot ce ținea de înregistrarea eliminată (contacte, lead-uri, oportunități, proiecte, note, sarcini, atașamente) trece la cea păstrată, iar câmpurile goale se completează. Operațiunea **nu poate fi anulată** și apare în jurnalul de audit.

## 14. Integrare grup (doar administratorul)

Un punct de citire pentru celelalte companii din grup, care oferă doar numărul de oportunități pe etape. Este **dezactivat implicit**. Detalii în `docs/API.md`.

## 15. Jurnal de audit

Crearea, modificarea și ștergerea înregistrărilor, schimbările de etapă, alocările, unificările, exporturile și descărcările de atașamente apar în *Sistem → Jurnal de audit*, cu acțiuni care încep cu `crm.`.
