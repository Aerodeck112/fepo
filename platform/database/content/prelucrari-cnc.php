<?php

/*
 * Pagina tehnologică „Prelucrări CNC: strunjire și frezare” (executant: Grup Simex, confirmat de proprietar).
 *
 * Fapte folosite și sursele lor (arhiva/2026-12-08-captura-publica/texte/www.argento-group.com/):
 * - prelucrare CNC prin așchiere: strunjire, frezare, găurire, rectificare; materiale metalice și nemetalice;
 *   serii mici și mari — prelucrari-mecanice-prin-aschiere.txt;
 * - Grup Simex execută strunjire, frezare, electroeroziune și așchiere — grupsimex.txt;
 * - fluxul comenzii: desen tehnic și model 3D întocmite pe baza piesei fizice, ofertă pe baza greutății
 *   nete și brute, caiet de sarcini aprobat împreună, lot de probă, producție — productie-piese-metalice-cnc.txt;
 * - utilizarea pentru componente de ștanțe și matrițe: confirmată de proprietar.
 *
 * Reguli (ca în stantare-progresiva.php):
 * - nicio valoare numerică (număr de mașini, axe, curse, toleranțe, termene) nu apare aici: se publică din registru;
 * - rectificarea este menționată doar ca cerință a desenului, fără a sugera un utilaj anume;
 * - fără clienți, certificări sau sectoare; traducerile trebuie revizuite de vorbitori nativi.
 */

return [
    'ro' => [
        'slug' => 'prelucrari-cnc',
        'nav' => 'Prelucrări CNC',
        'title' => 'Prelucrări CNC: strunjire și frezare',
        'lead' => 'Piese strunjite, frezate și găurite după desen, executate de ARGENTO GROUP pe mașini CNC, în serii mici și mari: pentru comenzile clienților și pentru componente de ștanțe și matrițe.',
        'meta_title' => 'Prelucrări CNC: strunjire și frezare | ARGENTO GROUP',
        'meta_description' => 'Strunjire, frezare și găurire CNC după desen: ce repere se pot executa, ce date trimiteți pentru ofertă și cum se validează piesa. Trimiteți desenul.',
        'answers' => [
            'parts' => [
                'h' => 'Ce repere se pot produce',
                'body' => "Strunjirea se potrivește pieselor de revoluție: arbori, bucșe, bolțuri, flanșe, piese filetate. Frezarea se potrivește pieselor prismatice: plăci, suporturi, carcase, piese cu buzunare, canale și contururi. Găurirea completează ambele operații, pentru găuri de trecere și găuri filetate.\n\nARGENTO GROUP execută aceste operații atât pentru repere comandate de clienți, cât și pentru componente de ștanțe și matrițe de deformare la rece. Se prelucrează materiale metalice și, la cerere, nemetalice, în serii mici și mari.",
            ],
            'applications' => [
                'h' => 'Pentru ce aplicații',
                'body' => 'Piese pentru echipamente și utilaje industriale, componente mecanice pentru ansambluri, piese de schimb executate după o piesă fizică, componente pentru ștanțe și matrițe de deformare la rece.',
                'note' => 'Operațiile conexe, cum sunt electroeroziunea și zincarea electrolitică, tot în ARGENTO GROUP, se pot discuta în aceeași cerere.',
            ],
            'limits' => [
                'h' => 'În ce limite',
                'body' => 'Fezabilitatea depinde de gabaritul piesei, de material, de toleranțele și rugozitatea cerute și de cantitate. Valorile-limită (dimensiuni maxime, toleranțe realizabile) se publică aici doar după confirmarea lor de către tehnolog; până atunci, fiecare cerere primește un răspuns tehnic individual. Dacă desenul prevede suprafețe rectificate, menționați acest lucru în cerere: cerința se analizează împreună cu celelalte.',
                'pending' => 'Valorile tehnice sunt în curs de validare.',
            ],
            'verification' => [
                'h' => 'Cum verificăm piesa',
                'body' => 'Fiecare reper nou trece prin etape documentate înainte de producția de serie:',
                'steps' => [
                    'Analiza desenului și a cerințelor; dacă există doar piesa fizică, pe baza ei se întocmesc desenul tehnic și modelul 3D.',
                    'Ofertă pe baza greutății nete și brute a piesei finite și a operațiilor necesare.',
                    'Caiet de sarcini: detaliile și specificațiile tehnice se aprobă împreună cu clientul.',
                    'Lot de probă, măsurat; pe baza lui se stabilesc ultimele detalii.',
                    'Producție de serie conform caietului de sarcini aprobat și planului de control convenit.',
                ],
            ],
            'intake' => [
                'h' => 'Cum intră reperul în analiză',
                'body' => 'Trimiteți desenul și câteva date de bază. Dacă aveți doar piesa fizică, desenul și modelul 3D se pot întocmi pe baza ei. Dacă nu știți încă procesul potrivit, alegeți „am nevoie de recomandare”: un inginer analizează cererea și revine cu întrebări sau cu o propunere.',
                'files' => 'Fișiere acceptate: PDF (desen cotat), STEP/STP (model 3D), DXF/DWG (desen 2D). Un desen confidențial poate fi trimis ulterior, după semnarea unui acord de confidențialitate.',
                'checklist' => ['Material (marcă sau standard)', 'Mărimea lotului și necesarul anual', 'Toleranțe critice și rugozitate', 'Finisaj sau acoperire (de exemplu zincare electrolitică)', 'Termenul dorit'],
            ],
        ],
    ],

    'en' => [
        'slug' => 'cnc-machining',
        'nav' => 'CNC machining',
        'title' => 'CNC machining: turning and milling',
        'lead' => 'Turned, milled and drilled parts made to drawing on CNC machines by ARGENTO GROUP, in small and large batches: for customer orders and for stamping and forming die components.',
        'meta_title' => 'CNC machining: turning and milling | ARGENTO GROUP',
        'meta_description' => 'CNC turning, milling and drilling to drawing: which parts can be made, what to send for a quotation and how the part is validated. Send your drawing for review.',
        'answers' => [
            'parts' => [
                'h' => 'Which parts we can make',
                'body' => "Turning suits rotational parts: shafts, bushings, pins, flanges, threaded parts. Milling suits prismatic parts: plates, brackets, housings, parts with pockets, slots and contours. Drilling complements both operations, for through holes and tapped holes.\n\nARGENTO GROUP carries out these operations both for parts ordered by customers and for components of cold-forming stamping dies. Both metals and, on request, non-metallic materials can be machined, in small and large batches.",
            ],
            'applications' => [
                'h' => 'For which applications',
                'body' => 'Parts for industrial equipment and machinery, mechanical components for assemblies, replacement parts made from a physical sample, components for cold-forming stamping dies.',
                'note' => 'Related operations within ARGENTO GROUP, such as electrical discharge machining and electrolytic zinc plating, can be discussed in the same request.',
            ],
            'limits' => [
                'h' => 'Within which limits',
                'body' => 'Feasibility depends on the part envelope, the material, the required tolerances and surface roughness, and the quantity. Limit values (maximum dimensions, achievable tolerances) are published here only once confirmed by the process engineer; until then, every request receives an individual technical answer. If the drawing calls for ground surfaces, please state this in the request: the requirement is reviewed together with the others.',
                'pending' => 'Technical values are being validated.',
            ],
            'verification' => [
                'h' => 'How we verify the part',
                'body' => 'Every new part goes through documented steps before series production:',
                'steps' => [
                    'Review of the drawing and requirements; if only a physical part is available, a technical drawing and a 3D model are prepared from it.',
                    'Quotation based on the net and gross weight of the finished part and on the operations required.',
                    'Specification: the technical details are agreed and approved together with the customer.',
                    'Trial batch, measured; the final details are settled on this basis.',
                    'Series production according to the approved specification and the agreed control plan.',
                ],
            ],
            'intake' => [
                'h' => 'How your part enters review',
                'body' => 'Send the drawing and a few basic details. If you only have a physical part, the drawing and 3D model can be prepared from it. If you do not know the right process yet, choose “I need a recommendation”: an engineer reviews the request and comes back with questions or a proposal.',
                'files' => 'Accepted files: PDF (dimensioned drawing), STEP/STP (3D model), DXF/DWG (2D drawing). A confidential drawing can be sent later, after a non-disclosure agreement is signed.',
                'checklist' => ['Material (grade or standard)', 'Batch size and annual requirement', 'Critical tolerances and surface roughness', 'Finish or coating (for example electrolytic zinc plating)', 'Required delivery date'],
            ],
        ],
    ],

    'de' => [
        'slug' => 'cnc-bearbeitung',
        'nav' => 'CNC-Bearbeitung',
        'title' => 'CNC-Bearbeitung: Drehen und Fräsen',
        'lead' => 'Dreh-, Fräs- und Bohrteile nach Zeichnung, von ARGENTO GROUP auf CNC-Maschinen gefertigt, in kleinen und großen Serien: für Kundenaufträge und für Komponenten von Stanz- und Umformwerkzeugen.',
        'meta_title' => 'CNC-Bearbeitung: Drehen und Fräsen | ARGENTO GROUP',
        'meta_description' => 'CNC-Drehen, -Fräsen und -Bohren nach Zeichnung: welche Teile möglich sind, welche Daten Sie für ein Angebot senden und wie das Teil freigegeben wird.',
        'answers' => [
            'parts' => [
                'h' => 'Welche Teile wir fertigen können',
                'body' => "Drehen eignet sich für rotationssymmetrische Teile: Wellen, Buchsen, Bolzen, Flansche, Gewindeteile. Fräsen eignet sich für prismatische Teile: Platten, Halter, Gehäuse, Teile mit Taschen, Nuten und Konturen. Bohren ergänzt beide Verfahren für Durchgangs- und Gewindebohrungen.\n\nARGENTO GROUP führt diese Arbeitsgänge sowohl für Kundenteile als auch für Komponenten von Stanz- und Umformwerkzeugen der Kaltumformung aus. Bearbeitet werden metallische und auf Anfrage auch nichtmetallische Werkstoffe, in kleinen und großen Serien.",
            ],
            'applications' => [
                'h' => 'Für welche Anwendungen',
                'body' => 'Teile für Industrieanlagen und Maschinen, mechanische Komponenten für Baugruppen, Ersatzteile nach Musterteil, Komponenten für Stanz- und Umformwerkzeuge der Kaltumformung.',
                'note' => 'Verwandte Arbeitsgänge innerhalb von ARGENTO GROUP, etwa die Funkenerosion und die galvanische Verzinkung, können in derselben Anfrage besprochen werden.',
            ],
            'limits' => [
                'h' => 'In welchen Grenzen',
                'body' => 'Die Machbarkeit hängt von den Teileabmessungen, dem Werkstoff, den geforderten Toleranzen und Rauheitswerten sowie der Stückzahl ab. Grenzwerte (maximale Abmessungen, erreichbare Toleranzen) veröffentlichen wir hier erst nach Bestätigung durch unseren Fertigungstechnologen; bis dahin erhält jede Anfrage eine individuelle technische Antwort. Sieht die Zeichnung geschliffene Flächen vor, geben Sie dies bitte in der Anfrage an: Die Anforderung wird zusammen mit den übrigen geprüft.',
                'pending' => 'Die technischen Werte werden derzeit validiert.',
            ],
            'verification' => [
                'h' => 'Wie wir das Teil prüfen',
                'body' => 'Jedes neue Teil durchläuft vor der Serienfertigung dokumentierte Schritte:',
                'steps' => [
                    'Prüfung der Zeichnung und der Anforderungen; liegt nur ein Musterteil vor, werden danach die technische Zeichnung und das 3D-Modell erstellt.',
                    'Angebot auf Basis des Netto- und Bruttogewichts des Fertigteils und der erforderlichen Arbeitsgänge.',
                    'Lastenheft: Die Details und technischen Spezifikationen werden gemeinsam mit dem Kunden abgestimmt und freigegeben.',
                    'Probeserie, vermessen; auf ihrer Grundlage werden die letzten Details festgelegt.',
                    'Serienfertigung nach dem freigegebenen Lastenheft und dem vereinbarten Prüfplan.',
                ],
            ],
            'intake' => [
                'h' => 'Wie Ihr Teil in die Prüfung kommt',
                'body' => 'Senden Sie die Zeichnung und einige Grunddaten. Liegt nur ein Musterteil vor, können Zeichnung und 3D-Modell danach erstellt werden. Wenn Sie das passende Verfahren noch nicht kennen, wählen Sie „Ich benötige eine Empfehlung“: Ein Ingenieur prüft die Anfrage und meldet sich mit Rückfragen oder einem Vorschlag.',
                'files' => 'Akzeptierte Dateien: PDF (bemaßte Zeichnung), STEP/STP (3D-Modell), DXF/DWG (2D-Zeichnung). Eine vertrauliche Zeichnung kann später nach Unterzeichnung einer Vertraulichkeitsvereinbarung gesendet werden.',
                'checklist' => ['Werkstoff (Sorte oder Norm)', 'Losgröße und Jahresbedarf', 'Kritische Toleranzen und Rauheit', 'Oberflächenbehandlung oder Beschichtung (z. B. galvanische Verzinkung)', 'Gewünschter Liefertermin'],
            ],
        ],
    ],

    'hu' => [
        'slug' => 'cnc-megmunkalas',
        'nav' => 'CNC-megmunkálás',
        'title' => 'CNC-megmunkálás: esztergálás és marás',
        'lead' => 'Rajz szerint esztergált, mart és fúrt alkatrészek, amelyeket az ARGENTO GROUP CNC-gépeken gyárt kis- és nagysorozatban: ügyfélmegrendelésekre, valamint sajtoló- és alakítószerszámok elemeihez.',
        'meta_title' => 'CNC-megmunkálás: esztergálás és marás | ARGENTO GROUP',
        'meta_description' => 'CNC-esztergálás, -marás és -fúrás rajz szerint: milyen alkatrészek készülhetnek, milyen adatokat küldjön ajánlatkéréshez, és hogyan validáljuk az alkatrészt.',
        'answers' => [
            'parts' => [
                'h' => 'Milyen alkatrészeket gyárthatunk',
                'body' => "Az esztergálás forgástestekhez illik: tengelyek, perselyek, csapok, karimák, menetes alkatrészek. A marás prizmatikus alkatrészekhez illik: lapok, tartók, házak, zsebekkel, hornyokkal és kontúrokkal ellátott alkatrészek. A fúrás mindkét műveletet kiegészíti átmenő és menetes furatokhoz.\n\nAz ARGENTO GROUP ezeket a műveleteket az ügyfelek által rendelt alkatrészekhez és a hidegalakító sajtoló- és alakítószerszámok elemeihez egyaránt végzi. Fémes és – kérésre – nemfémes anyagokat is megmunkál, kis- és nagysorozatban.",
            ],
            'applications' => [
                'h' => 'Milyen alkalmazásokhoz',
                'body' => 'Ipari berendezések és gépek alkatrészei, szerelt egységek mechanikus elemei, fizikai minta alapján gyártott pótalkatrészek, hidegalakító sajtoló- és alakítószerszámok elemei.',
                'note' => 'Az ARGENTO GROUP-on belüli kapcsolódó műveletek – például a szikraforgácsolás és a galvanikus horganyzás – ugyanabban az ajánlatkérésben egyeztethetők.',
            ],
            'limits' => [
                'h' => 'Milyen határok között',
                'body' => 'A megvalósíthatóság az alkatrész befoglaló méreteitől, az anyagtól, az előírt tűrésektől és felületi érdességtől, valamint a mennyiségtől függ. A határértékeket (legnagyobb méretek, elérhető tűrések) csak a technológus jóváhagyása után tesszük közzé itt; addig minden ajánlatkérés egyedi műszaki választ kap. Ha a rajz köszörült felületeket ír elő, kérjük, jelezze az ajánlatkérésben: ezt a követelményt a többivel együtt vizsgáljuk.',
                'pending' => 'A műszaki értékek validálása folyamatban van.',
            ],
            'verification' => [
                'h' => 'Hogyan ellenőrizzük az alkatrészt',
                'body' => 'Minden új alkatrész dokumentált lépéseken megy át a sorozatgyártás előtt:',
                'steps' => [
                    'A rajz és a követelmények elemzése; ha csak a fizikai alkatrész áll rendelkezésre, ennek alapján elkészül a műszaki rajz és a 3D-modell.',
                    'Ajánlat a késztermék nettó és bruttó tömege, valamint a szükséges műveletek alapján.',
                    'Műszaki specifikáció: a részleteket az ügyféllel közösen egyeztetjük és hagyjuk jóvá.',
                    'Próbasorozat bemérése; ennek alapján rögzítjük a végső részleteket.',
                    'Sorozatgyártás a jóváhagyott specifikáció és az egyeztetett ellenőrzési terv szerint.',
                ],
            ],
            'intake' => [
                'h' => 'Hogyan indul az alkatrész elemzése',
                'body' => 'Küldje el a rajzot és néhány alapadatot. Ha csak a fizikai alkatrész van meg, a rajz és a 3D-modell ennek alapján elkészíthető. Ha még nem tudja, melyik eljárás a megfelelő, válassza a „Javaslatot kérek” lehetőséget: egy mérnök áttekinti az ajánlatkérést, és kérdésekkel vagy javaslattal jelentkezik.',
                'files' => 'Elfogadott fájlok: PDF (méretezett rajz), STEP/STP (3D-modell), DXF/DWG (2D rajz). Bizalmas rajz később, titoktartási megállapodás aláírása után is küldhető.',
                'checklist' => ['Anyag (minőség vagy szabvány)', 'Sorozatnagyság és éves mennyiség', 'Kritikus tűrések és felületi érdesség', 'Felületkezelés vagy bevonat (például galvanikus horganyzás)', 'Kívánt határidő'],
            ],
        ],
    ],

    'bg' => [
        'slug' => 'cnc-obrabotka',
        'nav' => 'CNC обработка',
        'title' => 'CNC обработка: струговане и фрезоване',
        'lead' => 'Струговани, фрезовани и пробити детайли по чертеж, изработвани от ARGENTO GROUP на CNC машини в малки и големи серии: по поръчка на клиенти и като компоненти за щанци и матрици.',
        'meta_title' => 'CNC обработка: струговане и фрезоване | ARGENTO GROUP',
        'meta_description' => 'CNC струговане, фрезоване и пробиване по чертеж: какви детайли могат да се изработят, какви данни да изпратите за оферта и как се валидира детайлът. Изпратете чертежа си.',
        'answers' => [
            'parts' => [
                'h' => 'Какви детайли можем да произвеждаме',
                'body' => "Струговането е подходящо за ротационни детайли: валове, втулки, щифтове, фланци, детайли с резба. Фрезоването е подходящо за призматични детайли: плочи, стойки, корпуси, детайли с джобове, канали и контури. Пробиването допълва двете операции при проходни и резбови отвори.\n\nARGENTO GROUP изпълнява тези операции както за детайли, поръчани от клиенти, така и за компоненти на щанци и матрици за студено деформиране. Обработват се метални и при заявка неметални материали, в малки и големи серии.",
            ],
            'applications' => [
                'h' => 'За какви приложения',
                'body' => 'Детайли за промишлено оборудване и машини, механични компоненти за възли, резервни части, изработени по физическа мостра, компоненти за щанци и матрици за студено деформиране.',
                'note' => 'Свързаните операции в ARGENTO GROUP – например електроерозийната обработка и електролитното поцинковане – могат да бъдат обсъдени в същото запитване.',
            ],
            'limits' => [
                'h' => 'В какви граници',
                'body' => 'Изпълнимостта зависи от габарита на детайла, от материала, от изискваните допуски и грапавост и от количеството. Граничните стойности (максимални размери, постижими допуски) се публикуват тук само след потвърждение от технолога; дотогава всяко запитване получава индивидуален технически отговор. Ако чертежът изисква шлифовани повърхности, моля, посочете това в запитването: изискването се анализира заедно с останалите.',
                'pending' => 'Техническите стойности са в процес на валидиране.',
            ],
            'verification' => [
                'h' => 'Как проверяваме детайла',
                'body' => 'Всеки нов детайл преминава през документирани етапи преди серийното производство:',
                'steps' => [
                    'Анализ на чертежа и изискванията; ако е наличен само физическият детайл, по него се изготвят технически чертеж и 3D модел.',
                    'Оферта въз основа на нетното и брутното тегло на готовия детайл и на необходимите операции.',
                    'Техническо задание: подробностите и техническите спецификации се одобряват съвместно с клиента.',
                    'Пробна партида с измерване; въз основа на нея се уточняват последните подробности.',
                    'Серийно производство по одобреното техническо задание и договорения план за контрол.',
                ],
            ],
            'intake' => [
                'h' => 'Как детайлът постъпва за анализ',
                'body' => 'Изпратете чертежа и няколко основни данни. Ако разполагате само с физическия детайл, чертежът и 3D моделът могат да бъдат изготвени по него. Ако все още не знаете подходящия процес, изберете „Нуждая се от препоръка“: инженер анализира запитването и се свързва с Вас с въпроси или с предложение.',
                'files' => 'Приемани файлове: PDF (оразмерен чертеж), STEP/STP (3D модел), DXF/DWG (2D чертеж). Поверителен чертеж може да бъде изпратен по-късно, след подписване на споразумение за поверителност.',
                'checklist' => ['Материал (марка или стандарт)', 'Размер на партидата и годишна потребност', 'Критични допуски и грапавост', 'Повърхностна обработка или покритие (например електролитно поцинковане)', 'Желан срок'],
            ],
        ],
    ],

    'it' => [
        'slug' => 'lavorazioni-cnc',
        'nav' => 'Lavorazioni CNC',
        'title' => 'Lavorazioni CNC: tornitura e fresatura',
        'lead' => 'Pezzi torniti, fresati e forati a disegno, realizzati da ARGENTO GROUP su macchine CNC in piccole e grandi serie: su ordine dei clienti e come componenti per stampi di tranciatura e deformazione a freddo.',
        'meta_title' => 'Lavorazioni CNC: tornitura e fresatura | ARGENTO GROUP',
        'meta_description' => 'Tornitura, fresatura e foratura CNC a disegno: quali pezzi si possono realizzare, quali dati inviare per un’offerta e come viene validato il pezzo. Ci invii il disegno.',
        'answers' => [
            'parts' => [
                'h' => 'Quali pezzi si possono produrre',
                'body' => "La tornitura è adatta ai pezzi di rivoluzione: alberi, boccole, perni, flange, particolari filettati. La fresatura è adatta ai pezzi prismatici: piastre, staffe, carter, pezzi con tasche, cave e profili. La foratura completa entrambe le lavorazioni per fori passanti e filettati.\n\nARGENTO GROUP esegue queste lavorazioni sia per pezzi ordinati dai clienti sia per componenti di stampi di tranciatura e deformazione a freddo. Si lavorano materiali metallici e, su richiesta, non metallici, in piccole e grandi serie.",
            ],
            'applications' => [
                'h' => 'Per quali applicazioni',
                'body' => 'Particolari per impianti e macchine industriali, componenti meccanici per assiemi, ricambi realizzati da campione fisico, componenti per stampi di tranciatura e deformazione a freddo.',
                'note' => 'Le lavorazioni correlate all’interno di ARGENTO GROUP, come l’elettroerosione e la zincatura elettrolitica, possono essere discusse nella stessa richiesta.',
            ],
            'limits' => [
                'h' => 'Entro quali limiti',
                'body' => 'La fattibilità dipende dall’ingombro del pezzo, dal materiale, dalle tolleranze e dalla rugosità richieste e dalla quantità. I valori limite (dimensioni massime, tolleranze ottenibili) vengono pubblicati qui solo dopo la conferma del tecnologo; fino ad allora ogni richiesta riceve una risposta tecnica individuale. Se il disegno prevede superfici rettificate, lo indichi nella richiesta: il requisito viene valutato insieme agli altri.',
                'pending' => 'I valori tecnici sono in fase di validazione.',
            ],
            'verification' => [
                'h' => 'Come verifichiamo il pezzo',
                'body' => 'Ogni nuovo pezzo attraversa fasi documentate prima della produzione di serie:',
                'steps' => [
                    'Analisi del disegno e dei requisiti; se è disponibile solo il pezzo fisico, da esso vengono ricavati il disegno tecnico e il modello 3D.',
                    'Offerta basata sul peso netto e lordo del pezzo finito e sulle lavorazioni necessarie.',
                    'Capitolato tecnico: i dettagli e le specifiche tecniche vengono approvati insieme al cliente.',
                    'Lotto di prova, misurato; sulla sua base si definiscono gli ultimi dettagli.',
                    'Produzione di serie secondo il capitolato approvato e il piano di controllo concordato.',
                ],
            ],
            'intake' => [
                'h' => 'Come il pezzo entra in analisi',
                'body' => 'Invii il disegno e alcuni dati di base. Se dispone solo del pezzo fisico, il disegno e il modello 3D possono essere ricavati da esso. Se non conosce ancora il processo adatto, scelga «Ho bisogno di un consiglio»: un ingegnere esamina la richiesta e La ricontatta con domande o una proposta.',
                'files' => 'File accettati: PDF (disegno quotato), STEP/STP (modello 3D), DXF/DWG (disegno 2D). Un disegno riservato può essere inviato in seguito, dopo la firma di un accordo di riservatezza.',
                'checklist' => ['Materiale (qualità o norma)', 'Dimensione del lotto e fabbisogno annuo', 'Tolleranze critiche e rugosità', 'Finitura o rivestimento (ad esempio zincatura elettrolitica)', 'Termine richiesto'],
            ],
        ],
    ],

    'fr' => [
        'slug' => 'usinage-cnc',
        'nav' => 'Usinage CNC',
        'title' => 'Usinage CNC : tournage et fraisage',
        'lead' => 'Des pièces tournées, fraisées et percées sur plan, réalisées par ARGENTO GROUP sur machines CNC en petites et grandes séries : pour les commandes des clients et pour des composants d’outils de découpage et de formage.',
        'meta_title' => 'Usinage CNC : tournage et fraisage | ARGENTO GROUP',
        'meta_description' => 'Tournage, fraisage et perçage CNC sur plan : quelles pièces peuvent être réalisées, quelles données envoyer pour un devis et comment la pièce est validée.',
        'answers' => [
            'parts' => [
                'h' => 'Quelles pièces nous pouvons produire',
                'body' => "Le tournage convient aux pièces de révolution : arbres, bagues, axes, brides, pièces filetées. Le fraisage convient aux pièces prismatiques : plaques, supports, carters, pièces avec poches, rainures et contours. Le perçage complète les deux opérations pour les trous débouchants et taraudés.\n\nARGENTO GROUP réalise ces opérations aussi bien pour des pièces commandées par les clients que pour des composants d’outils de découpage et de formage à froid. Nous usinons des matériaux métalliques et, sur demande, non métalliques, en petites et grandes séries.",
            ],
            'applications' => [
                'h' => 'Pour quelles applications',
                'body' => 'Pièces pour équipements et machines industriels, composants mécaniques pour ensembles, pièces de rechange réalisées d’après un échantillon physique, composants pour outils de découpage et de formage à froid.',
                'note' => 'Les opérations connexes au sein d’ARGENTO GROUP, comme l’électroérosion et le zingage électrolytique, peuvent être abordées dans la même demande.',
            ],
            'limits' => [
                'h' => 'Dans quelles limites',
                'body' => 'La faisabilité dépend de l’encombrement de la pièce, de la matière, des tolérances et de la rugosité exigées ainsi que de la quantité. Les valeurs limites (dimensions maximales, tolérances réalisables) ne sont publiées ici qu’après confirmation par l’ingénieur méthodes ; d’ici là, chaque demande reçoit une réponse technique individuelle. Si le plan prévoit des surfaces rectifiées, indiquez-le dans la demande : l’exigence est étudiée avec les autres.',
                'pending' => 'Les valeurs techniques sont en cours de validation.',
            ],
            'verification' => [
                'h' => 'Comment nous vérifions la pièce',
                'body' => 'Chaque nouvelle pièce passe par des étapes documentées avant la production de série :',
                'steps' => [
                    'Analyse du plan et des exigences ; si seule la pièce physique est disponible, le plan technique et le modèle 3D sont établis à partir d’elle.',
                    'Devis fondé sur le poids net et brut de la pièce finie et sur les opérations nécessaires.',
                    'Cahier des charges : les détails techniques sont convenus et validés avec le client.',
                    'Présérie, mesurée ; les derniers détails sont arrêtés sur cette base.',
                    'Production de série selon le cahier des charges validé et le plan de surveillance convenu.',
                ],
            ],
            'intake' => [
                'h' => 'Comment votre pièce est prise en charge',
                'body' => 'Envoyez le plan et quelques données de base. Si vous ne disposez que de la pièce physique, le plan et le modèle 3D peuvent être établis à partir d’elle. Si vous ne connaissez pas encore le procédé adapté, choisissez « J’ai besoin d’une recommandation » : un ingénieur examine la demande et revient vers vous avec des questions ou une proposition.',
                'files' => 'Fichiers acceptés : PDF (plan coté), STEP/STP (modèle 3D), DXF/DWG (plan 2D). Un plan confidentiel peut être envoyé plus tard, après signature d’un accord de confidentialité.',
                'checklist' => ['Matière (nuance ou norme)', 'Taille de lot et besoin annuel', 'Tolérances critiques et rugosité', 'Finition ou revêtement (par exemple zingage électrolytique)', 'Délai souhaité'],
            ],
        ],
    ],
];
