<?php

/**
 * Paginile editoriale ARGENTO GROUP, în română (limba sursă a traducerilor).
 *
 * Fiecare pagină: title, nav, lead, meta_title (≤ 70), meta_description (≤ 170), template și sections.
 * O secțiune este [tip, date]; tipurile sunt în App\Support\SectionTypes.
 * Legăturile interne se scriu ca {page:cheie} sau {tech:proces} și se rezolvă la afișare, în limba paginii.
 * Valorile tehnice nu se scriu aici: vin din registrul afirmațiilor (câmpul „claim”).
 * Câmpuri care NU se traduc: template, type, company, claim, url, button_url, secondary_url, illus, image, standard, holder, issuer.
 */
return [

    'tehnologii' => [
        'template' => 'standard',
        'title' => 'Tehnologii',
        'nav' => 'Tehnologii',
        'lead' => 'De la proiectarea ștanței la piesa zincată: procesele pe care ARGENTO GROUP le execută pentru componente metalice de serie.',
        'meta_title' => 'Tehnologii: ștanțare, prelucrări, zincare | ARGENTO GROUP',
        'meta_description' => 'Ștanțare progresivă, proiectare și execuție de ștanțe, piese metalice, prelucrări CNC, electroeroziune și zincare electrolitică, într-un singur grup.',
        'sections' => [
            ['technologies', ['heading' => '', 'intro' => '']],
            ['features', [
                'heading' => 'Cum alegem procesul',
                'intro' => 'Nu pornim de la utilaj, ci de la piesă. Trei întrebări decid traseul:',
                'items' => [
                    ['title' => 'Cât de mare este seria?', 'text' => 'Volumul anual și durata proiectului arată dacă merită o ștanță dedicată sau dacă piesa se face mai ieftin fără ștanță.'],
                    ['title' => 'Ce formă are piesa?', 'text' => 'Îndoirile, ambutisările, nervurile și găurile dese se fac eficient în aceeași ștanță progresivă. Formele de revoluție și cavitățile precise merg la prelucrări prin așchiere sau electroeroziune.'],
                    ['title' => 'Unde lucrează piesa?', 'text' => 'Mediul de utilizare decide finisajul. Zincarea se planifică de la început: gabaritul, modul de agățare și scurgerea soluției depind de geometrie.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Nu știți ce proces se potrivește?',
                'text' => 'Trimiteți desenul și volumul anual. Vă recomandăm traseul și vă explicăm de ce.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Ghid: ștanțare sau laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'grup' => [
        'template' => 'standard',
        'title' => 'Un singur partener pentru tot traseul piesei',
        'nav' => 'Grup',
        'lead' => 'ARGENTO GROUP reunește trei companii din județul Mureș: Grup Simex, FEPO și ELGAROM. Proiectarea ștanței, producția piesei și zincarea se fac în același grup, cu un singur punct de contact.',
        'meta_title' => 'Grupul: Grup Simex, FEPO și ELGAROM | ARGENTO GROUP',
        'meta_description' => 'ARGENTO GROUP reunește Grup Simex, FEPO și ELGAROM: proiectarea ștanțelor, ștanțare și prelucrări, zincare electrolitică. O singură cerere, un singur contact.',
        'sections' => [
            ['group_flow', [
                'heading' => 'Cine face ce',
                'intro' => 'Fiecare reper trece prin companiile grupului în ordinea procesului. Pentru dumneavoastră rămân o singură cerere și un singur interlocutor.',
                'items' => [
                    ['company' => 'fepo', 'title' => 'Proiectează și produce ștanța', 'text' => 'Dispunerea piesei în bandă, construcția ștanței, proba și corecțiile, pentru fiecare reper nou.'],
                    ['company' => 'grup-simex', 'title' => 'Ștanțează și prelucrează', 'text' => 'Ștanțare progresivă în serie, strunjire, frezare și electroeroziune.'],
                    ['company' => 'elgarom', 'title' => 'Zincuiește', 'text' => 'Zincare electrolitică slab acidă, pe dispozitive sau în tamburi, cu pasivare.'],
                ],
                'note' => 'Piesa finită ajunge la dumneavoastră.',
            ]],
            ['cards', [
                'heading' => 'Companiile grupului',
                'intro' => '',
                'items' => [
                    ['title' => 'Grup Simex', 'text' => 'Compania de bază a grupului: ștanțare progresivă, producție de piese, strunjire, frezare și electroeroziune.', 'url' => '{page:grup-simex}', 'label' => 'Profilul companiei', 'illus' => 'icon-press'],
                    ['title' => 'FEPO', 'text' => 'Proiectează și produce ștanțele progresive și matrițele de deformare la rece ale grupului.', 'url' => '{page:fepo}', 'label' => 'Profilul companiei', 'illus' => 'icon-die'],
                    ['title' => 'ELGAROM', 'text' => 'Linia de zincare electrolitică a grupului, în Târgu Mureș, cu laborator chimic propriu.', 'url' => '{page:elgarom}', 'label' => 'Profilul companiei', 'illus' => 'icon-bath'],
                ],
            ]],
            ['cards', [
                'heading' => 'Conducerea',
                'intro' => 'Credem că produsele și serviciile de calitate pot fi realizate doar de oameni de calitate.',
                'items' => [
                    ['title' => 'Narcis Pop', 'text' => 'Director general', 'image' => 'portret-narcis-pop.jpg'],
                    ['title' => 'Horațiu Abrudan', 'text' => 'Director tehnic producție', 'image' => 'portret-horatiu-abrudan.jpg'],
                    ['title' => 'Dorin Boțog', 'text' => 'Director vânzări', 'image' => 'portret-dorin-botog.jpg'],
                ],
            ]],
            ['features', [
                'heading' => 'Cum lucrăm cu dumneavoastră',
                'intro' => '',
                'items' => [
                    ['title' => 'O singură cerere', 'text' => 'Trimiteți desenul o dată. Cererea ajunge la compania responsabilă de procesul principal, iar celelalte se implică intern.'],
                    ['title' => 'Un răspuns tehnic complet', 'text' => 'Ștanța, producția și finisajul se analizează împreună, nu pe rând, iar oferta le cuprinde pe toate.'],
                    ['title' => 'Valori verificate', 'text' => 'Capacitățile publicate provin dintr-un registru intern, cu sursă, responsabil și dată de revizie.'],
                    ['title' => 'Desene protejate', 'text' => 'Fișierele se folosesc doar pentru analiză și ofertă. La cerere, semnăm întâi un acord de confidențialitate.'],
                ],
            ]],
            ['text', [
                'heading' => 'Unde suntem',
                'body' => "- **Nazna, comuna Sâncraiu de Mureș** – sediul Grup Simex, Str. Mureșului nr. 1/A.\n- **Târgu Mureș** – linia de zincare ELGAROM, Str. Barajului nr. 3.\n\nAmbele locații sunt în județul Mureș, în centrul României. Toate cererile se primesc la aceeași adresă și la același număr de telefon, din pagina [Contact]({page:contact}).",
            ]],
            ['cta', [
                'heading' => 'Aveți un reper de fabricat?',
                'text' => 'Trimiteți desenul. Vă răspunde un inginer, nu un formular automat.',
                'button_label' => 'Solicită ofertă',
                'button_url' => '{page:solicita-oferta}#formular',
                'secondary_label' => 'Calitate și certificări',
                'secondary_url' => '{page:calitate}',
            ]],
        ],
    ],

    'grup-simex' => [
        'template' => 'standard',
        'title' => 'Grup Simex',
        'nav' => 'Grup Simex',
        'lead' => 'Compania de bază a ARGENTO GROUP: ștanțare progresivă, producție de piese metalice și prelucrări mecanice.',
        'meta_title' => 'Grup Simex: ștanțare și prelucrări mecanice | ARGENTO GROUP',
        'meta_description' => 'Grup Simex, compania de bază a ARGENTO GROUP: ștanțare progresivă, piese metalice în serie, strunjire, frezare și electroeroziune, în Nazna, județul Mureș.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'grup-simex',
                'body' => "Grup Simex este compania de bază a grupului. Aici se ștanțează în serie reperele din bandă de tablă, pe ștanțe progresive proiectate și produse de FEPO, și se execută prelucrările mecanice: strunjire, frezare și electroeroziune.\n\nGrup Simex deține certificările sistemelor de management ale grupului; detaliile sunt în pagina [Calitate și certificări]({page:calitate}). Este și operatorul datelor personale colectate prin acest site.",
            ]],
            ['photo_band', [
                'image' => 'cladire-grup-simex.jpg',
                'caption' => 'Hala de producție Grup Simex',
            ]],
            ['cta', [
                'heading' => 'Un reper pentru ștanțare sau prelucrare?',
                'text' => 'Trimiteți desenul și volumul anual. Cererea ajunge la inginerul responsabil.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Ștanțare progresivă',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'fepo' => [
        'template' => 'standard',
        'title' => 'FEPO',
        'nav' => 'FEPO',
        'lead' => 'Proiectarea și producția ștanțelor progresive și a matrițelor de deformare la rece din ARGENTO GROUP.',
        'meta_title' => 'FEPO: proiectare și producție de ștanțe | ARGENTO GROUP',
        'meta_description' => 'FEPO proiectează și produce ștanțele progresive și matrițele de deformare la rece ale ARGENTO GROUP: dispunere în bandă, proiectare 3D, execuție și probă.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'fepo',
                'body' => "FEPO proiectează și produce ștanțele progresive și celelalte matrițe de deformare la rece cu care se fabrică piesele grupului. Pentru fiecare reper nou, traseul este același: analiza piesei, dispunerea în bandă, proiectarea 3D a ștanței, execuția, proba și corecțiile, până la lotul de probă aprobat de client.\n\nȘtanțele FEPO lucrează prin tăiere, perforare, îndoire și ambutisare la rece. Nu sunt matrițe pentru injecția maselor plastice sau pentru turnare.",
            ]],
            ['cta', [
                'heading' => 'Aveți nevoie de o ștanță nouă?',
                'text' => 'Pornim de la desen, de la modelul 3D sau de la o piesă existentă.',
                'button_label' => 'Cere proiectarea',
                'button_url' => '{page:solicita-oferta}?proces=proiectare_stante&intrare=proiectare#formular',
                'secondary_label' => 'Proiectare și execuție ștanțe',
                'secondary_url' => '{tech:proiectare_stante}',
            ]],
        ],
    ],

    'elgarom' => [
        'template' => 'standard',
        'title' => 'ELGAROM',
        'nav' => 'ELGAROM',
        'lead' => 'Linia de zincare electrolitică a ARGENTO GROUP, în Târgu Mureș.',
        'meta_title' => 'ELGAROM: zincare electrolitică, Târgu Mureș | ARGENTO GROUP',
        'meta_description' => 'ELGAROM, compania de zincare a ARGENTO GROUP: zincare electrolitică slab acidă pe dispozitive și în tamburi, pasivare și laborator chimic, în Târgu Mureș.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'elgarom',
                'body' => "ELGAROM operează linia de zincare electrolitică a grupului. Procesul este slab acid: piesele mari sau sensibile la lovire se zincă pe dispozitive (agățate), iar piesele mici, în vrac, în tamburi. Urmează pasivarea și, pentru piesele mici, la cerere, top coating-ul. Băile se analizează în laboratorul chimic al liniei.\n\nZincarea se poate comanda și separat, pentru piese produse în altă parte: o cerere doar pentru zincare ajunge direct la ELGAROM și nu presupune comandarea piesei.\n\nLinia a fost proiectată și construită împreună cu parteneri europeni. Apele de spălare se tratează înainte de deversare, pentru a extrage elementele chimice dăunătoare mediului.",
            ]],
            ['cta', [
                'heading' => 'Aveți piese de zincat?',
                'text' => 'Trimiteți desenul sau o fotografie a piesei, cu materialul și cantitatea.',
                'button_label' => 'Cere oferta de zincare',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Ghid: specificarea zincării',
                'secondary_url' => '{page:ghid-zincare}',
            ]],
        ],
    ],

    'capacitati' => [
        'template' => 'capabilities',
        'title' => 'Capacități și utilaje',
        'nav' => 'Capacități',
        'lead' => 'Ce putem executa și în ce limite. Fiecare valoare de aici provine din registrul intern al afirmațiilor tehnice, cu sursă, responsabil și dată de revizie.',
        'meta_title' => 'Capacități și utilaje | ARGENTO GROUP',
        'meta_description' => 'Limitele confirmate pentru ștanțare progresivă și zincare electrolitică, procesele fiecărei companii din ARGENTO GROUP și lista utilajelor.',
        'sections' => [
            ['claims_table', [
                'heading' => 'Limite confirmate',
                'intro' => 'Valorile apar doar după aprobarea lor în registru. Pentru o piesă la limită, trimiteți desenul: confirmăm pe utilajul concret.',
                'items' => [
                    ['label' => 'Forța preselor pentru ștanțare progresivă', 'claim' => 'stantare.prese'],
                    ['label' => 'Gabarit maxim la zincare pe dispozitiv (L × l × h)', 'claim' => 'zincare.gabarit'],
                    ['label' => 'Încărcare maximă în tambur', 'claim' => 'zincare.tambur'],
                ],
            ]],
            ['process_matrix', [
                'heading' => 'Procesele fiecărei companii',
                'intro' => 'Cine execută fiecare proces și cine colaborează la el.',
            ]],
            ['machines', [
                'heading' => 'Utilaje',
                'intro' => '',
                'empty' => 'Lista utilajelor, cu producător, model și capacitate, se publică după inventarierea lor. Până atunci, utilajul potrivit pentru fiecare reper îl confirmăm în oferta tehnică.',
            ]],
            ['cta', [
                'heading' => 'Piesa dumneavoastră e la limită?',
                'text' => 'Trimiteți desenul și verificăm pe utilajul concret, înainte de ofertă.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Tehnologii',
                'secondary_url' => '{page:tehnologii}',
            ]],
        ],
    ],

    'piese' => [
        'template' => 'standard',
        'title' => 'Piese și aplicații',
        'nav' => 'Piese',
        'lead' => 'Produse proprii din tablă zincată și piese fabricate la comandă, după desenul dumneavoastră.',
        'meta_title' => 'Piese metalice și aplicații | ARGENTO GROUP',
        'meta_description' => 'Papuci de reazem și colțare din tablă zincată, plus piese la comandă: ștanțate, îndoite, ambutisate, prelucrate CNC și zincate electrolitic.',
        'sections' => [
            ['cards', [
                'heading' => 'Produse din catalog',
                'intro' => 'Elemente de prindere din tablă de oțel, zincate electrolitic.',
                'items' => [
                    ['title' => 'Papuci de reazem', 'text' => 'Suporturi în formă de U pentru stâlpi și grinzi din lemn: cu sau fără tijă, grosimi de 4 și 5 mm.', 'url' => '{page:papuci-de-reazem}', 'label' => 'Fișa tehnică', 'image' => 'papuc-de-reazem-tija.jpg'],
                    ['title' => 'Colțar metalic', 'text' => 'Piesă cu două aripi în unghi drept, pentru consolidarea și protejarea îmbinărilor de colț.', 'url' => '{page:coltar-metalic}', 'label' => 'Detalii', 'image' => 'coltar-metalic.jpg'],
                    ['title' => 'Elemente de fixare pentru panouri fotovoltaice', 'text' => 'Cârlige pentru țiglă, fixări pentru acoperiș plat și elemente de prindere pe tablă, ștanțate și zincate.', 'url' => '{page:fixari-fotovoltaice}', 'label' => 'Detalii', 'image' => 'fixare-fv-carlig-tigla.jpg'],
                ],
            ]],
            ['cards', [
                'heading' => 'Piese la comandă',
                'intro' => 'Pornim de la desenul sau modelul 3D al reperului. Procesul se alege după geometrie, material și volumul anual.',
                'items' => [
                    ['title' => 'Piese ștanțate din bandă', 'text' => 'Repere din tablă cu tăieri, perforări și îndoiri, finalizate în aceeași ștanță progresivă.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Ștanțare progresivă', 'illus' => 'strip-layout'],
                    ['title' => 'Piese îndoite și ambutisate', 'text' => 'Piese din tablă cu flanșe, cavități și nervuri, livrate ca repere finite.', 'url' => '{tech:productie_piese}', 'label' => 'Producție de piese', 'illus' => 'icon-press'],
                    ['title' => 'Piese strunjite și frezate', 'text' => 'Bucșe, axe, flanșe și piese prismatice, inclusiv componente pentru ștanțe și matrițe.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'Prelucrări CNC', 'illus' => 'cnc-lathe'],
                    ['title' => 'Contururi prin electroeroziune', 'text' => 'Contururi și cavități în materiale dure, unde freza nu ajunge.', 'url' => '{tech:electroeroziune}', 'label' => 'Electroeroziune', 'illus' => 'edm-wire'],
                    ['title' => 'Zincare pentru piese existente', 'text' => 'Zincare electrolitică pentru piese fabricate în grup sau livrate de dumneavoastră.', 'url' => '{tech:zincare_electrolitica}', 'label' => 'Zincare electrolitică', 'illus' => 'icon-bath'],
                    ['title' => 'Ștanțe pentru reperul dumneavoastră', 'text' => 'Proiectarea și execuția ștanței, de la dispunerea în bandă la lotul de probă.', 'url' => '{tech:proiectare_stante}', 'label' => 'Proiectare ștanțe', 'illus' => 'icon-die'],
                ],
            ]],
            ['cta', [
                'heading' => 'Aveți un reper care nu apare aici?',
                'text' => 'Lista nu e exhaustivă. Trimiteți desenul și vă spunem cum îl putem fabrica.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Industrii',
                'secondary_url' => '{page:industrii}',
            ]],
        ],
    ],

    'papuci-de-reazem' => [
        'template' => 'standard',
        'title' => 'Papuci de reazem',
        'nav' => 'Papuci de reazem',
        'lead' => 'Suporturi în formă de U din tablă de oțel zincată electrolitic, pentru fixarea stâlpilor și grinzilor din lemn. Cinci serii, cu sau fără tijă, în grosimi de 4 și 5 mm.',
        'meta_title' => 'Papuci de reazem din oțel zincat | ARGENTO GROUP',
        'meta_description' => 'Papuci de reazem în formă de U, cu sau fără tijă, din oțel zincat electrolitic: coduri de articol, cote A, B, C, grosimi și găuri de fixare.',
        'sections' => [
            ['intro', [
                'heading' => 'Ce sunt și unde se folosesc',
                'body' => "Papucul de reazem prinde capătul unui stâlp sau al unei grinzi din lemn și îl fixează de fundație sau de alt element din lemn.\n\n- **Domeniu de aplicare:** îmbinări unghiulare nestructurale, stâlpi, armarea îmbinărilor, mobilier.\n- **Material de bază:** lemn masiv, placaj sau lemn lamelar.\n- **Fixare în lemn:** cuie de ancorare Ø10 × 80 mm.\n- **Material și finisaj:** oțel, zincat electrolitic.",
                'image' => 'papuc-de-reazem-placa.jpg',
                'image_side' => 'right',
            ]],
            ['spec_table', [
                'heading' => 'Formă U cu talpă, grosime 4 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cod articol|A (mm)|B (mm)|C (mm)|Grosime (mm)|Găuri aripa A|Ø aripa A (mm)|Găuri aripa B|Ø aripa B (mm)',
                'rows' => "71217|101|60|102|4|2/1|Ø11 / oval 12 × 25|6/6|Ø6 / Ø11\n71218|121|60|102|4|2/1|Ø11 / oval 12 × 25|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Formă U cu talpă, grosime 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cod articol|A (mm)|B (mm)|C (mm)|Grosime (mm)|Găuri aripa A|Ø aripa A (mm)|Găuri aripa B|Ø aripa B (mm)',
                'rows' => "71286|71|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6,5 / Ø11\n71287|81|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6,5 / Ø11\n71288|91|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6,5 / Ø11\n71289|101|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6,5 / Ø11\n71290|121|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6,5 / Ø11\n71400 700|141|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6,5 / Ø11\n71324 150|151|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Formă U cu tijă, grosime 4 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cod articol|A (mm)|B (mm)|C (mm)|Grosime (mm)|Găuri aripa B|Ø aripa B (mm)',
                'rows' => "71315|81|60|102|4|6/6|Ø6 / Ø11\n71316|91|60|102|4|6/6|Ø6 / Ø11\n71317|101|60|102|4|6/6|Ø6 / Ø11\n71318|121|60|102|4|6/6|Ø6 / Ø11\n71320|141|60|102|4|6/6|Ø6 / Ø11\n71321 150|151|60|102|4|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Formă U cu tijă, grosime 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cod articol|A (mm)|B (mm)|C (mm)|Grosime (mm)|Găuri aripa A|Ø aripa A (mm)|Găuri aripa B|Ø aripa B (mm)',
                'rows' => "71296|91|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71297|101|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71298|121|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71300|141|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71322 150|151|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Formă U cu tijă și placă de bază, grosime 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cod articol|A (mm)|B (mm)|C (mm)|Grosime (mm)|Găuri aripa B|Ø aripa B (mm)',
                'rows' => "71517|101|60|102|5|6|Ø11\n71518|121|60|102|5|6|Ø11\n71520|141|60|102|5|6|Ø11\n71521|151|60|102|5|6|Ø11",
                'note' => 'A – deschiderea interioară dintre aripi; B – lățimea aripilor; C – înălțimea aripilor. Codurile de articol sunt cele din catalogul ARGENTO GROUP.',
            ]],
            ['features', [
                'heading' => 'De ce zincare electrolitică',
                'intro' => '',
                'items' => [
                    ['title' => 'Aspect uniform', 'text' => 'Stratul electrolitic este subțire și neted, potrivit pentru elementele care rămân la vedere.'],
                    ['title' => 'Grosime controlată', 'text' => 'Grosimea stratului de zinc se reglează prin parametrii procesului, după mediul în care se montează piesa.'],
                    ['title' => 'Finisaj făcut în grup', 'text' => 'Zincarea se face pe linia ARGENTO GROUP din Târgu Mureș, deci seria și finisajul se planifică împreună.'],
                ],
            ]],
            ['text', [
                'heading' => 'Sisteme de expunere',
                'body' => 'Pentru magazine, papucii de reazem se livrează și pe sisteme de expunere echipate, în două lățimi standard: 700 mm și 1000 mm. Sistemul se montează simplu și se adaptează gamei de produse din magazin.',
            ]],
            ['cta', [
                'heading' => 'Cereți oferta pentru papuci de reazem',
                'text' => 'Spuneți-ne codurile de articol, cantitățile și țara de livrare.',
                'button_label' => 'Solicită ofertă',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese#formular',
                'secondary_label' => 'Toate piesele',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'coltar-metalic' => [
        'template' => 'standard',
        'title' => 'Colțar metalic',
        'nav' => 'Colțar metalic',
        'lead' => 'Piesă din tablă cu două aripi în unghi drept, folosită la consolidarea și protejarea îmbinărilor de colț.',
        'meta_title' => 'Colțar metalic perforat din tablă zincată | ARGENTO GROUP',
        'meta_description' => 'Colțare metalice perforate pentru îmbinări de colț în lemn și metal: ștanțate din bandă, zincate electrolitic, în variante la comandă după desen.',
        'sections' => [
            ['intro', [
                'heading' => 'Utilizare',
                'body' => "Colțarul metalic perforat leagă două elemente așezate în unghi drept, cel mai des în construcțiile din lemn: grinzi, căpriori, stâlpi, rafturi și mobilier. Găurile de pe ambele aripi permit fixarea cu cuie sau cu șuruburi.\n\nDimensiunile, grosimea și dispunerea găurilor se stabilesc după aplicație. Pentru o serie proprie, trimiteți desenul sau cotele de bază și volumul anual.",
                'image' => 'coltar-metalic.jpg',
                'image_side' => 'right',
            ]],
            ['features', [
                'heading' => 'Cum se fabrică',
                'intro' => '',
                'items' => [
                    ['title' => 'Ștanțat din bandă', 'text' => 'Conturul, găurile și îndoirea se pot executa în aceeași ștanță progresivă, la fiecare cursă a presei.'],
                    ['title' => 'Zincat electrolitic', 'text' => 'Protecție anticorozivă și aspect uniform, pe linia de zincare a grupului.'],
                    ['title' => 'Variante la comandă', 'text' => 'Aripi egale sau inegale, grosimi și găuri după desenul dumneavoastră.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Aveți nevoie de colțare în serie?',
                'text' => 'Trimiteți desenul sau cotele de bază, materialul și volumul anual.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Papuci de reazem',
                'secondary_url' => '{page:papuci-de-reazem}',
            ]],
        ],
    ],

    'fixari-fotovoltaice' => [
        'template' => 'standard',
        'title' => 'Elemente de fixare pentru panouri fotovoltaice',
        'nav' => 'Fixări fotovoltaice',
        'lead' => 'Cârlige pentru țiglă, elemente pentru acoperiș plat și piese de prindere pe tablă, ștanțate din oțel și zincate electrolitic în grup.',
        'meta_title' => 'Fixări pentru panouri fotovoltaice | ARGENTO GROUP',
        'meta_description' => 'Cârlige pentru țiglă, fixări pentru acoperiș plat și elemente de prindere pe tablă pentru panouri fotovoltaice, ștanțate și zincate electrolitic în grup.',
        'sections' => [
            ['text', [
                'heading' => 'Ce cuprinde gama',
                'body' => "- **Cârlig ajustabil pentru țiglă universală**\n- **Cârlig fix pentru țiglă universală**\n- **Elemente de fixare pentru acoperiș plat**\n- **Element de prindere pe tablă**\n\nPiesele se ștanțează din bandă de oțel și se zincă electrolitic pe linia grupului. Dimensiunile, grosimea și găurile se stabilesc după sistemul de montaj și după tipul acoperișului. Pentru o serie proprie, trimiteți desenul sau o piesă de referință.",
            ]],
            ['gallery', [
                'heading' => 'Exemple din producție',
                'intro' => '',
                'images' => ['fixare-fv-carlig-tigla.jpg', 'fixare-fv-carlig-profil.jpg', 'fixare-fv-prindere-panou.jpg', 'fixare-fv-prindere-profil.jpg'],
            ]],
            ['cta', [
                'heading' => 'Aveți nevoie de fixări în serie?',
                'text' => 'Trimiteți desenul sau o piesă de referință, materialul și volumul anual.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese&intrare=desen#formular',
                'secondary_label' => 'Toate piesele',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'industrii' => [
        'template' => 'industries',
        'title' => 'Industrii',
        'nav' => 'Industrii',
        'lead' => 'Sectoarele cărora ne adresăm cu ștanțare, prelucrări și zincare. Experiența demonstrată o arătăm separat, în proiecte documentate.',
        'meta_title' => 'Industrii: auto, construcții, agricole, electrice | ARGENTO GROUP',
        'meta_description' => 'Componente metalice ștanțate, prelucrate și zincate pentru industria auto, construcții, mașini agricole și echipamente electrice.',
        'sections' => [
            ['cards', [
                'heading' => 'Sectoare vizate',
                'intro' => '',
                'claim' => 'stantare.sectoare-vizate',
                'items' => [
                    ['title' => 'Industria auto', 'text' => 'Suporturi, cleme, console și alte repere ștanțate din bandă, în serii stabile pe mai mulți ani. Lotul de probă se aprobă înainte de serie.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Ștanțare progresivă', 'illus' => 'icon-auto'],
                    ['title' => 'Construcții', 'text' => 'Elemente de prindere din tablă zincată pentru structuri din lemn și metal, ca papucii de reazem și colțarele.', 'url' => '{page:piese}', 'label' => 'Piese și aplicații', 'illus' => 'icon-build'],
                    ['title' => 'Mașini agricole', 'text' => 'Piese din tablă îndoite sau ambutisate și piese prelucrate prin așchiere, zincate pentru lucrul în exterior.', 'url' => '{tech:productie_piese}', 'label' => 'Producție de piese', 'illus' => 'icon-agri'],
                    ['title' => 'Echipamente electrice', 'text' => 'Contacte, bride, suporți și carcase din tablă, cu perforări dese și cote repetabile de la o piesă la alta.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Ștanțare progresivă', 'illus' => 'icon-electric'],
                    ['title' => 'Electrocasnice', 'text' => 'Balamale, panouri, suporți și carcase din tablă pentru electrocasnice, ștanțate în serie și zincate la nevoie.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Ștanțare progresivă', 'illus' => 'icon-press'],
                    ['title' => 'Echipamente industriale și petrochimie', 'text' => 'Piese strunjite, frezate și prelucrate prin electroeroziune pentru utilaje, instalații și echipamente industriale, inclusiv din industria petrochimică.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'Prelucrări CNC', 'illus' => 'icon-die'],
                ],
                'note' => 'Acestea sunt sectoarele vizate comercial, nu o listă de clienți. Proiectele realizate apar în pagina [Proiecte]({page:proiecte}), doar cu acordul clienților.',
            ]],
            ['steps', [
                'heading' => 'Ce ne trebuie la orice cerere, indiferent de industrie',
                'intro' => '',
                'items' => [
                    ['title' => 'Volumul', 'text' => 'Cantitatea anuală estimată, mărimea lotului și durata proiectului.'],
                    ['title' => 'Materialul', 'text' => 'Marca, standardul și grosimea tablei sau a barei.'],
                    ['title' => 'Cotele critice', 'text' => 'Cotele care contează la montaj și toleranțele lor.'],
                    ['title' => 'Finisajul', 'text' => 'Zincare, pasivare sau alt tratament și mediul în care lucrează piesa.'],
                    ['title' => 'Livrarea', 'text' => 'Țara de livrare și ambalajul cerut.'],
                ],
                'note' => '',
            ]],
            ['cta', [
                'heading' => 'Lucrați într-un alt sector?',
                'text' => 'Contează piesa, nu eticheta industriei. Trimiteți desenul.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Ghid: pregătirea desenului',
                'secondary_url' => '{page:ghid-desen}',
            ]],
        ],
    ],

    'proiecte' => [
        'template' => 'projects',
        'title' => 'Proiecte',
        'nav' => 'Proiecte',
        'lead' => 'Studii de caz cu cerința, soluția și rezultatul. Publicăm un proiect doar cu acordul clientului.',
        'meta_title' => 'Proiecte și studii de caz | ARGENTO GROUP',
        'meta_description' => 'Studii de caz ARGENTO GROUP: cerința, materialul, geometria, soluția, finisajul, controlul și rezultatul fiecărui reper, publicate cu acordul clientului.',
        'sections' => [
            ['steps', [
                'heading' => 'Ce cuprinde fiecare proiect documentat',
                'intro' => '',
                'items' => [
                    ['title' => 'Cerința', 'text' => 'Ce trebuia să facă piesa și ce constrângeri avea proiectul.'],
                    ['title' => 'Materialul', 'text' => 'Marca și grosimea materialului și motivul alegerii.'],
                    ['title' => 'Geometria', 'text' => 'Formele care au decis procesul: îndoiri, ambutisări, găuri, cote critice.'],
                    ['title' => 'Soluția', 'text' => 'Procesul și ștanța alese și de ce.'],
                    ['title' => 'Finisajul', 'text' => 'Acoperirea aplicată și cerința de coroziune.'],
                    ['title' => 'Controlul', 'text' => 'Cum s-a verificat piesa: lotul de probă, cotele măsurate, grosimea stratului.'],
                    ['title' => 'Rezultatul', 'text' => 'Ce s-a livrat și ce a câștigat clientul.'],
                ],
                'note' => '',
            ]],
            ['projects', [
                'heading' => 'Proiecte publicate',
                'intro' => '',
                'empty' => 'Primele studii de caz sunt în pregătire, împreună cu clienții care le aprobă. Între timp, vă putem prezenta la cerere repere asemănătoare cu al dumneavoastră.',
            ]],
            ['cta', [
                'heading' => 'Aveți un reper asemănător?',
                'text' => 'Trimiteți desenul și vă spunem ce soluție am folosi.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Piese și aplicații',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'calitate' => [
        'template' => 'quality',
        'title' => 'Calitate și certificări',
        'nav' => 'Calitate',
        'lead' => 'Sisteme de management certificate, lot de probă aprobat înainte de serie și laborator chimic pentru linia de zincare.',
        'meta_title' => 'Calitate și certificări ISO | ARGENTO GROUP',
        'meta_description' => 'Certificări ISO 9001, ISO 14001 și ISO 45001 la Grup Simex, lot de probă aprobat de client înainte de serie și laborator chimic pentru zincare.',
        'sections' => [
            ['certificates', [
                'heading' => 'Certificări',
                'intro' => '',
                'claim' => 'grup.iso',
                'holder' => 'GRUP SIMEX SRL',
                'issuer' => 'SYSTEMA România',
                'items' => [
                    ['standard' => 'ISO 9001', 'title' => 'Sistemul de management al calității'],
                    ['standard' => 'ISO 14001', 'title' => 'Sistemul de management de mediu'],
                    ['standard' => 'ISO 45001', 'title' => 'Sistemul de management al sănătății și securității în muncă'],
                ],
                'note' => 'Copia certificatelor, cu domeniul certificării și valabilitatea, o trimitem la cerere, în procesul de calificare a furnizorului.',
            ]],
            ['steps', [
                'heading' => 'Cum verificăm piesa',
                'intro' => '',
                'items' => [
                    ['title' => 'Analiza desenului', 'text' => 'Cotele critice, toleranțele și finisajul se stabilesc cu dumneavoastră înainte de ofertă.'],
                    ['title' => 'Proba ștanței', 'text' => 'Primele piese din ștanță se măsoară, iar ștanța se corectează până când cotele se încadrează.'],
                    ['title' => 'Lotul de probă', 'text' => 'Fiecare reper nou trece printr-un lot de probă trimis spre aprobare. Seria pornește după aprobarea dumneavoastră.'],
                    ['title' => 'Controlul în serie', 'text' => 'Cotele critice se verifică pe parcursul seriei, după frecvența stabilită împreună cu dumneavoastră.'],
                    ['title' => 'Controlul zincării', 'text' => 'Băile se analizează în laboratorul chimic, iar grosimea stratului de zinc depus se determină în laborator.'],
                ],
                'note' => '',
            ]],
            ['intro', [
                'heading' => 'Laboratorul chimic al liniei de zincare',
                'body' => 'Concentrațiile băilor active se analizează periodic în laboratorul liniei de zincare din Târgu Mureș, iar parametrii procesului sunt monitorizați electronic. Așa rămâne stratul de zinc constant de la un lot la altul.',
                'image' => 'laborator-chimic.jpg',
                'image_side' => 'left',
            ]],
            ['documents', [
                'heading' => 'Documente',
                'intro' => '',
                'category' => 'certificat',
            ]],
            ['cta', [
                'heading' => 'Calificați un furnizor nou?',
                'text' => 'Spuneți-ne ce documente cere procedura dumneavoastră de achiziții.',
                'button_label' => 'Scrieți-ne',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Solicită ofertă',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'resurse' => [
        'template' => 'standard',
        'title' => 'Resurse tehnice',
        'nav' => 'Resurse',
        'lead' => 'Ghiduri pentru cumpărători și ingineri și glosarul operațiilor de prelucrare la rece.',
        'meta_title' => 'Resurse tehnice: ghiduri și glosar | ARGENTO GROUP',
        'meta_description' => 'Ghiduri despre alegerea între ștanțare și laser, pregătirea desenului, costul ștanței și specificarea zincării, plus glosarul operațiilor de presare la rece.',
        'sections' => [
            ['cards', [
                'heading' => 'Ghiduri',
                'intro' => 'Răspunsuri la întrebările pe care le primim cel mai des înainte de o ofertă.',
                'items' => [
                    ['title' => 'Ștanțare sau tăiere laser?', 'text' => 'Volumul, geometria și momentul potrivit pentru o ștanță dedicată.', 'url' => '{page:ghid-stantare-laser}', 'label' => 'Citește ghidul', 'illus' => 'laser-stamp'],
                    ['title' => 'Pregătirea desenului pentru ofertă', 'text' => 'Ce fișiere și ce date să trimiteți ca oferta să vină repede.', 'url' => '{page:ghid-desen}', 'label' => 'Citește ghidul', 'illus' => 'drawing'],
                    ['title' => 'Costul ștanței raportat la serie', 'text' => 'Cum se amortizează ștanța și de la ce volum devine mai ieftină.', 'url' => '{page:ghid-cost-stanta}', 'label' => 'Citește ghidul', 'illus' => 'cost-curve'],
                    ['title' => 'Specificarea zincării', 'text' => 'Grosimea stratului, pasivarea și piesele care cer atenție.', 'url' => '{page:ghid-zincare}', 'label' => 'Citește ghidul', 'illus' => 'zinc-layer'],
                ],
            ]],
            ['glossary', [
                'heading' => 'Glosar',
                'intro' => 'Operațiile de presare la rece și termenii folosiți în ofertele noastre.',
                'items' => [
                    ['term' => 'Ștanță progresivă', 'text' => 'Ștanță de deformare la rece cu mai multe stații. Banda avansează cu un pas la fiecare cursă a presei, iar piesa se finalizează în ultima stație.'],
                    ['term' => 'Pas (avans)', 'text' => 'Distanța cu care avansează banda între două curse ale presei.'],
                    ['term' => 'Bandă', 'text' => 'Tabla debitată la lățimea necesară, din care se ștanțează piesele.'],
                    ['term' => 'Pilot', 'text' => 'Element care centrează banda în fiecare stație, înainte ca ștanța să lucreze.'],
                    ['term' => 'Poanson', 'text' => 'Partea activă a ștanței care pătrunde în material și îl taie sau îl deformează.'],
                    ['term' => 'Placă activă', 'text' => 'Placa cu orificiile de tăiere în care intră poansoanele.'],
                    ['term' => 'Dezbrăcător', 'text' => 'Placa ce desprinde banda de pe poansoane după fiecare cursă.'],
                    ['term' => 'Joc de tăiere', 'text' => 'Distanța dintre poanson și placa activă. Influențează bavura și durata de viață a ștanței.'],
                    ['term' => 'Bavură', 'text' => 'Muchia de material rămasă pe conturul tăiat.'],
                    ['term' => 'Tăiere', 'text' => 'Separarea materialului după un contur deschis, cu două tăișuri asociate.'],
                    ['term' => 'Retezare', 'text' => 'Tăiere după un contur deschis, transversal pe lungimea benzii.'],
                    ['term' => 'Decupare', 'text' => 'Tăiere după un contur închis, prin care piesa se separă complet de bandă.'],
                    ['term' => 'Perforare', 'text' => 'Tăiere după un contur închis, în care partea separată este deșeu.'],
                    ['term' => 'Crestare', 'text' => 'Tăiere după un contur deschis, fără separarea completă a materialului.'],
                    ['term' => 'Tundere', 'text' => 'Îndepărtarea surplusului de material de pe marginea pieselor ambutisate.'],
                    ['term' => 'Îndoire', 'text' => 'Schimbarea formei semifabricatului fără îndepărtare de material.'],
                    ['term' => 'Curbare', 'text' => 'Îndoirea tablei sau a benzii într-o formă cilindrică sau conică.'],
                    ['term' => 'Roluire', 'text' => 'Îndoirea circulară a marginii unui semifabricat.'],
                    ['term' => 'Ambutisare', 'text' => 'Transformarea unui semifabricat plan într-o piesă cavă sau adâncirea unei piese cave.'],
                    ['term' => 'Răsfrângere', 'text' => 'Formarea unui guler sau a unei flanșe în jurul unei găuri sau pe o margine.'],
                    ['term' => 'Reliefare', 'text' => 'Deformare de mică adâncime pentru nervuri de rigidizare, inscripții sau marcaje.'],
                    ['term' => 'Fălțuire', 'text' => 'Îmbinarea a două table prin îndoiri paralele cu muchia.'],
                    ['term' => 'Capsare', 'text' => 'Îmbinarea pieselor prin deformarea unor capse sau a gulerului uneia dintre piese.'],
                    ['term' => 'Ștanță și matriță', 'text' => 'În practica actuală, ștanța execută numai operații de tăiere, iar matrița cel puțin o operație de deformare plastică. Ambele lucrează la rece, pe presă, și nu sunt matrițe de injecție sau de turnare.'],
                    ['term' => 'Ambutisare la rece și la cald', 'text' => 'La rece, fără încălzirea semifabricatului, pentru table subțiri. La cald, cu încălzire prealabilă, pentru grosimi mari sau materiale dure și forme simple.'],
                    ['term' => 'Calibrare prin tăiere', 'text' => 'Tăierea surplusului de material de pe conturul piesei, pentru cota finală și o muchie curată.'],
                    ['term' => 'Agrafare', 'text' => 'Îmbinarea a două piese prin îndoirea uneia dintre ele peste cealaltă sau prin crestarea lor simultană.'],
                    ['term' => 'Stampare', 'text' => 'Imprimarea unui profil sau a unui desen pe suprafața piesei prin deformare plastică, între poanson și matriță, ca la monede și medalii.'],
                    ['term' => 'Lot de probă', 'text' => 'Primele piese obținute cu ștanța nouă, trimise clientului spre aprobare înainte de serie.'],
                    ['term' => 'Zincare electrolitică', 'text' => 'Depunerea unui strat de zinc pe piesă prin electroliză, într-o baie cu săruri de zinc.'],
                    ['term' => 'Pasivare', 'text' => 'Tratament de conversie după zincare, care încetinește coroziunea zincului și dă culoarea finală.'],
                    ['term' => 'Tambur', 'text' => 'Recipient rotativ în care piesele mici se zincă în vrac.'],
                    ['term' => 'Dispozitiv de agățare', 'text' => 'Suport pe care piesele mari sau sensibile se fixează individual în baie.'],
                    ['term' => 'Fragilizare prin hidrogen', 'text' => 'Pierderea tenacității oțelurilor dure din cauza hidrogenului absorbit în timpul procesului. Se previne prin tratament termic după zincare.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Aveți o întrebare care nu e aici?',
                'text' => 'Scrieți-ne. Răspunde un inginer.',
                'button_label' => 'Contact',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Solicită ofertă',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'ghid-stantare-laser' => [
        'template' => 'standard',
        'title' => 'Ștanțare sau tăiere laser?',
        'nav' => 'Ștanțare sau laser',
        'lead' => 'Cum alegeți între tăierea laser cu îndoire pe abkant și ștanțarea progresivă: volumul, geometria, toleranțele și momentul potrivit pentru o ștanță dedicată.',
        'meta_title' => 'Ștanțare progresivă sau tăiere laser? Ghid | ARGENTO GROUP',
        'meta_description' => 'Când merită o ștanță progresivă și când rămâneți la tăiere laser și îndoire: cost de ștanță, preț pe piesă, forme, toleranțe și timp până la prima piesă.',
        'sections' => [
            ['intro', [
                'heading' => 'Pe scurt',
                'body' => "Tăierea laser nu are nevoie de ștanță: piesa se poate face direct din fișierul DXF, iar o modificare de desen înseamnă doar un program nou. Ștanțarea progresivă cere o ștanță dedicată, dar apoi produce o piesă finită la fiecare cursă a presei, cu o repetabilitate foarte bună.\n\nRegula practică: **laserul câștigă la prototipuri, serii mici și desene care se mai schimbă; ștanța câștigă când volumul anual e mare și desenul e stabil.** Punctul de trecere depinde de piesă și se calculează, nu se ghicește.",
                'illus' => 'laser-stamp',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Criteriile care decid',
                'body' => "| Criteriu | Tăiere laser și îndoire | Ștanțare progresivă |\n|---|---|---|\n| Cost de ștanță | Fără ștanță dedicată | Ștanță dedicată, amortizată pe serie |\n| Preț pe piesă | Mai mare; crește cu lungimea conturului și cu numărul de îndoiri | Mic; o piesă la fiecare cursă |\n| Timp până la prima piesă | Zile | Săptămâni, pentru proiectarea și execuția ștanței |\n| Modificări de desen | Simple: se schimbă programul | Cer modificarea ștanței |\n| Forme | Contururi complexe; îndoiri pe abkant | Îndoiri, ambutisări, nervuri, reliefuri și găuri dese, în aceeași ștanță |\n| Margine | Fără bavură mecanică; zonă influențată termic | Zonă tăiată și zonă rupt; bavura se controlează prin jocul de tăiere |\n| Repetabilitate | Bună; depinde de fiecare îndoire | Foarte bună; geometria e dată de ștanță |",
            ]],
            ['text', [
                'heading' => 'Când merită ștanța',
                'body' => "- Volumul anual e mare și repetitiv – de regulă zeci de mii de piese pe an, dar pragul depinde de piesă.\n- Desenul este stabil pe mai mulți ani.\n- Piesa are forme de deformare – ambutisări, nervuri, reliefuri – greu de obținut pe abkant.\n- Prețul pe piesă contează mai mult decât investiția inițială.\n- Cotele trebuie să fie identice de la un lot la altul.",
            ]],
            ['text', [
                'heading' => 'Când rămâneți la laser',
                'body' => "- Prototipuri și pre-serii.\n- Volume mici sau comenzi neregulate.\n- Desenul încă se schimbă.\n- Piese mari pentru dimensiunea unei ștanțe, cu contur simplu și puține bucăți.",
            ]],
            ['text', [
                'heading' => 'Traseul mixt',
                'body' => "Un traseu frecvent: pre-seria se face prin tăiere laser și îndoire, cât timp desenul se validează; ștanța progresivă se construiește după înghețarea desenului. Contează să gândiți de la început piesa astfel încât să poată fi ștanțată fără reproiectare: raze de îndoire realiste, distanțe suficiente între găuri și margini, fără colțuri interioare ascuțite.\n\nLa ofertă vă spunem ce traseu recomandăm și pe ce se bazează recomandarea. Costurile se compară în ghidul [Costul ștanței raportat la serie]({page:ghid-cost-stanta}).",
            ]],
            ['cta', [
                'heading' => 'Nu știți ce proces se potrivește?',
                'text' => 'Trimiteți desenul și volumul anual. Vă recomandăm traseul și vă explicăm de ce.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Ștanțare progresivă',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'ghid-desen' => [
        'template' => 'standard',
        'title' => 'Pregătirea desenului pentru ofertă',
        'nav' => 'Pregătirea desenului',
        'lead' => 'Ce fișiere și ce informații să trimiteți ca oferta să vină repede și fără întrebări suplimentare.',
        'meta_title' => 'Cum pregătiți desenul pentru o ofertă | ARGENTO GROUP',
        'meta_description' => 'Ce să trimiteți pentru o ofertă la piese metalice: model 3D STEP, desen PDF, material, volume, toleranțe, finisaj și livrare. Lista folosită de inginerii noștri.',
        'sections' => [
            ['intro', [
                'heading' => 'Pe scurt',
                'body' => 'O ofertă corectă pentru o piesă metalică depinde de patru lucruri: geometria, materialul, volumul și finisajul. Dacă lipsește unul, oferta se amână sau se face pe ipoteze. Lista de mai jos este și lista pe care o verifică inginerul care vă primește cererea.',
                'illus' => 'drawing',
                'image_side' => 'right',
            ]],
            ['steps', [
                'heading' => 'Ce trimiteți',
                'intro' => '',
                'items' => [
                    ['title' => 'Modelul 3D', 'text' => 'STEP: geometria exactă, din care se măsoară direct. Pentru piesele din tablă, din model se obține și desfășurata.'],
                    ['title' => 'Desenul 2D', 'text' => 'PDF: cotele, toleranțele și notele care nu se văd în model. Când modelul și desenul diferă, desenul are prioritate.'],
                    ['title' => 'Desfășurata', 'text' => 'DXF, opțional, pentru piesele din tablă. O verificăm oricum față de model.'],
                    ['title' => 'Materialul', 'text' => 'Marca și standardul, de exemplu DC01 după EN 10130 sau S355MC după EN 10149-2, grosimea nominală și eventuala acoperire existentă a tablei.'],
                    ['title' => 'Volumele', 'text' => 'Cantitatea anuală estimată, mărimea lotului și durata proiectului în ani. Din ele rezultă dacă merită o ștanță dedicată.'],
                    ['title' => 'Finisajul', 'text' => 'Zincare, pasivare sau alt tratament și mediul în care lucrează piesa.'],
                    ['title' => 'Livrarea', 'text' => 'Țara de livrare, condițiile de livrare și ambalajul cerut.'],
                ],
                'note' => '',
            ]],
            ['text', [
                'heading' => 'Toleranțe: ce contează',
                'body' => "- Marcați **cotele critice**, cele care contează la montaj. Restul pot urma o toleranță generală, de exemplu ISO 2768-m.\n- Toleranțele foarte strânse pe toată piesa cresc costul ștanței și al controlului, fără câștig real.\n- La piesele ștanțate, precizați **partea bavurii**, dacă vă interesează.\n- La piesele zincate, spuneți dacă cotele sunt înainte sau după acoperire: stratul de zinc adaugă grosime pe fiecare față.",
            ]],
            ['text', [
                'heading' => 'Formate și confidențialitate',
                'body' => 'Formularul de ofertă primește fișiere STEP, DXF și PDF. Fișierele se folosesc doar pentru analiza tehnică și pentru ofertă. Dacă desenul nu poate fi trimis înainte de un acord de confidențialitate, bifați opțiunea din formular: semnăm întâi acordul, apoi primim desenul.',
            ]],
            ['text', [
                'heading' => 'Nu aveți încă desen?',
                'body' => 'Putem porni și de la o schiță cotată, de la o piesă-mostră sau de la descrierea funcției. Alegeți în formular varianta „Am nevoie de proiectare”, iar un inginer vă contactează pentru detalii.',
            ]],
            ['cta', [
                'heading' => 'Aveți totul pregătit?',
                'text' => 'Formularul vă cere exact datele din această listă.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Am nevoie de proiectare',
                'secondary_url' => '{page:solicita-oferta}?intrare=proiectare#formular',
            ]],
        ],
    ],

    'ghid-cost-stanta' => [
        'template' => 'standard',
        'title' => 'Costul ștanței raportat la serie',
        'nav' => 'Costul ștanței',
        'lead' => 'Cum se compară o ștanță dedicată cu prețul pe piesă și de la ce volum devine ștanțarea progresivă varianta mai ieftină.',
        'meta_title' => 'Costul ștanței raportat la serie: ghid | ARGENTO GROUP',
        'meta_description' => 'Cum calculați costul pe piesă cu ștanța amortizată și volumul de echilibru dintre ștanțare progresivă și tăiere laser. Formulă, exemplu și factori de cost.',
        'sections' => [
            ['intro', [
                'heading' => 'Pe scurt',
                'body' => 'Costul unei piese ștanțate are două părți: ștanța, plătită o singură dată, și prețul pe piesă, plătit la fiecare bucată. Cu cât seria e mai mare, cu atât partea ștanței pe fiecare piesă scade. De aceea, comparația corectă cu un proces fără ștanță (tăiere laser, prelucrare) se face pe toată durata proiectului, nu pe primul lot.',
                'illus' => 'cost-curve',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Formula',
                'body' => "**Cost pe piesă = preț pe piesă + cost ștanță ÷ numărul total de piese**\n\nNumărul total de piese este volumul anual înmulțit cu durata proiectului în ani. Două procese costă la fel la volumul de echilibru:\n\n**Volum de echilibru = cost ștanță ÷ (preț pe piesă fără ștanță − preț pe piesă ștanțată)**\n\nPeste acest volum, ștanța este mai ieftină; sub el, procesul fără ștanță.",
            ]],
            ['text', [
                'heading' => 'Un exemplu',
                'body' => "Valorile sunt ilustrative; nu sunt prețuri ARGENTO GROUP.\n\n| | Tăiere laser și îndoire | Ștanțare progresivă |\n|---|---|---|\n| Cost ștanță | – | 12.000 € |\n| Preț pe piesă | 1,10 € | 0,20 € |\n| Volum: 20.000 piese/an × 3 ani | 60.000 piese | 60.000 piese |\n| Cost pe piesă, cu ștanța inclusă | 1,10 € | 0,20 € + 12.000 € ÷ 60.000 = 0,40 € |\n| Cost total al proiectului | 66.000 € | 24.000 € |\n\nVolumul de echilibru este 12.000 € ÷ (1,10 € − 0,20 €) ≈ 13.300 de piese. La 60.000 de piese, ștanța economisește 42.000 €. La 5.000 de piese, laserul ar fi fost mai ieftin.",
            ]],
            ['features', [
                'heading' => 'Ce influențează costul ștanței',
                'intro' => '',
                'items' => [
                    ['title' => 'Numărul de stații', 'text' => 'Fiecare operație – perforare, îndoire, ambutisare – adaugă o stație în ștanță.'],
                    ['title' => 'Mărimea piesei', 'text' => 'O bandă mai lată cere plăci mai mari și o presă mai mare.'],
                    ['title' => 'Materialul', 'text' => 'Tablele dure sau groase uzează mai repede poansoanele și cer materiale mai bune pentru elementele active.'],
                    ['title' => 'Toleranțele', 'text' => 'Cotele strânse cer ghidare și control suplimentar în ștanță.'],
                    ['title' => 'Volumul total', 'text' => 'Numărul de piese pe toată durata proiectului decide construcția și materialele ștanței.'],
                ],
            ]],
            ['text', [
                'heading' => 'Cum apare ștanța în oferta noastră',
                'body' => 'În ofertele ARGENTO GROUP, costul ștanței este o poziție separată de prețul pe piesă, ca să puteți face singur calculul de mai sus. Dacă nu știți încă volumul, ofertăm pe mai multe trepte de cantitate.',
            ]],
            ['cta', [
                'heading' => 'Vreți calculul pentru piesa dumneavoastră?',
                'text' => 'Trimiteți desenul, volumul anual și durata proiectului.',
                'button_label' => 'Trimite desenul',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Ghid: ștanțare sau laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'ghid-zincare' => [
        'template' => 'standard',
        'title' => 'Specificarea zincării electrolitice',
        'nav' => 'Specificarea zincării',
        'lead' => 'Ce să scrieți pe desen sau în comandă pentru zincarea electrolitică: grosimea stratului, pasivarea, rezistența la coroziune și piesele care cer atenție.',
        'meta_title' => 'Cum specificați zincarea electrolitică | ARGENTO GROUP',
        'meta_description' => 'Grosimea stratului de zinc după ISO 2081, tipuri de pasivare fără Cr(VI), test în ceață salină, fragilizare prin hidrogen și un exemplu de notare pe desen.',
        'sections' => [
            ['intro', [
                'heading' => 'Pe scurt',
                'body' => 'Zincarea electrolitică depune un strat subțire și uniform de zinc pe piesele din oțel. O specificație completă are trei elemente: **grosimea stratului**, **tipul de pasivare** și, dacă e nevoie, **etanșarea (top coat)**. Standardul de referință pentru piese din oțel este ISO 2081; pentru elementele de asamblare filetate, ISO 4042.',
                'illus' => 'zinc-layer',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Grosimea stratului',
                'body' => "Grosimea se alege după mediul în care lucrează piesa:\n\n| Mediu de utilizare | Grosime minimă orientativă |\n|---|---|\n| Interior uscat | 5 µm |\n| Interior, cu condens ocazional | 8 µm |\n| Exterior, climat moderat | 12 µm |\n| Exterior agresiv | 25 µm |\n\nValorile urmează condițiile de serviciu din ISO 2081 și sunt orientative; decid condițiile reale de utilizare. Pe desen, notați grosimea minimă pe suprafețele semnificative.",
            ]],
            ['text', [
                'heading' => 'Pasivarea',
                'body' => "După zincare, piesele se pasivează. Pasivarea încetinește coroziunea albă a zincului și dă culoarea finală:\n\n- **transparentă (albăstruie)** – aspect argintiu, pentru interior;\n- **în strat gros (irizată)** – rezistență mai mare la coroziune, nuanță irizată;\n- **neagră** – pentru aspect, de obicei cu etanșare.\n\nPasivările actuale nu conțin crom hexavalent (Cr VI), în acord cu cerințele europene (RoHS, ELV, REACH). Combinațiile disponibile pe linia noastră le confirmăm la ofertă.",
            ]],
            ['text', [
                'heading' => 'Rezistența la coroziune',
                'body' => 'Dacă cerința este exprimată în ore de ceață salină (ISO 9227, test NSS), precizați numărul de ore până la apariția coroziunii albe și până la apariția coroziunii roșii. Testul compară acoperirile între ele; nu se traduce direct în ani de utilizare reală.',
            ]],
            ['text', [
                'heading' => 'Piese care cer atenție',
                'body' => "- **Oțeluri de înaltă rezistență** (orientativ peste 1000 MPa sau peste 320 HV, inclusiv arcuri și piese călite): există risc de fragilizare prin hidrogen și se cere tratament termic de dezhidrogenare după zincare. Spuneți-ne duritatea piesei.\n- **Filete:** stratul de zinc reduce jocul din filet; filetele se dimensionează ținând cont de acoperire.\n- **Cavități și găuri înfundate:** zincul se depune mai puțin în interior, iar soluția trebuie să se poată scurge.\n- **Piese mici, în vrac:** se zincă în tambur; piesele mari sau sensibile la lovire, pe dispozitive de agățare.\n- **Gabarit:** dimensiunile maxime pentru zincarea pe dispozitive sunt în pagina [Capacități și utilaje]({page:capacitati}).",
            ]],
            ['text', [
                'heading' => 'Exemplu de notare pe desen',
                'body' => "> Zincare electrolitică conform ISO 2081, strat de zinc min. 8 µm pe suprafețele semnificative, pasivare transparentă fără Cr(VI), fără etanșare.\n\nO notă ca aceasta răspunde la toate întrebările pe care le-am pune înainte de ofertă.",
            ]],
            ['cta', [
                'heading' => 'Aveți piese de zincat?',
                'text' => 'Cererile doar pentru zincare ajung direct la linia de zincare și se ofertează separat.',
                'button_label' => 'Cere oferta de zincare',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Zincare electrolitică',
                'secondary_url' => '{tech:zincare_electrolitica}',
            ]],
        ],
    ],
];
