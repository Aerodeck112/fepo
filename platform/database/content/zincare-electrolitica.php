<?php

/*
 * Pagina tehnologică „Zincare electrolitică”, executată de ELGAROM (Târgu Mureș).
 *
 * Surse pentru afirmațiile despre fabrică:
 * - arhiva/2026-12-08-captura-publica/texte/www.argento-group.com/zincare-electrolitica.txt:
 *   zincare electrolitică slab acidă, linie automatizată cu parametri monitorizați electronic;
 *   piese pe dispozitive și în tamburi; pregătirea și împărțirea pieselor după proiect;
 *   laborator chimic care analizează concentrația componentelor din băile active pentru grosimea de strat cerută;
 *   agenți de luciu, pasivare, top coating; linie de centrifuge pentru topcoating la piese mici;
 *   acoperire pentru serii individuale, mici și mari.
 * - Aerodeck112/elgarom (texte/tehnologie.md, platforma/database/seeders/ContentSeeder.php):
 *   piese din oțel; pașii top coating-ului (imersare, scurgere, centrifugare, uscare);
 *   determinarea în laborator a grosimii stratului depus; diferența față de zincarea termică.
 * - CLAUDE.md / politica hub-ului: cererile doar pentru zincare ajung direct la ELGAROM.
 *
 * Gabaritul pe dispozitiv și încărcarea tamburului NU apar aici: se afișează din registrul de afirmații,
 * în tabelul de sub `limits.body` (gabaritul e în conflict între surse: 1950 × 1000 × 450 vs 1900 × 1200 × 450 mm).
 * Explicațiile generale (dispozitiv vs. tambur, rolul pasivării și al top coating-ului) sunt cunoștințe
 * inginerești generale, nu afirmații despre fabrică. Nu se publică nuanțe de pasivare sau ore de ceață salină.
 * Traducerile EN/DE/HU/BG/IT/FR trebuie revizuite de vorbitori nativi.
 */

return [
    'ro' => [
        'slug' => 'zincare-electrolitica',
        'nav' => 'Zincare electrolitică',
        'title' => 'Zincare electrolitică slab acidă, pe dispozitive și în tamburi',
        'lead' => 'Protecție anticorozivă prin depunerea controlată a unui strat de zinc pe piese din oțel. Procesul este executat de ARGENTO GROUP, în Târgu Mureș, pe o linie automatizată, cu pasivare și, pentru piesele mici, top coating.',
        'meta_title' => 'Zincare electrolitică slab acidă, Târgu Mureș | ARGENTO GROUP',
        'meta_description' => 'Zincare electrolitică slab acidă la ARGENTO GROUP, Târgu Mureș: pe dispozitive sau în tamburi, pasivare și top coating. Ce date trimiteți pentru ofertă.',
        'answers' => [
            'parts' => [
                'h' => 'Ce piese se pot zinca și cum',
                'body' => "Zincarea electrolitică depune pe piesele din oțel un strat subțire și uniform de zinc, într-o baie slab acidă, cu ajutorul curentului electric. Stratul protejează oțelul catodic: zincul se corodează înaintea metalului de bază. Procesul diferă de zincarea termică, la care piesele se scufundă în zinc topit.\n\nZincarea pe dispozitive (piese agățate) se folosește pentru piese mai mari, cu geometrie complexă sau cu suprafețe vizibile: fiecare piesă trece individual prin băi și nu se lovește de altele. În tamburi rotativi se zincă în vrac piesele mici de serie (elemente de fixare, piese ștanțate, cleme): rotația expune toate fețele, iar costul pe bucată este mai mic. Piesele care se agață sau se îmbucă între ele, piesele subțiri și plane care se lipesc față pe față și cele cu suprafețe sensibile la lovire merg, de regulă, pe dispozitive.\n\nDupă zincare, piesele sunt pasivate: un strat de conversie chimică format pe suprafața zincului încetinește coroziunea zincului însuși. Piesele mici zincate și pasivate pot primi în plus un top coating (sigilare) pe linia de centrifuge: piesele sunt imersate în soluție, scurse, centrifugate și uscate, ceea ce le crește suplimentar rezistența la coroziune.",
            ],
            'applications' => [
                'h' => 'Pentru ce aplicații',
                'body' => 'Protecție anticorozivă pentru elemente de fixare, piese ștanțate, suporturi, subansamble și componente de serie din oțel, de la piese unicat la serii mici și mari.',
                'note' => 'Zincarea se poate cere și ca finisaj pentru reperele fabricate în grup.',
            ],
            'limits' => [
                'h' => 'În ce limite',
                'body' => 'Tabelul de mai jos arată dimensiunile maxime confirmate ale pieselor pe dispozitiv și încărcarea maximă a unui tambur. Piesele mai mari sau mai grele, piesele din oțeluri călite sau de înaltă rezistență, grosimile de strat speciale și cerințele particulare de pasivare sau top coating se verifică pentru fiecare cerere în parte.',
                'pending' => 'Valorile tehnice sunt în curs de validare.',
            ],
            'verification' => [
                'h' => 'Cum verificăm acoperirea',
                'body' => 'Stratul de zinc este controlat în fiecare etapă a procesului:',
                'steps' => [
                    'Analiza cerințelor: materialul de bază, geometria, grosimea de strat sau standardul cerut, pasivarea și top coating-ul.',
                    'Alegerea execuției pe dispozitiv sau în tambur și pregătirea pieselor, împărțite astfel încât să se asigure calitatea produsului finit.',
                    'Zincare slab acidă pe linia automatizată, cu parametrii procesului monitorizați electronic și cu băile active analizate în laboratorul chimic.',
                    'Pasivare și, unde se cere, top coating pentru piesele mici pe linia de centrifuge.',
                    'Determinarea în laborator a grosimii stratului de zinc depus.',
                ],
            ],
            'intake' => [
                'h' => 'Cum intră reperul în analiză',
                'body' => 'Puteți cere doar zincarea, pentru piese produse în altă parte: cererea se analizează separat, fără să comandați și fabricarea piesei. Dacă reperul se fabrică în grup și trebuie apoi zincat, menționați zincarea în aceeași cerere.',
                'files' => 'Fișiere acceptate: PDF (desen cotat), STEP/STP (model 3D) sau o fotografie a piesei (JPG, PNG). Un desen confidențial poate fi trimis ulterior, după semnarea unui acord de confidențialitate.',
                'checklist' => [
                    'Materialul de bază (marca oțelului; duritatea sau tratamentul termic, dacă este cazul)',
                    'Dimensiunile și masa unei piese',
                    'Cantitatea și mărimea lotului',
                    'Grosimea de strat cerută sau standardul aplicabil',
                    'Cerințele de pasivare și top coating',
                    'Proveniența pieselor: din ștanțarea grupului sau livrate de dumneavoastră',
                ],
            ],
        ],
    ],

    'en' => [
        'slug' => 'electrolytic-zinc-plating',
        'nav' => 'Electrolytic zinc plating',
        'title' => 'Weak-acid electrolytic zinc plating, rack and barrel',
        'lead' => 'Corrosion protection by controlled deposition of a zinc layer on steel parts. The process is carried out by ARGENTO GROUP in Târgu Mureș on an automated line, with passivation and, for small parts, a top coat.',
        'meta_title' => 'Electrolytic zinc plating, rack and barrel | ARGENTO GROUP',
        'meta_description' => 'Weak-acid electrolytic zinc plating at ARGENTO GROUP, Târgu Mureș: rack or barrel plating, passivation and top coating. What to send for a quotation.',
        'answers' => [
            'parts' => [
                'h' => 'Which parts can be plated, and how',
                'body' => "Electrolytic zinc plating deposits a thin, even zinc layer on steel parts in a weak-acid bath by means of electric current. The layer protects the steel cathodically: the zinc corrodes before the base metal. The process differs from hot-dip galvanising, in which parts are immersed in molten zinc.\n\nRack plating is used for larger parts and for parts with complex geometry or visible surfaces: each part passes through the baths individually and does not knock against others. Barrel plating treats small series parts in bulk (fasteners, stamped parts, clips) in rotating barrels: the rotation exposes every face and the cost per piece is lower. Parts that tangle or nest, thin flat parts that stick together face to face and parts with impact-sensitive surfaces usually go on racks.\n\nAfter plating, the parts are passivated: a chemical conversion layer formed on the zinc surface slows down the corrosion of the zinc itself. Small zinc-plated and passivated parts can additionally receive a top coat (sealer) on the centrifuge line: the parts are dipped in the solution, drained, spun and dried, which further increases their corrosion resistance.",
            ],
            'applications' => [
                'h' => 'For which applications',
                'body' => 'Corrosion protection for fasteners, stamped parts, brackets, sub-assemblies and series components made of steel, from one-off parts to small and large series.',
                'note' => 'Zinc plating can also be requested as a finish for parts manufactured within the group.',
            ],
            'limits' => [
                'h' => 'Within which limits',
                'body' => 'The table below shows the confirmed maximum part dimensions on racks and the maximum load of a barrel. Larger or heavier parts, parts made of hardened or high-strength steel, special layer thicknesses and specific passivation or top coat requirements are checked for each request individually.',
                'pending' => 'Technical values are being validated.',
            ],
            'verification' => [
                'h' => 'How we check the coating',
                'body' => 'The zinc layer is controlled at every stage of the process:',
                'steps' => [
                    'Review of requirements: base material, geometry, required layer thickness or standard, passivation and top coat.',
                    'Choice between rack and barrel, and preparation of the parts, divided so as to ensure the quality of the finished product.',
                    'Weak-acid zinc plating on the automated line, with process parameters monitored electronically and the active baths analysed in the chemical laboratory.',
                    'Passivation and, where required, top coating of small parts on the centrifuge line.',
                    'Laboratory determination of the deposited zinc layer thickness.',
                ],
            ],
            'intake' => [
                'h' => 'How your part enters review',
                'body' => 'You can request zinc plating alone, for parts made elsewhere: the request is assessed on its own, without ordering the part itself. If the part is manufactured within the group and must then be zinc plated, mention the plating in the same request.',
                'files' => 'Accepted files: PDF (dimensioned drawing), STEP/STP (3D model) or a photo of the part (JPG, PNG). A confidential drawing can be sent later, after a non-disclosure agreement is signed.',
                'checklist' => [
                    'Base material (steel grade; hardness or heat treatment, if applicable)',
                    'Dimensions and mass of one part',
                    'Quantity and batch size',
                    'Required layer thickness or applicable standard',
                    'Passivation and top coat requirements',
                    'Origin of the parts: stamped within the group or supplied by you',
                ],
            ],
        ],
    ],

    'de' => [
        'slug' => 'galvanische-verzinkung',
        'nav' => 'Galvanische Verzinkung',
        'title' => 'Schwachsaure galvanische Verzinkung, Gestell- und Trommelware',
        'lead' => 'Korrosionsschutz durch kontrollierte Abscheidung einer Zinkschicht auf Stahlteilen. Das Verfahren führt ARGENTO GROUP in Târgu Mureș auf einer automatisierten Anlage aus, mit Passivierung und bei Kleinteilen mit Top Coat.',
        'meta_title' => 'Schwachsaure galvanische Verzinkung, Târgu Mureș | ARGENTO GROUP',
        'meta_description' => 'Schwachsaure galvanische Verzinkung bei ARGENTO GROUP in Târgu Mureș: Gestell- oder Trommelware, Passivierung und Top Coat. Welche Daten Sie für ein Angebot senden.',
        'answers' => [
            'parts' => [
                'h' => 'Welche Teile sich verzinken lassen und wie',
                'body' => "Bei der galvanischen Verzinkung wird in einem schwachsauren Elektrolyten mithilfe von elektrischem Strom eine dünne, gleichmäßige Zinkschicht auf Stahlteilen abgeschieden. Die Schicht schützt den Stahl kathodisch: Das Zink korrodiert vor dem Grundwerkstoff. Das Verfahren unterscheidet sich von der Feuerverzinkung, bei der die Teile in schmelzflüssiges Zink getaucht werden.\n\nDie Gestellverzinkung wird für größere Teile sowie für Teile mit komplexer Geometrie oder Sichtflächen eingesetzt: Jedes Teil durchläuft die Bäder einzeln und stößt nicht an andere Teile. In der Trommelverzinkung werden kleine Serienteile (Verbindungselemente, Stanzteile, Clips) als Schüttgut in rotierenden Trommeln behandelt: Die Drehung erreicht alle Flächen, und die Kosten pro Stück sind geringer. Teile, die sich verhaken oder ineinander verschachteln, dünne flache Teile, die flächig aneinanderhaften, und Teile mit stoßempfindlichen Oberflächen kommen in der Regel aufs Gestell.\n\nNach dem Verzinken werden die Teile passiviert: Eine chemische Konversionsschicht auf der Zinkoberfläche verlangsamt die Korrosion des Zinks selbst. Verzinkte und passivierte Kleinteile können auf der Zentrifugenanlage zusätzlich einen Top Coat (Versiegelung) erhalten: Die Teile werden in die Lösung getaucht, abgetropft, geschleudert und getrocknet, was ihre Korrosionsbeständigkeit weiter erhöht.",
            ],
            'applications' => [
                'h' => 'Für welche Anwendungen',
                'body' => 'Korrosionsschutz für Verbindungselemente, Stanzteile, Halter, Baugruppen und Serienkomponenten aus Stahl, vom Einzelteil bis zur Klein- und Großserie.',
                'note' => 'Die Verzinkung kann auch als Oberfläche für Teile angefragt werden, die in der Gruppe gefertigt werden.',
            ],
            'limits' => [
                'h' => 'In welchen Grenzen',
                'body' => 'Die Tabelle unten zeigt die bestätigten Höchstmaße der Teile am Gestell und die maximale Beladung einer Trommel. Größere oder schwerere Teile, Teile aus gehärteten oder hochfesten Stählen, besondere Schichtdicken sowie spezielle Anforderungen an Passivierung oder Top Coat prüfen wir für jede Anfrage einzeln.',
                'pending' => 'Die technischen Werte werden derzeit validiert.',
            ],
            'verification' => [
                'h' => 'Wie wir die Beschichtung prüfen',
                'body' => 'Die Zinkschicht wird in jeder Phase des Prozesses kontrolliert:',
                'steps' => [
                    'Prüfung der Anforderungen: Grundwerkstoff, Geometrie, geforderte Schichtdicke oder Norm, Passivierung und Top Coat.',
                    'Wahl zwischen Gestell und Trommel sowie Vorbereitung der Teile, so aufgeteilt, dass die Qualität des Endprodukts gesichert ist.',
                    'Schwachsaure Verzinkung auf der automatisierten Anlage, mit elektronisch überwachten Prozessparametern und im chemischen Labor analysierten Prozessbädern.',
                    'Passivierung und, wo gefordert, Top Coat für Kleinteile auf der Zentrifugenanlage.',
                    'Bestimmung der abgeschiedenen Zinkschichtdicke im Labor.',
                ],
            ],
            'intake' => [
                'h' => 'Wie Ihr Teil in die Prüfung kommt',
                'body' => 'Sie können auch nur die Verzinkung anfragen, für anderswo gefertigte Teile: Die Anfrage wird eigenständig geprüft, ohne dass Sie die Fertigung des Teils bestellen. Wird das Teil in der Gruppe gefertigt und soll anschließend verzinkt werden, nennen Sie die Verzinkung in derselben Anfrage.',
                'files' => 'Akzeptierte Dateien: PDF (bemaßte Zeichnung), STEP/STP (3D-Modell) oder ein Foto des Teils (JPG, PNG). Eine vertrauliche Zeichnung kann später nach Unterzeichnung einer Vertraulichkeitsvereinbarung gesendet werden.',
                'checklist' => [
                    'Grundwerkstoff (Stahlsorte; Härte oder Wärmebehandlung, falls zutreffend)',
                    'Abmessungen und Masse eines Teils',
                    'Menge und Losgröße',
                    'Geforderte Schichtdicke oder anzuwendende Norm',
                    'Anforderungen an Passivierung und Top Coat',
                    'Herkunft der Teile: aus der Stanzerei der Gruppe oder von Ihnen beigestellt',
                ],
            ],
        ],
    ],

    'hu' => [
        'slug' => 'galvanikus-horganyzas',
        'nav' => 'Galvanikus horganyzás',
        'title' => 'Gyengén savas galvanikus horganyzás, függesztve és dobban',
        'lead' => 'Korrózióvédelem acélalkatrészeken, szabályozott cinkréteg-leválasztással. Az eljárást az ARGENTO GROUP végzi Marosvásárhelyen (Târgu Mureș), automatizált soron, passziválással, kis alkatrészeknél top coat bevonattal.',
        'meta_title' => 'Gyengén savas galvanikus horganyzás, Marosvásárhely | ARGENTO GROUP',
        'meta_description' => 'Gyengén savas galvanikus horganyzás az ARGENTO GROUP-nál, Marosvásárhelyen (Târgu Mureș): függesztve vagy dobban, passziválás és top coat.',
        'answers' => [
            'parts' => [
                'h' => 'Milyen alkatrészek horganyozhatók, és hogyan',
                'body' => "A galvanikus horganyzás során gyengén savas elektrolitban, elektromos áram segítségével vékony, egyenletes cinkréteg válik le az acélalkatrészekre. A réteg katódosan védi az acélt: a cink az alapfém előtt korrodálódik. Az eljárás eltér a tűzihorganyzástól, amelynél az alkatrészeket olvadt cinkbe merítik.\n\nA függesztett horganyzást nagyobb, összetett geometriájú vagy látható felületű alkatrészeknél alkalmazzák: minden darab külön halad át a fürdőkön, és nem ütközik a többivel. A dobos horganyzás a kis, sorozatgyártott alkatrészeket (kötőelemek, sajtolt alkatrészek, kapcsok) ömlesztve, forgó dobokban kezeli: a forgás minden felületet a fürdőnek tesz ki, és a darabköltség alacsonyabb. Az egymásba akadó vagy egymásba csúszó darabokat, a lapjukkal összetapadó vékony, sík alkatrészeket, valamint az ütésre érzékeny felületű darabokat általában függesztve horganyozzák.\n\nHorganyzás után az alkatrészeket passziválják: a cink felületén kialakuló kémiai konverziós réteg lassítja magának a cinknek a korrózióját. A horganyzott és passzivált kis alkatrészek a centrifugasoron további top coat (lezáró) bevonatot kaphatnak: az alkatrészeket az oldatba merítik, lecsepegtetik, centrifugálják és szárítják, ami tovább növeli a korrózióállóságukat.",
            ],
            'applications' => [
                'h' => 'Milyen alkalmazásokhoz',
                'body' => 'Korrózióvédelem acélból készült kötőelemekhez, sajtolt alkatrészekhez, tartókhoz, részegységekhez és sorozatgyártott elemekhez, az egyedi daraboktól a kis- és nagysorozatokig.',
                'note' => 'A horganyzás a csoporton belül gyártott alkatrészek felületkezeléseként is kérhető.',
            ],
            'limits' => [
                'h' => 'Milyen határok között',
                'body' => 'Az alábbi táblázat a függesztett alkatrészek megerősített legnagyobb méreteit és egy dob legnagyobb töltetét mutatja. A nagyobb vagy nehezebb alkatrészeket, az edzett vagy nagy szilárdságú acélból készülteket, a különleges rétegvastagságokat, valamint a passziválásra és a top coatra vonatkozó egyedi követelményeket minden ajánlatkérésnél külön ellenőrizzük.',
                'pending' => 'A műszaki értékek validálása folyamatban van.',
            ],
            'verification' => [
                'h' => 'Hogyan ellenőrizzük a bevonatot',
                'body' => 'A cinkréteget a folyamat minden szakaszában ellenőrizzük:',
                'steps' => [
                    'A követelmények elemzése: alapanyag, geometria, előírt rétegvastagság vagy szabvány, passziválás és top coat.',
                    'A függesztett vagy dobos kivitel kiválasztása és az alkatrészek előkészítése, úgy csoportosítva, hogy a késztermék minősége biztosított legyen.',
                    'Gyengén savas horganyzás az automatizált soron, elektronikusan felügyelt folyamatparaméterekkel és a vegyi laboratóriumban elemzett aktív fürdőkkel.',
                    'Passziválás, és ahol előírják, a kis alkatrészek top coat bevonata a centrifugasoron.',
                    'A leválasztott cinkréteg vastagságának laboratóriumi meghatározása.',
                ],
            ],
            'intake' => [
                'h' => 'Hogyan indul az alkatrész elemzése',
                'body' => 'Máshol gyártott alkatrészekhez csak a horganyzást is kérheti: az ajánlatkérést önállóan értékeljük, az alkatrész gyártásának megrendelése nélkül. Ha az alkatrész a csoporton belül készül, és utána horganyozni kell, a horganyzást ugyanabban az ajánlatkérésben jelezze.',
                'files' => 'Elfogadott fájlok: PDF (méretezett rajz), STEP/STP (3D-modell) vagy az alkatrész fényképe (JPG, PNG). Bizalmas rajz később, titoktartási megállapodás aláírása után is küldhető.',
                'checklist' => [
                    'Alapanyag (acélminőség; keménység vagy hőkezelés, ha van)',
                    'Egy alkatrész méretei és tömege',
                    'Mennyiség és sorozatnagyság',
                    'Előírt rétegvastagság vagy alkalmazandó szabvány',
                    'Passziválási és top coat követelmények',
                    'Az alkatrészek eredete: a csoport sajtolóüzeméből származnak, vagy Ön biztosítja őket',
                ],
            ],
        ],
    ],

    'bg' => [
        'slug' => 'elektrolitno-potsinkovane',
        'nav' => 'Електролитно поцинковане',
        'title' => 'Слабокисело електролитно поцинковане, на окачване и в барабани',
        'lead' => 'Антикорозионна защита чрез контролирано отлагане на цинков слой върху стоманени детайли. Процесът се изпълнява от ARGENTO GROUP в Търгу Муреш на автоматизирана линия, с пасивиране, а за дребните детайли и с топ коут.',
        'meta_title' => 'Електролитно поцинковане, окачване и барабан | ARGENTO GROUP',
        'meta_description' => 'Слабокисело електролитно поцинковане в ARGENTO GROUP, Търгу Муреш: на окачване или в барабани, пасивиране и топ коут. Какви данни да изпратите за оферта.',
        'answers' => [
            'parts' => [
                'h' => 'Кои детайли могат да се поцинковат и как',
                'body' => "При електролитното поцинковане върху стоманените детайли се отлага тънък и равномерен слой цинк в слабокисел електролит с помощта на електрически ток. Слоят защитава стоманата катодно: цинкът корозира преди основния метал. Процесът се различава от горещото поцинковане, при което детайлите се потапят в разтопен цинк.\n\nПоцинковането на окачване се използва за по-големи детайли, както и за детайли със сложна геометрия или видими повърхности: всеки детайл преминава отделно през ваните и не се удря в другите. В барабани се обработват насипно дребни серийни детайли (крепежни елементи, щанцовани детайли, скоби): въртенето излага всички повърхности, а цената на брой е по-ниска. Детайлите, които се заплитат или влизат един в друг, тънките плоски детайли, които залепват един за друг, и детайлите с чувствителни към удар повърхности обикновено се поцинковат на окачване.\n\nСлед поцинковането детайлите се пасивират: химичен конверсионен слой върху повърхността на цинка забавя корозията на самия цинк. Поцинкованите и пасивирани дребни детайли могат да получат допълнително топ коут (запечатване) на линията с центрофуги: детайлите се потапят в разтвора, отцеждат се, центрофугират се и се изсушават, което допълнително повишава корозионната им устойчивост.",
            ],
            'applications' => [
                'h' => 'За какви приложения',
                'body' => 'Антикорозионна защита на крепежни елементи, щанцовани детайли, стойки, възли и серийни компоненти от стомана, от единични детайли до малки и големи серии.',
                'note' => 'Поцинковането може да бъде заявено и като повърхностна обработка на детайлите, произведени в групата.',
            ],
            'limits' => [
                'h' => 'В какви граници',
                'body' => 'Таблицата по-долу показва потвърдените максимални размери на детайлите на окачване и максималното натоварване на един барабан. По-големите или по-тежките детайли, детайлите от закалена или високоякостна стомана, специалните дебелини на слоя и особените изисквания за пасивиране или топ коут се проверяват за всяко запитване поотделно.',
                'pending' => 'Техническите стойности са в процес на валидиране.',
            ],
            'verification' => [
                'h' => 'Как проверяваме покритието',
                'body' => 'Цинковият слой се контролира на всеки етап от процеса:',
                'steps' => [
                    'Анализ на изискванията: основен материал, геометрия, изисквана дебелина на слоя или стандарт, пасивиране и топ коут.',
                    'Избор между окачване и барабан и подготовка на детайлите, разпределени така, че да се осигури качеството на крайния продукт.',
                    'Слабокисело поцинковане на автоматизираната линия, с електронно наблюдавани параметри на процеса и активни вани, анализирани в химическата лаборатория.',
                    'Пасивиране и, където се изисква, топ коут за дребните детайли на линията с центрофуги.',
                    'Лабораторно определяне на дебелината на отложения цинков слой.',
                ],
            ],
            'intake' => [
                'h' => 'Как детайлът постъпва за анализ',
                'body' => 'Можете да заявите само поцинковане за детайли, произведени другаде: запитването се разглежда самостоятелно, без да поръчвате и изработката на детайла. Ако детайлът се произвежда в групата и след това трябва да бъде поцинкован, посочете поцинковането в същото запитване.',
                'files' => 'Приемани файлове: PDF (оразмерен чертеж), STEP/STP (3D модел) или снимка на детайла (JPG, PNG). Поверителен чертеж може да бъде изпратен по-късно, след подписване на споразумение за поверителност.',
                'checklist' => [
                    'Основен материал (марка стомана; твърдост или термична обработка, ако е приложимо)',
                    'Размери и маса на един детайл',
                    'Количество и размер на партидата',
                    'Изисквана дебелина на слоя или приложим стандарт',
                    'Изисквания за пасивиране и топ коут',
                    'Произход на детайлите: от щанцоването в групата или доставени от Вас',
                ],
            ],
        ],
    ],

    'it' => [
        'slug' => 'zincatura-elettrolitica',
        'nav' => 'Zincatura elettrolitica',
        'title' => 'Zincatura elettrolitica debolmente acida, a telaio e a rotobarile',
        'lead' => 'Protezione dalla corrosione mediante deposito controllato di uno strato di zinco su pezzi in acciaio. Il processo è eseguito da ARGENTO GROUP a Târgu Mureș su un impianto automatizzato, con passivazione e, per i pezzi piccoli, top coat.',
        'meta_title' => 'Zincatura elettrolitica a telaio e a rotobarile | ARGENTO GROUP',
        'meta_description' => 'Zincatura elettrolitica debolmente acida presso ARGENTO GROUP, Târgu Mureș: a telaio o a rotobarile, passivazione e top coat. Quali dati inviare per un’offerta.',
        'answers' => [
            'parts' => [
                'h' => 'Quali pezzi si possono zincare e come',
                'body' => "La zincatura elettrolitica deposita sui pezzi in acciaio uno strato di zinco sottile e uniforme, in un bagno debolmente acido e per mezzo della corrente elettrica. Lo strato protegge l’acciaio catodicamente: lo zinco si corrode prima del metallo di base. Il processo è diverso dalla zincatura a caldo, in cui i pezzi vengono immersi nello zinco fuso.\n\nLa zincatura a telaio si usa per pezzi più grandi e per pezzi con geometria complessa o superfici a vista: ogni pezzo attraversa i bagni singolarmente e non urta gli altri. A rotobarile si trattano alla rinfusa i piccoli pezzi di serie (elementi di fissaggio, pezzi tranciati, clip): la rotazione espone tutte le superfici e il costo al pezzo è più basso. I pezzi che si agganciano o si incastrano tra loro, i pezzi sottili e piani che aderiscono faccia contro faccia e quelli con superfici sensibili agli urti vanno di norma a telaio.\n\nDopo la zincatura i pezzi vengono passivati: uno strato di conversione chimica sulla superficie dello zinco ne rallenta la corrosione. I piccoli pezzi zincati e passivati possono ricevere in aggiunta un top coat (sigillante) sulla linea di centrifughe: i pezzi vengono immersi nella soluzione, sgocciolati, centrifugati ed essiccati, il che ne aumenta ulteriormente la resistenza alla corrosione.",
            ],
            'applications' => [
                'h' => 'Per quali applicazioni',
                'body' => 'Protezione dalla corrosione per elementi di fissaggio, pezzi tranciati, staffe, sottogruppi e componenti di serie in acciaio, dal pezzo singolo alle piccole e grandi serie.',
                'note' => 'La zincatura può essere richiesta anche come finitura per i pezzi prodotti all’interno del gruppo.',
            ],
            'limits' => [
                'h' => 'Entro quali limiti',
                'body' => 'La tabella qui sotto riporta le dimensioni massime confermate dei pezzi a telaio e il carico massimo di un rotobarile. Pezzi più grandi o più pesanti, pezzi in acciai temprati o ad alta resistenza, spessori di strato particolari e requisiti specifici di passivazione o top coat vengono verificati per ogni singola richiesta.',
                'pending' => 'I valori tecnici sono in fase di validazione.',
            ],
            'verification' => [
                'h' => 'Come verifichiamo il rivestimento',
                'body' => 'Lo strato di zinco viene controllato in ogni fase del processo:',
                'steps' => [
                    'Analisi dei requisiti: materiale base, geometria, spessore di strato o norma richiesti, passivazione e top coat.',
                    'Scelta tra telaio e rotobarile e preparazione dei pezzi, suddivisi in modo da garantire la qualità del prodotto finito.',
                    'Zincatura debolmente acida sull’impianto automatizzato, con parametri di processo monitorati elettronicamente e bagni attivi analizzati nel laboratorio chimico.',
                    'Passivazione e, dove richiesto, top coat dei pezzi piccoli sulla linea di centrifughe.',
                    'Determinazione in laboratorio dello spessore dello strato di zinco depositato.',
                ],
            ],
            'intake' => [
                'h' => 'Come il pezzo entra in analisi',
                'body' => 'Può richiedere anche la sola zincatura, per pezzi prodotti altrove: la richiesta viene valutata a sé, senza ordinare anche la produzione del pezzo. Se il pezzo viene prodotto all’interno del gruppo e deve poi essere zincato, indichi la zincatura nella stessa richiesta.',
                'files' => 'File accettati: PDF (disegno quotato), STEP/STP (modello 3D) o una foto del pezzo (JPG, PNG). Un disegno riservato può essere inviato in seguito, dopo la firma di un accordo di riservatezza.',
                'checklist' => [
                    'Materiale base (tipo di acciaio; durezza o trattamento termico, se presente)',
                    'Dimensioni e massa di un pezzo',
                    'Quantità e dimensione del lotto',
                    'Spessore di strato richiesto o norma di riferimento',
                    'Requisiti di passivazione e top coat',
                    'Provenienza dei pezzi: dalla tranciatura del gruppo o forniti da Lei',
                ],
            ],
        ],
    ],

    'fr' => [
        'slug' => 'zingage-electrolytique',
        'nav' => 'Zingage électrolytique',
        'title' => 'Zingage électrolytique en bain faiblement acide, à l’attache et au tonneau',
        'lead' => 'Protection anticorrosion par dépôt contrôlé d’une couche de zinc sur des pièces en acier. Le procédé est réalisé par ARGENTO GROUP à Târgu Mureș, sur une ligne automatisée, avec passivation et, pour les petites pièces, top coat.',
        'meta_title' => 'Zingage électrolytique à l’attache et au tonneau | ARGENTO GROUP',
        'meta_description' => 'Zingage électrolytique faiblement acide chez ARGENTO GROUP, Târgu Mureș : à l’attache ou au tonneau, passivation et top coat. Quelles données envoyer pour un devis.',
        'answers' => [
            'parts' => [
                'h' => 'Quelles pièces peuvent être zinguées et comment',
                'body' => "Le zingage électrolytique dépose sur les pièces en acier une couche de zinc fine et régulière, dans un bain faiblement acide et sous l’effet du courant électrique. La couche protège l’acier de manière cathodique : le zinc se corrode avant le métal de base. Le procédé se distingue de la galvanisation à chaud, dans laquelle les pièces sont plongées dans du zinc fondu.\n\nLe zingage à l’attache convient aux pièces plus grandes ainsi qu’aux pièces à géométrie complexe ou à surfaces visibles : chaque pièce traverse les bains individuellement et ne heurte pas les autres. Au tonneau, les petites pièces de série (éléments de fixation, pièces découpées, clips) sont traitées en vrac dans des tonneaux rotatifs : la rotation expose toutes les faces et le coût à la pièce est plus faible. Les pièces qui s’accrochent ou s’emboîtent entre elles, les pièces minces et plates qui se collent face contre face et celles dont la surface est sensible aux chocs passent généralement à l’attache.\n\nAprès le zingage, les pièces sont passivées : une couche de conversion chimique formée à la surface du zinc ralentit la corrosion du zinc lui-même. Les petites pièces zinguées et passivées peuvent recevoir en plus un top coat (finition de scellement) sur la ligne de centrifugeuses : les pièces sont immergées dans la solution, égouttées, centrifugées puis séchées, ce qui augmente encore leur résistance à la corrosion.",
            ],
            'applications' => [
                'h' => 'Pour quelles applications',
                'body' => 'Protection anticorrosion pour éléments de fixation, pièces découpées, supports, sous-ensembles et composants de série en acier, de la pièce unitaire aux petites et grandes séries.',
                'note' => 'Le zingage peut aussi être demandé comme finition pour les pièces fabriquées au sein du groupe.',
            ],
            'limits' => [
                'h' => 'Dans quelles limites',
                'body' => 'Le tableau ci-dessous indique les dimensions maximales confirmées des pièces à l’attache et la charge maximale d’un tonneau. Les pièces plus grandes ou plus lourdes, les pièces en acier trempé ou à haute résistance, les épaisseurs de couche particulières et les exigences spécifiques de passivation ou de top coat sont vérifiées pour chaque demande.',
                'pending' => 'Les valeurs techniques sont en cours de validation.',
            ],
            'verification' => [
                'h' => 'Comment nous contrôlons le revêtement',
                'body' => 'La couche de zinc est contrôlée à chaque étape du procédé :',
                'steps' => [
                    'Analyse des exigences : matière de base, géométrie, épaisseur de couche ou norme exigée, passivation et top coat.',
                    'Choix entre attache et tonneau, et préparation des pièces, réparties de façon à garantir la qualité du produit fini.',
                    'Zingage faiblement acide sur la ligne automatisée, avec des paramètres de procédé surveillés électroniquement et des bains actifs analysés au laboratoire de chimie.',
                    'Passivation et, si nécessaire, top coat des petites pièces sur la ligne de centrifugeuses.',
                    'Mesure en laboratoire de l’épaisseur de la couche de zinc déposée.',
                ],
            ],
            'intake' => [
                'h' => 'Comment votre pièce est prise en charge',
                'body' => 'Vous pouvez demander uniquement le zingage, pour des pièces fabriquées ailleurs : la demande est étudiée séparément, sans commander la fabrication de la pièce. Si la pièce est fabriquée au sein du groupe et doit ensuite être zinguée, mentionnez le zingage dans la même demande.',
                'files' => 'Fichiers acceptés : PDF (plan coté), STEP/STP (modèle 3D) ou une photo de la pièce (JPG, PNG). Un plan confidentiel peut être envoyé plus tard, après signature d’un accord de confidentialité.',
                'checklist' => [
                    'Matière de base (nuance d’acier ; dureté ou traitement thermique, le cas échéant)',
                    'Dimensions et masse d’une pièce',
                    'Quantité et taille de lot',
                    'Épaisseur de couche exigée ou norme applicable',
                    'Exigences de passivation et de top coat',
                    'Origine des pièces : découpées au sein du groupe ou fournies par vos soins',
                ],
            ],
        ],
    ],
];
