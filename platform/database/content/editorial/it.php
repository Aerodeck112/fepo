<?php

/**
 * ARGENTO GROUP editorial pages, Italian translation of ro.php (same keys and order).
 * Non-translatable fields (template, company, claim, url, illus, image, standard, holder, issuer…) and
 * {page:…}/{tech:…} placeholders are kept exactly as in ro.php. To be reviewed by a native speaker.
 */
return [

    'tehnologii' => [
        'template' => 'standard',
        'title' => 'Tecnologie',
        'nav' => 'Tecnologie',
        'lead' => 'Dalla progettazione dello stampo al pezzo zincato: i processi che ARGENTO GROUP esegue per componenti metallici di serie.',
        'meta_title' => 'Tecnologie: tranciatura, lavorazioni, zincatura | ARGENTO GROUP',
        'meta_description' => 'Tranciatura con stampo progressivo, progettazione e costruzione di stampi, pezzi metallici, lavorazioni CNC, elettroerosione e zincatura elettrolitica in un solo gruppo.',
        'sections' => [
            ['technologies', ['heading' => '', 'intro' => '']],
            ['features', [
                'heading' => 'Come scegliamo il processo',
                'intro' => 'Non partiamo dalla macchina, ma dal pezzo. Tre domande definiscono il percorso:',
                'items' => [
                    ['title' => 'Quanto è grande la serie?', 'text' => 'Il volume annuo e la durata del progetto indicano se conviene uno stampo dedicato o se il pezzo costa meno senza stampo.'],
                    ['title' => 'Che forma ha il pezzo?', 'text' => 'Pieghe, imbutiture, nervature e fori ravvicinati si realizzano in modo efficiente nello stesso stampo progressivo. Le forme di rivoluzione e le cavità di precisione vanno alla lavorazione per asportazione di truciolo o all’elettroerosione.'],
                    ['title' => 'Dove lavora il pezzo?', 'text' => 'L’ambiente di utilizzo determina la finitura. La zincatura si pianifica fin dall’inizio: ingombro, modalità di aggancio e scolo della soluzione dipendono dalla geometria.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Non sa quale processo è adatto?',
                'text' => 'Ci invii il disegno e il volume annuo. Le consigliamo il percorso e Le spieghiamo perché.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guida: tranciatura o laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'grup' => [
        'template' => 'standard',
        'title' => 'Un unico partner per l’intero percorso del pezzo',
        'nav' => 'Gruppo',
        'lead' => 'ARGENTO GROUP riunisce tre aziende della provincia di Mureș: Grup Simex, FEPO ed ELGAROM. Progettazione dello stampo, produzione del pezzo e zincatura avvengono nello stesso gruppo, con un unico referente.',
        'meta_title' => 'Il gruppo: Grup Simex, FEPO ed ELGAROM | ARGENTO GROUP',
        'meta_description' => 'ARGENTO GROUP riunisce Grup Simex, FEPO ed ELGAROM: progettazione di stampi, tranciatura e lavorazioni, zincatura elettrolitica. Una sola richiesta, un solo referente.',
        'sections' => [
            ['group_flow', [
                'heading' => 'Chi fa cosa',
                'intro' => 'Ogni pezzo passa attraverso le aziende del gruppo nell’ordine del processo. Per Lei restano una sola richiesta e un solo interlocutore.',
                'items' => [
                    ['company' => 'fepo', 'title' => 'Progetta e costruisce lo stampo', 'text' => 'Disposizione del pezzo sul nastro, costruzione dello stampo, prova e correzioni, per ogni nuovo pezzo.'],
                    ['company' => 'grup-simex', 'title' => 'Trancia e lavora', 'text' => 'Tranciatura con stampo progressivo in serie, tornitura, fresatura ed elettroerosione.'],
                    ['company' => 'elgarom', 'title' => 'Zinca', 'text' => 'Zincatura elettrolitica debolmente acida, a telaio o a rotobarile, con passivazione.'],
                ],
                'note' => 'Il pezzo finito arriva a Lei.',
            ]],
            ['cards', [
                'heading' => 'Le aziende del gruppo',
                'intro' => '',
                'items' => [
                    ['title' => 'Grup Simex', 'text' => 'L’azienda principale del gruppo: tranciatura con stampo progressivo, produzione di pezzi, tornitura, fresatura ed elettroerosione.', 'url' => '{page:grup-simex}', 'label' => 'Profilo dell’azienda', 'illus' => 'icon-press'],
                    ['title' => 'FEPO', 'text' => 'Progetta e costruisce gli stampi progressivi e gli stampi per la deformazione a freddo del gruppo.', 'url' => '{page:fepo}', 'label' => 'Profilo dell’azienda', 'illus' => 'icon-die'],
                    ['title' => 'ELGAROM', 'text' => 'La linea di zincatura elettrolitica del gruppo, a Târgu Mureș, con laboratorio chimico interno.', 'url' => '{page:elgarom}', 'label' => 'Profilo dell’azienda', 'illus' => 'icon-bath'],
                ],
            ]],
            ['cards', [
                'heading' => 'Direzione',
                'intro' => 'Crediamo che prodotti e servizi di qualità possano nascere solo da persone di qualità.',
                'items' => [
                    ['title' => 'Narcis Pop', 'text' => 'Amministratore delegato', 'image' => 'portret-narcis-pop.jpg'],
                    ['title' => 'Horațiu Abrudan', 'text' => 'Direttore tecnico di produzione', 'image' => 'portret-horatiu-abrudan.jpg'],
                    ['title' => 'Dorin Boțog', 'text' => 'Direttore vendite', 'image' => 'portret-dorin-botog.jpg'],
                ],
            ]],
            ['features', [
                'heading' => 'Come lavoriamo con Lei',
                'intro' => '',
                'items' => [
                    ['title' => 'Una sola richiesta', 'text' => 'Invii il disegno una sola volta. La richiesta arriva all’azienda responsabile del processo principale e le altre vengono coinvolte internamente.'],
                    ['title' => 'Una risposta tecnica completa', 'text' => 'Stampo, produzione e finitura vengono analizzati insieme, non uno dopo l’altro, e l’offerta li comprende tutti.'],
                    ['title' => 'Valori verificati', 'text' => 'Le capacità pubblicate provengono da un registro interno, con fonte, responsabile e data di revisione.'],
                    ['title' => 'Disegni protetti', 'text' => 'I file vengono usati solo per l’analisi e l’offerta. Su richiesta, firmiamo prima un accordo di riservatezza.'],
                ],
            ]],
            ['text', [
                'heading' => 'Dove siamo',
                'body' => "- **Nazna, comune di Sâncraiu de Mureș** – sede di Grup Simex, Str. Mureșului nr. 1/A.\n- **Târgu Mureș** – linea di zincatura ELGAROM, Str. Barajului nr. 3.\n\nEntrambe le sedi si trovano nella provincia di Mureș, nel centro della Romania. Tutte le richieste arrivano allo stesso indirizzo e allo stesso numero di telefono, indicati nella pagina [Contatti]({page:contact}).",
            ]],
            ['cta', [
                'heading' => 'Ha un pezzo da produrre?',
                'text' => 'Ci invii il disegno. Le risponde un ingegnere, non un modulo automatico.',
                'button_label' => 'Richieda un’offerta',
                'button_url' => '{page:solicita-oferta}#formular',
                'secondary_label' => 'Qualità e certificazioni',
                'secondary_url' => '{page:calitate}',
            ]],
        ],
    ],

    'grup-simex' => [
        'template' => 'standard',
        'title' => 'Grup Simex',
        'nav' => 'Grup Simex',
        'lead' => 'L’azienda principale di ARGENTO GROUP: tranciatura con stampo progressivo, produzione di componenti metallici e lavorazioni meccaniche.',
        'meta_title' => 'Grup Simex: tranciatura e lavorazioni meccaniche | ARGENTO GROUP',
        'meta_description' => 'Grup Simex, l’azienda principale di ARGENTO GROUP: tranciatura con stampo progressivo, pezzi metallici in serie, tornitura, fresatura ed elettroerosione a Nazna (Mureș).',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'grup-simex',
                'body' => "Grup Simex è l’azienda principale del gruppo. Qui si tranciano in serie i pezzi da nastro di lamiera, con stampi progressivi progettati e costruiti da FEPO, e si eseguono le lavorazioni meccaniche: tornitura, fresatura ed elettroerosione.\n\nGrup Simex detiene le certificazioni dei sistemi di gestione del gruppo; i dettagli sono nella pagina [Qualità e certificazioni]({page:calitate}). È anche il titolare del trattamento dei dati personali raccolti tramite questo sito.",
            ]],
            ['photo_band', [
                'image' => 'cladire-grup-simex.jpg',
                'caption' => 'Il capannone di produzione di Grup Simex',
            ]],
            ['cta', [
                'heading' => 'Un pezzo da tranciare o da lavorare?',
                'text' => 'Ci invii il disegno e il volume annuo. La richiesta arriva all’ingegnere responsabile.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Tranciatura con stampo progressivo',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'fepo' => [
        'template' => 'standard',
        'title' => 'FEPO',
        'nav' => 'FEPO',
        'lead' => 'La progettazione e la costruzione degli stampi progressivi e degli stampi per la deformazione a freddo di ARGENTO GROUP.',
        'meta_title' => 'FEPO: progettazione e costruzione di stampi | ARGENTO GROUP',
        'meta_description' => 'FEPO progetta e costruisce gli stampi progressivi e gli stampi per la deformazione a freddo di ARGENTO GROUP: layout del nastro, progettazione 3D, costruzione e prova.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'fepo',
                'body' => "FEPO progetta e costruisce gli stampi progressivi e gli altri stampi per la deformazione a freddo con cui si producono i pezzi del gruppo. Per ogni nuovo pezzo il percorso è lo stesso: analisi del pezzo, disposizione sul nastro, progettazione 3D dello stampo, costruzione, prova e correzioni, fino al lotto di prova approvato dal cliente.\n\nGli stampi FEPO lavorano a freddo per taglio, foratura, piegatura e imbutitura. Non sono stampi per l’iniezione di materie plastiche né stampi di fonderia.",
            ]],
            ['cta', [
                'heading' => 'Le serve un nuovo stampo?',
                'text' => 'Partiamo dal disegno, dal modello 3D o da un pezzo esistente.',
                'button_label' => 'Richieda la progettazione',
                'button_url' => '{page:solicita-oferta}?proces=proiectare_stante&intrare=proiectare#formular',
                'secondary_label' => 'Progettazione e costruzione di stampi',
                'secondary_url' => '{tech:proiectare_stante}',
            ]],
        ],
    ],

    'elgarom' => [
        'template' => 'standard',
        'title' => 'ELGAROM',
        'nav' => 'ELGAROM',
        'lead' => 'La linea di zincatura elettrolitica di ARGENTO GROUP, a Târgu Mureș.',
        'meta_title' => 'ELGAROM: zincatura elettrolitica, Târgu Mureș | ARGENTO GROUP',
        'meta_description' => 'ELGAROM, l’azienda di zincatura di ARGENTO GROUP: zincatura elettrolitica debolmente acida a telaio e a rotobarile, passivazione e laboratorio chimico a Târgu Mureș.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'elgarom',
                'body' => "ELGAROM gestisce la linea di zincatura elettrolitica del gruppo. Il processo è debolmente acido: i pezzi grandi o sensibili agli urti vengono zincati a telaio, quelli piccoli alla rinfusa, a rotobarile. Seguono la passivazione e, per i pezzi piccoli e su richiesta, il top coat. I bagni vengono analizzati nel laboratorio chimico della linea.\n\nLa zincatura si può ordinare anche separatamente, per pezzi prodotti altrove: una richiesta di sola zincatura arriva direttamente a ELGAROM e non comporta l’ordine del pezzo.\n\nLa linea è stata progettata e costruita insieme a partner europei. Le acque di risciacquo vengono trattate prima dello scarico, per rimuovere le sostanze chimiche dannose per l’ambiente.",
            ]],
            ['cta', [
                'heading' => 'Ha pezzi da zincare?',
                'text' => 'Ci invii il disegno o una foto del pezzo, con materiale e quantità.',
                'button_label' => 'Richieda un’offerta di zincatura',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Guida: specificare la zincatura',
                'secondary_url' => '{page:ghid-zincare}',
            ]],
        ],
    ],

    'capacitati' => [
        'template' => 'capabilities',
        'title' => 'Capacità e macchinari',
        'nav' => 'Capacità',
        'lead' => 'Che cosa possiamo realizzare ed entro quali limiti. Ogni valore riportato qui proviene dal registro interno delle affermazioni tecniche, con fonte, responsabile e data di revisione.',
        'meta_title' => 'Capacità e macchinari | ARGENTO GROUP',
        'meta_description' => 'I limiti confermati per la tranciatura con stampo progressivo e la zincatura elettrolitica, i processi di ciascuna azienda di ARGENTO GROUP e l’elenco dei macchinari.',
        'sections' => [
            ['claims_table', [
                'heading' => 'Limiti confermati',
                'intro' => 'I valori compaiono solo dopo la loro approvazione nel registro. Per un pezzo al limite, ci invii il disegno: verifichiamo sulla macchina specifica.',
                'items' => [
                    ['label' => 'Forza delle presse per la tranciatura con stampo progressivo', 'claim' => 'stantare.prese'],
                    ['label' => 'Ingombro massimo per la zincatura a telaio (L × l × h)', 'claim' => 'zincare.gabarit'],
                    ['label' => 'Carico massimo nel rotobarile', 'claim' => 'zincare.tambur'],
                ],
            ]],
            ['process_matrix', [
                'heading' => 'I processi di ciascuna azienda',
                'intro' => 'Chi esegue ogni processo e chi vi collabora.',
            ]],
            ['machines', [
                'heading' => 'Macchinari',
                'intro' => '',
                'empty' => 'L’elenco dei macchinari, con costruttore, modello e capacità, sarà pubblicato dopo il loro inventario. Fino ad allora, confermiamo nell’offerta tecnica la macchina adatta a ogni pezzo.',
            ]],
            ['cta', [
                'heading' => 'Il Suo pezzo è al limite?',
                'text' => 'Ci invii il disegno: lo verifichiamo sulla macchina specifica prima dell’offerta.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Tecnologie',
                'secondary_url' => '{page:tehnologii}',
            ]],
        ],
    ],

    'piese' => [
        'template' => 'standard',
        'title' => 'Pezzi e applicazioni',
        'nav' => 'Pezzi',
        'lead' => 'Prodotti propri in lamiera zincata e pezzi realizzati su commessa, a partire dal Suo disegno.',
        'meta_title' => 'Componenti metallici e applicazioni | ARGENTO GROUP',
        'meta_description' => 'Supporti per pilastri a U e angolari in lamiera zincata, oltre a pezzi su commessa: tranciati, piegati, imbutiti, lavorati CNC e zincati elettroliticamente.',
        'sections' => [
            ['cards', [
                'heading' => 'Prodotti a catalogo',
                'intro' => 'Elementi di fissaggio in lamiera d’acciaio, zincati elettroliticamente.',
                'items' => [
                    ['title' => 'Supporti per pilastri', 'text' => 'Supporti a U per pilastri e travi in legno: con o senza tondino, spessori di 4 e 5 mm.', 'url' => '{page:papuci-de-reazem}', 'label' => 'Scheda tecnica', 'image' => 'papuc-de-reazem-tija.jpg'],
                    ['title' => 'Angolare metallico', 'text' => 'Pezzo con due ali ad angolo retto, per rinforzare e proteggere le giunzioni d’angolo.', 'url' => '{page:coltar-metalic}', 'label' => 'Dettagli', 'image' => 'coltar-metalic.jpg'],
                    ['title' => 'Staffaggi per pannelli fotovoltaici', 'text' => 'Ganci per tegole, fissaggi per tetti piani e staffe per coperture in lamiera, tranciati e zincati.', 'url' => '{page:fixari-fotovoltaice}', 'label' => 'Dettagli', 'image' => 'fixare-fv-carlig-tigla.jpg'],
                ],
            ]],
            ['cards', [
                'heading' => 'Pezzi su commessa',
                'intro' => 'Partiamo dal disegno o dal modello 3D del pezzo. Il processo si sceglie in base a geometria, materiale e volume annuo.',
                'items' => [
                    ['title' => 'Pezzi tranciati da nastro', 'text' => 'Pezzi in lamiera con tagli, fori e pieghe, completati nello stesso stampo progressivo.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Tranciatura con stampo progressivo', 'illus' => 'strip-layout'],
                    ['title' => 'Pezzi piegati e imbutiti', 'text' => 'Pezzi in lamiera con bordi piegati, cavità e nervature, consegnati come componenti finiti.', 'url' => '{tech:productie_piese}', 'label' => 'Produzione di componenti metallici', 'illus' => 'icon-press'],
                    ['title' => 'Pezzi torniti e fresati', 'text' => 'Boccole, alberi, flange e pezzi prismatici, compresi componenti per stampi.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'Lavorazioni CNC', 'illus' => 'cnc-lathe'],
                    ['title' => 'Contorni in elettroerosione', 'text' => 'Contorni e cavità in materiali duri, dove l’utensile da taglio non arriva.', 'url' => '{tech:electroeroziune}', 'label' => 'Elettroerosione', 'illus' => 'edm-wire'],
                    ['title' => 'Zincatura di pezzi esistenti', 'text' => 'Zincatura elettrolitica per pezzi prodotti nel gruppo o forniti da Lei.', 'url' => '{tech:zincare_electrolitica}', 'label' => 'Zincatura elettrolitica', 'illus' => 'icon-bath'],
                    ['title' => 'Stampi per il Suo pezzo', 'text' => 'Progettazione e costruzione dello stampo, dalla disposizione sul nastro al lotto di prova.', 'url' => '{tech:proiectare_stante}', 'label' => 'Progettazione stampi', 'illus' => 'icon-die'],
                ],
            ]],
            ['cta', [
                'heading' => 'Il Suo pezzo non compare qui?',
                'text' => 'L’elenco non è esaustivo. Ci invii il disegno e Le diciamo come possiamo produrlo.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Settori',
                'secondary_url' => '{page:industrii}',
            ]],
        ],
    ],

    'papuci-de-reazem' => [
        'template' => 'standard',
        'title' => 'Supporti per pilastri',
        'nav' => 'Supporti per pilastri',
        'lead' => 'Supporti a U in lamiera d’acciaio zincata elettroliticamente, per il fissaggio di pilastri e travi in legno. Cinque serie, con o senza tondino, negli spessori di 4 e 5 mm.',
        'meta_title' => 'Supporti per pilastri a U in acciaio zincato | ARGENTO GROUP',
        'meta_description' => 'Supporti per pilastri a U, con o senza tondino, in acciaio zincato elettroliticamente: codici articolo, quote A, B, C, spessori e fori di fissaggio.',
        'sections' => [
            ['intro', [
                'heading' => 'Che cosa sono e dove si usano',
                'body' => "Il supporto per pilastri accoglie l’estremità di un pilastro o di una trave in legno e la fissa alla fondazione o a un altro elemento in legno.\n\n- **Campo di applicazione:** giunzioni angolari non strutturali, pilastri, rinforzo delle giunzioni, mobili.\n- **Materiale di base:** legno massiccio, compensato o legno lamellare.\n- **Fissaggio nel legno:** chiodi di ancoraggio Ø10 × 80 mm.\n- **Materiale e finitura:** acciaio, zincato elettroliticamente.",
                'image' => 'papuc-de-reazem-placa.jpg',
                'image_side' => 'right',
            ]],
            ['spec_table', [
                'heading' => 'Forma a U con base, spessore 4 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Codice articolo|A (mm)|B (mm)|C (mm)|Spessore (mm)|Fori ala A|Ø ala A (mm)|Fori ala B|Ø ala B (mm)',
                'rows' => "71217|101|60|102|4|2/1|Ø11 / asola 12 × 25|6/6|Ø6 / Ø11\n71218|121|60|102|4|2/1|Ø11 / asola 12 × 25|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Forma a U con base, spessore 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Codice articolo|A (mm)|B (mm)|C (mm)|Spessore (mm)|Fori ala A|Ø ala A (mm)|Fori ala B|Ø ala B (mm)',
                'rows' => "71286|71|60|125|5|2/1|Ø11 / asola 12 × 25|6/6|Ø6,5 / Ø11\n71287|81|60|125|5|2/1|Ø11 / asola 12 × 25|6/6|Ø6,5 / Ø11\n71288|91|60|125|5|2/1|Ø11 / asola 12 × 25|6/6|Ø6,5 / Ø11\n71289|101|60|125|5|2/1|Ø11 / asola 12 × 25|6/6|Ø6,5 / Ø11\n71290|121|60|125|5|2/1|Ø11 / asola 12 × 25|6/6|Ø6,5 / Ø11\n71400 700|141|60|125|5|2/1|Ø11 / asola 12 × 25|6/6|Ø6,5 / Ø11\n71324 150|151|60|125|5|2/1|Ø11 / asola 12 × 25|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Forma a U con tondino, spessore 4 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Codice articolo|A (mm)|B (mm)|C (mm)|Spessore (mm)|Fori ala B|Ø ala B (mm)',
                'rows' => "71315|81|60|102|4|6/6|Ø6 / Ø11\n71316|91|60|102|4|6/6|Ø6 / Ø11\n71317|101|60|102|4|6/6|Ø6 / Ø11\n71318|121|60|102|4|6/6|Ø6 / Ø11\n71320|141|60|102|4|6/6|Ø6 / Ø11\n71321 150|151|60|102|4|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Forma a U con tondino, spessore 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Codice articolo|A (mm)|B (mm)|C (mm)|Spessore (mm)|Fori ala A|Ø ala A (mm)|Fori ala B|Ø ala B (mm)',
                'rows' => "71296|91|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71297|101|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71298|121|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71300|141|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71322 150|151|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'Forma a U con tondino e piastra di base, spessore 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Codice articolo|A (mm)|B (mm)|C (mm)|Spessore (mm)|Fori ala B|Ø ala B (mm)',
                'rows' => "71517|101|60|102|5|6|Ø11\n71518|121|60|102|5|6|Ø11\n71520|141|60|102|5|6|Ø11\n71521|151|60|102|5|6|Ø11",
                'note' => 'A – apertura interna tra le ali; B – larghezza delle ali; C – altezza delle ali. I codici articolo sono quelli del catalogo ARGENTO GROUP.',
            ]],
            ['features', [
                'heading' => 'Perché la zincatura elettrolitica',
                'intro' => '',
                'items' => [
                    ['title' => 'Aspetto uniforme', 'text' => 'Lo strato elettrolitico è sottile e liscio, adatto agli elementi che restano a vista.'],
                    ['title' => 'Spessore controllato', 'text' => 'Lo spessore dello strato di zinco si regola tramite i parametri di processo, in base all’ambiente in cui viene montato il pezzo.'],
                    ['title' => 'Finitura eseguita nel gruppo', 'text' => 'La zincatura viene eseguita sulla linea ARGENTO GROUP di Târgu Mureș, quindi serie e finitura si pianificano insieme.'],
                ],
            ]],
            ['text', [
                'heading' => 'Sistemi espositivi',
                'body' => 'Per i punti vendita, i supporti per pilastri sono forniti anche su sistemi espositivi attrezzati, in due larghezze standard: 700 mm e 1000 mm. Il sistema si monta facilmente e si adatta alla gamma di prodotti del negozio.',
            ]],
            ['cta', [
                'heading' => 'Richieda un’offerta per i supporti per pilastri',
                'text' => 'Ci indichi i codici articolo, le quantità e il paese di consegna.',
                'button_label' => 'Richieda un’offerta',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese#formular',
                'secondary_label' => 'Tutti i pezzi',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'coltar-metalic' => [
        'template' => 'standard',
        'title' => 'Angolare metallico',
        'nav' => 'Angolare metallico',
        'lead' => 'Pezzo in lamiera con due ali ad angolo retto, usato per rinforzare e proteggere le giunzioni d’angolo.',
        'meta_title' => 'Angolare metallico forato in lamiera zincata | ARGENTO GROUP',
        'meta_description' => 'Angolari metallici forati per giunzioni d’angolo in legno e metallo: tranciati da nastro, zincati elettroliticamente, anche in varianti su commessa a disegno.',
        'sections' => [
            ['intro', [
                'heading' => 'Utilizzo',
                'body' => "L’angolare metallico forato collega due elementi disposti ad angolo retto, soprattutto nelle costruzioni in legno: travi, puntoni, pilastri, scaffali e mobili. I fori su entrambe le ali permettono il fissaggio con chiodi o viti.\n\nDimensioni, spessore e disposizione dei fori si definiscono in base all’applicazione. Per una serie dedicata, ci invii il disegno o le quote principali e il volume annuo.",
                'image' => 'coltar-metalic.jpg',
                'image_side' => 'right',
            ]],
            ['features', [
                'heading' => 'Come si produce',
                'intro' => '',
                'items' => [
                    ['title' => 'Tranciato da nastro', 'text' => 'Contorno, fori e piega possono essere eseguiti nello stesso stampo progressivo, a ogni corsa della pressa.'],
                    ['title' => 'Zincato elettroliticamente', 'text' => 'Protezione dalla corrosione e aspetto uniforme, sulla linea di zincatura del gruppo.'],
                    ['title' => 'Varianti su commessa', 'text' => 'Ali uguali o disuguali, spessori e fori secondo il Suo disegno.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Le servono angolari in serie?',
                'text' => 'Ci invii il disegno o le quote principali, il materiale e il volume annuo.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Supporti per pilastri',
                'secondary_url' => '{page:papuci-de-reazem}',
            ]],
        ],
    ],

    'fixari-fotovoltaice' => [
        'template' => 'standard',
        'title' => 'Staffaggi per pannelli fotovoltaici',
        'nav' => 'Staffaggi fotovoltaico',
        'lead' => 'Ganci per tegole, fissaggi per tetti piani e staffe per coperture in lamiera, tranciati in acciaio e zincati elettroliticamente nel gruppo.',
        'meta_title' => 'Staffaggi per pannelli fotovoltaici | ARGENTO GROUP',
        'meta_description' => 'Ganci per tegole, fissaggi per tetti piani e staffe per coperture in lamiera per pannelli fotovoltaici, tranciati in acciaio e zincati elettroliticamente nel gruppo.',
        'sections' => [
            ['text', [
                'heading' => 'Cosa comprende la gamma',
                'body' => "- **Gancio regolabile per tegole universali**\n- **Gancio fisso per tegole universali**\n- **Fissaggi per tetti piani**\n- **Staffa per coperture in lamiera**\n\nI pezzi sono tranciati da nastro d’acciaio e zincati elettroliticamente sulla linea del gruppo. Dimensioni, spessore e fori si definiscono in base al sistema di montaggio e al tipo di tetto. Per una serie propria, inviateci il disegno o un pezzo di riferimento.",
            ]],
            ['gallery', [
                'heading' => 'Esempi dalla produzione',
                'intro' => '',
                'images' => ['fixare-fv-carlig-tigla.jpg', 'fixare-fv-carlig-profil.jpg', 'fixare-fv-prindere-panou.jpg', 'fixare-fv-prindere-profil.jpg'],
            ]],
            ['cta', [
                'heading' => 'Vi servono staffaggi in serie?',
                'text' => 'Inviate il disegno o un pezzo di riferimento, il materiale e il volume annuo.',
                'button_label' => 'Invia il disegno',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese&intrare=desen#formular',
                'secondary_label' => 'Tutti i pezzi',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'industrii' => [
        'template' => 'industries',
        'title' => 'Settori',
        'nav' => 'Settori',
        'lead' => 'I settori a cui ci rivolgiamo con tranciatura, lavorazioni e zincatura. L’esperienza dimostrata la presentiamo a parte, in progetti documentati.',
        'meta_title' => 'Settori: automotive, edilizia, agricoltura, elettrico | ARGENTO GROUP',
        'meta_description' => 'Componenti metallici tranciati, lavorati e zincati per l’industria automobilistica, l’edilizia, le macchine agricole e le apparecchiature elettriche.',
        'sections' => [
            ['cards', [
                'heading' => 'Settori di riferimento',
                'intro' => '',
                'claim' => 'stantare.sectoare-vizate',
                'items' => [
                    ['title' => 'Industria automobilistica', 'text' => 'Staffe, clip, mensole e altri pezzi tranciati da nastro, in serie stabili per più anni. Il lotto di prova viene approvato prima della serie.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Tranciatura con stampo progressivo', 'illus' => 'icon-auto'],
                    ['title' => 'Edilizia', 'text' => 'Elementi di fissaggio in lamiera zincata per strutture in legno e metallo, come i supporti per pilastri e gli angolari.', 'url' => '{page:piese}', 'label' => 'Pezzi e applicazioni', 'illus' => 'icon-build'],
                    ['title' => 'Macchine agricole', 'text' => 'Pezzi in lamiera piegati o imbutiti e pezzi lavorati per asportazione di truciolo, zincati per l’impiego all’esterno.', 'url' => '{tech:productie_piese}', 'label' => 'Produzione di componenti metallici', 'illus' => 'icon-agri'],
                    ['title' => 'Apparecchiature elettriche', 'text' => 'Contatti, fascette, supporti e involucri in lamiera, con fori ravvicinati e quote ripetibili da un pezzo all’altro.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Tranciatura con stampo progressivo', 'illus' => 'icon-electric'],
                    ['title' => 'Elettrodomestici', 'text' => 'Cerniere, pannelli, supporti e carter in lamiera per elettrodomestici, tranciati in serie e zincati quando serve.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Tranciatura con stampo progressivo', 'illus' => 'icon-press'],
                    ['title' => 'Impianti industriali e petrolchimico', 'text' => 'Pezzi torniti, fresati e lavorati per elettroerosione per macchine, impianti e attrezzature industriali, anche per il settore petrolchimico.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'Lavorazioni CNC', 'illus' => 'icon-die'],
                ],
                'note' => 'Questi sono i settori a cui ci rivolgiamo commercialmente, non un elenco di clienti. I progetti realizzati compaiono nella pagina [Progetti]({page:proiecte}), solo con il consenso dei clienti.',
            ]],
            ['steps', [
                'heading' => 'Cosa ci serve per ogni richiesta, in qualsiasi settore',
                'intro' => '',
                'items' => [
                    ['title' => 'Il volume', 'text' => 'La quantità annua stimata, la dimensione del lotto e la durata del progetto.'],
                    ['title' => 'Il materiale', 'text' => 'Qualità, norma e spessore della lamiera o della barra.'],
                    ['title' => 'Le quote critiche', 'text' => 'Le quote che contano al montaggio e le relative tolleranze.'],
                    ['title' => 'La finitura', 'text' => 'Zincatura, passivazione o altro trattamento e l’ambiente in cui lavora il pezzo.'],
                    ['title' => 'La consegna', 'text' => 'Il paese di consegna e l’imballaggio richiesto.'],
                ],
                'note' => '',
            ]],
            ['cta', [
                'heading' => 'Lavora in un altro settore?',
                'text' => 'Conta il pezzo, non l’etichetta del settore. Ci invii il disegno.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guida: preparare il disegno',
                'secondary_url' => '{page:ghid-desen}',
            ]],
        ],
    ],

    'proiecte' => [
        'template' => 'projects',
        'title' => 'Progetti',
        'nav' => 'Progetti',
        'lead' => 'Casi di studio con requisito, soluzione e risultato. Pubblichiamo un progetto solo con il consenso del cliente.',
        'meta_title' => 'Progetti e casi di studio | ARGENTO GROUP',
        'meta_description' => 'Casi di studio ARGENTO GROUP: requisito, materiale, geometria, soluzione, finitura, controllo e risultato di ogni pezzo, pubblicati con il consenso del cliente.',
        'sections' => [
            ['steps', [
                'heading' => 'Cosa comprende ogni progetto documentato',
                'intro' => '',
                'items' => [
                    ['title' => 'Il requisito', 'text' => 'Che cosa doveva fare il pezzo e quali vincoli aveva il progetto.'],
                    ['title' => 'Il materiale', 'text' => 'Qualità e spessore del materiale e motivo della scelta.'],
                    ['title' => 'La geometria', 'text' => 'Le forme che hanno determinato il processo: pieghe, imbutiture, fori, quote critiche.'],
                    ['title' => 'La soluzione', 'text' => 'Il processo e lo stampo scelti, e perché.'],
                    ['title' => 'La finitura', 'text' => 'Il rivestimento applicato e il requisito di resistenza alla corrosione.'],
                    ['title' => 'Il controllo', 'text' => 'Come è stato verificato il pezzo: lotto di prova, quote misurate, spessore dello strato.'],
                    ['title' => 'Il risultato', 'text' => 'Che cosa è stato consegnato e che cosa ha ottenuto il cliente.'],
                ],
                'note' => '',
            ]],
            ['projects', [
                'heading' => 'Progetti pubblicati',
                'intro' => '',
                'empty' => 'I primi casi di studio sono in preparazione, insieme ai clienti che li approvano. Nel frattempo, su richiesta, possiamo presentarLe pezzi simili al Suo.',
            ]],
            ['cta', [
                'heading' => 'Ha un pezzo simile?',
                'text' => 'Ci invii il disegno e Le diciamo quale soluzione useremmo.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Pezzi e applicazioni',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'calitate' => [
        'template' => 'quality',
        'title' => 'Qualità e certificazioni',
        'nav' => 'Qualità',
        'lead' => 'Sistemi di gestione certificati, lotto di prova approvato prima della serie e laboratorio chimico per la linea di zincatura.',
        'meta_title' => 'Qualità e certificazioni ISO | ARGENTO GROUP',
        'meta_description' => 'Certificazioni ISO 9001, ISO 14001 e ISO 45001 di Grup Simex, lotto di prova approvato dal cliente prima della serie e laboratorio chimico per la zincatura.',
        'sections' => [
            ['certificates', [
                'heading' => 'Certificazioni',
                'intro' => '',
                'claim' => 'grup.iso',
                'holder' => 'GRUP SIMEX SRL',
                'issuer' => 'SYSTEMA România',
                'items' => [
                    ['standard' => 'ISO 9001', 'title' => 'Sistema di gestione per la qualità'],
                    ['standard' => 'ISO 14001', 'title' => 'Sistema di gestione ambientale'],
                    ['standard' => 'ISO 45001', 'title' => 'Sistema di gestione per la salute e sicurezza sul lavoro'],
                ],
                'note' => 'Una copia dei certificati, con campo di applicazione e validità, viene inviata su richiesta, nell’ambito della qualifica del fornitore.',
            ]],
            ['steps', [
                'heading' => 'Come verifichiamo il pezzo',
                'intro' => '',
                'items' => [
                    ['title' => 'Analisi del disegno', 'text' => 'Quote critiche, tolleranze e finitura vengono definite con Lei prima dell’offerta.'],
                    ['title' => 'Prova dello stampo', 'text' => 'I primi pezzi dello stampo vengono misurati e lo stampo viene corretto finché le quote rientrano nelle tolleranze.'],
                    ['title' => 'Il lotto di prova', 'text' => 'Ogni nuovo pezzo passa per un lotto di prova inviato per approvazione. La serie parte dopo la Sua approvazione.'],
                    ['title' => 'Controllo in serie', 'text' => 'Le quote critiche vengono verificate durante la serie, con la frequenza concordata con Lei.'],
                    ['title' => 'Controllo della zincatura', 'text' => 'I bagni vengono analizzati nel laboratorio chimico e lo spessore dello strato di zinco depositato viene determinato in laboratorio.'],
                ],
                'note' => '',
            ]],
            ['intro', [
                'heading' => 'Il laboratorio chimico della linea di zincatura',
                'body' => 'Le concentrazioni dei bagni attivi vengono analizzate periodicamente nel laboratorio della linea di zincatura di Târgu Mureș e i parametri di processo sono monitorati elettronicamente. Così lo strato di zinco resta costante da un lotto all’altro.',
                'image' => 'laborator-chimic.jpg',
                'image_side' => 'left',
            ]],
            ['documents', [
                'heading' => 'Documenti',
                'intro' => '',
                'category' => 'certificat',
            ]],
            ['cta', [
                'heading' => 'Sta qualificando un nuovo fornitore?',
                'text' => 'Ci dica quali documenti richiede la Sua procedura di acquisto.',
                'button_label' => 'Ci scriva',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Richieda un’offerta',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'resurse' => [
        'template' => 'standard',
        'title' => 'Risorse tecniche',
        'nav' => 'Risorse',
        'lead' => 'Guide per responsabili acquisti e ingegneri e glossario delle operazioni di deformazione a freddo.',
        'meta_title' => 'Risorse tecniche: guide e glossario | ARGENTO GROUP',
        'meta_description' => 'Guide sulla scelta tra tranciatura e laser, sulla preparazione del disegno, sul costo dello stampo e sulla zincatura, più il glossario dello stampaggio a freddo.',
        'sections' => [
            ['cards', [
                'heading' => 'Guide',
                'intro' => 'Risposte alle domande che riceviamo più spesso prima di un’offerta.',
                'items' => [
                    ['title' => 'Tranciatura o taglio laser?', 'text' => 'Volume, geometria e il momento giusto per uno stampo dedicato.', 'url' => '{page:ghid-stantare-laser}', 'label' => 'Legga la guida', 'illus' => 'laser-stamp'],
                    ['title' => 'Preparare il disegno per l’offerta', 'text' => 'Quali file e quali dati inviare per ricevere l’offerta rapidamente.', 'url' => '{page:ghid-desen}', 'label' => 'Legga la guida', 'illus' => 'drawing'],
                    ['title' => 'Il costo dello stampo rispetto alla serie', 'text' => 'Come si ammortizza lo stampo e da quale volume diventa più conveniente.', 'url' => '{page:ghid-cost-stanta}', 'label' => 'Legga la guida', 'illus' => 'cost-curve'],
                    ['title' => 'Specificare la zincatura', 'text' => 'Spessore dello strato, passivazione e pezzi che richiedono attenzione.', 'url' => '{page:ghid-zincare}', 'label' => 'Legga la guida', 'illus' => 'zinc-layer'],
                ],
            ]],
            ['glossary', [
                'heading' => 'Glossario',
                'intro' => 'Le operazioni di stampaggio a freddo e i termini usati nelle nostre offerte.',
                'items' => [
                    ['term' => 'Stampo progressivo', 'text' => 'Stampo per la deformazione a freddo con più stazioni. Il nastro avanza di un passo a ogni corsa della pressa e il pezzo viene completato nell’ultima stazione.'],
                    ['term' => 'Passo (avanzamento)', 'text' => 'La distanza di cui avanza il nastro tra due corse della pressa.'],
                    ['term' => 'Nastro', 'text' => 'Lamiera tagliata alla larghezza necessaria, da cui si tranciano i pezzi.'],
                    ['term' => 'Pilota', 'text' => 'Elemento che centra il nastro in ogni stazione prima che lo stampo lavori.'],
                    ['term' => 'Punzone', 'text' => 'La parte attiva dello stampo che penetra nel materiale e lo taglia o lo deforma.'],
                    ['term' => 'Matrice', 'text' => 'La piastra con le aperture di taglio in cui entrano i punzoni.'],
                    ['term' => 'Piastra spogliatrice (premilamiera)', 'text' => 'La piastra che stacca il nastro dai punzoni dopo ogni corsa.'],
                    ['term' => 'Gioco di taglio', 'text' => 'La distanza tra punzone e matrice. Influisce sulla bava e sulla durata dello stampo.'],
                    ['term' => 'Bava', 'text' => 'Il bordo di materiale che resta sul contorno tagliato.'],
                    ['term' => 'Cesoiatura', 'text' => 'Separazione del materiale lungo un contorno aperto, con due taglienti accoppiati.'],
                    ['term' => 'Troncatura', 'text' => 'Taglio lungo un contorno aperto, trasversale alla lunghezza del nastro.'],
                    ['term' => 'Tranciatura del contorno', 'text' => 'Taglio lungo un contorno chiuso, con cui il pezzo si separa completamente dal nastro.'],
                    ['term' => 'Punzonatura (foratura)', 'text' => 'Taglio lungo un contorno chiuso, in cui la parte separata è sfrido.'],
                    ['term' => 'Intaglio (incisione)', 'text' => 'Taglio lungo un contorno aperto, senza separare completamente il materiale.'],
                    ['term' => 'Rifilatura', 'text' => 'Rimozione del materiale in eccesso dal bordo dei pezzi imbutiti.'],
                    ['term' => 'Piegatura', 'text' => 'Modifica della forma del semilavorato senza asportazione di materiale.'],
                    ['term' => 'Curvatura', 'text' => 'Piegatura della lamiera o del nastro in forma cilindrica o conica.'],
                    ['term' => 'Arricciatura (bordatura)', 'text' => 'Piegatura circolare del bordo di un semilavorato.'],
                    ['term' => 'Imbutitura', 'text' => 'Trasformazione di un semilavorato piano in un pezzo cavo, o approfondimento di un pezzo cavo.'],
                    ['term' => 'Flangiatura (colletto)', 'text' => 'Formazione di un colletto o di una flangia attorno a un foro o lungo un bordo.'],
                    ['term' => 'Goffratura (nervatura)', 'text' => 'Deformazione di poca profondità per nervature di irrigidimento, scritte o marcature.'],
                    ['term' => 'Aggraffatura', 'text' => 'Unione di due lamiere mediante pieghe parallele al bordo.'],
                    ['term' => 'Rivettatura', 'text' => 'Unione dei pezzi mediante deformazione di rivetti o del colletto di uno dei pezzi.'],
                    ['term' => 'Stampo di tranciatura e stampo di formatura', 'text' => 'Nella pratica attuale lo stampo di tranciatura esegue solo operazioni di taglio, quello di formatura almeno un’operazione di deformazione plastica. Entrambi lavorano a freddo, in pressa, e non sono stampi a iniezione o per fusione.'],
                    ['term' => 'Imbutitura a freddo e a caldo', 'text' => 'A freddo, senza riscaldare il semilavorato, per lamiere sottili. A caldo, con riscaldamento preventivo, per grandi spessori o materiali duri e forme semplici.'],
                    ['term' => 'Rasatura', 'text' => 'Taglio del sovrametallo lungo il contorno del pezzo, per la quota finale e un bordo pulito.'],
                    ['term' => 'Giunzione a linguette', 'text' => 'Unione di due pezzi piegando uno sull’altro o incidendoli insieme.'],
                    ['term' => 'Coniatura', 'text' => 'Impressione di un profilo o di un disegno sulla superficie del pezzo per deformazione plastica tra punzone e matrice, come per monete e medaglie.'],
                    ['term' => 'Lotto di prova (campionatura)', 'text' => 'I primi pezzi ottenuti con il nuovo stampo, inviati al cliente per approvazione prima della serie.'],
                    ['term' => 'Zincatura elettrolitica', 'text' => 'Deposito di uno strato di zinco sul pezzo mediante elettrolisi, in un bagno di sali di zinco.'],
                    ['term' => 'Passivazione', 'text' => 'Trattamento di conversione dopo la zincatura, che rallenta la corrosione dello zinco e conferisce il colore finale.'],
                    ['term' => 'Rotobarile', 'text' => 'Contenitore rotante in cui i pezzi piccoli vengono zincati alla rinfusa.'],
                    ['term' => 'Telaio', 'text' => 'Supporto su cui i pezzi grandi o delicati vengono fissati singolarmente nel bagno.'],
                    ['term' => 'Infragilimento da idrogeno', 'text' => 'Perdita di tenacità degli acciai duri a causa dell’idrogeno assorbito durante il processo. Si previene con un trattamento termico dopo la zincatura.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Ha una domanda che non trova qui?',
                'text' => 'Ci scriva. Risponde un ingegnere.',
                'button_label' => 'Contatti',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Richieda un’offerta',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'ghid-stantare-laser' => [
        'template' => 'standard',
        'title' => 'Tranciatura o taglio laser?',
        'nav' => 'Tranciatura o laser',
        'lead' => 'Come scegliere tra taglio laser con piegatura su pressa piegatrice e tranciatura con stampo progressivo: volume, geometria, tolleranze e il momento giusto per uno stampo dedicato.',
        'meta_title' => 'Stampo progressivo o taglio laser? Guida | ARGENTO GROUP',
        'meta_description' => 'Quando conviene uno stampo progressivo e quando restare a taglio laser e piegatura: costo dello stampo, prezzo al pezzo, forme, tolleranze e tempo per il primo pezzo.',
        'sections' => [
            ['intro', [
                'heading' => 'In breve',
                'body' => "Il taglio laser non richiede uno stampo: il pezzo si può realizzare direttamente dal file DXF e una modifica al disegno significa solo un nuovo programma. La tranciatura con stampo progressivo richiede uno stampo dedicato, ma poi produce un pezzo finito a ogni corsa della pressa, con un’ottima ripetibilità.\n\nLa regola pratica: **il laser vince su prototipi, piccole serie e disegni ancora soggetti a modifiche; lo stampo vince quando il volume annuo è elevato e il disegno è stabile.** Il punto di pareggio dipende dal pezzo e si calcola, non si indovina.",
                'illus' => 'laser-stamp',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'I criteri decisivi',
                'body' => "| Criterio | Taglio laser e piegatura | Tranciatura con stampo progressivo |\n|---|---|---|\n| Costo dello stampo | Nessuno stampo dedicato | Stampo dedicato, ammortizzato sulla serie |\n| Prezzo al pezzo | Più alto; cresce con la lunghezza del contorno e il numero di pieghe | Basso; un pezzo a ogni corsa |\n| Tempo per il primo pezzo | Giorni | Settimane, per progettare e costruire lo stampo |\n| Modifiche al disegno | Semplici: si cambia il programma | Richiedono la modifica dello stampo |\n| Forme | Contorni complessi; pieghe su pressa piegatrice | Pieghe, imbutiture, nervature, goffrature e fori ravvicinati nello stesso stampo |\n| Bordo | Nessuna bava meccanica; zona termicamente alterata | Zona tranciata e zona di frattura; la bava si controlla con il gioco di taglio |\n| Ripetibilità | Buona; dipende da ogni piega | Ottima; la geometria è data dallo stampo |",
            ]],
            ['text', [
                'heading' => 'Quando conviene lo stampo',
                'body' => "- Il volume annuo è elevato e ricorrente – di solito decine di migliaia di pezzi all’anno, ma la soglia dipende dal pezzo.\n- Il disegno è stabile per più anni.\n- Il pezzo ha forme di deformazione – imbutiture, nervature, goffrature – difficili da ottenere su pressa piegatrice.\n- Il prezzo al pezzo conta più dell’investimento iniziale.\n- Le quote devono essere identiche da un lotto all’altro.",
            ]],
            ['text', [
                'heading' => 'Quando restare al laser',
                'body' => "- Prototipi e preserie.\n- Volumi ridotti o ordini irregolari.\n- Il disegno sta ancora cambiando.\n- Pezzi grandi rispetto alle dimensioni di uno stampo, con contorno semplice e in pochi esemplari.",
            ]],
            ['text', [
                'heading' => 'Il percorso misto',
                'body' => "Un percorso frequente: la preserie si realizza con taglio laser e piegatura mentre il disegno viene validato; lo stampo progressivo si costruisce dopo il congelamento del disegno. È importante progettare il pezzo fin dall’inizio in modo che possa essere tranciato senza riprogettazione: raggi di piegatura realistici, distanze sufficienti tra fori e bordi, nessuno spigolo interno vivo.\n\nNell’offerta Le indichiamo il percorso che consigliamo e su che cosa si basa la raccomandazione. I costi si confrontano nella guida [Il costo dello stampo rispetto alla serie]({page:ghid-cost-stanta}).",
            ]],
            ['cta', [
                'heading' => 'Non sa quale processo è adatto?',
                'text' => 'Ci invii il disegno e il volume annuo. Le consigliamo il percorso e Le spieghiamo perché.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Tranciatura con stampo progressivo',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'ghid-desen' => [
        'template' => 'standard',
        'title' => 'Preparare il disegno per l’offerta',
        'nav' => 'Preparare il disegno',
        'lead' => 'Quali file e quali informazioni inviare per ricevere l’offerta rapidamente e senza domande aggiuntive.',
        'meta_title' => 'Come preparare il disegno per un’offerta | ARGENTO GROUP',
        'meta_description' => 'Cosa inviare per un’offerta di pezzi metallici: modello 3D STEP, disegno PDF, materiale, volumi, tolleranze, finitura e consegna. L’elenco usato dai nostri ingegneri.',
        'sections' => [
            ['intro', [
                'heading' => 'In breve',
                'body' => 'Un’offerta corretta per un pezzo metallico dipende da quattro elementi: geometria, materiale, volume e finitura. Se ne manca uno, l’offerta viene rinviata o si basa su ipotesi. L’elenco qui sotto è anche quello che verifica l’ingegnere che riceve la Sua richiesta.',
                'illus' => 'drawing',
                'image_side' => 'right',
            ]],
            ['steps', [
                'heading' => 'Cosa inviare',
                'intro' => '',
                'items' => [
                    ['title' => 'Il modello 3D', 'text' => 'STEP: la geometria esatta, su cui si misura direttamente. Per i pezzi in lamiera, dal modello si ricava anche lo sviluppo.'],
                    ['title' => 'Il disegno 2D', 'text' => 'PDF: quote, tolleranze e note che non si vedono nel modello. Se modello e disegno non coincidono, prevale il disegno.'],
                    ['title' => 'Lo sviluppo', 'text' => 'DXF, facoltativo, per i pezzi in lamiera. Lo verifichiamo comunque rispetto al modello.'],
                    ['title' => 'Il materiale', 'text' => 'Qualità e norma, ad esempio DC01 secondo EN 10130 o S355MC secondo EN 10149-2, spessore nominale ed eventuale rivestimento già presente sulla lamiera.'],
                    ['title' => 'I volumi', 'text' => 'Quantità annua stimata, dimensione del lotto e durata del progetto in anni. Da questi dati risulta se conviene uno stampo dedicato.'],
                    ['title' => 'La finitura', 'text' => 'Zincatura, passivazione o altro trattamento e l’ambiente in cui lavora il pezzo.'],
                    ['title' => 'La consegna', 'text' => 'Paese di consegna, resa e imballaggio richiesto.'],
                ],
                'note' => '',
            ]],
            ['text', [
                'heading' => 'Tolleranze: cosa conta',
                'body' => "- Indichi le **quote critiche**, quelle che contano al montaggio. Le altre possono seguire una tolleranza generale, ad esempio ISO 2768-m.\n- Tolleranze molto strette su tutto il pezzo aumentano il costo dello stampo e del controllo, senza un reale vantaggio.\n- Per i pezzi tranciati, precisi **il lato della bava**, se Le interessa.\n- Per i pezzi zincati, indichi se le quote valgono prima o dopo il rivestimento: lo strato di zinco aggiunge spessore su ogni faccia.",
            ]],
            ['text', [
                'heading' => 'Formati e riservatezza',
                'body' => 'Il modulo di offerta accetta file STEP, DXF e PDF. I file vengono usati solo per l’analisi tecnica e per l’offerta. Se il disegno non può essere inviato prima di un accordo di riservatezza, selezioni l’opzione nel modulo: firmiamo prima l’accordo, poi riceviamo il disegno.',
            ]],
            ['text', [
                'heading' => 'Non ha ancora un disegno?',
                'body' => 'Possiamo partire anche da uno schizzo quotato, da un pezzo campione o dalla descrizione della funzione. Nel modulo scelga l’opzione «Ho bisogno di progettazione» e un ingegnere La contatterà per i dettagli.',
            ]],
            ['cta', [
                'heading' => 'Ha tutto pronto?',
                'text' => 'Il modulo Le chiede esattamente i dati di questo elenco.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Ho bisogno di progettazione',
                'secondary_url' => '{page:solicita-oferta}?intrare=proiectare#formular',
            ]],
        ],
    ],

    'ghid-cost-stanta' => [
        'template' => 'standard',
        'title' => 'Il costo dello stampo rispetto alla serie',
        'nav' => 'Costo dello stampo',
        'lead' => 'Come si confronta uno stampo dedicato con il prezzo al pezzo e da quale volume la tranciatura con stampo progressivo diventa l’opzione più economica.',
        'meta_title' => 'Costo dello stampo rispetto alla serie: guida | ARGENTO GROUP',
        'meta_description' => 'Come calcolare il costo al pezzo con lo stampo ammortizzato e il volume di pareggio tra stampo progressivo e taglio laser. Formula, esempio e fattori di costo.',
        'sections' => [
            ['intro', [
                'heading' => 'In breve',
                'body' => 'Il costo di un pezzo tranciato ha due componenti: lo stampo, pagato una sola volta, e il prezzo al pezzo, pagato per ogni esemplare. Più la serie è grande, più la quota dello stampo su ogni pezzo diminuisce. Per questo il confronto corretto con un processo senza stampo (taglio laser, lavorazione meccanica) si fa sull’intera durata del progetto, non sul primo lotto.',
                'illus' => 'cost-curve',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'La formula',
                'body' => "**Costo al pezzo = prezzo al pezzo + costo dello stampo ÷ numero totale di pezzi**\n\nIl numero totale di pezzi è il volume annuo moltiplicato per la durata del progetto in anni. Due processi costano uguale al volume di pareggio:\n\n**Volume di pareggio = costo dello stampo ÷ (prezzo al pezzo senza stampo − prezzo al pezzo tranciato)**\n\nOltre questo volume conviene lo stampo; al di sotto, il processo senza stampo.",
            ]],
            ['text', [
                'heading' => 'Un esempio',
                'body' => "I valori sono illustrativi; non sono prezzi di ARGENTO GROUP.\n\n| | Taglio laser e piegatura | Tranciatura con stampo progressivo |\n|---|---|---|\n| Costo dello stampo | – | 12.000 € |\n| Prezzo al pezzo | 1,10 € | 0,20 € |\n| Volume: 20.000 pezzi/anno × 3 anni | 60.000 pezzi | 60.000 pezzi |\n| Costo al pezzo, stampo incluso | 1,10 € | 0,20 € + 12.000 € ÷ 60.000 = 0,40 € |\n| Costo totale del progetto | 66.000 € | 24.000 € |\n\nIl volume di pareggio è 12.000 € ÷ (1,10 € − 0,20 €) ≈ 13.300 pezzi. Con 60.000 pezzi, lo stampo fa risparmiare 42.000 €. Con 5.000 pezzi, il laser sarebbe stato più economico.",
            ]],
            ['features', [
                'heading' => 'Cosa influisce sul costo dello stampo',
                'intro' => '',
                'items' => [
                    ['title' => 'Il numero di stazioni', 'text' => 'Ogni operazione – punzonatura, piegatura, imbutitura – aggiunge una stazione allo stampo.'],
                    ['title' => 'Le dimensioni del pezzo', 'text' => 'Un nastro più largo richiede piastre più grandi e una pressa più grande.'],
                    ['title' => 'Il materiale', 'text' => 'Le lamiere dure o spesse usurano più rapidamente i punzoni e richiedono materiali migliori per gli elementi attivi.'],
                    ['title' => 'Le tolleranze', 'text' => 'Quote strette richiedono guide e controlli aggiuntivi nello stampo.'],
                    ['title' => 'Il volume totale', 'text' => 'Il numero di pezzi sull’intera durata del progetto determina la costruzione e i materiali dello stampo.'],
                ],
            ]],
            ['text', [
                'heading' => 'Come compare lo stampo nella nostra offerta',
                'body' => 'Nelle offerte ARGENTO GROUP, il costo dello stampo è una voce separata dal prezzo al pezzo, così può fare da sé il calcolo descritto sopra. Se non conosce ancora il volume, quotiamo su più scaglioni di quantità.',
            ]],
            ['cta', [
                'heading' => 'Vuole il calcolo per il Suo pezzo?',
                'text' => 'Ci invii il disegno, il volume annuo e la durata del progetto.',
                'button_label' => 'Invii il disegno',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guida: tranciatura o laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'ghid-zincare' => [
        'template' => 'standard',
        'title' => 'Specificare la zincatura elettrolitica',
        'nav' => 'Specificare la zincatura',
        'lead' => 'Cosa scrivere sul disegno o nell’ordine per la zincatura elettrolitica: spessore dello strato, passivazione, resistenza alla corrosione e pezzi che richiedono attenzione.',
        'meta_title' => 'Come specificare la zincatura elettrolitica | ARGENTO GROUP',
        'meta_description' => 'Spessore dello strato di zinco secondo ISO 2081, passivazioni senza Cr(VI), prova in nebbia salina, infragilimento da idrogeno e un esempio di indicazione a disegno.',
        'sections' => [
            ['intro', [
                'heading' => 'In breve',
                'body' => 'La zincatura elettrolitica deposita uno strato di zinco sottile e uniforme sui pezzi in acciaio. Una specifica completa ha tre elementi: **lo spessore dello strato**, **il tipo di passivazione** e, se necessario, **la sigillatura (top coat)**. La norma di riferimento per i pezzi in acciaio è ISO 2081; per gli elementi di collegamento filettati, ISO 4042.',
                'illus' => 'zinc-layer',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Lo spessore dello strato',
                'body' => "Lo spessore si sceglie in base all’ambiente in cui lavora il pezzo:\n\n| Ambiente di utilizzo | Spessore minimo indicativo |\n|---|---|\n| Interno asciutto | 5 µm |\n| Interno, con condensa occasionale | 8 µm |\n| Esterno, clima moderato | 12 µm |\n| Esterno aggressivo | 25 µm |\n\nI valori seguono le condizioni di servizio della ISO 2081 e sono indicativi; decidono le condizioni reali di utilizzo. Sul disegno, indichi lo spessore minimo sulle superfici significative.",
            ]],
            ['text', [
                'heading' => 'La passivazione',
                'body' => "Dopo la zincatura i pezzi vengono passivati. La passivazione rallenta la corrosione bianca dello zinco e conferisce il colore finale:\n\n- **trasparente (azzurrata)** – aspetto argentato, per interni;\n- **a strato spesso (iridescente)** – maggiore resistenza alla corrosione, tonalità iridescente;\n- **nera** – per l’aspetto, di solito con sigillatura.\n\nLe passivazioni attuali non contengono cromo esavalente (Cr VI), in conformità ai requisiti europei (RoHS, ELV, REACH). Le combinazioni disponibili sulla nostra linea le confermiamo in offerta.",
            ]],
            ['text', [
                'heading' => 'La resistenza alla corrosione',
                'body' => 'Se il requisito è espresso in ore di nebbia salina (ISO 9227, prova NSS), indichi il numero di ore fino alla comparsa della corrosione bianca e fino alla comparsa della ruggine rossa. La prova confronta i rivestimenti tra loro; non si traduce direttamente in anni di utilizzo reale.',
            ]],
            ['text', [
                'heading' => 'Pezzi che richiedono attenzione',
                'body' => "- **Acciai ad alta resistenza** (indicativamente oltre 1000 MPa o oltre 320 HV, comprese molle e pezzi temprati): esiste il rischio di infragilimento da idrogeno ed è necessario un trattamento termico di deidrogenazione dopo la zincatura. Ci indichi la durezza del pezzo.\n- **Filettature:** lo strato di zinco riduce il gioco della filettatura; le filettature si dimensionano tenendo conto del rivestimento.\n- **Cavità e fori ciechi:** all’interno lo zinco si deposita meno e la soluzione deve poter defluire.\n- **Pezzi piccoli, alla rinfusa:** si zincano a rotobarile; i pezzi grandi o sensibili agli urti, a telaio.\n- **Ingombro:** le dimensioni massime per la zincatura a telaio sono nella pagina [Capacità e macchinari]({page:capacitati}).",
            ]],
            ['text', [
                'heading' => 'Esempio di indicazione a disegno',
                'body' => "> Zincatura elettrolitica secondo ISO 2081, strato di zinco min. 8 µm sulle superfici significative, passivazione trasparente senza Cr(VI), senza sigillatura.\n\nUna nota come questa risponde a tutte le domande che faremmo prima dell’offerta.",
            ]],
            ['cta', [
                'heading' => 'Ha pezzi da zincare?',
                'text' => 'Le richieste di sola zincatura arrivano direttamente alla linea di zincatura e vengono quotate separatamente.',
                'button_label' => 'Richieda un’offerta di zincatura',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Zincatura elettrolitica',
                'secondary_url' => '{tech:zincare_electrolitica}',
            ]],
        ],
    ],
];
