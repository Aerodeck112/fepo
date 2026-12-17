<?php

/*
 * Pagina tehnologică „Producție de piese metalice în serie”.
 *
 * Structura `answers` urmează cele cinci întrebări din brief §4 (ca `stantare-progresiva.php`), fără `sectors` și `demo`.
 *
 * Surse (captura publică, arhiva/2026-12-08-captura-publica/texte/www.argento-group.com/):
 * - productie-piese-metalice-cnc.txt: procesul în cinci pași (desene tehnice și model 3D după piesa fizică,
 *   sau direct pasul următor dacă există desene; ofertă pe baza analizei greutății nete și brute a produsului finit;
 *   caiet de sarcini aprobat împreună; lot de probă pentru ultimele detalii; producție conform normelor stabilite);
 *   tipuri de piese: elemente de fixare pentru panouri fotovoltaice (cârlig fix și cârlig ajustabil pentru țiglă,
 *   elemente pentru acoperiș plat, element de prindere pe tablă), papuci de reazem pentru sarcini grele și ușoare;
 * - coltar-metalic.txt: colțarul metalic (două aripi în unghi drept, pentru consolidarea îmbinărilor de colț),
 *   colțare și conectori pentru lemn;
 * - papuc-de-reazem-sarcini-grele.txt: domeniul de aplicare (îmbinări unghiulare nestructurale, stâlpi), fixare în cherestea;
 * - papuc-de-reazem-sarcini-usoare.txt: papuci de reazem zincați electrolitic (doar tipul de piesă și finisajul);
 * - ambutisare-metal.txt: definiția ambutisării (deformare plastică a tablei subțiri pentru un corp cu cavitate; la rece);
 * - produse-stantate.txt, furnizor-de-piese-ambutisate-in-domeniul-auto.txt: piese ștanțate, îndoite și ambutisate,
 *   ștanțe în pași. Listele de piese auto și electrocasnice NU sunt preluate: nu sunt validate.
 * Repartizarea în grup (execuție Grup Simex, ștanțe și matrițe FEPO, zincare ELGAROM) vine din confirmarea proprietarului.
 *
 * Nicio valoare numerică (dimensiuni, grosimi, toleranțe, volume, termene) și niciun client nu apar aici.
 * Traducerile EN/DE/HU/BG/IT/FR trebuie revizuite de vorbitori nativi.
 */

return [
    'ro' => [
        'slug' => 'productie-piese-metalice',
        'nav' => 'Piese metalice în serie',
        'title' => 'Producție de piese metalice în serie, după desen sau mostră',
        'lead' => 'Piese ștanțate, îndoite, ambutisate și prelucrate prin așchiere, livrate ca repere finite. Pornim de la desenul tehnic sau de la o piesă fizică, iar înainte de serie se execută un lot de probă.',
        'meta_title' => 'Producție piese metalice în serie | ARGENTO GROUP',
        'meta_description' => 'Piese metalice ștanțate, îndoite, ambutisate și prelucrate, în serie, după desen sau mostră. Lot de probă înainte de serie. Trimiteți desenul pentru analiză.',
        'answers' => [
            'parts' => [
                'h' => 'Ce repere se pot produce',
                'body' => "Piese metalice în serie, livrate ca repere finite: piese ștanțate și îndoite din tablă, piese ambutisate (cu cavitate, obținute prin deformarea la rece a tablei subțiri) și piese prelucrate prin așchiere. Punctul de plecare poate fi desenul tehnic sau o piesă fizică: dacă nu există desen, desenele tehnice și modelul 3D se întocmesc după piesă.\n\nProducția de serie se execută în ARGENTO GROUP. Tot aici se proiectează și se execută ștanțele și matrițele de deformare la rece; lucrează pe presă și nu sunt matrițe de injecție sau de turnare. Zincarea electrolitică, dacă finisajul o cere, se face tot în cadrul ARGENTO GROUP.\n\nUnde reperul o cere, ștanțarea se completează cu debitare, îndoire și sudare, inclusiv sudură robotizată.",
            ],
            'applications' => [
                'h' => 'Pentru ce aplicații',
                'body' => 'Tipuri de piese prezentate de grup: elemente de fixare pentru panouri fotovoltaice (cârlige fixe și reglabile pentru țiglă, elemente pentru acoperiș plat și pentru acoperiș din tablă), papuci de reazem pentru sarcini ușoare și grele, colțare și conectori pentru îmbinări din lemn, piese ambutisate și piese prelucrate pentru ansambluri.',
                'note' => 'Exemplele sunt tipuri de piese, nu referințe de clienți. Proiectele realizate pentru clienți apar separat, doar cu acordul acestora.',
            ],
            'limits' => [
                'h' => 'În ce limite',
                'body' => 'Fezabilitatea depinde de geometria piesei (formă, raze, adâncimea ambutisării, poziția găurilor), de material și grosime, de volumul anual și mărimea lotului și de finisajul cerut. La piesele ștanțate, costul ștanței se împarte la volumul seriei, de aceea volumul anual contează în ofertă. Valorile-limită (gabarit, grosimi, toleranțe) se publică aici doar după confirmarea lor de către tehnolog. Până atunci, fiecare cerere primește un răspuns tehnic individual.',
                'pending' => 'Valorile tehnice sunt în curs de validare.',
            ],
            'verification' => [
                'h' => 'Cum verificăm piesa',
                'body' => 'Fiecare reper nou trece prin aceleași etape înainte de producția de serie:',
                'steps' => [
                    'Desenul tehnic: dacă pornim de la o piesă fizică, întocmim desenele tehnice și modelul 3D; dacă aveți deja desenele, trecem direct la ofertă.',
                    'Oferta, pe baza analizei greutății nete și brute a piesei finite.',
                    'Caietul de sarcini: detaliile și specificațiile tehnice se stabilesc și se aprobă împreună cu dumneavoastră.',
                    'Lotul de probă, pe baza căruia se stabilesc ultimele detalii conform cerințelor dumneavoastră.',
                    'Producția de serie, executată conform specificațiilor convenite.',
                ],
            ],
            'intake' => [
                'h' => 'Cum intră reperul în analiză',
                'body' => 'Trimiteți desenul sau descrieți piesa fizică pe care o aveți, împreună cu câteva date de bază. Dacă nu știți încă procesul potrivit, alegeți „am nevoie de recomandare”: un inginer analizează cererea și revine cu întrebări sau cu o propunere.',
                'files' => 'Fișiere acceptate: PDF (desen cotat), STEP/STP (model 3D), DXF/DWG. Un desen confidențial poate fi trimis ulterior, după semnarea unui acord de confidențialitate. Dacă nu aveți desen, punctul de plecare poate fi o piesă fizică (mostră).',
                'checklist' => ['Desen sau piesă fizică (mostră)', 'Material și grosime', 'Volum anual și mărimea lotului', 'Toleranțe critice', 'Finisaj (de exemplu zincare electrolitică)', 'Termenul dorit'],
            ],
        ],
    ],

    'en' => [
        'slug' => 'metal-parts-production',
        'nav' => 'Series metal parts',
        'title' => 'Series production of metal parts, from drawing or sample',
        'lead' => 'Stamped, bent, deep-drawn and machined parts delivered as finished components. We start from your technical drawing or from a physical part, and a trial batch is produced before series production.',
        'meta_title' => 'Series metal parts production | ARGENTO GROUP',
        'meta_description' => 'Stamped, bent, deep-drawn and machined metal parts in series, from a drawing or a physical sample. Trial batch before series production. Send us your drawing.',
        'answers' => [
            'parts' => [
                'h' => 'Which parts we can make',
                'body' => "Metal parts in series, delivered as finished components: parts stamped and bent from sheet metal, deep-drawn parts (hollow parts obtained by cold forming of thin sheet) and machined parts. The starting point can be a technical drawing or a physical part: if no drawing exists, the technical drawings and the 3D model are prepared from the part.\n\nSeries production is carried out by ARGENTO GROUP. Stamping and cold-forming dies are also designed and built within ARGENTO GROUP; these are press tools, not injection or casting moulds. Electrolytic zinc plating, where the finish requires it, is likewise carried out within ARGENTO GROUP.\n\nWhere the part requires it, stamping is complemented by cutting, bending and welding, including robotic welding.",
            ],
            'applications' => [
                'h' => 'For which applications',
                'body' => 'Types of parts presented by the group: mounting components for photovoltaic panels (fixed and adjustable roof hooks for tiled roofs, fixings for flat roofs and sheet-metal roofs), timber support brackets for light and heavy loads, corner brackets and connectors for timber joints, deep-drawn parts and machined parts for assemblies.',
                'note' => 'These examples are types of parts, not customer references. Projects carried out for customers are shown separately, only with their consent.',
            ],
            'limits' => [
                'h' => 'Within which limits',
                'body' => 'Feasibility depends on the part geometry (shape, radii, draw depth, hole positions), on the material and its thickness, on the annual volume and batch size, and on the required finish. For stamped parts the tooling cost is spread over the series volume, so the annual volume matters in the quotation. Limit values (part envelope, thicknesses, tolerances) are published here only once confirmed by the process engineer. Until then, every request receives an individual technical answer.',
                'pending' => 'Technical values are being validated.',
            ],
            'verification' => [
                'h' => 'How we verify the part',
                'body' => 'Every new part goes through the same steps before series production:',
                'steps' => [
                    'Technical drawing: if we start from a physical part, we prepare the technical drawings and the 3D model; if you already have drawings, we go straight to the quotation.',
                    'Quotation, based on an analysis of the net and gross weight of the finished part.',
                    'Specification: details and technical requirements are defined and approved together with you.',
                    'Trial batch, on the basis of which the final details are settled according to your requirements.',
                    'Series production, carried out according to the agreed specification.',
                ],
            ],
            'intake' => [
                'h' => 'How your part enters review',
                'body' => 'Send the drawing, or describe the physical part you have, together with a few basic details. If you do not know the right process yet, choose “I need a recommendation”: an engineer reviews the request and comes back with questions or a proposal.',
                'files' => 'Accepted files: PDF (dimensioned drawing), STEP/STP (3D model), DXF/DWG. A confidential drawing can be sent later, after a non-disclosure agreement is signed. If you have no drawing, a physical sample can be the starting point.',
                'checklist' => ['Drawing or physical sample', 'Material and thickness', 'Annual volume and batch size', 'Critical tolerances', 'Finish (for example electrolytic zinc plating)', 'Required delivery date'],
            ],
        ],
    ],

    'de' => [
        'slug' => 'metallteilefertigung',
        'nav' => 'Metallteile in Serie',
        'title' => 'Serienfertigung von Metallteilen nach Zeichnung oder Muster',
        'lead' => 'Gestanzte, gebogene, tiefgezogene und spanend bearbeitete Teile, geliefert als Fertigteile. Ausgangspunkt ist Ihre technische Zeichnung oder ein Musterteil; vor der Serie wird eine Probeserie gefertigt.',
        'meta_title' => 'Serienfertigung von Metallteilen | ARGENTO GROUP',
        'meta_description' => 'Gestanzte, gebogene, tiefgezogene und zerspante Metallteile in Serie, nach Zeichnung oder Muster. Probeserie vor der Serie. Senden Sie uns Ihre Zeichnung.',
        'answers' => [
            'parts' => [
                'h' => 'Welche Teile wir fertigen können',
                'body' => "Metallteile in Serie, geliefert als Fertigteile: aus Blech gestanzte und gebogene Teile, Tiefziehteile (mit Hohlform, durch Kaltumformung von dünnem Blech hergestellt) und spanend bearbeitete Teile. Ausgangspunkt kann eine technische Zeichnung oder ein Musterteil sein: Liegt keine Zeichnung vor, werden die technischen Zeichnungen und das 3D-Modell anhand des Musterteils erstellt.\n\nDie Serienfertigung erfolgt bei ARGENTO GROUP. Auch die Stanz- und Umformwerkzeuge für die Kaltumformung werden bei ARGENTO GROUP konstruiert und gebaut; es handelt sich um Pressenwerkzeuge, nicht um Spritzgieß- oder Gießformen. Die galvanische Verzinkung übernimmt, sofern sie gefordert ist, ebenfalls ARGENTO GROUP.\n\nWo das Teil es erfordert, wird das Stanzen durch Zuschneiden, Biegen und Schweißen ergänzt, auch durch Roboterschweißen.",
            ],
            'applications' => [
                'h' => 'Für welche Anwendungen',
                'body' => 'Von der Gruppe vorgestellte Teiletypen: Befestigungselemente für Photovoltaikmodule (feste und verstellbare Dachhaken für Dachziegel, Befestigungen für Flachdächer und für Blechdächer), Balkenschuhe für leichte und schwere Lasten, Winkelverbinder und Verbinder für Holzverbindungen, Tiefziehteile sowie zerspante Teile für Baugruppen.',
                'note' => 'Die Beispiele sind Teiletypen, keine Kundenreferenzen. Für Kunden durchgeführte Projekte zeigen wir getrennt und nur mit deren Zustimmung.',
            ],
            'limits' => [
                'h' => 'In welchen Grenzen',
                'body' => 'Die Machbarkeit hängt von der Geometrie des Teils (Form, Radien, Ziehtiefe, Lage der Bohrungen), vom Werkstoff und seiner Dicke, vom Jahresbedarf und der Losgröße sowie von der geforderten Oberfläche ab. Bei Stanzteilen verteilen sich die Werkzeugkosten auf die Serienstückzahl, daher spielt der Jahresbedarf im Angebot eine Rolle. Grenzwerte (Teileabmessungen, Dicken, Toleranzen) veröffentlichen wir hier erst nach Bestätigung durch unseren Fertigungstechnologen. Bis dahin erhält jede Anfrage eine individuelle technische Antwort.',
                'pending' => 'Die technischen Werte werden derzeit validiert.',
            ],
            'verification' => [
                'h' => 'Wie wir das Teil prüfen',
                'body' => 'Jedes neue Teil durchläuft vor der Serienfertigung dieselben Schritte:',
                'steps' => [
                    'Technische Zeichnung: Gehen wir von einem Musterteil aus, erstellen wir die technischen Zeichnungen und das 3D-Modell; liegen Ihre Zeichnungen bereits vor, folgt direkt das Angebot.',
                    'Angebot auf Grundlage einer Analyse des Netto- und Bruttogewichts des fertigen Teils.',
                    'Lastenheft: Details und technische Spezifikationen werden gemeinsam mit Ihnen festgelegt und freigegeben.',
                    'Probeserie, anhand derer die letzten Details nach Ihren Anforderungen festgelegt werden.',
                    'Serienfertigung gemäß den vereinbarten Spezifikationen.',
                ],
            ],
            'intake' => [
                'h' => 'Wie Ihr Teil in die Prüfung kommt',
                'body' => 'Senden Sie die Zeichnung oder beschreiben Sie Ihr vorhandenes Musterteil und ergänzen Sie einige Grunddaten. Wenn Sie das passende Verfahren noch nicht kennen, wählen Sie „Ich benötige eine Empfehlung“: Ein Ingenieur prüft die Anfrage und meldet sich mit Rückfragen oder einem Vorschlag.',
                'files' => 'Akzeptierte Dateien: PDF (bemaßte Zeichnung), STEP/STP (3D-Modell), DXF/DWG. Eine vertrauliche Zeichnung kann später nach Unterzeichnung einer Vertraulichkeitsvereinbarung gesendet werden. Haben Sie keine Zeichnung, kann ein Musterteil der Ausgangspunkt sein.',
                'checklist' => ['Zeichnung oder Musterteil', 'Werkstoff und Blechdicke', 'Jahresbedarf und Losgröße', 'Kritische Toleranzen', 'Oberflächenbehandlung (z. B. galvanische Verzinkung)', 'Gewünschter Liefertermin'],
            ],
        ],
    ],

    'hu' => [
        'slug' => 'fem-alkatresz-gyartas',
        'nav' => 'Fémalkatrészek sorozatban',
        'title' => 'Fémalkatrészek sorozatgyártása rajz vagy minta alapján',
        'lead' => 'Sajtolt, hajlított, mélyhúzott és forgácsolt alkatrészek, készre gyártva. A műszaki rajzból vagy egy fizikai alkatrészből indulunk ki, és a sorozatgyártás előtt próbasorozat készül.',
        'meta_title' => 'Fémalkatrészek sorozatgyártása | ARGENTO GROUP',
        'meta_description' => 'Sajtolt, hajlított, mélyhúzott és forgácsolt fémalkatrészek sorozatban, rajz vagy minta alapján. Próbasorozat a sorozatgyártás előtt. Küldje el a rajzot elemzésre.',
        'answers' => [
            'parts' => [
                'h' => 'Milyen alkatrészeket gyárthatunk',
                'body' => "Sorozatgyártású fémalkatrészek, készre gyártva: lemezből sajtolt és hajlított alkatrészek, mélyhúzott alkatrészek (üreges kialakítással, vékony lemez hidegalakításával) és forgácsolt alkatrészek. A kiindulópont lehet műszaki rajz vagy fizikai alkatrész: ha nincs rajz, a műszaki rajzok és a 3D-modell az alkatrész alapján készülnek el.\n\nA sorozatgyártást az ARGENTO GROUP végzi. A sajtoló- és hidegalakító szerszámokat szintén az ARGENTO GROUP tervezi és gyártja; ezek présszerszámok, nem fröccsöntő szerszámok vagy öntőformák. A galvanikus horganyzást, ha a felületkezelés megköveteli, ugyancsak az ARGENTO GROUP végzi.\n\nAhol az alkatrész megkívánja, a sajtolást darabolás, hajlítás és hegesztés egészíti ki, robotos hegesztést is beleértve.",
            ],
            'applications' => [
                'h' => 'Milyen alkalmazásokhoz',
                'body' => 'A csoport által bemutatott alkatrésztípusok: napelempanelek rögzítőelemei (fix és állítható tetőcserép-kampók, rögzítőelemek lapostetőhöz és lemeztetőhöz), gerendapapucsok könnyű és nehéz terhelésre, sarokvasak és összekötő elemek faszerkezeti kötésekhez, mélyhúzott alkatrészek és forgácsolt alkatrészek szerelt egységekhez.',
                'note' => 'A példák alkatrésztípusok, nem ügyfélreferenciák. Az ügyfelek számára megvalósított projekteket külön, kizárólag az ügyfelek hozzájárulásával mutatjuk be.',
            ],
            'limits' => [
                'h' => 'Milyen határok között',
                'body' => 'A megvalósíthatóság az alkatrész geometriájától (forma, rádiuszok, húzási mélység, furatok helyzete), az anyagtól és annak vastagságától, az éves mennyiségtől és a sorozatnagyságtól, valamint az előírt felületkezeléstől függ. Sajtolt alkatrészeknél a szerszám költsége megoszlik a sorozat darabszámán, ezért az éves mennyiség számít az ajánlatban. A határértékeket (alkatrészméret, vastagságok, tűrések) csak a technológus jóváhagyása után tesszük közzé itt. Addig minden ajánlatkérés egyedi műszaki választ kap.',
                'pending' => 'A műszaki értékek validálása folyamatban van.',
            ],
            'verification' => [
                'h' => 'Hogyan ellenőrizzük az alkatrészt',
                'body' => 'Minden új alkatrész ugyanazokon a lépéseken megy át a sorozatgyártás előtt:',
                'steps' => [
                    'Műszaki rajz: ha fizikai alkatrészből indulunk ki, elkészítjük a műszaki rajzokat és a 3D-modellt; ha Önnek már vannak rajzai, közvetlenül az ajánlat következik.',
                    'Ajánlat a kész alkatrész nettó és bruttó tömegének elemzése alapján.',
                    'Műszaki előírás: a részleteket és a műszaki specifikációkat Önnel közösen határozzuk meg és hagyjuk jóvá.',
                    'Próbasorozat, amely alapján az utolsó részleteket az Ön követelményei szerint rögzítjük.',
                    'Sorozatgyártás az egyeztetett specifikációk szerint.',
                ],
            ],
            'intake' => [
                'h' => 'Hogyan indul az alkatrész elemzése',
                'body' => 'Küldje el a rajzot, vagy írja le az Ön birtokában lévő fizikai alkatrészt, néhány alapadattal együtt. Ha még nem tudja, melyik eljárás a megfelelő, válassza a „Javaslatot kérek” lehetőséget: egy mérnök áttekinti az ajánlatkérést, és kérdésekkel vagy javaslattal jelentkezik.',
                'files' => 'Elfogadott fájlok: PDF (méretezett rajz), STEP/STP (3D-modell), DXF/DWG. Bizalmas rajz később, titoktartási megállapodás aláírása után is küldhető. Ha nincs rajza, egy fizikai minta is lehet a kiindulópont.',
                'checklist' => ['Rajz vagy fizikai minta', 'Anyag és vastagság', 'Éves mennyiség és sorozatnagyság', 'Kritikus tűrések', 'Felületkezelés (például galvanikus horganyzás)', 'Kívánt határidő'],
            ],
        ],
    ],

    'bg' => [
        'slug' => 'proizvodstvo-na-metalni-detayli',
        'nav' => 'Серийни метални детайли',
        'title' => 'Серийно производство на метални детайли по чертеж или мостра',
        'lead' => 'Щанцовани, огънати, дълбоко изтеглени и механично обработени детайли, доставяни като готови компоненти. Започваме от Вашия технически чертеж или от физически детайл, а преди серията се изработва пробна партида.',
        'meta_title' => 'Серийно производство на метални детайли | ARGENTO GROUP',
        'meta_description' => 'Щанцовани, огънати, дълбоко изтеглени и механично обработени метални детайли в серия, по чертеж или мостра. Пробна партида преди серията. Изпратете чертежа си.',
        'answers' => [
            'parts' => [
                'h' => 'Какви детайли можем да произвеждаме',
                'body' => "Серийни метални детайли, доставяни като готови компоненти: щанцовани и огънати детайли от ламарина, дълбоко изтеглени детайли (с кухина, получени чрез студено деформиране на тънка ламарина) и механично обработени детайли. Отправна точка може да бъде технически чертеж или физически детайл: ако няма чертеж, техническите чертежи и 3D моделът се изготвят по детайла.\n\nСерийното производство се извършва от ARGENTO GROUP. Щанците и матриците за студено деформиране се проектират и изработват също в ARGENTO GROUP; това са инструменти за преса, а не шприцформи или леярски форми. Електролитното поцинковане, когато повърхностната обработка го изисква, се извършва отново в рамките на ARGENTO GROUP.\n\nКогато детайлът го изисква, щанцоването се допълва с разкрояване, огъване и заваряване, включително роботизирано заваряване.",
            ],
            'applications' => [
                'h' => 'За какви приложения',
                'body' => 'Видове детайли, представени от групата: елементи за закрепване на фотоволтаични панели (неподвижни и регулируеми куки за керемиди, елементи за плоски покриви и за покриви от ламарина), опорни обувки за леки и тежки товари, ъгли и съединители за дървени конструкции, дълбоко изтеглени детайли и механично обработени детайли за възли.',
                'note' => 'Примерите са видове детайли, а не референции на клиенти. Проектите, изпълнени за клиенти, се представят отделно и само с тяхното съгласие.',
            ],
            'limits' => [
                'h' => 'В какви граници',
                'body' => 'Изпълнимостта зависи от геометрията на детайла (форма, радиуси, дълбочина на изтегляне, разположение на отворите), от материала и неговата дебелина, от годишния обем и размера на партидата, както и от изискваната повърхностна обработка. При щанцованите детайли цената на инструмента се разпределя върху обема на серията, затова годишният обем е важен за офертата. Граничните стойности (габарит, дебелини, допуски) се публикуват тук само след потвърждение от технолога. Дотогава всяко запитване получава индивидуален технически отговор.',
                'pending' => 'Техническите стойности са в процес на валидиране.',
            ],
            'verification' => [
                'h' => 'Как проверяваме детайла',
                'body' => 'Всеки нов детайл преминава през едни и същи етапи преди серийното производство:',
                'steps' => [
                    'Технически чертеж: ако започваме от физически детайл, изготвяме техническите чертежи и 3D модела; ако вече разполагате с чертежи, преминаваме директно към офертата.',
                    'Оферта въз основа на анализ на нетното и брутното тегло на готовия детайл.',
                    'Техническо задание: подробностите и техническите спецификации се определят и одобряват съвместно с Вас.',
                    'Пробна партида, въз основа на която се уточняват последните подробности според Вашите изисквания.',
                    'Серийно производство съгласно договорените спецификации.',
                ],
            ],
            'intake' => [
                'h' => 'Как детайлът постъпва за анализ',
                'body' => 'Изпратете чертежа или опишете физическия детайл, с който разполагате, заедно с няколко основни данни. Ако все още не знаете подходящия процес, изберете „Нуждая се от препоръка“: инженер анализира запитването и се свързва с Вас с въпроси или с предложение.',
                'files' => 'Приемани файлове: PDF (оразмерен чертеж), STEP/STP (3D модел), DXF/DWG. Поверителен чертеж може да бъде изпратен по-късно, след подписване на споразумение за поверителност. Ако нямате чертеж, отправна точка може да бъде физическа мостра.',
                'checklist' => ['Чертеж или физическа мостра', 'Материал и дебелина', 'Годишен обем и размер на партидата', 'Критични допуски', 'Повърхностна обработка (например електролитно поцинковане)', 'Желан срок'],
            ],
        ],
    ],

    'it' => [
        'slug' => 'produzione-componenti-metallici',
        'nav' => 'Componenti metallici in serie',
        'title' => 'Produzione in serie di componenti metallici, da disegno o campione',
        'lead' => 'Pezzi tranciati, piegati, imbutiti e lavorati meccanicamente, consegnati come componenti finiti. Partiamo dal disegno tecnico o da un pezzo fisico e, prima della serie, viene realizzato un lotto di prova.',
        'meta_title' => 'Produzione in serie di componenti metallici | ARGENTO GROUP',
        'meta_description' => 'Pezzi metallici tranciati, piegati, imbutiti e lavorati in serie, da disegno o campione. Lotto di prova prima della serie. Ci invii il disegno per l’analisi.',
        'answers' => [
            'parts' => [
                'h' => 'Quali pezzi si possono produrre',
                'body' => "Componenti metallici in serie, consegnati come pezzi finiti: pezzi tranciati e piegati da lamiera, pezzi imbutiti (con una cavità, ottenuti per deformazione a freddo di lamiera sottile) e pezzi lavorati meccanicamente. Il punto di partenza può essere un disegno tecnico o un pezzo fisico: se il disegno non esiste, i disegni tecnici e il modello 3D vengono ricavati dal pezzo.\n\nLa produzione di serie è eseguita da ARGENTO GROUP. Anche gli stampi di tranciatura e di deformazione a freddo sono progettati e costruiti all’interno di ARGENTO GROUP; si tratta di stampi per pressa, non di stampi a iniezione o per fonderia. La zincatura elettrolitica, quando la finitura la richiede, è eseguita sempre da ARGENTO GROUP.\n\nQuando il pezzo lo richiede, la tranciatura è completata da taglio, piegatura e saldatura, anche robotizzata.",
            ],
            'applications' => [
                'h' => 'Per quali applicazioni',
                'body' => 'Tipi di pezzi presentati dal gruppo: elementi di fissaggio per pannelli fotovoltaici (ganci fissi e regolabili per tegole, fissaggi per tetti piani e per coperture in lamiera), scarpe di appoggio per carichi leggeri e pesanti, angolari e connettori per giunzioni in legno, pezzi imbutiti e pezzi lavorati per assiemi.',
                'note' => 'Gli esempi sono tipi di pezzi, non referenze di clienti. I progetti realizzati per i clienti sono presentati separatamente e solo con il loro consenso.',
            ],
            'limits' => [
                'h' => 'Entro quali limiti',
                'body' => 'La fattibilità dipende dalla geometria del pezzo (forma, raggi, profondità di imbutitura, posizione dei fori), dal materiale e dal suo spessore, dal volume annuo e dalla dimensione del lotto e dalla finitura richiesta. Per i pezzi tranciati il costo dello stampo si ripartisce sul volume della serie, per questo il volume annuo conta nell’offerta. I valori limite (ingombro, spessori, tolleranze) vengono pubblicati qui solo dopo la conferma del tecnologo. Fino ad allora ogni richiesta riceve una risposta tecnica individuale.',
                'pending' => 'I valori tecnici sono in fase di validazione.',
            ],
            'verification' => [
                'h' => 'Come verifichiamo il pezzo',
                'body' => 'Ogni nuovo pezzo attraversa le stesse fasi prima della produzione di serie:',
                'steps' => [
                    'Disegno tecnico: se partiamo da un pezzo fisico, realizziamo i disegni tecnici e il modello 3D; se dispone già dei disegni, passiamo direttamente all’offerta.',
                    'Offerta, basata sull’analisi del peso netto e lordo del pezzo finito.',
                    'Capitolato: i dettagli e le specifiche tecniche vengono definiti e approvati insieme a Lei.',
                    'Lotto di prova, sulla base del quale si definiscono gli ultimi dettagli secondo i Suoi requisiti.',
                    'Produzione di serie, eseguita secondo le specifiche concordate.',
                ],
            ],
            'intake' => [
                'h' => 'Come il pezzo entra in analisi',
                'body' => 'Invii il disegno o descriva il pezzo fisico in Suo possesso, insieme ad alcuni dati di base. Se non conosce ancora il processo adatto, scelga «Ho bisogno di un consiglio»: un ingegnere esamina la richiesta e La ricontatta con domande o una proposta.',
                'files' => 'File accettati: PDF (disegno quotato), STEP/STP (modello 3D), DXF/DWG. Un disegno riservato può essere inviato in seguito, dopo la firma di un accordo di riservatezza. Se non dispone di un disegno, il punto di partenza può essere un campione fisico.',
                'checklist' => ['Disegno o campione fisico', 'Materiale e spessore', 'Volume annuo e dimensione del lotto', 'Tolleranze critiche', 'Finitura (ad esempio zincatura elettrolitica)', 'Termine richiesto'],
            ],
        ],
    ],

    'fr' => [
        'slug' => 'production-pieces-metalliques',
        'nav' => 'Pièces métalliques en série',
        'title' => 'Production en série de pièces métalliques, sur plan ou sur échantillon',
        'lead' => 'Pièces découpées, pliées, embouties et usinées, livrées comme composants finis. Nous partons de votre plan technique ou d’une pièce physique, et une présérie est réalisée avant la production de série.',
        'meta_title' => 'Production de pièces métalliques en série | ARGENTO GROUP',
        'meta_description' => 'Pièces métalliques découpées, pliées, embouties et usinées en série, sur plan ou sur échantillon. Présérie avant la série. Envoyez votre plan pour analyse.',
        'answers' => [
            'parts' => [
                'h' => 'Quelles pièces nous pouvons produire',
                'body' => "Des pièces métalliques en série, livrées comme composants finis : pièces découpées et pliées en tôle, pièces embouties (avec une cavité, obtenues par formage à froid de tôle mince) et pièces usinées. Le point de départ peut être un plan technique ou une pièce physique : en l’absence de plan, les plans techniques et le modèle 3D sont établis d’après la pièce.\n\nLa production de série est réalisée par ARGENTO GROUP. Les outils de découpage et de formage à froid sont eux aussi conçus et fabriqués au sein d’ARGENTO GROUP ; il s’agit d’outils de presse, et non de moules d’injection ou de fonderie. Le zingage électrolytique, lorsque la finition l’exige, est également réalisé par ARGENTO GROUP.\n\nLorsque la pièce l’exige, le découpage est complété par la découpe, le pliage et le soudage, y compris le soudage robotisé.",
            ],
            'applications' => [
                'h' => 'Pour quelles applications',
                'body' => 'Types de pièces présentés par le groupe : éléments de fixation pour panneaux photovoltaïques (crochets fixes et réglables pour tuiles, fixations pour toits plats et pour couvertures en tôle), sabots d’appui pour charges légères et lourdes, équerres et connecteurs pour assemblages bois, pièces embouties et pièces usinées pour sous-ensembles.',
                'note' => 'Ces exemples sont des types de pièces, et non des références clients. Les projets réalisés pour des clients sont présentés séparément, uniquement avec leur accord.',
            ],
            'limits' => [
                'h' => 'Dans quelles limites',
                'body' => 'La faisabilité dépend de la géométrie de la pièce (forme, rayons, profondeur d’emboutissage, position des trous), de la matière et de son épaisseur, du volume annuel et de la taille de lot, ainsi que de la finition demandée. Pour les pièces découpées, le coût de l’outil est réparti sur le volume de la série ; le volume annuel compte donc dans le devis. Les valeurs limites (encombrement, épaisseurs, tolérances) ne sont publiées ici qu’après confirmation par l’ingénieur méthodes. D’ici là, chaque demande reçoit une réponse technique individuelle.',
                'pending' => 'Les valeurs techniques sont en cours de validation.',
            ],
            'verification' => [
                'h' => 'Comment nous vérifions la pièce',
                'body' => 'Chaque nouvelle pièce passe par les mêmes étapes avant la production de série :',
                'steps' => [
                    'Plan technique : si nous partons d’une pièce physique, nous établissons les plans techniques et le modèle 3D ; si vous disposez déjà des plans, nous passons directement au devis.',
                    'Devis, établi à partir de l’analyse du poids net et brut de la pièce finie.',
                    'Cahier des charges : les détails et les spécifications techniques sont définis et validés avec vous.',
                    'Présérie, sur la base de laquelle les derniers détails sont arrêtés selon vos exigences.',
                    'Production de série, réalisée conformément aux spécifications convenues.',
                ],
            ],
            'intake' => [
                'h' => 'Comment votre pièce est prise en charge',
                'body' => 'Envoyez le plan ou décrivez la pièce physique dont vous disposez, avec quelques données de base. Si vous ne connaissez pas encore le procédé adapté, choisissez « J’ai besoin d’une recommandation » : un ingénieur examine la demande et revient vers vous avec des questions ou une proposition.',
                'files' => 'Fichiers acceptés : PDF (plan coté), STEP/STP (modèle 3D), DXF/DWG. Un plan confidentiel peut être envoyé plus tard, après signature d’un accord de confidentialité. Si vous n’avez pas de plan, une pièce physique (échantillon) peut servir de point de départ.',
                'checklist' => ['Plan ou échantillon physique', 'Matière et épaisseur', 'Volume annuel et taille de lot', 'Tolérances critiques', 'Finition (par exemple zingage électrolytique)', 'Délai souhaité'],
            ],
        ],
    ],
];
