<?php

/**
 * ARGENTO GROUP editorial pages, French translation of ro.php (same keys and order).
 * Non-translatable fields (template, company, claim, url, illus, image, standard, holder, issuer…) and
 * {page:…}/{tech:…} placeholders are kept exactly as in ro.php. To be reviewed by a native speaker.
 */
return [

    'tehnologii' => [
        'template' => 'standard',
        'title' => 'Technologies',
        'nav' => 'Technologies',
        'lead' => 'De la conception de l’outil à la pièce zinguée : les procédés qu’ARGENTO GROUP met en œuvre pour des composants métalliques de série.',
        'meta_title' => 'Technologies : découpage, usinage, zingage | ARGENTO GROUP',
        'meta_description' => 'Découpage en outil à suivre, conception et fabrication d’outils de presse, pièces métalliques, usinage CNC, électroérosion et zingage électrolytique, dans un seul groupe.',
        'sections' => [
            ['technologies', ['heading' => '', 'intro' => '']],
            ['features', [
                'heading' => 'Comment nous choisissons le procédé',
                'intro' => 'Nous ne partons pas de la machine, mais de la pièce. Trois questions déterminent le parcours :',
                'items' => [
                    ['title' => 'Quelle est la taille de la série ?', 'text' => 'Le volume annuel et la durée du projet montrent si un outil dédié se justifie ou si la pièce revient moins cher sans outil.'],
                    ['title' => 'Quelle est la forme de la pièce ?', 'text' => 'Les plis, emboutis, nervures et trous rapprochés se réalisent efficacement dans le même outil à suivre. Les pièces de révolution et les cavités précises relèvent de l’usinage par enlèvement de copeaux ou de l’électroérosion.'],
                    ['title' => 'Où la pièce travaille-t-elle ?', 'text' => 'L’environnement d’utilisation détermine la finition. Le zingage se prévoit dès le départ : l’encombrement, le mode d’accrochage et l’égouttage de la solution dépendent de la géométrie.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Vous ne savez pas quel procédé convient ?',
                'text' => 'Envoyez le plan et le volume annuel. Nous vous recommandons un parcours et vous expliquons pourquoi.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guide : découpage ou laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'grup' => [
        'template' => 'standard',
        'title' => 'Un seul partenaire pour tout le parcours de la pièce',
        'nav' => 'Groupe',
        'lead' => 'ARGENTO GROUP réunit trois sociétés du département de Mureș : Grup Simex, FEPO et ELGAROM. La conception de l’outil, la production de la pièce et le zingage sont réalisés au sein du même groupe, avec un seul interlocuteur.',
        'meta_title' => 'Le groupe : Grup Simex, FEPO et ELGAROM | ARGENTO GROUP',
        'meta_description' => 'ARGENTO GROUP réunit Grup Simex, FEPO et ELGAROM : conception d’outils de presse, découpage et usinage, zingage électrolytique. Une seule demande, un seul contact.',
        'sections' => [
            ['group_flow', [
                'heading' => 'Qui fait quoi',
                'intro' => 'Chaque pièce passe par les sociétés du groupe dans l’ordre du procédé. Pour vous, il n’y a qu’une seule demande et un seul interlocuteur.',
                'items' => [
                    ['company' => 'fepo', 'title' => 'Conçoit et fabrique l’outil', 'text' => 'Mise en bande, construction de l’outil, essais et corrections, pour chaque nouvelle pièce.'],
                    ['company' => 'grup-simex', 'title' => 'Découpe et usine', 'text' => 'Découpage en outil à suivre en série, tournage, fraisage et électroérosion.'],
                    ['company' => 'elgarom', 'title' => 'Zingue', 'text' => 'Zingage électrolytique faiblement acide, à l’attache ou au tonneau, avec passivation.'],
                ],
                'note' => 'La pièce finie vous est livrée.',
            ]],
            ['cards', [
                'heading' => 'Les sociétés du groupe',
                'intro' => '',
                'items' => [
                    ['title' => 'Grup Simex', 'text' => 'La société principale du groupe : découpage en outil à suivre, production de pièces, tournage, fraisage et électroérosion.', 'url' => '{page:grup-simex}', 'label' => 'Profil de la société', 'illus' => 'icon-press'],
                    ['title' => 'FEPO', 'text' => 'Conçoit et fabrique les outils à suivre et les outils de déformation à froid du groupe.', 'url' => '{page:fepo}', 'label' => 'Profil de la société', 'illus' => 'icon-die'],
                    ['title' => 'ELGAROM', 'text' => 'La ligne de zingage électrolytique du groupe, à Târgu Mureș, avec son propre laboratoire de chimie.', 'url' => '{page:elgarom}', 'label' => 'Profil de la société', 'illus' => 'icon-bath'],
                ],
            ]],
            ['cards', [
                'heading' => 'Direction',
                'intro' => 'Nous croyons que des produits et des services de qualité ne peuvent naître que de personnes de qualité.',
                'items' => [
                    ['title' => 'Narcis Pop', 'text' => 'Directeur général', 'image' => 'portret-narcis-pop.jpg'],
                    ['title' => 'Horațiu Abrudan', 'text' => 'Directeur technique de la production', 'image' => 'portret-horatiu-abrudan.jpg'],
                    ['title' => 'Dorin Boțog', 'text' => 'Directeur commercial', 'image' => 'portret-dorin-botog.jpg'],
                ],
            ]],
            ['features', [
                'heading' => 'Comment nous travaillons avec vous',
                'intro' => '',
                'items' => [
                    ['title' => 'Une seule demande', 'text' => 'Envoyez le plan une seule fois. La demande parvient à la société responsable du procédé principal ; les autres interviennent en interne.'],
                    ['title' => 'Une réponse technique complète', 'text' => 'L’outil, la production et la finition sont étudiés ensemble, et non l’un après l’autre, et le devis les couvre tous.'],
                    ['title' => 'Des valeurs vérifiées', 'text' => 'Les capacités publiées proviennent d’un registre interne, avec source, responsable et date de révision.'],
                    ['title' => 'Des plans protégés', 'text' => 'Les fichiers servent uniquement à l’analyse et au devis. Sur demande, nous signons d’abord un accord de confidentialité.'],
                ],
            ]],
            ['text', [
                'heading' => 'Où nous trouver',
                'body' => "- **Nazna, commune de Sâncraiu de Mureș** – siège de Grup Simex, Str. Mureșului nr. 1/A.\n- **Târgu Mureș** – ligne de zingage ELGAROM, Str. Barajului nr. 3.\n\nLes deux sites se trouvent dans le département de Mureș, au centre de la Roumanie. Toutes les demandes arrivent à la même adresse et au même numéro de téléphone, indiqués sur la page [Contact]({page:contact}).",
            ]],
            ['cta', [
                'heading' => 'Vous avez une pièce à fabriquer ?',
                'text' => 'Envoyez le plan. C’est un ingénieur qui vous répond, pas un formulaire automatique.',
                'button_label' => 'Demander un devis',
                'button_url' => '{page:solicita-oferta}#formular',
                'secondary_label' => 'Qualité et certifications',
                'secondary_url' => '{page:calitate}',
            ]],
        ],
    ],

    'grup-simex' => [
        'template' => 'standard',
        'title' => 'Grup Simex',
        'nav' => 'Grup Simex',
        'lead' => 'La société principale d’ARGENTO GROUP : découpage en outil à suivre, production de pièces métalliques et usinage.',
        'meta_title' => 'Grup Simex : découpage et usinage | ARGENTO GROUP',
        'meta_description' => 'Grup Simex, société principale d’ARGENTO GROUP : découpage en outil à suivre, pièces métalliques de série, tournage, fraisage et électroérosion, à Nazna (Mureș).',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'grup-simex',
                'body' => "Grup Simex est la société principale du groupe. C’est ici que les pièces sont découpées en série à partir de bande de tôle, dans des outils à suivre conçus et fabriqués par FEPO, et que sont réalisés les usinages : tournage, fraisage et électroérosion.\n\nGrup Simex détient les certifications des systèmes de management du groupe ; les détails figurent sur la page [Qualité et certifications]({page:calitate}). C’est aussi le responsable du traitement des données personnelles collectées via ce site.",
            ]],
            ['photo_band', [
                'image' => 'cladire-grup-simex.jpg',
                'caption' => 'Le bâtiment de production de Grup Simex',
            ]],
            ['cta', [
                'heading' => 'Une pièce à découper ou à usiner ?',
                'text' => 'Envoyez le plan et le volume annuel. La demande parvient à l’ingénieur responsable.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Découpage en outil à suivre',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'fepo' => [
        'template' => 'standard',
        'title' => 'FEPO',
        'nav' => 'FEPO',
        'lead' => 'La conception et la fabrication des outils à suivre et des outils de déformation à froid d’ARGENTO GROUP.',
        'meta_title' => 'FEPO : conception et fabrication d’outils | ARGENTO GROUP',
        'meta_description' => 'FEPO conçoit et fabrique les outils à suivre et les outils de déformation à froid d’ARGENTO GROUP : mise en bande, conception 3D, fabrication et essais.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'fepo',
                'body' => "FEPO conçoit et fabrique les outils à suivre et les autres outils de déformation à froid avec lesquels sont produites les pièces du groupe. Pour chaque nouvelle pièce, le parcours est le même : analyse de la pièce, mise en bande, conception 3D de l’outil, fabrication, essais et corrections, jusqu’à la présérie validée par le client.\n\nLes outils FEPO travaillent à froid par découpage, poinçonnage, pliage et emboutissage. Ce ne sont pas des moules d’injection plastique ni des moules de fonderie.",
            ]],
            ['cta', [
                'heading' => 'Vous avez besoin d’un nouvel outil ?',
                'text' => 'Nous partons du plan, du modèle 3D ou d’une pièce existante.',
                'button_label' => 'Demander la conception',
                'button_url' => '{page:solicita-oferta}?proces=proiectare_stante&intrare=proiectare#formular',
                'secondary_label' => 'Conception d’outils de presse',
                'secondary_url' => '{tech:proiectare_stante}',
            ]],
        ],
    ],

    'elgarom' => [
        'template' => 'standard',
        'title' => 'ELGAROM',
        'nav' => 'ELGAROM',
        'lead' => 'La ligne de zingage électrolytique d’ARGENTO GROUP, à Târgu Mureș.',
        'meta_title' => 'ELGAROM : zingage électrolytique, Târgu Mureș | ARGENTO GROUP',
        'meta_description' => 'ELGAROM, la société de zingage d’ARGENTO GROUP : zingage électrolytique faiblement acide à l’attache et au tonneau, passivation et laboratoire de chimie à Târgu Mureș.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'elgarom',
                'body' => "ELGAROM exploite la ligne de zingage électrolytique du groupe. Le procédé est faiblement acide : les pièces grandes ou sensibles aux chocs sont zinguées à l’attache, les petites pièces en vrac, au tonneau. Viennent ensuite la passivation et, pour les petites pièces et sur demande, le top coat. Les bains sont analysés au laboratoire de chimie de la ligne.\n\nLe zingage peut aussi être commandé séparément, pour des pièces fabriquées ailleurs : une demande de zingage seul parvient directement à ELGAROM et n’implique pas de commander la pièce.\n\nLa ligne a été conçue et construite avec des partenaires européens. Les eaux de rinçage sont traitées avant rejet, afin d’en extraire les substances chimiques nocives pour l’environnement.",
            ]],
            ['cta', [
                'heading' => 'Vous avez des pièces à zinguer ?',
                'text' => 'Envoyez le plan ou une photo de la pièce, avec la matière et la quantité.',
                'button_label' => 'Demander un devis de zingage',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Guide : spécifier le zingage',
                'secondary_url' => '{page:ghid-zincare}',
            ]],
        ],
    ],

    'capacitati' => [
        'template' => 'capabilities',
        'title' => 'Capacités et équipements',
        'nav' => 'Capacités',
        'lead' => 'Ce que nous pouvons réaliser et dans quelles limites. Chaque valeur indiquée ici provient du registre interne des informations techniques, avec source, responsable et date de révision.',
        'meta_title' => 'Capacités et équipements | ARGENTO GROUP',
        'meta_description' => 'Les limites confirmées pour le découpage en outil à suivre et le zingage électrolytique, les procédés de chaque société d’ARGENTO GROUP et la liste des équipements.',
        'sections' => [
            ['claims_table', [
                'heading' => 'Limites confirmées',
                'intro' => 'Les valeurs n’apparaissent qu’après leur validation dans le registre. Pour une pièce en limite de capacité, envoyez le plan : nous vérifions sur la machine concernée.',
                'items' => [
                    ['label' => 'Force des presses pour le découpage en outil à suivre', 'claim' => 'stantare.prese'],
                    ['label' => 'Encombrement maximal en zingage à l’attache (L × l × h)', 'claim' => 'zincare.gabarit'],
                    ['label' => 'Charge maximale au tonneau', 'claim' => 'zincare.tambur'],
                ],
            ]],
            ['process_matrix', [
                'heading' => 'Les procédés de chaque société',
                'intro' => 'Qui réalise chaque procédé et qui y contribue.',
            ]],
            ['machines', [
                'heading' => 'Équipements',
                'intro' => '',
                'empty' => 'La liste des équipements, avec fabricant, modèle et capacité, sera publiée après leur inventaire. D’ici là, nous confirmons dans l’offre technique la machine adaptée à chaque pièce.',
            ]],
            ['cta', [
                'heading' => 'Votre pièce est en limite de capacité ?',
                'text' => 'Envoyez le plan : nous vérifions sur la machine concernée, avant le devis.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Technologies',
                'secondary_url' => '{page:tehnologii}',
            ]],
        ],
    ],

    'piese' => [
        'template' => 'standard',
        'title' => 'Pièces et applications',
        'nav' => 'Pièces',
        'lead' => 'Des produits propres en tôle zinguée et des pièces fabriquées sur mesure, d’après votre plan.',
        'meta_title' => 'Pièces métalliques et applications | ARGENTO GROUP',
        'meta_description' => 'Pieds de poteau en U et équerres en tôle zinguée, ainsi que des pièces sur plan : découpées, pliées, embouties, usinées CNC et zinguées électrolytiquement.',
        'sections' => [
            ['cards', [
                'heading' => 'Produits du catalogue',
                'intro' => 'Éléments de fixation en tôle d’acier, zingués électrolytiquement.',
                'items' => [
                    ['title' => 'Pieds de poteau', 'text' => 'Supports en U pour poteaux et poutres en bois : avec ou sans tige, épaisseurs de 4 et 5 mm.', 'url' => '{page:papuci-de-reazem}', 'label' => 'Fiche technique', 'image' => 'papuc-de-reazem-tija.jpg'],
                    ['title' => 'Équerre métallique', 'text' => 'Pièce à deux ailes à angle droit, pour renforcer et protéger les assemblages d’angle.', 'url' => '{page:coltar-metalic}', 'label' => 'Détails', 'image' => 'coltar-metalic.jpg'],
                    ['title' => 'Fixations pour panneaux photovoltaïques', 'text' => 'Crochets pour tuiles, fixations pour toits plats et pattes pour couvertures en tôle, découpés et zingués.', 'url' => '{page:fixari-fotovoltaice}', 'label' => 'Détails', 'image' => 'fixare-fv-carlig-tigla.jpg'],
                ],
            ]],
            ['cards', [
                'heading' => 'Pièces sur plan',
                'intro' => 'Nous partons du plan ou du modèle 3D de la pièce. Le procédé est choisi selon la géométrie, la matière et le volume annuel.',
                'items' => [
                    ['title' => 'Pièces découpées à partir de bande', 'text' => 'Pièces en tôle avec découpes, trous et plis, terminées dans le même outil à suivre.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Découpage en outil à suivre', 'illus' => 'strip-layout'],
                    ['title' => 'Pièces pliées et embouties', 'text' => 'Pièces en tôle avec rebords, cavités et nervures, livrées comme pièces finies.', 'url' => '{tech:productie_piese}', 'label' => 'Production de pièces métalliques', 'illus' => 'icon-press'],
                    ['title' => 'Pièces tournées et fraisées', 'text' => 'Bagues, axes, brides et pièces prismatiques, y compris des composants d’outils.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'Usinage CNC', 'illus' => 'cnc-lathe'],
                    ['title' => 'Contours par électroérosion', 'text' => 'Contours et cavités dans des matériaux durs, là où l’outil de coupe n’accède pas.', 'url' => '{tech:electroeroziune}', 'label' => 'Électroérosion', 'illus' => 'edm-wire'],
                    ['title' => 'Zingage de pièces existantes', 'text' => 'Zingage électrolytique pour des pièces fabriquées dans le groupe ou fournies par vos soins.', 'url' => '{tech:zincare_electrolitica}', 'label' => 'Zingage électrolytique', 'illus' => 'icon-bath'],
                    ['title' => 'Outils pour votre pièce', 'text' => 'Conception et fabrication de l’outil, de la mise en bande à la présérie.', 'url' => '{tech:proiectare_stante}', 'label' => 'Conception d’outils de presse', 'illus' => 'icon-die'],
                ],
            ]],
            ['cta', [
                'heading' => 'Votre pièce ne figure pas ici ?',
                'text' => 'Cette liste n’est pas exhaustive. Envoyez le plan et nous vous dirons comment la fabriquer.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Secteurs',
                'secondary_url' => '{page:industrii}',
            ]],
        ],
    ],

    'papuci-de-reazem' => [
        'template' => 'standard',
        'title' => 'Pieds de poteau',
        'nav' => 'Pieds de poteau',
        'lead' => 'Supports en U en tôle d’acier zinguée électrolytiquement, pour la fixation de poteaux et de poutres en bois. Cinq séries, avec ou sans tige, en épaisseurs de 4 et 5 mm.',
        'meta_title' => 'Pieds de poteau en U en acier zingué | ARGENTO GROUP',
        'meta_description' => 'Pieds de poteau en U, avec ou sans tige, en acier zingué électrolytiquement : codes article, cotes A, B, C, épaisseurs et trous de fixation.',
        'sections' => [
            ['intro', [
                'heading' => 'Définition et utilisation',
                'body' => "Le pied de poteau reçoit l’extrémité d’un poteau ou d’une poutre en bois et la fixe à la fondation ou à un autre élément en bois.\n\n- **Domaine d’application :** assemblages d’angle non structurels, poteaux, renfort d’assemblages, mobilier.\n- **Matériau support :** bois massif, contreplaqué ou bois lamellé-collé.\n- **Fixation dans le bois :** pointes d’ancrage Ø10 × 80 mm.\n- **Matériau et finition :** acier, zingué électrolytiquement.",
                'image' => 'papuc-de-reazem-placa.jpg',
                'image_side' => 'right',
            ]],
            ['spec_table', [
                'heading' => 'En U avec semelle, épaisseur 4 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Code article|A (mm)|B (mm)|C (mm)|Épaisseur (mm)|Trous aile A|Ø aile A (mm)|Trous aile B|Ø aile B (mm)',
                'rows' => "71217|101|60|102|4|2/1|Ø11 / oblong 12 × 25|6/6|Ø6 / Ø11\n71218|121|60|102|4|2/1|Ø11 / oblong 12 × 25|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'En U avec semelle, épaisseur 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Code article|A (mm)|B (mm)|C (mm)|Épaisseur (mm)|Trous aile A|Ø aile A (mm)|Trous aile B|Ø aile B (mm)',
                'rows' => "71286|71|60|125|5|2/1|Ø11 / oblong 12 × 25|6/6|Ø6,5 / Ø11\n71287|81|60|125|5|2/1|Ø11 / oblong 12 × 25|6/6|Ø6,5 / Ø11\n71288|91|60|125|5|2/1|Ø11 / oblong 12 × 25|6/6|Ø6,5 / Ø11\n71289|101|60|125|5|2/1|Ø11 / oblong 12 × 25|6/6|Ø6,5 / Ø11\n71290|121|60|125|5|2/1|Ø11 / oblong 12 × 25|6/6|Ø6,5 / Ø11\n71400 700|141|60|125|5|2/1|Ø11 / oblong 12 × 25|6/6|Ø6,5 / Ø11\n71324 150|151|60|125|5|2/1|Ø11 / oblong 12 × 25|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'En U avec tige, épaisseur 4 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Code article|A (mm)|B (mm)|C (mm)|Épaisseur (mm)|Trous aile B|Ø aile B (mm)',
                'rows' => "71315|81|60|102|4|6/6|Ø6 / Ø11\n71316|91|60|102|4|6/6|Ø6 / Ø11\n71317|101|60|102|4|6/6|Ø6 / Ø11\n71318|121|60|102|4|6/6|Ø6 / Ø11\n71320|141|60|102|4|6/6|Ø6 / Ø11\n71321 150|151|60|102|4|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'En U avec tige, épaisseur 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Code article|A (mm)|B (mm)|C (mm)|Épaisseur (mm)|Trous aile A|Ø aile A (mm)|Trous aile B|Ø aile B (mm)',
                'rows' => "71296|91|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71297|101|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71298|121|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71300|141|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71322 150|151|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'En U avec tige et platine, épaisseur 5 mm',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Code article|A (mm)|B (mm)|C (mm)|Épaisseur (mm)|Trous aile B|Ø aile B (mm)',
                'rows' => "71517|101|60|102|5|6|Ø11\n71518|121|60|102|5|6|Ø11\n71520|141|60|102|5|6|Ø11\n71521|151|60|102|5|6|Ø11",
                'note' => 'A – ouverture intérieure entre les ailes ; B – largeur des ailes ; C – hauteur des ailes. Les codes article sont ceux du catalogue ARGENTO GROUP.',
            ]],
            ['features', [
                'heading' => 'Pourquoi le zingage électrolytique',
                'intro' => '',
                'items' => [
                    ['title' => 'Aspect uniforme', 'text' => 'La couche électrolytique est fine et lisse, adaptée aux éléments qui restent apparents.'],
                    ['title' => 'Épaisseur maîtrisée', 'text' => 'L’épaisseur de la couche de zinc se règle par les paramètres du procédé, selon l’environnement dans lequel la pièce est montée.'],
                    ['title' => 'Finition réalisée dans le groupe', 'text' => 'Le zingage est réalisé sur la ligne ARGENTO GROUP de Târgu Mureș : la série et la finition se planifient donc ensemble.'],
                ],
            ]],
            ['text', [
                'heading' => 'Présentoirs',
                'body' => 'Pour les magasins, les pieds de poteau sont aussi livrés sur des présentoirs équipés, en deux largeurs standard : 700 mm et 1000 mm. Le présentoir se monte simplement et s’adapte à la gamme de produits du magasin.',
            ]],
            ['cta', [
                'heading' => 'Demandez un devis pour les pieds de poteau',
                'text' => 'Indiquez-nous les codes article, les quantités et le pays de livraison.',
                'button_label' => 'Demander un devis',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese#formular',
                'secondary_label' => 'Toutes les pièces',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'coltar-metalic' => [
        'template' => 'standard',
        'title' => 'Équerre métallique',
        'nav' => 'Équerre métallique',
        'lead' => 'Pièce en tôle à deux ailes à angle droit, utilisée pour renforcer et protéger les assemblages d’angle.',
        'meta_title' => 'Équerre métallique perforée en tôle zinguée | ARGENTO GROUP',
        'meta_description' => 'Équerres métalliques perforées pour assemblages d’angle bois et métal : découpées à partir de bande, zinguées électrolytiquement, en variantes sur plan.',
        'sections' => [
            ['intro', [
                'heading' => 'Utilisation',
                'body' => "L’équerre métallique perforée relie deux éléments placés à angle droit, le plus souvent dans la construction bois : poutres, chevrons, poteaux, étagères et mobilier. Les trous sur les deux ailes permettent la fixation par pointes ou par vis.\n\nLes dimensions, l’épaisseur et la disposition des trous sont définies selon l’application. Pour une série propre, envoyez le plan ou les cotes principales et le volume annuel.",
                'image' => 'coltar-metalic.jpg',
                'image_side' => 'right',
            ]],
            ['features', [
                'heading' => 'Fabrication',
                'intro' => '',
                'items' => [
                    ['title' => 'Découpée à partir de bande', 'text' => 'Le contour, les trous et le pli peuvent être réalisés dans le même outil à suivre, à chaque course de la presse.'],
                    ['title' => 'Zinguée électrolytiquement', 'text' => 'Protection anticorrosion et aspect uniforme, sur la ligne de zingage du groupe.'],
                    ['title' => 'Variantes sur plan', 'text' => 'Ailes égales ou inégales, épaisseurs et trous selon votre plan.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Besoin d’équerres en série ?',
                'text' => 'Envoyez le plan ou les cotes principales, la matière et le volume annuel.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Pieds de poteau',
                'secondary_url' => '{page:papuci-de-reazem}',
            ]],
        ],
    ],

    'fixari-fotovoltaice' => [
        'template' => 'standard',
        'title' => 'Fixations pour panneaux photovoltaïques',
        'nav' => 'Fixations photovoltaïques',
        'lead' => 'Crochets pour tuiles, fixations pour toits plats et pattes pour couvertures en tôle, découpés dans l’acier et zingués électrolytiquement dans le groupe.',
        'meta_title' => 'Fixations pour panneaux photovoltaïques | ARGENTO GROUP',
        'meta_description' => 'Crochets pour tuiles, fixations pour toits plats et pattes pour couvertures en tôle pour panneaux photovoltaïques, découpés et zingués électrolytiquement.',
        'sections' => [
            ['text', [
                'heading' => 'Ce que comprend la gamme',
                'body' => "- **Crochet réglable pour tuile universelle**\n- **Crochet fixe pour tuile universelle**\n- **Fixations pour toits plats**\n- **Patte de fixation sur tôle**\n\nLes pièces sont découpées dans du feuillard d’acier et zinguées électrolytiquement sur la ligne du groupe. Dimensions, épaisseur et perçages s’adaptent au système de montage et au type de toit. Pour votre propre série, envoyez le plan ou une pièce de référence.",
            ]],
            ['gallery', [
                'heading' => 'Exemples de production',
                'intro' => '',
                'images' => ['fixare-fv-carlig-tigla.jpg', 'fixare-fv-carlig-profil.jpg', 'fixare-fv-prindere-panou.jpg', 'fixare-fv-prindere-profil.jpg'],
            ]],
            ['cta', [
                'heading' => 'Besoin de fixations en série ?',
                'text' => 'Envoyez le plan ou une pièce de référence, le matériau et le volume annuel.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese&intrare=desen#formular',
                'secondary_label' => 'Toutes les pièces',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'industrii' => [
        'template' => 'industries',
        'title' => 'Secteurs',
        'nav' => 'Secteurs',
        'lead' => 'Les secteurs auxquels nous nous adressons avec le découpage, l’usinage et le zingage. L’expérience démontrée est présentée à part, dans des projets documentés.',
        'meta_title' => 'Secteurs : automobile, bâtiment, agricole, électrique | ARGENTO GROUP',
        'meta_description' => 'Composants métalliques découpés, usinés et zingués pour l’industrie automobile, le bâtiment, le machinisme agricole et les équipements électriques.',
        'sections' => [
            ['cards', [
                'heading' => 'Secteurs visés',
                'intro' => '',
                'claim' => 'stantare.sectoare-vizate',
                'items' => [
                    ['title' => 'Industrie automobile', 'text' => 'Supports, clips, consoles et autres pièces découpées à partir de bande, en séries stables sur plusieurs années. La présérie est validée avant la série.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Découpage en outil à suivre', 'illus' => 'icon-auto'],
                    ['title' => 'Bâtiment', 'text' => 'Éléments de fixation en tôle zinguée pour structures bois et métal, comme les pieds de poteau et les équerres.', 'url' => '{page:piese}', 'label' => 'Pièces et applications', 'illus' => 'icon-build'],
                    ['title' => 'Machinisme agricole', 'text' => 'Pièces en tôle pliées ou embouties et pièces usinées, zinguées pour une utilisation en extérieur.', 'url' => '{tech:productie_piese}', 'label' => 'Production de pièces métalliques', 'illus' => 'icon-agri'],
                    ['title' => 'Équipements électriques', 'text' => 'Contacts, brides, supports et boîtiers en tôle, avec des trous rapprochés et des cotes répétables d’une pièce à l’autre.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Découpage en outil à suivre', 'illus' => 'icon-electric'],
                    ['title' => 'Électroménager', 'text' => 'Charnières, panneaux, supports et carters en tôle pour l’électroménager, découpés en série et zingués si nécessaire.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Découpage en outil à suivre', 'illus' => 'icon-press'],
                    ['title' => 'Équipements industriels et pétrochimie', 'text' => 'Pièces tournées, fraisées et usinées par électroérosion pour machines, installations et équipements industriels, y compris pour la pétrochimie.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'Usinage CNC', 'illus' => 'icon-die'],
                ],
                'note' => 'Ce sont les secteurs visés commercialement, pas une liste de clients. Les projets réalisés figurent sur la page [Projets]({page:proiecte}), uniquement avec l’accord des clients.',
            ]],
            ['steps', [
                'heading' => 'Ce dont nous avons besoin pour toute demande, quel que soit le secteur',
                'intro' => '',
                'items' => [
                    ['title' => 'Le volume', 'text' => 'Quantité annuelle estimée, taille de lot et durée du projet.'],
                    ['title' => 'La matière', 'text' => 'Nuance, norme et épaisseur de la tôle ou de la barre.'],
                    ['title' => 'Les cotes critiques', 'text' => 'Les cotes qui comptent au montage et leurs tolérances.'],
                    ['title' => 'La finition', 'text' => 'Zingage, passivation ou autre traitement, et l’environnement dans lequel la pièce travaille.'],
                    ['title' => 'La livraison', 'text' => 'Pays de livraison et emballage demandé.'],
                ],
                'note' => '',
            ]],
            ['cta', [
                'heading' => 'Vous travaillez dans un autre secteur ?',
                'text' => 'C’est la pièce qui compte, pas l’étiquette du secteur. Envoyez le plan.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guide : préparer le plan',
                'secondary_url' => '{page:ghid-desen}',
            ]],
        ],
    ],

    'proiecte' => [
        'template' => 'projects',
        'title' => 'Projets',
        'nav' => 'Projets',
        'lead' => 'Des études de cas avec l’exigence, la solution et le résultat. Nous ne publions un projet qu’avec l’accord du client.',
        'meta_title' => 'Projets et études de cas | ARGENTO GROUP',
        'meta_description' => 'Études de cas ARGENTO GROUP : exigence, matière, géométrie, solution, finition, contrôle et résultat de chaque pièce, publiés avec l’accord du client.',
        'sections' => [
            ['steps', [
                'heading' => 'Ce que contient chaque projet documenté',
                'intro' => '',
                'items' => [
                    ['title' => 'L’exigence', 'text' => 'Ce que la pièce devait faire et les contraintes du projet.'],
                    ['title' => 'La matière', 'text' => 'Nuance et épaisseur de la matière, et raison de ce choix.'],
                    ['title' => 'La géométrie', 'text' => 'Les formes qui ont décidé du procédé : plis, emboutis, trous, cotes critiques.'],
                    ['title' => 'La solution', 'text' => 'Le procédé et l’outil retenus, et pourquoi.'],
                    ['title' => 'La finition', 'text' => 'Le revêtement appliqué et l’exigence de tenue à la corrosion.'],
                    ['title' => 'Le contrôle', 'text' => 'Comment la pièce a été vérifiée : présérie, cotes mesurées, épaisseur de couche.'],
                    ['title' => 'Le résultat', 'text' => 'Ce qui a été livré et ce que le client y a gagné.'],
                ],
                'note' => '',
            ]],
            ['projects', [
                'heading' => 'Projets publiés',
                'intro' => '',
                'empty' => 'Les premières études de cas sont en préparation, avec les clients qui les valident. En attendant, nous pouvons vous présenter sur demande des pièces similaires à la vôtre.',
            ]],
            ['cta', [
                'heading' => 'Vous avez une pièce similaire ?',
                'text' => 'Envoyez le plan et nous vous dirons quelle solution nous retiendrions.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Pièces et applications',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'calitate' => [
        'template' => 'quality',
        'title' => 'Qualité et certifications',
        'nav' => 'Qualité',
        'lead' => 'Systèmes de management certifiés, présérie validée avant la série et laboratoire de chimie pour la ligne de zingage.',
        'meta_title' => 'Qualité et certifications ISO | ARGENTO GROUP',
        'meta_description' => 'Certifications ISO 9001, ISO 14001 et ISO 45001 chez Grup Simex, présérie validée par le client avant la série et laboratoire de chimie pour le zingage.',
        'sections' => [
            ['certificates', [
                'heading' => 'Certifications',
                'intro' => '',
                'claim' => 'grup.iso',
                'holder' => 'GRUP SIMEX SRL',
                'issuer' => 'SYSTEMA România',
                'items' => [
                    ['standard' => 'ISO 9001', 'title' => 'Système de management de la qualité'],
                    ['standard' => 'ISO 14001', 'title' => 'Système de management environnemental'],
                    ['standard' => 'ISO 45001', 'title' => 'Système de management de la santé et de la sécurité au travail'],
                ],
                'note' => 'Nous envoyons sur demande une copie des certificats, avec leur périmètre et leur validité, dans le cadre de la qualification fournisseur.',
            ]],
            ['steps', [
                'heading' => 'Comment nous vérifions la pièce',
                'intro' => '',
                'items' => [
                    ['title' => 'Analyse du plan', 'text' => 'Les cotes critiques, les tolérances et la finition sont définies avec vous avant le devis.'],
                    ['title' => 'Essais de l’outil', 'text' => 'Les premières pièces sorties de l’outil sont mesurées, et l’outil est corrigé jusqu’à ce que les cotes soient conformes.'],
                    ['title' => 'La présérie', 'text' => 'Chaque nouvelle pièce passe par une présérie soumise à validation. La série démarre après votre accord.'],
                    ['title' => 'Contrôle en série', 'text' => 'Les cotes critiques sont vérifiées pendant la série, à la fréquence convenue avec vous.'],
                    ['title' => 'Contrôle du zingage', 'text' => 'Les bains sont analysés au laboratoire de chimie, et l’épaisseur de la couche de zinc déposée est mesurée en laboratoire.'],
                ],
                'note' => '',
            ]],
            ['intro', [
                'heading' => 'Le laboratoire de chimie de la ligne de zingage',
                'body' => 'Les concentrations des bains actifs sont analysées régulièrement au laboratoire de la ligne de zingage de Târgu Mureș, et les paramètres du procédé sont surveillés électroniquement. La couche de zinc reste ainsi constante d’un lot à l’autre.',
                'image' => 'laborator-chimic.jpg',
                'image_side' => 'left',
            ]],
            ['documents', [
                'heading' => 'Documents',
                'intro' => '',
                'category' => 'certificat',
            ]],
            ['cta', [
                'heading' => 'Vous qualifiez un nouveau fournisseur ?',
                'text' => 'Dites-nous quels documents votre procédure d’achat exige.',
                'button_label' => 'Écrivez-nous',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Demander un devis',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'resurse' => [
        'template' => 'standard',
        'title' => 'Ressources techniques',
        'nav' => 'Ressources',
        'lead' => 'Des guides pour acheteurs et ingénieurs, et le glossaire des opérations de formage à froid.',
        'meta_title' => 'Ressources techniques : guides et glossaire | ARGENTO GROUP',
        'meta_description' => 'Guides sur le choix entre découpage et laser, la préparation du plan, le coût de l’outil et la spécification du zingage, plus le glossaire du travail à froid sur presse.',
        'sections' => [
            ['cards', [
                'heading' => 'Guides',
                'intro' => 'Les réponses aux questions qu’on nous pose le plus souvent avant un devis.',
                'items' => [
                    ['title' => 'Découpage sur presse ou découpe laser ?', 'text' => 'Volume, géométrie et bon moment pour un outil dédié.', 'url' => '{page:ghid-stantare-laser}', 'label' => 'Lire le guide', 'illus' => 'laser-stamp'],
                    ['title' => 'Préparer le plan pour un devis', 'text' => 'Quels fichiers et quelles données envoyer pour recevoir rapidement le devis.', 'url' => '{page:ghid-desen}', 'label' => 'Lire le guide', 'illus' => 'drawing'],
                    ['title' => 'Coût de l’outil rapporté à la série', 'text' => 'Comment l’outil s’amortit et à partir de quel volume il devient plus économique.', 'url' => '{page:ghid-cost-stanta}', 'label' => 'Lire le guide', 'illus' => 'cost-curve'],
                    ['title' => 'Spécifier le zingage', 'text' => 'Épaisseur de couche, passivation et pièces qui demandent de l’attention.', 'url' => '{page:ghid-zincare}', 'label' => 'Lire le guide', 'illus' => 'zinc-layer'],
                ],
            ]],
            ['glossary', [
                'heading' => 'Glossaire',
                'intro' => 'Les opérations de travail à froid sur presse et les termes utilisés dans nos devis.',
                'items' => [
                    ['term' => 'Outil à suivre', 'text' => 'Outil de déformation à froid à plusieurs postes. La bande avance d’un pas à chaque course de la presse, et la pièce est terminée au dernier poste.'],
                    ['term' => 'Pas (avance)', 'text' => 'Distance dont la bande avance entre deux courses de la presse.'],
                    ['term' => 'Bande', 'text' => 'Tôle refendue à la largeur nécessaire, dans laquelle les pièces sont découpées.'],
                    ['term' => 'Pilote', 'text' => 'Élément qui centre la bande dans chaque poste avant que l’outil ne travaille.'],
                    ['term' => 'Poinçon', 'text' => 'Partie active de l’outil qui pénètre dans la matière pour la découper ou la déformer.'],
                    ['term' => 'Matrice', 'text' => 'Plaque comportant les empreintes de découpe dans lesquelles entrent les poinçons.'],
                    ['term' => 'Dévêtisseur', 'text' => 'Plaque qui dégage la bande des poinçons après chaque course.'],
                    ['term' => 'Jeu de découpe', 'text' => 'Écart entre le poinçon et la matrice. Il influe sur la bavure et sur la durée de vie de l’outil.'],
                    ['term' => 'Bavure', 'text' => 'Arête de matière qui subsiste sur le contour découpé.'],
                    ['term' => 'Cisaillage', 'text' => 'Séparation de la matière selon un contour ouvert, par deux arêtes coupantes associées.'],
                    ['term' => 'Tronçonnage', 'text' => 'Découpe selon un contour ouvert, transversale à la longueur de la bande.'],
                    ['term' => 'Découpage', 'text' => 'Découpe selon un contour fermé, par laquelle la pièce se sépare entièrement de la bande.'],
                    ['term' => 'Poinçonnage (perçage)', 'text' => 'Découpe selon un contour fermé, dont la partie séparée est une chute.'],
                    ['term' => 'Crevage', 'text' => 'Découpe selon un contour ouvert, sans séparation complète de la matière.'],
                    ['term' => 'Détourage', 'text' => 'Enlèvement de la matière en excès sur le bord des pièces embouties.'],
                    ['term' => 'Pliage', 'text' => 'Modification de la forme du flan sans enlèvement de matière.'],
                    ['term' => 'Cintrage', 'text' => 'Pliage de la tôle ou de la bande selon une forme cylindrique ou conique.'],
                    ['term' => 'Roulage (enroulement)', 'text' => 'Pliage circulaire du bord d’un flan.'],
                    ['term' => 'Emboutissage', 'text' => 'Transformation d’un flan plan en pièce creuse, ou approfondissement d’une pièce creuse.'],
                    ['term' => 'Tombage de collet (bordage)', 'text' => 'Formation d’un collet ou d’un rebord autour d’un trou ou sur un bord.'],
                    ['term' => 'Repoussage (nervurage)', 'text' => 'Déformation de faible profondeur pour des nervures de raidissement, des inscriptions ou des marquages.'],
                    ['term' => 'Agrafage', 'text' => 'Assemblage de deux tôles par des plis parallèles au bord.'],
                    ['term' => 'Rivetage', 'text' => 'Assemblage de pièces par déformation de rivets ou du collet de l’une des pièces.'],
                    ['term' => 'Outil de découpage et outil de formage', 'text' => 'Dans la pratique actuelle, l’outil de découpage n’effectue que des opérations de coupe, l’outil de formage au moins une opération de déformation plastique. Tous deux travaillent à froid, sur presse, et ne sont pas des moules d’injection ou de fonderie.'],
                    ['term' => 'Emboutissage à froid et à chaud', 'text' => 'À froid, sans chauffer le flan, pour les tôles minces. À chaud, avec chauffage préalable, pour les fortes épaisseurs ou les matériaux durs et les formes simples.'],
                    ['term' => 'Calibrage par rasage', 'text' => 'Découpe de la surépaisseur sur le contour de la pièce, pour la cote finale et un bord net.'],
                    ['term' => 'Assemblage par pattes', 'text' => 'Assemblage de deux pièces en repliant l’une sur l’autre ou en les crevant ensemble.'],
                    ['term' => 'Frappe à froid', 'text' => 'Impression d’un profil ou d’un motif sur la surface de la pièce par déformation plastique entre poinçon et matrice, comme pour les pièces de monnaie et les médailles.'],
                    ['term' => 'Présérie (lot d’échantillons)', 'text' => 'Premières pièces obtenues avec l’outil neuf, envoyées au client pour validation avant la série.'],
                    ['term' => 'Zingage électrolytique', 'text' => 'Dépôt d’une couche de zinc sur la pièce par électrolyse, dans un bain de sels de zinc.'],
                    ['term' => 'Passivation', 'text' => 'Traitement de conversion après zingage, qui ralentit la corrosion du zinc et donne la teinte finale.'],
                    ['term' => 'Tonneau', 'text' => 'Récipient rotatif dans lequel les petites pièces sont zinguées en vrac.'],
                    ['term' => 'Montage d’accrochage (attache)', 'text' => 'Support sur lequel les pièces grandes ou sensibles sont fixées individuellement dans le bain.'],
                    ['term' => 'Fragilisation par l’hydrogène', 'text' => 'Perte de ténacité des aciers durs due à l’hydrogène absorbé pendant le procédé. On la prévient par un traitement thermique après zingage.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Votre question ne figure pas ici ?',
                'text' => 'Écrivez-nous. Un ingénieur vous répond.',
                'button_label' => 'Contact',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Demander un devis',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'ghid-stantare-laser' => [
        'template' => 'standard',
        'title' => 'Découpage sur presse ou découpe laser ?',
        'nav' => 'Découpage ou laser',
        'lead' => 'Comment choisir entre la découpe laser avec pliage sur presse plieuse et le découpage en outil à suivre : volume, géométrie, tolérances et bon moment pour un outil dédié.',
        'meta_title' => 'Outil à suivre ou découpe laser ? Guide | ARGENTO GROUP',
        'meta_description' => 'Quand un outil à suivre se justifie et quand rester à la découpe laser et au pliage : coût d’outil, prix à la pièce, formes, tolérances et délai de première pièce.',
        'sections' => [
            ['intro', [
                'heading' => 'En bref',
                'body' => "La découpe laser ne demande pas d’outil : la pièce peut être réalisée directement à partir du fichier DXF, et une modification du plan ne demande qu’un nouveau programme. Le découpage en outil à suivre exige un outil dédié, mais produit ensuite une pièce finie à chaque course de la presse, avec une très bonne répétabilité.\n\nLa règle pratique : **le laser l’emporte pour les prototypes, les petites séries et les plans qui évoluent encore ; l’outil l’emporte quand le volume annuel est élevé et le plan stable.** Le seuil de rentabilité dépend de la pièce : il se calcule, il ne se devine pas.",
                'illus' => 'laser-stamp',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Les critères qui décident',
                'body' => "| Critère | Découpe laser et pliage | Découpage en outil à suivre |\n|---|---|---|\n| Coût d’outil | Pas d’outil dédié | Outil dédié, amorti sur la série |\n| Prix à la pièce | Plus élevé ; augmente avec la longueur du contour et le nombre de plis | Faible ; une pièce à chaque course |\n| Délai jusqu’à la première pièce | Quelques jours | Quelques semaines, pour concevoir et fabriquer l’outil |\n| Modifications du plan | Simples : on change le programme | Exigent une modification de l’outil |\n| Formes | Contours complexes ; plis sur presse plieuse | Plis, emboutis, nervures, reliefs et trous rapprochés, dans le même outil |\n| Bord | Pas de bavure mécanique ; zone affectée thermiquement | Zone cisaillée et zone arrachée ; la bavure se maîtrise par le jeu de découpe |\n| Répétabilité | Bonne ; dépend de chaque pli | Très bonne ; la géométrie est donnée par l’outil |",
            ]],
            ['text', [
                'heading' => 'Quand l’outil se justifie',
                'body' => "- Le volume annuel est élevé et récurrent – généralement des dizaines de milliers de pièces par an, mais le seuil dépend de la pièce.\n- Le plan est stable sur plusieurs années.\n- La pièce comporte des formes de déformation – emboutis, nervures, reliefs – difficiles à obtenir sur presse plieuse.\n- Le prix à la pièce compte davantage que l’investissement initial.\n- Les cotes doivent être identiques d’un lot à l’autre.",
            ]],
            ['text', [
                'heading' => 'Quand rester au laser',
                'body' => "- Prototypes et préséries.\n- Petits volumes ou commandes irrégulières.\n- Le plan évolue encore.\n- Pièces grandes par rapport à la taille d’un outil, au contour simple et en petit nombre.",
            ]],
            ['text', [
                'heading' => 'Le parcours mixte',
                'body' => "Un parcours fréquent : la présérie est réalisée par découpe laser et pliage pendant la validation du plan ; l’outil à suivre est construit une fois le plan figé. L’important est de concevoir dès le départ une pièce qui pourra être découpée sans être reconçue : rayons de pliage réalistes, distances suffisantes entre trous et bords, pas d’angles intérieurs vifs.\n\nDans le devis, nous indiquons le parcours recommandé et ce sur quoi repose cette recommandation. Les coûts sont comparés dans le guide [Coût de l’outil rapporté à la série]({page:ghid-cost-stanta}).",
            ]],
            ['cta', [
                'heading' => 'Vous ne savez pas quel procédé convient ?',
                'text' => 'Envoyez le plan et le volume annuel. Nous vous recommandons un parcours et vous expliquons pourquoi.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Découpage en outil à suivre',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'ghid-desen' => [
        'template' => 'standard',
        'title' => 'Préparer le plan pour un devis',
        'nav' => 'Préparer le plan',
        'lead' => 'Quels fichiers et quelles informations envoyer pour recevoir le devis rapidement, sans questions supplémentaires.',
        'meta_title' => 'Comment préparer votre plan pour un devis | ARGENTO GROUP',
        'meta_description' => 'Que fournir pour un devis de pièces métalliques : modèle 3D STEP, plan PDF, matière, volumes, tolérances, finition et livraison. La liste utilisée par nos ingénieurs.',
        'sections' => [
            ['intro', [
                'heading' => 'En bref',
                'body' => 'Un devis exact pour une pièce métallique dépend de quatre éléments : la géométrie, la matière, le volume et la finition. S’il en manque un, le devis est retardé ou repose sur des hypothèses. La liste ci-dessous est aussi celle que vérifie l’ingénieur qui reçoit votre demande.',
                'illus' => 'drawing',
                'image_side' => 'right',
            ]],
            ['steps', [
                'heading' => 'Ce qu’il faut envoyer',
                'intro' => '',
                'items' => [
                    ['title' => 'Le modèle 3D', 'text' => 'STEP : la géométrie exacte, sur laquelle on mesure directement. Pour les pièces en tôle, le modèle donne aussi le développé.'],
                    ['title' => 'Le plan 2D', 'text' => 'PDF : les cotes, les tolérances et les notes qui ne figurent pas dans le modèle. Si le modèle et le plan diffèrent, le plan prévaut.'],
                    ['title' => 'Le développé', 'text' => 'DXF, facultatif, pour les pièces en tôle. Nous le vérifions de toute façon par rapport au modèle.'],
                    ['title' => 'La matière', 'text' => 'Nuance et norme, par exemple DC01 selon EN 10130 ou S355MC selon EN 10149-2, épaisseur nominale et éventuel revêtement existant de la tôle.'],
                    ['title' => 'Les volumes', 'text' => 'Quantité annuelle estimée, taille de lot et durée du projet en années. Ils montrent si un outil dédié se justifie.'],
                    ['title' => 'La finition', 'text' => 'Zingage, passivation ou autre traitement, et l’environnement dans lequel la pièce travaille.'],
                    ['title' => 'La livraison', 'text' => 'Pays de livraison, conditions de livraison et emballage demandé.'],
                ],
                'note' => '',
            ]],
            ['text', [
                'heading' => 'Tolérances : ce qui compte',
                'body' => "- Indiquez les **cotes critiques**, celles qui comptent au montage. Les autres peuvent suivre une tolérance générale, par exemple ISO 2768-m.\n- Des tolérances très serrées sur toute la pièce augmentent le coût de l’outil et du contrôle, sans gain réel.\n- Pour les pièces découpées, précisez **le côté de la bavure** si cela vous importe.\n- Pour les pièces zinguées, indiquez si les cotes s’entendent avant ou après revêtement : la couche de zinc ajoute de l’épaisseur sur chaque face.",
            ]],
            ['text', [
                'heading' => 'Formats et confidentialité',
                'body' => 'Le formulaire de devis accepte les fichiers STEP, DXF et PDF. Les fichiers servent uniquement à l’analyse technique et au devis. Si le plan ne peut pas être envoyé avant un accord de confidentialité, cochez l’option dans le formulaire : nous signons d’abord l’accord, puis nous recevons le plan.',
            ]],
            ['text', [
                'heading' => 'Vous n’avez pas encore de plan ?',
                'body' => 'Nous pouvons aussi partir d’un croquis coté, d’une pièce type ou de la description de la fonction. Dans le formulaire, choisissez l’option « J’ai besoin d’une conception » : un ingénieur vous contactera pour les détails.',
            ]],
            ['cta', [
                'heading' => 'Tout est prêt ?',
                'text' => 'Le formulaire vous demande exactement les données de cette liste.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'J’ai besoin d’une conception',
                'secondary_url' => '{page:solicita-oferta}?intrare=proiectare#formular',
            ]],
        ],
    ],

    'ghid-cost-stanta' => [
        'template' => 'standard',
        'title' => 'Coût de l’outil rapporté à la série',
        'nav' => 'Coût de l’outil',
        'lead' => 'Comment comparer un outil dédié au prix à la pièce, et à partir de quel volume le découpage en outil à suivre devient l’option la moins chère.',
        'meta_title' => 'Coût de l’outil rapporté à la série : guide | ARGENTO GROUP',
        'meta_description' => 'Comment calculer le coût à la pièce avec l’outil amorti et le volume d’équilibre entre outil à suivre et découpe laser. Formule, exemple et facteurs de coût.',
        'sections' => [
            ['intro', [
                'heading' => 'En bref',
                'body' => 'Le coût d’une pièce découpée comporte deux parties : l’outil, payé une seule fois, et le prix à la pièce, payé pour chaque exemplaire. Plus la série est grande, plus la part de l’outil dans chaque pièce diminue. C’est pourquoi la comparaison correcte avec un procédé sans outil (découpe laser, usinage) se fait sur toute la durée du projet, et non sur le premier lot.',
                'illus' => 'cost-curve',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'La formule',
                'body' => "**Coût à la pièce = prix à la pièce + coût de l’outil ÷ nombre total de pièces**\n\nLe nombre total de pièces est le volume annuel multiplié par la durée du projet en années. Deux procédés coûtent autant l’un que l’autre au volume d’équilibre :\n\n**Volume d’équilibre = coût de l’outil ÷ (prix à la pièce sans outil − prix à la pièce découpée)**\n\nAu-delà de ce volume, l’outil est moins cher ; en dessous, c’est le procédé sans outil.",
            ]],
            ['text', [
                'heading' => 'Un exemple',
                'body' => "Les valeurs sont données à titre d’illustration ; ce ne sont pas des prix ARGENTO GROUP.\n\n| | Découpe laser et pliage | Découpage en outil à suivre |\n|---|---|---|\n| Coût de l’outil | – | 12 000 € |\n| Prix à la pièce | 1,10 € | 0,20 € |\n| Volume : 20 000 pièces/an × 3 ans | 60 000 pièces | 60 000 pièces |\n| Coût à la pièce, outil inclus | 1,10 € | 0,20 € + 12 000 € ÷ 60 000 = 0,40 € |\n| Coût total du projet | 66 000 € | 24 000 € |\n\nLe volume d’équilibre est de 12 000 € ÷ (1,10 € − 0,20 €) ≈ 13 300 pièces. Sur 60 000 pièces, l’outil fait économiser 42 000 €. Sur 5 000 pièces, le laser aurait été moins cher.",
            ]],
            ['features', [
                'heading' => 'Ce qui influe sur le coût de l’outil',
                'intro' => '',
                'items' => [
                    ['title' => 'Le nombre de postes', 'text' => 'Chaque opération – poinçonnage, pliage, emboutissage – ajoute un poste à l’outil.'],
                    ['title' => 'La taille de la pièce', 'text' => 'Une bande plus large demande des plaques plus grandes et une presse plus grande.'],
                    ['title' => 'La matière', 'text' => 'Les tôles dures ou épaisses usent plus vite les poinçons et exigent de meilleurs matériaux pour les éléments actifs.'],
                    ['title' => 'Les tolérances', 'text' => 'Des cotes serrées demandent un guidage et des contrôles supplémentaires dans l’outil.'],
                    ['title' => 'Le volume total', 'text' => 'Le nombre de pièces sur toute la durée du projet détermine la construction et les matériaux de l’outil.'],
                ],
            ]],
            ['text', [
                'heading' => 'Comment l’outil apparaît dans notre devis',
                'body' => 'Dans les devis ARGENTO GROUP, le coût de l’outil est une ligne distincte du prix à la pièce, afin que vous puissiez faire vous-même le calcul ci-dessus. Si vous ne connaissez pas encore le volume, nous chiffrons plusieurs paliers de quantité.',
            ]],
            ['cta', [
                'heading' => 'Vous voulez le calcul pour votre pièce ?',
                'text' => 'Envoyez le plan, le volume annuel et la durée du projet.',
                'button_label' => 'Envoyer le plan',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guide : découpage ou laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'ghid-zincare' => [
        'template' => 'standard',
        'title' => 'Spécifier le zingage électrolytique',
        'nav' => 'Spécifier le zingage',
        'lead' => 'Ce qu’il faut indiquer sur le plan ou dans la commande pour le zingage électrolytique : épaisseur de couche, passivation, tenue à la corrosion et pièces qui demandent de l’attention.',
        'meta_title' => 'Comment spécifier le zingage électrolytique | ARGENTO GROUP',
        'meta_description' => 'Épaisseur de zinc selon ISO 2081, passivations sans Cr(VI), essai au brouillard salin, fragilisation par l’hydrogène et exemple d’indication sur le plan.',
        'sections' => [
            ['intro', [
                'heading' => 'En bref',
                'body' => 'Le zingage électrolytique dépose une couche de zinc fine et régulière sur les pièces en acier. Une spécification complète comporte trois éléments : **l’épaisseur de couche**, **le type de passivation** et, si nécessaire, **la finition de scellement (top coat)**. La norme de référence pour les pièces en acier est l’ISO 2081 ; pour les éléments de fixation filetés, l’ISO 4042.',
                'illus' => 'zinc-layer',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'L’épaisseur de couche',
                'body' => "L’épaisseur se choisit selon l’environnement dans lequel la pièce travaille :\n\n| Environnement d’utilisation | Épaisseur minimale indicative |\n|---|---|\n| Intérieur sec | 5 µm |\n| Intérieur, avec condensation occasionnelle | 8 µm |\n| Extérieur, climat tempéré | 12 µm |\n| Extérieur agressif | 25 µm |\n\nCes valeurs suivent les conditions de service de l’ISO 2081 et sont indicatives ; ce sont les conditions réelles d’utilisation qui décident. Sur le plan, indiquez l’épaisseur minimale sur les surfaces significatives.",
            ]],
            ['text', [
                'heading' => 'La passivation',
                'body' => "Après le zingage, les pièces sont passivées. La passivation ralentit la corrosion blanche du zinc et donne la teinte finale :\n\n- **transparente (bleutée)** – aspect argenté, pour l’intérieur ;\n- **épaisse (irisée)** – meilleure tenue à la corrosion, teinte irisée ;\n- **noire** – pour l’aspect, généralement avec scellement.\n\nLes passivations actuelles ne contiennent pas de chrome hexavalent (Cr VI), conformément aux exigences européennes (RoHS, ELV, REACH). Nous confirmons au devis les combinaisons disponibles sur notre ligne.",
            ]],
            ['text', [
                'heading' => 'La tenue à la corrosion',
                'body' => 'Si l’exigence est exprimée en heures de brouillard salin (ISO 9227, essai NSS), précisez le nombre d’heures jusqu’à l’apparition de la rouille blanche et jusqu’à l’apparition de la rouille rouge. L’essai compare les revêtements entre eux ; il ne se traduit pas directement en années d’utilisation réelle.',
            ]],
            ['text', [
                'heading' => 'Les pièces qui demandent de l’attention',
                'body' => "- **Aciers à haute résistance** (à titre indicatif au-delà de 1000 MPa ou de 320 HV, y compris ressorts et pièces trempées) : il existe un risque de fragilisation par l’hydrogène, et un traitement thermique de dégazage est nécessaire après zingage. Indiquez-nous la dureté de la pièce.\n- **Filetages :** la couche de zinc réduit le jeu du filetage ; les filetages se dimensionnent en tenant compte du revêtement.\n- **Cavités et trous borgnes :** le zinc se dépose moins à l’intérieur, et la solution doit pouvoir s’écouler.\n- **Petites pièces en vrac :** elles sont zinguées au tonneau ; les pièces grandes ou sensibles aux chocs, à l’attache.\n- **Encombrement :** les dimensions maximales pour le zingage à l’attache figurent sur la page [Capacités et équipements]({page:capacitati}).",
            ]],
            ['text', [
                'heading' => 'Exemple d’indication sur le plan',
                'body' => "> Zingage électrolytique selon ISO 2081, couche de zinc min. 8 µm sur les surfaces significatives, passivation transparente sans Cr(VI), sans scellement.\n\nUne note de ce type répond à toutes les questions que nous poserions avant le devis.",
            ]],
            ['cta', [
                'heading' => 'Vous avez des pièces à zinguer ?',
                'text' => 'Les demandes de zingage seul arrivent directement à la ligne de zingage et font l’objet d’un devis séparé.',
                'button_label' => 'Demander un devis de zingage',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Zingage électrolytique',
                'secondary_url' => '{tech:zincare_electrolitica}',
            ]],
        ],
    ],
];
