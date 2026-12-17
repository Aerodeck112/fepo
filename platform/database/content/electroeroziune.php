<?php

/*
 * Pagina tehnologică „Electroeroziune cu fir și cu electrod” — executant: Grup Simex (confirmat de proprietar).
 *
 * Fapte folosite (doar din captura publică 2026-12-08):
 * - materialul se îndepărtează prin descărcări electrice controlate între electrod și piesă, fără contact mecanic direct;
 * - procesul servește pieselor complexe, greu de prelucrat convențional, și materialelor dure (oțel, carbură);
 * - se folosește la fabricarea de ștanțe și matrițe;
 * - Grup Simex oferă strunjire, frezare, electroeroziune și așchiere.
 * Surse: arhiva/2026-12-08-captura-publica/texte/www.argento-group.com/prelucrari-metal-prin-eroziune-electrica.txt
 *        arhiva/2026-12-08-captura-publica/texte/www.argento-group.com/grupsimex.txt
 *
 * Reguli:
 * - pagina veche nu precizează explicit fir sau electrod: ambele variante sunt descrise ca tipuri de proces, fără mașini anume;
 * - nicio valoare numerică (înălțimi, curse, toleranțe, rugozități, termene) nu apare aici: se publică din registru, după aprobare;
 * - fără sectoare, clienți, certificări sau experiență aeronautică; fără 'sectors' și 'demo';
 * - traducerile EN/DE/HU/BG/IT/FR sunt redactate de echipa de proiect și trebuie revizuite de vorbitori nativi.
 *
 * Structura `answers` urmează cele cinci întrebări din brief §4.
 */

return [
    'ro' => [
        'slug' => 'electroeroziune',
        'nav' => 'Electroeroziune',
        'title' => 'Electroeroziune cu fir și cu electrod',
        'lead' => 'Prelucrare prin descărcări electrice controlate, fără contact mecanic între electrod și piesă: pentru materiale dure, contururi complexe și componente de ștanțe și matrițe. Lucrarea se execută în ARGENTO GROUP.',
        'meta_title' => 'Electroeroziune cu fir și cu electrod | ARGENTO GROUP',
        'meta_description' => 'Electroeroziune cu fir și cu electrod în ARGENTO GROUP: ce repere se pretează, ce decide fezabilitatea și ce date trimiteți pentru ofertă.',
        'answers' => [
            'parts' => [
                'h' => 'Ce repere se pot produce',
                'body' => "Electroeroziunea îndepărtează materialul prin descărcări electrice controlate între un electrod și piesă, fără contact mecanic direct. De aceea se folosește pentru materiale dure, cum ar fi oțelul călit sau carbura, și pentru geometrii greu de obținut prin strunjire sau frezare.\n\nElectroeroziunea cu fir taie un contur pe toată înălțimea piesei: plăci active, poansoane, extractoare, profile și decupări interioare. Electroeroziunea cu electrod (prin pătrundere) copiază forma unui electrod în piesă: cavități, buzunare, colțuri interioare ascuțite, nervuri și detalii fine în zone greu accesibile.\n\nARGENTO GROUP execută și strunjire și frezare, astfel încât reperul poate fi prelucrat convențional, iar electroeroziunea se aplică doar acolo unde geometria sau materialul o cer.",
            ],
            'applications' => [
                'h' => 'Pentru ce aplicații',
                'body' => 'Componente pentru ștanțe și matrițe de deformare la rece (plăci active, poansoane, inserții), ștanțe, matrițe și dispozitive, repere din materiale dure sau tratate termic, piese unicat și serii mici cu contururi complexe.',
                'note' => 'Experiența demonstrată, cu proiecte și clienți, apare separat, în pagina Proiecte, doar cu acordul clienților.',
            ],
            'limits' => [
                'h' => 'În ce limite',
                'body' => 'Fezabilitatea depinde de câțiva factori: materialul trebuie să fie conductor electric; înălțimea și gabaritul piesei trebuie să încapă în spațiul de lucru al mașinii; complexitatea conturului (raze interioare, unghiuri de înclinare, detalii fine) decide între fir și electrod; cerința de suprafață și precizia cerută determină numărul de treceri și durata prelucrării. Valorile-limită se publică aici doar după confirmarea lor de către tehnolog. Până atunci, fiecare cerere primește un răspuns tehnic individual.',
                'pending' => 'Valorile tehnice sunt în curs de validare.',
            ],
            'verification' => [
                'h' => 'Cum verificăm piesa',
                'body' => 'Fiecare reper nou trece prin etape documentate înainte de execuția comenzii:',
                'steps' => [
                    'Analiza desenului și a cerințelor (material, tratament termic, cote și suprafețe critice).',
                    'Propunerea tehnologică: electroeroziune cu fir, cu electrod sau combinată cu strunjire și frezare.',
                    'Ofertă cu operațiile propuse și, unde este cazul, costul electrozilor menționat separat.',
                    'Prima piesă, măsurată pe cotele critice convenite și aprobată de client.',
                    'Execuția comenzii, cu control conform planului convenit.',
                ],
            ],
            'intake' => [
                'h' => 'Cum intră reperul în analiză',
                'body' => 'Trimiteți desenul și câteva date de bază. Dacă nu știți încă procesul potrivit, alegeți „am nevoie de recomandare”: un inginer analizează cererea și revine cu întrebări sau cu o propunere.',
                'files' => 'Fișiere acceptate: PDF (desen cotat), STEP/STP (model 3D), DXF/DWG (contur). Un desen confidențial poate fi trimis ulterior, după semnarea unui acord de confidențialitate.',
                'checklist' => ['Material și stare (de exemplu călit)', 'Cantitatea și mărimea lotului', 'Cote și toleranțe critice', 'Cerința de suprafață', 'Termenul dorit'],
            ],
        ],
    ],

    'en' => [
        'slug' => 'edm-machining',
        'nav' => 'Wire and sinker EDM',
        'title' => 'Wire EDM and sinker EDM',
        'lead' => 'Machining by controlled electrical discharges, with no mechanical contact between tool and workpiece: for hard materials, complex contours and components for stamping dies and forming tools. The work is carried out within ARGENTO GROUP.',
        'meta_title' => 'Wire EDM and sinker EDM | ARGENTO GROUP',
        'meta_description' => 'Wire EDM and sinker EDM at ARGENTO GROUP: which parts suit the process, what decides feasibility and what to send for a quotation. Send your drawing for review.',
        'answers' => [
            'parts' => [
                'h' => 'Which parts we can make',
                'body' => "Electrical discharge machining (EDM) removes material through controlled electrical discharges between an electrode and the workpiece, without direct mechanical contact. This is why it is used for hard materials such as hardened steel or carbide, and for geometries that are difficult to produce by turning or milling.\n\nWire EDM cuts a contour through the full height of the part: die plates, punches, ejectors, profiles and internal cut-outs. Sinker EDM reproduces the shape of an electrode in the workpiece: cavities, pockets, sharp internal corners, ribs and fine details in areas that are hard to reach.\n\nARGENTO GROUP also offers turning and milling, so the part can be machined conventionally and EDM is applied only where the geometry or the material requires it.",
            ],
            'applications' => [
                'h' => 'For which applications',
                'body' => 'Components for stamping dies and cold-forming tools (die plates, punches, inserts), tooling and fixtures, parts in hard or heat-treated materials, one-off parts and small batches with complex contours.',
                'note' => 'Demonstrated experience, with projects and customers, is shown separately on the Projects page and only with customer consent.',
            ],
            'limits' => [
                'h' => 'Within which limits',
                'body' => 'Feasibility depends on a few factors: the material must be electrically conductive; the height and envelope of the part must fit the working area of the machine; the complexity of the contour (internal radii, taper angles, fine details) decides between wire and sinker EDM; the surface requirement and the required accuracy determine the number of passes and the machining time. Limit values are published here only once confirmed by the process engineer. Until then, every request receives an individual technical answer.',
                'pending' => 'Technical values are being validated.',
            ],
            'verification' => [
                'h' => 'How we verify the part',
                'body' => 'Every new part goes through documented steps before the order is produced:',
                'steps' => [
                    'Review of the drawing and requirements (material, heat treatment, critical dimensions and surfaces).',
                    'Process proposal: wire EDM, sinker EDM or a combination with turning and milling.',
                    'Quotation with the proposed operations and, where applicable, the electrode cost shown separately.',
                    'First-off part, measured on the agreed critical dimensions and approved by the customer.',
                    'Production of the order, inspected according to the agreed control plan.',
                ],
            ],
            'intake' => [
                'h' => 'How your part enters review',
                'body' => 'Send the drawing and a few basic details. If you do not know the right process yet, choose “I need a recommendation”: an engineer reviews the request and comes back with questions or a proposal.',
                'files' => 'Accepted files: PDF (dimensioned drawing), STEP/STP (3D model), DXF/DWG (outline). A confidential drawing can be sent later, after a non-disclosure agreement is signed.',
                'checklist' => ['Material and condition (for example hardened)', 'Quantity and batch size', 'Critical dimensions and tolerances', 'Surface requirement', 'Required delivery date'],
            ],
        ],
    ],

    'de' => [
        'slug' => 'funkenerosion',
        'nav' => 'Funkenerosion',
        'title' => 'Drahterodieren und Senkerodieren',
        'lead' => 'Bearbeitung durch kontrollierte elektrische Entladungen, ohne mechanischen Kontakt zwischen Werkzeug und Werkstück: für harte Werkstoffe, komplexe Konturen und Komponenten für Stanz- und Umformwerkzeuge. Die Bearbeitung erfolgt bei ARGENTO GROUP.',
        'meta_title' => 'Drahterodieren und Senkerodieren | ARGENTO GROUP',
        'meta_description' => 'Drahterodieren und Senkerodieren bei ARGENTO GROUP: welche Teile sich eignen, was über die Machbarkeit entscheidet und welche Daten Sie für ein Angebot senden.',
        'answers' => [
            'parts' => [
                'h' => 'Welche Teile wir fertigen können',
                'body' => "Die Funkenerosion trägt Werkstoff durch kontrollierte elektrische Entladungen zwischen einer Elektrode und dem Werkstück ab, ohne direkten mechanischen Kontakt. Deshalb wird sie für harte Werkstoffe wie gehärteten Stahl oder Hartmetall eingesetzt und für Geometrien, die sich durch Drehen oder Fräsen nur schwer herstellen lassen.\n\nBeim Drahterodieren wird eine Kontur über die gesamte Höhe des Werkstücks geschnitten: Schneidplatten, Stempel, Auswerfer, Profile und Innendurchbrüche. Beim Senkerodieren bildet sich die Form einer Elektrode im Werkstück ab: Kavitäten, Taschen, scharfe Innenecken, Rippen und feine Details an schwer zugänglichen Stellen.\n\nARGENTO GROUP bietet auch Drehen und Fräsen an. Das Teil kann daher konventionell bearbeitet werden, und erodiert wird nur dort, wo Geometrie oder Werkstoff es erfordern.",
            ],
            'applications' => [
                'h' => 'Für welche Anwendungen',
                'body' => 'Komponenten für Stanz- und Kaltumformwerkzeuge (Schneidplatten, Stempel, Einsätze), Werkzeuge und Vorrichtungen, Teile aus harten oder wärmebehandelten Werkstoffen, Einzelteile und Kleinserien mit komplexen Konturen.',
                'note' => 'Nachgewiesene Erfahrung mit Projekten und Kunden zeigen wir getrennt auf der Seite Projekte, nur mit Zustimmung der Kunden.',
            ],
            'limits' => [
                'h' => 'In welchen Grenzen',
                'body' => 'Die Machbarkeit hängt von einigen Faktoren ab: Der Werkstoff muss elektrisch leitfähig sein; Höhe und Abmessungen des Teils müssen in den Arbeitsraum der Maschine passen; die Komplexität der Kontur (Innenradien, Konizität, feine Details) entscheidet zwischen Draht- und Senkerodieren; die Anforderungen an Oberfläche und Genauigkeit bestimmen die Zahl der Schnitte und die Bearbeitungszeit. Grenzwerte veröffentlichen wir hier erst nach Bestätigung durch unseren Fertigungstechnologen. Bis dahin erhält jede Anfrage eine individuelle technische Antwort.',
                'pending' => 'Die technischen Werte werden derzeit validiert.',
            ],
            'verification' => [
                'h' => 'Wie wir das Teil prüfen',
                'body' => 'Jedes neue Teil durchläuft dokumentierte Schritte, bevor der Auftrag gefertigt wird:',
                'steps' => [
                    'Prüfung der Zeichnung und Anforderungen (Werkstoff, Wärmebehandlung, kritische Maße und Flächen).',
                    'Verfahrensvorschlag: Drahterodieren, Senkerodieren oder Kombination mit Drehen und Fräsen.',
                    'Angebot mit den vorgesehenen Arbeitsgängen und, falls zutreffend, den Elektrodenkosten getrennt ausgewiesen.',
                    'Erstteil, an den vereinbarten kritischen Maßen vermessen und vom Kunden freigegeben.',
                    'Fertigung des Auftrags mit Prüfung nach dem vereinbarten Prüfplan.',
                ],
            ],
            'intake' => [
                'h' => 'Wie Ihr Teil in die Prüfung kommt',
                'body' => 'Senden Sie die Zeichnung und einige Grunddaten. Wenn Sie das passende Verfahren noch nicht kennen, wählen Sie „Ich benötige eine Empfehlung“: Ein Ingenieur prüft die Anfrage und meldet sich mit Rückfragen oder einem Vorschlag.',
                'files' => 'Akzeptierte Dateien: PDF (bemaßte Zeichnung), STEP/STP (3D-Modell), DXF/DWG (Kontur). Eine vertrauliche Zeichnung kann später nach Unterzeichnung einer Vertraulichkeitsvereinbarung gesendet werden.',
                'checklist' => ['Werkstoff und Zustand (z. B. gehärtet)', 'Stückzahl und Losgröße', 'Kritische Maße und Toleranzen', 'Anforderungen an die Oberfläche', 'Gewünschter Liefertermin'],
            ],
        ],
    ],

    'hu' => [
        'slug' => 'szikraforgacsolas',
        'nav' => 'Szikraforgácsolás',
        'title' => 'Huzalos és süllyesztő szikraforgácsolás',
        'lead' => 'Megmunkálás szabályozott elektromos kisülésekkel, a szerszám és a munkadarab közötti mechanikai érintkezés nélkül: kemény anyagokhoz, összetett kontúrokhoz, valamint sajtoló- és alakítószerszámok elemeihez. A munkát az ARGENTO GROUP végzi.',
        'meta_title' => 'Huzalos és süllyesztő szikraforgácsolás | ARGENTO GROUP',
        'meta_description' => 'Huzalos és süllyesztő szikraforgácsolás az ARGENTO GROUP-nál: milyen alkatrészekhez illik, mi dönti el a megvalósíthatóságot, és milyen adatokat küldjön ajánlatkéréshez.',
        'answers' => [
            'parts' => [
                'h' => 'Milyen alkatrészeket gyárthatunk',
                'body' => "A szikraforgácsolás az elektróda és a munkadarab között létrehozott, szabályozott elektromos kisülésekkel távolítja el az anyagot, közvetlen mechanikai érintkezés nélkül. Ezért alkalmazzák kemény anyagokhoz, például edzett acélhoz vagy keményfémhez, valamint esztergálással vagy marással nehezen előállítható geometriákhoz.\n\nA huzalos szikraforgácsolás a munkadarab teljes magasságában vág ki egy kontúrt: vágólapokat, bélyegeket, kidobókat, profilokat és belső kivágásokat. A süllyesztő szikraforgácsolás az elektróda alakját képezi le a munkadarabban: üregeket, zsebeket, éles belső sarkokat, bordákat és finom részleteket nehezen hozzáférhető helyeken.\n\nAz ARGENTO GROUP esztergálást és marást is végez, így az alkatrész hagyományos módon megmunkálható, szikraforgácsolásra pedig csak ott kerül sor, ahol a geometria vagy az anyag megköveteli.",
            ],
            'applications' => [
                'h' => 'Milyen alkalmazásokhoz',
                'body' => 'Hidegalakító sajtoló- és alakítószerszámok elemei (vágólapok, bélyegek, betétek), szerszámok és készülékek, kemény vagy hőkezelt anyagból készült alkatrészek, egyedi darabok és kis sorozatok összetett kontúrral.',
                'note' => 'A projektekkel és ügyfelekkel igazolt tapasztalatot külön, a Projektek oldalon mutatjuk be, kizárólag az ügyfelek hozzájárulásával.',
            ],
            'limits' => [
                'h' => 'Milyen határok között',
                'body' => 'A megvalósíthatóság néhány tényezőn múlik: az anyagnak elektromosan vezetőnek kell lennie; az alkatrész magasságának és befoglaló méretének el kell férnie a gép munkaterében; a kontúr összetettsége (belső rádiuszok, kúposság, finom részletek) dönt a huzalos és a süllyesztő eljárás között; a felületi és pontossági követelmény határozza meg a fogások számát és a megmunkálási időt. A határértékeket csak a technológus jóváhagyása után tesszük közzé itt. Addig minden ajánlatkérés egyedi műszaki választ kap.',
                'pending' => 'A műszaki értékek validálása folyamatban van.',
            ],
            'verification' => [
                'h' => 'Hogyan ellenőrizzük az alkatrészt',
                'body' => 'Minden új alkatrész dokumentált lépéseken megy át, mielőtt a megrendelés gyártása megkezdődik:',
                'steps' => [
                    'A rajz és a követelmények elemzése (anyag, hőkezelés, kritikus méretek és felületek).',
                    'Technológiai javaslat: huzalos vagy süllyesztő szikraforgácsolás, illetve kombináció esztergálással és marással.',
                    'Ajánlat a javasolt műveletekkel; ahol szükséges, az elektródák költségét külön feltüntetjük.',
                    'Első darab, az egyeztetett kritikus méreteken bemérve és az ügyfél által jóváhagyva.',
                    'A megrendelés gyártása az egyeztetett ellenőrzési terv szerint.',
                ],
            ],
            'intake' => [
                'h' => 'Hogyan indul az alkatrész elemzése',
                'body' => 'Küldje el a rajzot és néhány alapadatot. Ha még nem tudja, melyik eljárás a megfelelő, válassza a „Javaslatot kérek” lehetőséget: egy mérnök áttekinti az ajánlatkérést, és kérdésekkel vagy javaslattal jelentkezik.',
                'files' => 'Elfogadott fájlok: PDF (méretezett rajz), STEP/STP (3D-modell), DXF/DWG (kontúr). Bizalmas rajz később, titoktartási megállapodás aláírása után is küldhető.',
                'checklist' => ['Anyag és állapot (például edzett)', 'Darabszám és sorozatnagyság', 'Kritikus méretek és tűrések', 'Felületi követelmény', 'Kívánt határidő'],
            ],
        ],
    ],

    'bg' => [
        'slug' => 'elektroeroziya',
        'nav' => 'Електроерозия',
        'title' => 'Електроерозия с тел и обемна електроерозия',
        'lead' => 'Обработване чрез контролирани електрически разряди, без механичен контакт между инструмента и детайла: за твърди материали, сложни контури и компоненти за щанци и инструменти за студено деформиране. Обработката се извършва в ARGENTO GROUP.',
        'meta_title' => 'Електроерозия с тел и обемна електроерозия | ARGENTO GROUP',
        'meta_description' => 'Електроерозия с тел и обемна електроерозия в ARGENTO GROUP: кои детайли са подходящи, какво определя изпълнимостта и какви данни да изпратите за оферта.',
        'answers' => [
            'parts' => [
                'h' => 'Какви детайли можем да произвеждаме',
                'body' => "Електроерозията отнема материал чрез контролирани електрически разряди между електрода и детайла, без пряк механичен контакт. Затова се използва за твърди материали, като закалена стомана или твърда сплав, и за геометрии, които трудно се получават чрез струговане или фрезоване.\n\nЕлектроерозията с тел изрязва контур по цялата височина на детайла: матрици, поансони, изхвъргачи, профили и вътрешни изрязвания. Обемната електроерозия възпроизвежда формата на електрода в детайла: кухини, джобове, остри вътрешни ъгли, ребра и фини елементи на труднодостъпни места.\n\nARGENTO GROUP извършва също струговане и фрезоване, така че детайлът може да бъде обработен конвенционално, а електроерозията се прилага само там, където геометрията или материалът го изискват.",
            ],
            'applications' => [
                'h' => 'За какви приложения',
                'body' => 'Компоненти за щанци и инструменти за студено деформиране (матрици, поансони, вложки), инструменти и приспособления, детайли от твърди или термично обработени материали, единични детайли и малки серии със сложни контури.',
                'note' => 'Доказаният опит, с проекти и клиенти, е представен отделно на страницата Проекти и само със съгласието на клиентите.',
            ],
            'limits' => [
                'h' => 'В какви граници',
                'body' => 'Изпълнимостта зависи от няколко фактора: материалът трябва да е електропроводим; височината и габаритът на детайла трябва да се побират в работното пространство на машината; сложността на контура (вътрешни радиуси, ъгли на наклон, фини елементи) определя избора между тел и електрод; изискванията към повърхността и точността определят броя на преминаванията и времето за обработка. Граничните стойности се публикуват тук само след потвърждение от технолога. Дотогава всяко запитване получава индивидуален технически отговор.',
                'pending' => 'Техническите стойности са в процес на валидиране.',
            ],
            'verification' => [
                'h' => 'Как проверяваме детайла',
                'body' => 'Всеки нов детайл преминава през документирани етапи преди изпълнението на поръчката:',
                'steps' => [
                    'Анализ на чертежа и изискванията (материал, термична обработка, критични размери и повърхности).',
                    'Технологично предложение: електроерозия с тел, обемна електроерозия или комбинация със струговане и фрезоване.',
                    'Оферта с предложените операции и, когато е приложимо, с отделно посочена цена на електродите.',
                    'Първи детайл, измерен по договорените критични размери и одобрен от клиента.',
                    'Изпълнение на поръчката с контрол по договорения план.',
                ],
            ],
            'intake' => [
                'h' => 'Как детайлът постъпва за анализ',
                'body' => 'Изпратете чертежа и няколко основни данни. Ако все още не знаете подходящия процес, изберете „Нуждая се от препоръка“: инженер анализира запитването и се свързва с Вас с въпроси или с предложение.',
                'files' => 'Приемани файлове: PDF (оразмерен чертеж), STEP/STP (3D модел), DXF/DWG (контур). Поверителен чертеж може да бъде изпратен по-късно, след подписване на споразумение за поверителност.',
                'checklist' => ['Материал и състояние (например закален)', 'Количество и размер на партидата', 'Критични размери и допуски', 'Изисквания към повърхността', 'Желан срок'],
            ],
        ],
    ],

    'it' => [
        'slug' => 'elettroerosione',
        'nav' => 'Elettroerosione',
        'title' => 'Elettroerosione a filo e a tuffo',
        'lead' => 'Lavorazione mediante scariche elettriche controllate, senza contatto meccanico tra utensile e pezzo: per materiali duri, contorni complessi e componenti di stampi di tranciatura e deformazione a freddo. La lavorazione è eseguita da ARGENTO GROUP.',
        'meta_title' => 'Elettroerosione a filo e a tuffo | ARGENTO GROUP',
        'meta_description' => 'Elettroerosione a filo e a tuffo presso ARGENTO GROUP: quali pezzi sono adatti, cosa ne determina la fattibilità e quali dati inviare per un’offerta.',
        'answers' => [
            'parts' => [
                'h' => 'Quali pezzi si possono produrre',
                'body' => "L’elettroerosione asporta il materiale mediante scariche elettriche controllate tra un elettrodo e il pezzo, senza contatto meccanico diretto. Per questo si impiega su materiali duri, come l’acciaio temprato o il metallo duro, e per geometrie difficili da ottenere con tornitura o fresatura.\n\nL’elettroerosione a filo taglia un contorno su tutta l’altezza del pezzo: matrici, punzoni, estrattori, profili e aperture interne. L’elettroerosione a tuffo riproduce nel pezzo la forma di un elettrodo: cavità, tasche, spigoli interni vivi, nervature e dettagli fini in zone difficilmente accessibili.\n\nARGENTO GROUP esegue anche tornitura e fresatura: il pezzo può quindi essere lavorato in modo convenzionale e l’elettroerosione si applica solo dove la geometria o il materiale lo richiedono.",
            ],
            'applications' => [
                'h' => 'Per quali applicazioni',
                'body' => 'Componenti per stampi di tranciatura e deformazione a freddo (matrici, punzoni, inserti), attrezzature e dispositivi, pezzi in materiali duri o trattati termicamente, pezzi unici e piccole serie con contorni complessi.',
                'note' => 'L’esperienza dimostrata, con progetti e clienti, è presentata separatamente nella pagina Progetti e solo con il consenso dei clienti.',
            ],
            'limits' => [
                'h' => 'Entro quali limiti',
                'body' => 'La fattibilità dipende da alcuni fattori: il materiale deve essere elettricamente conduttivo; l’altezza e l’ingombro del pezzo devono rientrare nel campo di lavoro della macchina; la complessità del contorno (raggi interni, angoli di conicità, dettagli fini) decide tra filo e tuffo; i requisiti di superficie e di precisione determinano il numero di passate e la durata della lavorazione. I valori limite vengono pubblicati qui solo dopo la conferma del tecnologo. Fino ad allora ogni richiesta riceve una risposta tecnica individuale.',
                'pending' => 'I valori tecnici sono in fase di validazione.',
            ],
            'verification' => [
                'h' => 'Come verifichiamo il pezzo',
                'body' => 'Ogni nuovo pezzo attraversa fasi documentate prima dell’esecuzione dell’ordine:',
                'steps' => [
                    'Analisi del disegno e dei requisiti (materiale, trattamento termico, quote e superfici critiche).',
                    'Proposta tecnologica: elettroerosione a filo, a tuffo o combinata con tornitura e fresatura.',
                    'Offerta con le operazioni previste e, se pertinente, il costo degli elettrodi indicato separatamente.',
                    'Primo pezzo, misurato sulle quote critiche concordate e approvato dal cliente.',
                    'Esecuzione dell’ordine, controllata secondo il piano concordato.',
                ],
            ],
            'intake' => [
                'h' => 'Come il pezzo entra in analisi',
                'body' => 'Invii il disegno e alcuni dati di base. Se non conosce ancora il processo adatto, scelga «Ho bisogno di un consiglio»: un ingegnere esamina la richiesta e La ricontatta con domande o una proposta.',
                'files' => 'File accettati: PDF (disegno quotato), STEP/STP (modello 3D), DXF/DWG (contorno). Un disegno riservato può essere inviato in seguito, dopo la firma di un accordo di riservatezza.',
                'checklist' => ['Materiale e stato (ad esempio temprato)', 'Quantità e dimensione del lotto', 'Quote e tolleranze critiche', 'Requisiti di superficie', 'Termine richiesto'],
            ],
        ],
    ],

    'fr' => [
        'slug' => 'electroerosion',
        'nav' => 'Électroérosion',
        'title' => 'Électroérosion à fil et par enfonçage',
        'lead' => 'Usinage par décharges électriques contrôlées, sans contact mécanique entre l’outil et la pièce : pour les matériaux durs, les contours complexes et les composants d’outils de découpage et de formage à froid. Le travail est réalisé chez ARGENTO GROUP.',
        'meta_title' => 'Électroérosion à fil et par enfonçage | ARGENTO GROUP',
        'meta_description' => 'Électroérosion à fil et par enfonçage chez ARGENTO GROUP : quelles pièces s’y prêtent, ce qui décide de la faisabilité et quelles données envoyer pour un devis.',
        'answers' => [
            'parts' => [
                'h' => 'Quelles pièces nous pouvons produire',
                'body' => "L’électroérosion enlève la matière par des décharges électriques contrôlées entre une électrode et la pièce, sans contact mécanique direct. Elle s’emploie donc pour les matériaux durs, comme l’acier trempé ou le carbure, et pour les géométries difficiles à obtenir en tournage ou en fraisage.\n\nL’électroérosion à fil découpe un contour sur toute la hauteur de la pièce : matrices, poinçons, éjecteurs, profils et découpes intérieures. L’électroérosion par enfonçage reproduit dans la pièce la forme d’une électrode : empreintes, poches, angles intérieurs vifs, nervures et détails fins dans des zones difficiles d’accès.\n\nARGENTO GROUP réalise aussi le tournage et le fraisage : la pièce peut ainsi être usinée de façon conventionnelle, l’électroérosion n’intervenant que là où la géométrie ou la matière l’exigent.",
            ],
            'applications' => [
                'h' => 'Pour quelles applications',
                'body' => 'Composants d’outils de découpage et de formage à froid (matrices, poinçons, inserts), outillages et montages, pièces en matériaux durs ou traités thermiquement, pièces unitaires et petites séries aux contours complexes.',
                'note' => 'Les réalisations, avec projets et clients, sont présentées séparément sur la page Projets, uniquement avec l’accord des clients.',
            ],
            'limits' => [
                'h' => 'Dans quelles limites',
                'body' => 'La faisabilité dépend de quelques facteurs : la matière doit être conductrice d’électricité ; la hauteur et l’encombrement de la pièce doivent tenir dans la zone de travail de la machine ; la complexité du contour (rayons intérieurs, angles de dépouille, détails fins) oriente le choix entre fil et enfonçage ; les exigences de surface et de précision déterminent le nombre de passes et la durée d’usinage. Les valeurs limites ne sont publiées ici qu’après confirmation par l’ingénieur méthodes. D’ici là, chaque demande reçoit une réponse technique individuelle.',
                'pending' => 'Les valeurs techniques sont en cours de validation.',
            ],
            'verification' => [
                'h' => 'Comment nous vérifions la pièce',
                'body' => 'Chaque nouvelle pièce passe par des étapes documentées avant la réalisation de la commande :',
                'steps' => [
                    'Analyse du plan et des exigences (matière, traitement thermique, cotes et surfaces critiques).',
                    'Proposition de gamme : électroérosion à fil, par enfonçage ou combinée avec le tournage et le fraisage.',
                    'Devis avec les opérations prévues et, le cas échéant, le coût des électrodes indiqué séparément.',
                    'Première pièce, mesurée sur les cotes critiques convenues et validée par le client.',
                    'Réalisation de la commande, contrôlée selon le plan de surveillance convenu.',
                ],
            ],
            'intake' => [
                'h' => 'Comment votre pièce est prise en charge',
                'body' => 'Envoyez le plan et quelques données de base. Si vous ne connaissez pas encore le procédé adapté, choisissez « J’ai besoin d’une recommandation » : un ingénieur examine la demande et revient vers vous avec des questions ou une proposition.',
                'files' => 'Fichiers acceptés : PDF (plan coté), STEP/STP (modèle 3D), DXF/DWG (contour). Un plan confidentiel peut être envoyé plus tard, après signature d’un accord de confidentialité.',
                'checklist' => ['Matière et état (par exemple trempé)', 'Quantité et taille de lot', 'Cotes et tolérances critiques', 'Exigences de surface', 'Délai souhaité'],
            ],
        ],
    ],
];
