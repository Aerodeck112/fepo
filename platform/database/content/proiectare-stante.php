<?php

/*
 * Pagina tehnologică „Proiectare și construcție ștanțe” — executant în grup: FEPO (confirmat de proprietar).
 *
 * Surse (arhiva/2026-12-08-captura-publica/texte/www.argento-group.com/):
 * - stante-proiectare-productie.txt: echipe de proiectare și simulare; soluții individuale; producția începe cu
 *   selecția materiei prime, apoi debitare și prelucrare automatizată, apoi tratamente termice sau chimice;
 *   exemplu de proiect „Ștanță progresivă – Balama 100”.
 * - matrite-personalizate.txt: matrițe și piese personalizate, executate după nevoile clientului.
 * - produse-stantate.txt: piese pentru industria auto (panouri de caroserie, suporturi) și pentru electrocasnice
 *   (balamale, panouri). Discurile de frână din sursă NU au fost preluate (nu sunt piese ștanțate tipice).
 * - ambutisare-metal.txt: ambutisarea la rece = deformarea tablei fără încălzire prealabilă.
 * Restul textului (dispunere în bandă, oțel pentru ștanțe și matrițe, probă pe presă) este explicație generală de proces,
 * nu afirmație despre fabrică.
 *
 * Reguli:
 * - sunt ștanțe și matrițe pentru deformare la rece, NU matrițe de injecție sau de turnare;
 * - nicio valoare numerică (forță presă, grosimi, toleranțe, termene) nu apare aici: se publică din registru;
 * - proprietatea și întreținerea ștanței apar doar ca întrebări lămurite în ofertă, nu ca termeni promiși;
 * - traducerile EN/DE/HU/BG/IT/FR trebuie revizuite de vorbitori nativi.
 */

return [
    'ro' => [
        'slug' => 'proiectare-stante',
        'nav' => 'Proiectare ștanțe',
        'title' => 'Proiectare și construcție ștanțe pentru deformare la rece',
        'lead' => 'Ștanțe progresive și matrițe de deformare la rece, proiectate și executate de ARGENTO GROUP pentru reperul dvs. din tablă: de la dispunerea în bandă și simulare până la proba ștanței pe presă.',
        'meta_title' => 'Proiectare și construcție ștanțe progresive | ARGENTO GROUP',
        'meta_description' => 'Ștanțe progresive și matrițe de deformare la rece: cum se proiectează și se probează ștanța, ce determină limitele și ce trimiteți pentru ofertă.',
        'answers' => [
            'parts' => [
                'h' => 'Ce ștanțe și matrițe proiectăm și executăm',
                'body' => "ARGENTO GROUP proiectează și execută ștanțe și matrițe pentru deformarea la rece a tablei: ștanțe progresive, în care banda trece prin mai multe stații până la piesa finită, ștanțe pentru operații separate (decupare, perforare, îndoire) și matrițe de ambutisare la rece. Aceste ștanțe și matrițe taie și deformează tabla pe presă, fără încălzirea ei; nu sunt matrițe de injecție sau de turnare pentru mase plastice ori metale topite.\n\nProiectarea pornește de la reper: echipa de proiectare și simulare stabilește dispunerea piesei în bandă și succesiunea operațiilor și, acolo unde forma o cere, verifică deformarea prin simulare. Execuția începe cu alegerea oțelului pentru ștanțe și matrițe, continuă cu debitarea și prelucrarea automatizată a componentelor și se încheie cu tratamentele termice sau chimice necesare.\n\nȘtanța este o investiție unică, ofertată separat de prețul pe piesă. Oferta clarifică și cui aparține ștanța, pe ce presă lucrează și cine răspunde de întreținerea ei.\n\nLa cerere, oferim și consultanță de proiectare, modelare 3D și optimizarea procesului de ștanțare pentru ștanțe existente.",
            ],
            'applications' => [
                'h' => 'Pentru ce aplicații',
                'body' => 'Ștanțe și matrițe pentru producția de serie a pieselor din tablă: suporturi și console, balamale, panouri, componente pentru industria auto și pentru electrocasnice. Piesele pot fi apoi ștanțate și finisate prin zincare electrolitică, tot în ARGENTO GROUP; condițiile se stabilesc în ofertă.',
                'note' => 'Exemplu din arhiva site-ului: o ștanță progresivă pentru o balama. Proiectele și clienții se prezintă separat, doar cu acordul clienților.',
            ],
            'limits' => [
                'h' => 'În ce limite',
                'body' => 'Ce se poate realiza depinde de mărimea piesei, de material și grosimea tablei, de numărul de operații necesare și de capacitatea presei pe care va lucra ștanța (forță, dimensiunea mesei, cursă). Valorile se publică aici doar după confirmarea lor de către tehnolog. Până atunci, fiecare cerere primește un răspuns tehnic individual.',
                'pending' => 'Valorile tehnice sunt în curs de validare.',
            ],
            'verification' => [
                'h' => 'Cum verificăm ștanța și piesa',
                'body' => 'Fiecare ștanță nouă trece prin etape documentate înainte de producția de serie:',
                'steps' => [
                    'Analiza desenului și a cerințelor (material, grosime, toleranțe critice, volum anual).',
                    'Propunerea tehnologică: dispunerea piesei în bandă, succesiunea operațiilor și, unde e cazul, simularea deformării.',
                    'Ofertă cu costul ștanței separat de prețul pe reper.',
                    'Proiectarea și execuția ștanței: oțel pentru ștanțe și matrițe, prelucrare, tratament termic sau chimic.',
                    'Proba ștanței pe presă și lot de probă, măsurat și aprobat de client.',
                    'Lansarea în serie, cu control conform planului convenit.',
                ],
            ],
            'intake' => [
                'h' => 'Cum intră reperul în analiză',
                'body' => 'Trimiteți desenul piesei și câteva date de bază. Dacă nu știți încă dacă reperul cere o ștanță progresivă sau ștanțe separate, alegeți „am nevoie de recomandare”: un inginer analizează cererea și revine cu întrebări sau cu o propunere.',
                'files' => 'Fișiere acceptate: PDF (desen cotat), STEP/STP (model 3D), DXF/DWG (contur). Un desen confidențial poate fi trimis ulterior, după semnarea unui acord de confidențialitate.',
                'checklist' => ['Material și grosime', 'Volum anual și durata estimată a proiectului', 'Toleranțe critice', 'Presa pe care va lucra ștanța, dacă este a dvs.', 'Finisaj (de exemplu zincare electrolitică)', 'Termenul dorit'],
            ],
        ],
    ],

    'en' => [
        'slug' => 'stamping-die-design',
        'nav' => 'Stamping die design',
        'title' => 'Design and manufacture of stamping dies for cold forming',
        'lead' => 'Progressive stamping dies and cold-forming dies, designed and built by ARGENTO GROUP for your sheet metal part: from strip layout and simulation to tryout on the press.',
        'meta_title' => 'Progressive stamping die design and manufacture | ARGENTO GROUP',
        'meta_description' => 'Progressive stamping dies and cold-forming dies: how the tool is designed and tried out, what determines the limits and what to send for a quotation.',
        'answers' => [
            'parts' => [
                'h' => 'Which tools we design and build',
                'body' => "ARGENTO GROUP designs and builds press tools for cold forming of sheet metal: progressive stamping dies, in which the strip passes through several stations until the part is finished, dies for single operations (blanking, piercing, bending) and dies for cold deep drawing. These tools cut and form the sheet on a press without heating it; they are not injection moulds or casting moulds for plastics or molten metal.\n\nDesign starts from the part: the design and simulation team defines the strip layout and the sequence of operations and, where the shape requires it, checks the forming by simulation. Manufacture begins with the choice of tool steel, continues with automated cutting and machining of the components and ends with the required heat or chemical treatments.\n\nThe tool is a one-off investment, quoted separately from the piece price. The quotation also clarifies who owns the tool, which press it runs on and who is responsible for its maintenance.\n\nOn request, we also provide die design consulting, 3D modelling and optimisation of the stamping process for existing dies.",
            ],
            'applications' => [
                'h' => 'For which applications',
                'body' => 'Tools for series production of sheet metal parts: brackets and mounts, hinges, panels, components for the automotive and household appliance industries. The parts can then be stamped and finished by electrolytic zinc plating, also within ARGENTO GROUP; the conditions are set out in the quotation.',
                'note' => 'Example from the website archive: a progressive stamping die for a hinge. Projects and customers are shown separately and only with customer consent.',
            ],
            'limits' => [
                'h' => 'Within which limits',
                'body' => 'What can be achieved depends on the size of the part, the material and sheet thickness, the number of operations required and the capacity of the press the tool will run on (force, bed size, stroke). Values are published here only once confirmed by the process engineer. Until then, every request receives an individual technical answer.',
                'pending' => 'Technical values are being validated.',
            ],
            'verification' => [
                'h' => 'How we verify the tool and the part',
                'body' => 'Every new tool goes through documented steps before series production:',
                'steps' => [
                    'Review of the drawing and requirements (material, thickness, critical tolerances, annual volume).',
                    'Process proposal: strip layout, sequence of operations and, where relevant, forming simulation.',
                    'Quotation with the tooling cost shown separately from the piece price.',
                    'Design and manufacture of the tool: tool steel, machining, heat or chemical treatment.',
                    'Tryout of the tool on the press and a trial batch, measured and approved by the customer.',
                    'Start of series production, inspected according to the agreed control plan.',
                ],
            ],
            'intake' => [
                'h' => 'How your part enters review',
                'body' => 'Send the part drawing and a few basic details. If you do not yet know whether the part needs a progressive die or separate tools, choose “I need a recommendation”: an engineer reviews the request and comes back with questions or a proposal.',
                'files' => 'Accepted files: PDF (dimensioned drawing), STEP/STP (3D model), DXF/DWG (outline). A confidential drawing can be sent later, after a non-disclosure agreement is signed.',
                'checklist' => ['Material and thickness', 'Annual volume and expected project duration', 'Critical tolerances', 'The press the tool will run on, if it is yours', 'Finish (for example electrolytic zinc plating)', 'Required delivery date'],
            ],
        ],
    ],

    'de' => [
        'slug' => 'stanzwerkzeugbau',
        'nav' => 'Stanzwerkzeugbau',
        'title' => 'Konstruktion und Bau von Stanzwerkzeugen für die Kaltumformung',
        'lead' => 'Folgeverbundwerkzeuge und Umformwerkzeuge für die Kaltumformung, von ARGENTO GROUP für Ihr Blechteil konstruiert und gebaut: vom Streifenbild und der Simulation bis zur Erprobung auf der Presse.',
        'meta_title' => 'Konstruktion und Bau von Folgeverbundwerkzeugen | ARGENTO GROUP',
        'meta_description' => 'Folgeverbund- und Umformwerkzeuge für die Kaltumformung: Konstruktion und Erprobung, was die Grenzen bestimmt und was Sie für ein Angebot senden.',
        'answers' => [
            'parts' => [
                'h' => 'Welche Werkzeuge wir konstruieren und bauen',
                'body' => "ARGENTO GROUP konstruiert und baut Pressenwerkzeuge für die Kaltumformung von Blech: Folgeverbundwerkzeuge, in denen das Band mehrere Stufen bis zum fertigen Teil durchläuft, Stanzwerkzeuge für Einzeloperationen (Ausschneiden, Lochen, Biegen) sowie Tiefziehwerkzeuge. Diese Werkzeuge schneiden und formen das Blech auf der Presse, ohne es zu erwärmen; es handelt sich nicht um Spritzgieß- oder Gießformen für Kunststoffe oder Metallschmelzen.\n\nDie Konstruktion geht vom Teil aus: Das Konstruktions- und Simulationsteam legt das Streifenbild und die Reihenfolge der Arbeitsgänge fest und prüft, wo die Form es erfordert, die Umformung per Simulation. Die Fertigung beginnt mit der Wahl des Werkzeugstahls, setzt sich mit dem automatisierten Zuschnitt und der Bearbeitung der Bauteile fort und endet mit der erforderlichen Wärmebehandlung oder chemischen Behandlung.\n\nDas Werkzeug ist eine einmalige Investition und wird getrennt vom Stückpreis angeboten. Das Angebot klärt auch, wem das Werkzeug gehört, auf welcher Presse es läuft und wer für seine Wartung zuständig ist.\n\nAuf Wunsch bieten wir auch Konstruktionsberatung, 3D-Modellierung und die Optimierung des Stanzprozesses für bestehende Werkzeuge.",
            ],
            'applications' => [
                'h' => 'Für welche Anwendungen',
                'body' => 'Werkzeuge für die Serienfertigung von Blechteilen: Halter und Konsolen, Scharniere, Paneele, Komponenten für die Automobil- und Haushaltsgeräteindustrie. Die Teile können anschließend ebenfalls bei ARGENTO GROUP gestanzt und galvanisch verzinkt werden; die Bedingungen werden im Angebot festgelegt.',
                'note' => 'Beispiel aus dem Archiv der Website: ein Folgeverbundwerkzeug für ein Scharnier. Projekte und Kunden zeigen wir getrennt und nur mit Zustimmung der Kunden.',
            ],
            'limits' => [
                'h' => 'In welchen Grenzen',
                'body' => 'Was realisierbar ist, hängt von der Größe des Teils, vom Werkstoff und der Blechdicke, von der Anzahl der erforderlichen Arbeitsgänge und von der Kapazität der Presse ab, auf der das Werkzeug laufen soll (Presskraft, Tischgröße, Hub). Die Werte veröffentlichen wir hier erst nach Bestätigung durch unseren Fertigungstechnologen. Bis dahin erhält jede Anfrage eine individuelle technische Antwort.',
                'pending' => 'Die technischen Werte werden derzeit validiert.',
            ],
            'verification' => [
                'h' => 'Wie wir Werkzeug und Teil prüfen',
                'body' => 'Jedes neue Werkzeug durchläuft vor der Serienfertigung dokumentierte Schritte:',
                'steps' => [
                    'Prüfung der Zeichnung und Anforderungen (Werkstoff, Blechdicke, kritische Toleranzen, Jahresbedarf).',
                    'Verfahrensvorschlag: Streifenbild, Reihenfolge der Arbeitsgänge und, wo nötig, Umformsimulation.',
                    'Angebot mit Werkzeugkosten getrennt vom Stückpreis.',
                    'Konstruktion und Bau des Werkzeugs: Werkzeugstahl, Bearbeitung, Wärme- oder chemische Behandlung.',
                    'Erprobung des Werkzeugs auf der Presse und Probeserie, vermessen und vom Kunden freigegeben.',
                    'Serienanlauf mit Prüfung nach dem vereinbarten Prüfplan.',
                ],
            ],
            'intake' => [
                'h' => 'Wie Ihr Teil in die Prüfung kommt',
                'body' => 'Senden Sie die Teilezeichnung und einige Grunddaten. Wenn Sie noch nicht wissen, ob das Teil ein Folgeverbundwerkzeug oder getrennte Werkzeuge erfordert, wählen Sie „Ich benötige eine Empfehlung“: Ein Ingenieur prüft die Anfrage und meldet sich mit Rückfragen oder einem Vorschlag.',
                'files' => 'Akzeptierte Dateien: PDF (bemaßte Zeichnung), STEP/STP (3D-Modell), DXF/DWG (Kontur). Eine vertrauliche Zeichnung kann später nach Unterzeichnung einer Vertraulichkeitsvereinbarung gesendet werden.',
                'checklist' => ['Werkstoff und Blechdicke', 'Jahresbedarf und voraussichtliche Projektdauer', 'Kritische Toleranzen', 'Presse, auf der das Werkzeug laufen soll, falls es Ihre eigene ist', 'Oberflächenbehandlung (z. B. galvanische Verzinkung)', 'Gewünschter Liefertermin'],
            ],
        ],
    ],

    'hu' => [
        'slug' => 'sajtoloszerszam-tervezes',
        'nav' => 'Sajtolószerszám-tervezés',
        'title' => 'Sajtolószerszámok tervezése és gyártása hidegalakításhoz',
        'lead' => 'Progresszív sajtolószerszámok és hidegalakító szerszámok, amelyeket az ARGENTO GROUP tervez és gyárt az Ön lemezalkatrészéhez: a szalagtervtől és a szimulációtól a présen végzett próbáig.',
        'meta_title' => 'Progresszív sajtolószerszámok tervezése és gyártása | ARGENTO GROUP',
        'meta_description' => 'Progresszív sajtolószerszámok és hidegalakító szerszámok: tervezés és próba, mi határozza meg a korlátokat, és mit küldjön ajánlatkéréshez.',
        'answers' => [
            'parts' => [
                'h' => 'Milyen szerszámokat tervezünk és gyártunk',
                'body' => "Az ARGENTO GROUP lemezek hidegalakítására szolgáló présszerszámokat tervez és gyárt: progresszív sajtolószerszámokat, amelyekben a szalag több állomáson halad át a kész alkatrészig, egyműveletes szerszámokat (kivágáshoz, lyukasztáshoz, hajlításhoz), valamint mélyhúzó szerszámokat hidegalakításhoz. Ezek a szerszámok a présen vágják és alakítják a lemezt, annak felmelegítése nélkül; nem műanyagok fröccsöntésére vagy olvadt fémek öntésére szolgáló formák.\n\nA tervezés az alkatrészből indul ki: a tervező és szimulációs csapat meghatározza a szalagtervet és a műveletek sorrendjét, és ahol a forma megkívánja, szimulációval ellenőrzi az alakítást. A gyártás a szerszámacél kiválasztásával kezdődik, a szerszámelemek automatizált darabolásával és megmunkálásával folytatódik, és a szükséges hőkezeléssel vagy kémiai kezeléssel zárul.\n\nA szerszám egyszeri beruházás, amelyet az ajánlatban a darabártól külön tételként adunk meg. Az ajánlat azt is tisztázza, kié a szerszám, melyik présen dolgozik, és ki felel a karbantartásáért.\n\nIgény esetén szerszámtervezési tanácsadást, 3D-modellezést és a meglévő szerszámok sajtolási folyamatának optimalizálását is vállaljuk.",
            ],
            'applications' => [
                'h' => 'Milyen alkalmazásokhoz',
                'body' => 'Szerszámok lemezalkatrészek sorozatgyártásához: tartók és konzolok, zsanérok, panelek, alkatrészek az autóipar és a háztartásigép-ipar számára. Az alkatrészek ezután szintén az ARGENTO GROUP-nál sajtolhatók és galvanikus horganyzással felületkezelhetők; a feltételeket az ajánlat rögzíti.',
                'note' => 'Példa a weboldal archívumából: progresszív sajtolószerszám egy zsanérhoz. A projekteket és az ügyfeleket külön, kizárólag az ügyfelek hozzájárulásával mutatjuk be.',
            ],
            'limits' => [
                'h' => 'Milyen határok között',
                'body' => 'Az, hogy mi valósítható meg, az alkatrész méretétől, az anyagtól és a lemezvastagságtól, a szükséges műveletek számától, valamint annak a présnek a kapacitásától függ, amelyen a szerszám dolgozni fog (préserő, asztalméret, löket). Az értékeket csak a technológus jóváhagyása után tesszük közzé itt. Addig minden ajánlatkérés egyedi műszaki választ kap.',
                'pending' => 'A műszaki értékek validálása folyamatban van.',
            ],
            'verification' => [
                'h' => 'Hogyan ellenőrizzük a szerszámot és az alkatrészt',
                'body' => 'Minden új szerszám dokumentált lépéseken megy át a sorozatgyártás előtt:',
                'steps' => [
                    'A rajz és a követelmények elemzése (anyag, vastagság, kritikus tűrések, éves mennyiség).',
                    'Technológiai javaslat: szalagterv, a műveletek sorrendje és szükség esetén alakítási szimuláció.',
                    'Ajánlat, amelyben a szerszám költsége a darabártól elkülönítve szerepel.',
                    'A szerszám tervezése és gyártása: szerszámacél, megmunkálás, hőkezelés vagy kémiai kezelés.',
                    'Szerszámpróba a présen és próbasorozat, bemérve és az ügyfél által jóváhagyva.',
                    'Sorozatgyártás indítása az egyeztetett ellenőrzési terv szerint.',
                ],
            ],
            'intake' => [
                'h' => 'Hogyan indul az alkatrész elemzése',
                'body' => 'Küldje el az alkatrész rajzát és néhány alapadatot. Ha még nem tudja, hogy az alkatrészhez progresszív sajtolószerszám vagy külön szerszámok kellenek, válassza a „Javaslatot kérek” lehetőséget: egy mérnök áttekinti az ajánlatkérést, és kérdésekkel vagy javaslattal jelentkezik.',
                'files' => 'Elfogadott fájlok: PDF (méretezett rajz), STEP/STP (3D-modell), DXF/DWG (kontúr). Bizalmas rajz később, titoktartási megállapodás aláírása után is küldhető.',
                'checklist' => ['Anyag és vastagság', 'Éves mennyiség és a projekt várható időtartama', 'Kritikus tűrések', 'A prés, amelyen a szerszám dolgozni fog, ha az Öné', 'Felületkezelés (például galvanikus horganyzás)', 'Kívánt határidő'],
            ],
        ],
    ],

    'bg' => [
        'slug' => 'proektirane-na-shtantsi',
        'nav' => 'Проектиране на щанци',
        'title' => 'Проектиране и изработка на щанци за студено деформиране',
        'lead' => 'Прогресивни щанци и инструменти за студено деформиране, проектирани и изработени от ARGENTO GROUP за Вашия детайл от ламарина: от разкроя на лентата и симулацията до изпитването на инструмента на пресата.',
        'meta_title' => 'Проектиране и изработка на прогресивни щанци | ARGENTO GROUP',
        'meta_description' => 'Прогресивни щанци и инструменти за студено деформиране: как се проектира и изпитва инструментът, какво определя границите и какво да изпратите за оферта.',
        'answers' => [
            'parts' => [
                'h' => 'Какви инструменти проектираме и изработваме',
                'body' => "ARGENTO GROUP проектира и изработва инструменти за преси за студено деформиране на ламарина: прогресивни щанци, в които лентата преминава през няколко позиции до готовия детайл, щанцови инструменти за отделни операции (изрязване, пробиване, огъване) и инструменти за студено дълбоко изтегляне. Тези инструменти режат и деформират ламарината на пресата, без да я нагряват; те не са шприцформи или леярски форми за пластмаси или разтопен метал.\n\nПроектирането започва от детайла: екипът по проектиране и симулация определя разкроя на лентата и последователността на операциите и, където формата го изисква, проверява деформирането чрез симулация. Изработката започва с избора на инструментална стомана, продължава с рязането на заготовките и автоматизираната механична обработка на компонентите и завършва с необходимата термична или химическа обработка.\n\nИнструментът е еднократна инвестиция и се посочва в офертата отделно от цената на детайл. Офертата изяснява също на кого принадлежи инструментът, на коя преса работи и кой отговаря за поддръжката му.\n\nПри заявка предлагаме и консултации по проектиране, 3D моделиране и оптимизиране на процеса на щанцоване за съществуващи щанци.",
            ],
            'applications' => [
                'h' => 'За какви приложения',
                'body' => 'Инструменти за серийно производство на детайли от ламарина: стойки и конзоли, панти, панели, компоненти за автомобилната индустрия и за производството на домакински уреди. След това детайлите могат да бъдат щанцовани и поцинковани електролитно, също в ARGENTO GROUP; условията се определят в офертата.',
                'note' => 'Пример от архива на уебсайта: прогресивна щанца за панта. Проектите и клиентите се представят отделно и само със съгласието на клиентите.',
            ],
            'limits' => [
                'h' => 'В какви граници',
                'body' => 'Какво може да се постигне, зависи от размера на детайла, от материала и дебелината на ламарината, от броя на необходимите операции и от капацитета на пресата, на която ще работи инструментът (сила, размер на масата, ход). Стойностите се публикуват тук само след потвърждение от технолога. Дотогава всяко запитване получава индивидуален технически отговор.',
                'pending' => 'Техническите стойности са в процес на валидиране.',
            ],
            'verification' => [
                'h' => 'Как проверяваме инструмента и детайла',
                'body' => 'Всеки нов инструмент преминава през документирани етапи преди серийното производство:',
                'steps' => [
                    'Анализ на чертежа и изискванията (материал, дебелина, критични допуски, годишен обем).',
                    'Технологично предложение: разкрой на лентата, последователност на операциите и, при необходимост, симулация на деформирането.',
                    'Оферта с цената на инструмента отделно от цената на детайл.',
                    'Проектиране и изработка на инструмента: инструментална стомана, механична обработка, термична или химическа обработка.',
                    'Изпитване на инструмента на пресата и пробна партида, измерена и одобрена от клиента.',
                    'Пускане в серийно производство с контрол по договорения план.',
                ],
            ],
            'intake' => [
                'h' => 'Как детайлът постъпва за анализ',
                'body' => 'Изпратете чертежа на детайла и няколко основни данни. Ако все още не знаете дали детайлът изисква прогресивна щанца или отделни инструменти, изберете „Нуждая се от препоръка“: инженер анализира запитването и се свързва с Вас с въпроси или с предложение.',
                'files' => 'Приемани файлове: PDF (оразмерен чертеж), STEP/STP (3D модел), DXF/DWG (контур). Поверителен чертеж може да бъде изпратен по-късно, след подписване на споразумение за поверителност.',
                'checklist' => ['Материал и дебелина', 'Годишен обем и очаквана продължителност на проекта', 'Критични допуски', 'Пресата, на която ще работи инструментът, ако е Ваша', 'Повърхностна обработка (например електролитно поцинковане)', 'Желан срок'],
            ],
        ],
    ],

    'it' => [
        'slug' => 'progettazione-stampi-tranciatura',
        'nav' => 'Progettazione stampi',
        'title' => 'Progettazione e costruzione di stampi per la deformazione a freddo',
        'lead' => 'Stampi progressivi e stampi per la deformazione a freddo, progettati e costruiti da ARGENTO GROUP per il Suo pezzo in lamiera: dalla disposizione sul nastro e dalla simulazione fino alla prova in pressa.',
        'meta_title' => 'Stampi progressivi: progettazione e costruzione | ARGENTO GROUP',
        'meta_description' => 'Stampi progressivi e stampi per la deformazione a freddo: come si progetta e si prova lo stampo, cosa ne determina i limiti e cosa inviare per un’offerta.',
        'answers' => [
            'parts' => [
                'h' => 'Quali stampi progettiamo e costruiamo',
                'body' => "ARGENTO GROUP progetta e costruisce stampi per pressa destinati alla deformazione a freddo della lamiera: stampi progressivi, in cui il nastro attraversa più stazioni fino al pezzo finito, stampi per singole operazioni (tranciatura, foratura, piegatura) e stampi per l’imbutitura a freddo. Questi stampi tagliano e deformano la lamiera in pressa senza riscaldarla; non sono stampi a iniezione per materie plastiche né stampi di fonderia o pressofusione per metalli fusi.\n\nLa progettazione parte dal pezzo: il team di progettazione e simulazione definisce la disposizione del pezzo sul nastro e la sequenza delle operazioni e, dove la forma lo richiede, verifica la deformazione mediante simulazione. La costruzione inizia con la scelta dell’acciaio per utensili, prosegue con il taglio e la lavorazione automatizzati dei componenti e si conclude con i trattamenti termici o chimici necessari.\n\nLo stampo è un investimento una tantum, quotato separatamente rispetto al prezzo al pezzo. L’offerta chiarisce anche a chi appartiene lo stampo, su quale pressa lavora e chi ne cura la manutenzione.\n\nSu richiesta offriamo anche consulenza di progettazione, modellazione 3D e ottimizzazione del processo di tranciatura per stampi esistenti.",
            ],
            'applications' => [
                'h' => 'Per quali applicazioni',
                'body' => 'Stampi per la produzione di serie di pezzi in lamiera: staffe e mensole, cerniere, pannelli, componenti per l’industria automobilistica e degli elettrodomestici. I pezzi possono poi essere tranciati e finiti con zincatura elettrolitica, sempre all’interno di ARGENTO GROUP; le condizioni sono stabilite nell’offerta.',
                'note' => 'Esempio dall’archivio del sito: uno stampo progressivo per una cerniera. Progetti e clienti sono presentati separatamente e solo con il consenso dei clienti.',
            ],
            'limits' => [
                'h' => 'Entro quali limiti',
                'body' => 'Ciò che si può realizzare dipende dalle dimensioni del pezzo, dal materiale e dallo spessore della lamiera, dal numero di operazioni necessarie e dalla capacità della pressa su cui lavorerà lo stampo (forza, dimensioni del piano, corsa). I valori vengono pubblicati qui solo dopo la conferma del tecnologo. Fino ad allora ogni richiesta riceve una risposta tecnica individuale.',
                'pending' => 'I valori tecnici sono in fase di validazione.',
            ],
            'verification' => [
                'h' => 'Come verifichiamo lo stampo e il pezzo',
                'body' => 'Ogni nuovo stampo attraversa fasi documentate prima della produzione di serie:',
                'steps' => [
                    'Analisi del disegno e dei requisiti (materiale, spessore, tolleranze critiche, volume annuo).',
                    'Proposta tecnologica: disposizione sul nastro, sequenza delle operazioni e, se necessario, simulazione della deformazione.',
                    'Offerta con il costo dello stampo separato dal prezzo al pezzo.',
                    'Progettazione e costruzione dello stampo: acciaio per utensili, lavorazione, trattamento termico o chimico.',
                    'Prova dello stampo in pressa e lotto di prova, misurato e approvato dal cliente.',
                    'Avvio della produzione di serie, controllata secondo il piano concordato.',
                ],
            ],
            'intake' => [
                'h' => 'Come il pezzo entra in analisi',
                'body' => 'Invii il disegno del pezzo e alcuni dati di base. Se non sa ancora se il pezzo richiede uno stampo progressivo o stampi separati, scelga «Ho bisogno di un consiglio»: un ingegnere esamina la richiesta e La ricontatta con domande o una proposta.',
                'files' => 'File accettati: PDF (disegno quotato), STEP/STP (modello 3D), DXF/DWG (contorno). Un disegno riservato può essere inviato in seguito, dopo la firma di un accordo di riservatezza.',
                'checklist' => ['Materiale e spessore', 'Volume annuo e durata prevista del progetto', 'Tolleranze critiche', 'Pressa su cui lavorerà lo stampo, se è di Sua proprietà', 'Finitura (ad esempio zincatura elettrolitica)', 'Termine richiesto'],
            ],
        ],
    ],

    'fr' => [
        'slug' => 'conception-outils-a-suivre',
        'nav' => 'Conception d’outils de presse',
        'title' => 'Conception et fabrication d’outils de presse pour la déformation à froid',
        'lead' => 'Outils à suivre et outils de déformation à froid, conçus et fabriqués par ARGENTO GROUP pour votre pièce en tôle : de la mise en bande et de la simulation jusqu’aux essais sur presse.',
        'meta_title' => 'Conception et fabrication d’outils à suivre | ARGENTO GROUP',
        'meta_description' => 'Outils à suivre et outils de déformation à froid : comment l’outil est conçu et essayé, ce qui en fixe les limites et ce qu’il faut envoyer pour un devis.',
        'answers' => [
            'parts' => [
                'h' => 'Quels outils nous concevons et fabriquons',
                'body' => "ARGENTO GROUP conçoit et fabrique des outils de presse pour la déformation à froid de la tôle : outils à suivre, dans lesquels la bande traverse plusieurs postes jusqu’à la pièce finie, outils pour opérations séparées (découpage, poinçonnage, pliage) et outils d’emboutissage à froid. Ces outils découpent et déforment la tôle sur presse sans la chauffer ; ce ne sont pas des moules d’injection ni des moules de fonderie pour matières plastiques ou métaux en fusion.\n\nLa conception part de la pièce : l’équipe de conception et de simulation définit la mise en bande et la séquence des opérations et, lorsque la forme l’exige, vérifie la déformation par simulation. La fabrication commence par le choix de l’acier à outils, se poursuit par le débit et l’usinage automatisés des composants et se termine par les traitements thermiques ou chimiques nécessaires.\n\nL’outil est un investissement unique, chiffré séparément du prix à la pièce. Le devis précise aussi à qui appartient l’outil, sur quelle presse il travaille et qui en assure la maintenance.\n\nSur demande, nous proposons aussi le conseil en conception, la modélisation 3D et l’optimisation du procédé de découpage pour des outils existants.",
            ],
            'applications' => [
                'h' => 'Pour quelles applications',
                'body' => 'Outils pour la production en série de pièces en tôle : supports et consoles, charnières, panneaux, composants pour l’industrie automobile et l’électroménager. Les pièces peuvent ensuite être découpées et finies par zingage électrolytique, toujours au sein d’ARGENTO GROUP ; les conditions sont fixées dans le devis.',
                'note' => 'Exemple tiré des archives du site : un outil à suivre pour une charnière. Les projets et les clients sont présentés séparément, uniquement avec l’accord des clients.',
            ],
            'limits' => [
                'h' => 'Dans quelles limites',
                'body' => 'Ce qui est réalisable dépend de la taille de la pièce, de la matière et de l’épaisseur de la tôle, du nombre d’opérations nécessaires et de la capacité de la presse sur laquelle l’outil travaillera (force, dimensions de la table, course). Les valeurs ne sont publiées ici qu’après confirmation par l’ingénieur méthodes. D’ici là, chaque demande reçoit une réponse technique individuelle.',
                'pending' => 'Les valeurs techniques sont en cours de validation.',
            ],
            'verification' => [
                'h' => 'Comment nous vérifions l’outil et la pièce',
                'body' => 'Chaque nouvel outil passe par des étapes documentées avant la production de série :',
                'steps' => [
                    'Analyse du plan et des exigences (matière, épaisseur, tolérances critiques, volume annuel).',
                    'Proposition de gamme : mise en bande, séquence des opérations et, si nécessaire, simulation de la déformation.',
                    'Devis avec le coût de l’outil séparé du prix à la pièce.',
                    'Conception et fabrication de l’outil : acier à outils, usinage, traitement thermique ou chimique.',
                    'Essais de l’outil sur presse et présérie, mesurée et validée par le client.',
                    'Lancement en série, avec contrôle selon le plan de surveillance convenu.',
                ],
            ],
            'intake' => [
                'h' => 'Comment votre pièce est prise en charge',
                'body' => 'Envoyez le plan de la pièce et quelques données de base. Si vous ne savez pas encore si la pièce demande un outil à suivre ou des outils séparés, choisissez « J’ai besoin d’une recommandation » : un ingénieur examine la demande et revient vers vous avec des questions ou une proposition.',
                'files' => 'Fichiers acceptés : PDF (plan coté), STEP/STP (modèle 3D), DXF/DWG (contour). Un plan confidentiel peut être envoyé plus tard, après signature d’un accord de confidentialité.',
                'checklist' => ['Matière et épaisseur', 'Volume annuel et durée prévue du projet', 'Tolérances critiques', 'Presse sur laquelle l’outil travaillera, si elle vous appartient', 'Finition (par exemple zingage électrolytique)', 'Délai souhaité'],
            ],
        ],
    ],
];
