<?php

/**
 * ARGENTO GROUP editorial pages, British English translation of ro.php.
 *
 * Same keys and order as ro.php. Fields NOT translated: template, type, company, claim, url, button_url,
 * secondary_url, illus, image, image_side, standard, holder, issuer, category.
 * Internal links {page:key} and {tech:process} are resolved at render time, in the page language.
 */
return [

    'tehnologii' => [
        'template' => 'standard',
        'title' => 'Technologies',
        'nav' => 'Technologies',
        'lead' => 'From die design to the zinc-plated part: the processes ARGENTO GROUP carries out for series metal components.',
        'meta_title' => 'Technologies: stamping, machining, zinc plating | ARGENTO GROUP',
        'meta_description' => 'Progressive die stamping, die design and manufacture, metal parts, CNC machining, EDM and electrolytic zinc plating, all within one group.',
        'sections' => [
            ['technologies', ['heading' => '', 'intro' => '']],
            ['features', [
                'heading' => 'How we choose the process',
                'intro' => 'We start from the part, not from the machine. Three questions decide the route:',
                'items' => [
                    ['title' => 'How large is the series?', 'text' => 'The annual volume and the project lifetime show whether a dedicated tool pays off or whether the part is cheaper to make without one.'],
                    ['title' => 'What shape is the part?', 'text' => 'Bends, deep-drawn features, ribs and closely spaced holes are produced efficiently in the same progressive stamping die. Rotationally symmetric shapes and precise cavities go to machining or EDM.'],
                    ['title' => 'Where will the part work?', 'text' => 'The operating environment decides the finish. Zinc plating is planned from the start: part size, the way the part is racked and the drainage of the solution all depend on the geometry.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Not sure which process fits?',
                'text' => 'Send the drawing and the annual volume. We will recommend a route and explain why.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guide: stamping or laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'grup' => [
        'template' => 'standard',
        'title' => 'One partner for the entire route of your part',
        'nav' => 'Group',
        'lead' => 'ARGENTO GROUP brings together three companies in Mureș County: Grup Simex, FEPO and ELGAROM. Tool design, part production and zinc plating take place within the same group, with a single point of contact.',
        'meta_title' => 'The group: Grup Simex, FEPO and ELGAROM | ARGENTO GROUP',
        'meta_description' => 'ARGENTO GROUP brings together Grup Simex, FEPO and ELGAROM: die design, stamping and machining, electrolytic zinc plating. One request, one contact.',
        'sections' => [
            ['group_flow', [
                'heading' => 'Who does what',
                'intro' => 'Each part passes through the group companies in process order. For you, there is one request and one contact person.',
                'items' => [
                    ['company' => 'fepo', 'title' => 'Designs and builds the die', 'text' => 'Strip layout, tool construction, tryout and corrections, for every new part.'],
                    ['company' => 'grup-simex', 'title' => 'Stamps and machines', 'text' => 'Series progressive die stamping, turning, milling and EDM.'],
                    ['company' => 'elgarom', 'title' => 'Zinc plates', 'text' => 'Weak-acid electrolytic zinc plating, rack or barrel, with passivation.'],
                ],
                'note' => 'The finished part is delivered to you.',
            ]],
            ['cards', [
                'heading' => 'The group companies',
                'intro' => '',
                'items' => [
                    ['title' => 'Grup Simex', 'text' => 'The core company of the group: progressive die stamping, parts production, turning, milling and EDM.', 'url' => '{page:grup-simex}', 'label' => 'Company profile', 'illus' => 'icon-press'],
                    ['title' => 'FEPO', 'text' => 'Designs and builds the group’s progressive stamping dies and cold forming tools.', 'url' => '{page:fepo}', 'label' => 'Company profile', 'illus' => 'icon-die'],
                    ['title' => 'ELGAROM', 'text' => 'The group’s electrolytic zinc plating line in Târgu Mureș, with its own chemical laboratory.', 'url' => '{page:elgarom}', 'label' => 'Company profile', 'illus' => 'icon-bath'],
                ],
            ]],
            ['cards', [
                'heading' => 'Management',
                'intro' => 'We believe that quality products and services can only be made by quality people.',
                'items' => [
                    ['title' => 'Narcis Pop', 'text' => 'Chief Executive Officer', 'image' => 'portret-narcis-pop.jpg'],
                    ['title' => 'Horațiu Abrudan', 'text' => 'Technical Production Director', 'image' => 'portret-horatiu-abrudan.jpg'],
                    ['title' => 'Dorin Boțog', 'text' => 'Sales Director', 'image' => 'portret-dorin-botog.jpg'],
                ],
            ]],
            ['features', [
                'heading' => 'How we work with you',
                'intro' => '',
                'items' => [
                    ['title' => 'One request', 'text' => 'Send the drawing once. The request goes to the company responsible for the main process, and the others are involved internally.'],
                    ['title' => 'A complete technical answer', 'text' => 'Tooling, production and finishing are reviewed together, not one after another, and the quotation covers all of them.'],
                    ['title' => 'Verified values', 'text' => 'Published capabilities come from an internal register, with source, owner and review date.'],
                    ['title' => 'Protected drawings', 'text' => 'Files are used only for review and quotation. On request, we sign a non-disclosure agreement first.'],
                ],
            ]],
            ['text', [
                'heading' => 'Where we are',
                'body' => "- **Nazna, Sâncraiu de Mureș commune** – Grup Simex head office, Str. Mureșului nr. 1/A.\n- **Târgu Mureș** – ELGAROM zinc plating line, Str. Barajului nr. 3.\n\nBoth sites are in Mureș County, in central Romania. All requests are received at the same address and phone number, listed on the [Contact]({page:contact}) page.",
            ]],
            ['cta', [
                'heading' => 'Do you have a part to manufacture?',
                'text' => 'Send the drawing. An engineer will reply, not an automated form.',
                'button_label' => 'Request a quote',
                'button_url' => '{page:solicita-oferta}#formular',
                'secondary_label' => 'Quality and certification',
                'secondary_url' => '{page:calitate}',
            ]],
        ],
    ],

    'grup-simex' => [
        'template' => 'standard',
        'title' => 'Grup Simex',
        'nav' => 'Grup Simex',
        'lead' => 'The core company of ARGENTO GROUP: progressive die stamping, metal parts production and machining.',
        'meta_title' => 'Grup Simex: stamping and machining | ARGENTO GROUP',
        'meta_description' => 'Grup Simex, the core company of ARGENTO GROUP: progressive die stamping, series metal parts, turning, milling and EDM, in Nazna, Mureș County.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'grup-simex',
                'body' => "Grup Simex is the core company of the group. This is where parts are stamped in series from sheet metal strip, on progressive stamping dies designed and built by FEPO, and where machining is carried out: turning, milling and EDM.\n\nGrup Simex holds the group’s management system certifications; details are on the [Quality and certification]({page:calitate}) page. It is also the controller of the personal data collected through this website.",
            ]],
            ['photo_band', [
                'image' => 'cladire-grup-simex.jpg',
                'caption' => 'Grup Simex production hall',
            ]],
            ['cta', [
                'heading' => 'A part for stamping or machining?',
                'text' => 'Send the drawing and the annual volume. The request goes to the responsible engineer.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Progressive die stamping',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'fepo' => [
        'template' => 'standard',
        'title' => 'FEPO',
        'nav' => 'FEPO',
        'lead' => 'Design and manufacture of progressive stamping dies and cold forming tools within ARGENTO GROUP.',
        'meta_title' => 'FEPO: stamping die design and manufacture | ARGENTO GROUP',
        'meta_description' => 'FEPO designs and builds the progressive stamping dies and cold forming tools of ARGENTO GROUP: strip layout, 3D design, manufacture and tryout.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'fepo',
                'body' => "FEPO designs and builds the progressive stamping dies and the other cold forming tools used to manufacture the group’s parts. For every new part, the route is the same: part analysis, strip layout, 3D tool design, manufacture, tryout and corrections, up to the trial batch approved by the customer.\n\nFEPO tools work by cutting, piercing, bending and deep drawing, all cold. They are not moulds for plastic injection moulding or for casting.",
            ]],
            ['cta', [
                'heading' => 'Do you need a new die?',
                'text' => 'We can start from a drawing, a 3D model or an existing part.',
                'button_label' => 'Request die design',
                'button_url' => '{page:solicita-oferta}?proces=proiectare_stante&intrare=proiectare#formular',
                'secondary_label' => 'Die design and manufacture',
                'secondary_url' => '{tech:proiectare_stante}',
            ]],
        ],
    ],

    'elgarom' => [
        'template' => 'standard',
        'title' => 'ELGAROM',
        'nav' => 'ELGAROM',
        'lead' => 'The electrolytic zinc plating line of ARGENTO GROUP, in Târgu Mureș.',
        'meta_title' => 'ELGAROM: electrolytic zinc plating, Târgu Mureș | ARGENTO GROUP',
        'meta_description' => 'ELGAROM, the zinc plating company of ARGENTO GROUP: weak-acid electrolytic zinc plating, rack and barrel, passivation and a chemical laboratory in Târgu Mureș.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'elgarom',
                'body' => "ELGAROM operates the group’s electrolytic zinc plating line. The process is weak-acid: large or impact-sensitive parts are plated on racks, while small parts are plated in bulk in barrels. Passivation follows and, for small parts, a top coat on request. The baths are analysed in the line’s chemical laboratory.\n\nZinc plating can also be ordered on its own, for parts made elsewhere: a plating-only request goes directly to ELGAROM and does not require you to order the part.\n\nThe line was designed and built together with European partners. Rinse water is treated before discharge to remove chemicals harmful to the environment.",
            ]],
            ['cta', [
                'heading' => 'Do you have parts to zinc plate?',
                'text' => 'Send the drawing or a photo of the part, with the material and the quantity.',
                'button_label' => 'Request a zinc plating quote',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Guide: specifying zinc plating',
                'secondary_url' => '{page:ghid-zincare}',
            ]],
        ],
    ],

    'capacitati' => [
        'template' => 'capabilities',
        'title' => 'Capabilities and equipment',
        'nav' => 'Capabilities',
        'lead' => 'What we can produce and within which limits. Every value on this page comes from the internal register of technical claims, with source, owner and review date.',
        'meta_title' => 'Capabilities and equipment | ARGENTO GROUP',
        'meta_description' => 'Confirmed limits for progressive die stamping and electrolytic zinc plating, the processes of each ARGENTO GROUP company and the equipment list.',
        'sections' => [
            ['claims_table', [
                'heading' => 'Confirmed limits',
                'intro' => 'Values appear only after they have been approved in the register. For a part at the limit, send the drawing: we confirm it on the specific machine.',
                'items' => [
                    ['label' => 'Press force for progressive die stamping', 'claim' => 'stantare.prese'],
                    ['label' => 'Maximum part size for rack plating (L × W × H)', 'claim' => 'zincare.gabarit'],
                    ['label' => 'Maximum barrel load', 'claim' => 'zincare.tambur'],
                ],
            ]],
            ['process_matrix', [
                'heading' => 'Processes by company',
                'intro' => 'Who performs each process and who contributes to it.',
            ]],
            ['machines', [
                'heading' => 'Equipment',
                'intro' => '',
                'empty' => 'The equipment list, with manufacturer, model and capacity, will be published once the inventory is complete. Until then, we confirm the right machine for each part in the technical quotation.',
            ]],
            ['cta', [
                'heading' => 'Is your part at the limit?',
                'text' => 'Send the drawing and we will check it on the specific machine before quoting.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Technologies',
                'secondary_url' => '{page:tehnologii}',
            ]],
        ],
    ],

    'piese' => [
        'template' => 'standard',
        'title' => 'Parts and applications',
        'nav' => 'Parts',
        'lead' => 'Our own products made of zinc-plated sheet steel, and parts made to order from your drawing.',
        'meta_title' => 'Metal parts and applications | ARGENTO GROUP',
        'meta_description' => 'Post bases and angle brackets made of zinc-plated sheet steel, plus custom parts: stamped, bent, deep-drawn, CNC machined and electrolytically zinc plated.',
        'sections' => [
            ['cards', [
                'heading' => 'Catalogue products',
                'intro' => 'Sheet steel fixings with electrolytic zinc plating.',
                'items' => [
                    ['title' => 'Post bases', 'text' => 'U-shaped supports for timber posts and beams: with or without a rod, in 4 and 5 mm thickness.', 'url' => '{page:papuci-de-reazem}', 'label' => 'Data sheet', 'image' => 'papuc-de-reazem-tija.jpg'],
                    ['title' => 'Angle bracket', 'text' => 'A part with two flanges at right angles, for reinforcing and protecting corner joints.', 'url' => '{page:coltar-metalic}', 'label' => 'Details', 'image' => 'coltar-metalic.jpg'],
                    ['title' => 'Solar panel mounting parts', 'text' => 'Roof tile hooks, flat roof fixings and brackets for metal roofs, stamped and zinc plated.', 'url' => '{page:fixari-fotovoltaice}', 'label' => 'Details', 'image' => 'fixare-fv-carlig-tigla.jpg'],
                ],
            ]],
            ['cards', [
                'heading' => 'Custom parts',
                'intro' => 'We start from the drawing or 3D model of the part. The process is chosen according to geometry, material and annual volume.',
                'items' => [
                    ['title' => 'Parts stamped from strip', 'text' => 'Sheet metal parts with cut-outs, pierced holes and bends, completed in the same progressive stamping die.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progressive die stamping', 'illus' => 'strip-layout'],
                    ['title' => 'Bent and deep-drawn parts', 'text' => 'Sheet metal parts with flanges, cavities and ribs, delivered as finished parts.', 'url' => '{tech:productie_piese}', 'label' => 'Parts production', 'illus' => 'icon-press'],
                    ['title' => 'Turned and milled parts', 'text' => 'Bushings, shafts, flanges and prismatic parts, including tool components.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'CNC machining', 'illus' => 'cnc-lathe'],
                    ['title' => 'EDM contours', 'text' => 'Contours and cavities in hard materials, where a cutting tool cannot reach.', 'url' => '{tech:electroeroziune}', 'label' => 'EDM', 'illus' => 'edm-wire'],
                    ['title' => 'Zinc plating for existing parts', 'text' => 'Electrolytic zinc plating for parts made within the group or supplied by you.', 'url' => '{tech:zincare_electrolitica}', 'label' => 'Electrolytic zinc plating', 'illus' => 'icon-bath'],
                    ['title' => 'Dies for your part', 'text' => 'Tool design and manufacture, from strip layout to trial batch.', 'url' => '{tech:proiectare_stante}', 'label' => 'Die design', 'illus' => 'icon-die'],
                ],
            ]],
            ['cta', [
                'heading' => 'Have a part that is not listed here?',
                'text' => 'The list is not exhaustive. Send the drawing and we will tell you how we can make it.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Industries',
                'secondary_url' => '{page:industrii}',
            ]],
        ],
    ],

    'papuci-de-reazem' => [
        'template' => 'standard',
        'title' => 'Post bases',
        'nav' => 'Post bases',
        'lead' => 'U-shaped supports made of electrolytically zinc-plated sheet steel, for fixing timber posts and beams. Five series, with or without a rod, in 4 and 5 mm thickness.',
        'meta_title' => 'Zinc-plated steel post bases | ARGENTO GROUP',
        'meta_description' => 'U-shaped post bases, with or without a rod, made of electrolytically zinc-plated steel: article codes, dimensions A, B, C, thicknesses and fixing holes.',
        'sections' => [
            ['intro', [
                'heading' => 'What they are and where they are used',
                'body' => "A post base holds the end of a timber post or beam and fixes it to the foundation or to another timber element.\n\n- **Application:** non-structural angle joints, posts, joint reinforcement, furniture.\n- **Base material:** solid timber, plywood or glued laminated timber.\n- **Fixing into timber:** anchor nails Ø10 × 80 mm.\n- **Material and finish:** steel, electrolytically zinc plated.",
                'image' => 'papuc-de-reazem-placa.jpg',
                'image_side' => 'right',
            ]],
            ['spec_table', [
                'heading' => 'U-shape with foot plate, 4 mm thick',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Article code|A (mm)|B (mm)|C (mm)|Thickness (mm)|Holes, flange A|Ø flange A (mm)|Holes, flange B|Ø flange B (mm)',
                'rows' => "71217|101|60|102|4|2/1|Ø11 / oval 12 × 25|6/6|Ø6 / Ø11\n71218|121|60|102|4|2/1|Ø11 / oval 12 × 25|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-shape with foot plate, 5 mm thick',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Article code|A (mm)|B (mm)|C (mm)|Thickness (mm)|Holes, flange A|Ø flange A (mm)|Holes, flange B|Ø flange B (mm)',
                'rows' => "71286|71|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6.5 / Ø11\n71287|81|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6.5 / Ø11\n71288|91|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6.5 / Ø11\n71289|101|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6.5 / Ø11\n71290|121|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6.5 / Ø11\n71400 700|141|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6.5 / Ø11\n71324 150|151|60|125|5|2/1|Ø11 / oval 12 × 25|6/6|Ø6.5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-shape with rod, 4 mm thick',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Article code|A (mm)|B (mm)|C (mm)|Thickness (mm)|Holes, flange B|Ø flange B (mm)',
                'rows' => "71315|81|60|102|4|6/6|Ø6 / Ø11\n71316|91|60|102|4|6/6|Ø6 / Ø11\n71317|101|60|102|4|6/6|Ø6 / Ø11\n71318|121|60|102|4|6/6|Ø6 / Ø11\n71320|141|60|102|4|6/6|Ø6 / Ø11\n71321 150|151|60|102|4|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-shape with rod, 5 mm thick',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Article code|A (mm)|B (mm)|C (mm)|Thickness (mm)|Holes, flange A|Ø flange A (mm)|Holes, flange B|Ø flange B (mm)',
                'rows' => "71296|91|60|125|5|2|Ø11|6/6|Ø6.5 / Ø11\n71297|101|60|125|5|2|Ø11|6/6|Ø6.5 / Ø11\n71298|121|60|125|5|2|Ø11|6/6|Ø6.5 / Ø11\n71300|141|60|125|5|2|Ø11|6/6|Ø6.5 / Ø11\n71322 150|151|60|125|5|2|Ø11|6/6|Ø6.5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-shape with rod and base plate, 5 mm thick',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Article code|A (mm)|B (mm)|C (mm)|Thickness (mm)|Holes, flange B|Ø flange B (mm)',
                'rows' => "71517|101|60|102|5|6|Ø11\n71518|121|60|102|5|6|Ø11\n71520|141|60|102|5|6|Ø11\n71521|151|60|102|5|6|Ø11",
                'note' => 'A – inner opening between the flanges; B – flange width; C – flange height. The article codes are those of the ARGENTO GROUP catalogue.',
            ]],
            ['features', [
                'heading' => 'Why electrolytic zinc plating',
                'intro' => '',
                'items' => [
                    ['title' => 'Even appearance', 'text' => 'The electrolytic layer is thin and smooth, suitable for elements that remain visible.'],
                    ['title' => 'Controlled thickness', 'text' => 'The zinc layer thickness is set through the process parameters, according to the environment in which the part is installed.'],
                    ['title' => 'Finish done within the group', 'text' => 'Zinc plating is carried out on the ARGENTO GROUP line in Târgu Mureș, so the series and the finish are planned together.'],
                ],
            ]],
            ['text', [
                'heading' => 'Display systems',
                'body' => 'For retailers, post bases are also supplied on fully stocked display systems, in two standard widths: 700 mm and 1000 mm. The system is easy to assemble and adapts to the shop’s product range.',
            ]],
            ['cta', [
                'heading' => 'Request a quote for post bases',
                'text' => 'Tell us the article codes, the quantities and the country of delivery.',
                'button_label' => 'Request a quote',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese#formular',
                'secondary_label' => 'All parts',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'coltar-metalic' => [
        'template' => 'standard',
        'title' => 'Angle bracket',
        'nav' => 'Angle bracket',
        'lead' => 'A sheet metal part with two flanges at right angles, used to reinforce and protect corner joints.',
        'meta_title' => 'Perforated zinc-plated steel angle bracket | ARGENTO GROUP',
        'meta_description' => 'Perforated metal angle brackets for corner joints in timber and metal: stamped from strip, electrolytically zinc plated, in custom versions made to drawing.',
        'sections' => [
            ['intro', [
                'heading' => 'Use',
                'body' => "The perforated metal angle bracket connects two elements set at right angles, most often in timber construction: beams, rafters, posts, shelving and furniture. The holes in both flanges allow fixing with nails or screws.\n\nDimensions, thickness and hole layout are defined by the application. For your own series, send the drawing or the basic dimensions and the annual volume.",
                'image' => 'coltar-metalic.jpg',
                'image_side' => 'right',
            ]],
            ['features', [
                'heading' => 'How it is made',
                'intro' => '',
                'items' => [
                    ['title' => 'Stamped from strip', 'text' => 'The outline, the holes and the bend can be produced in the same progressive stamping die, with every press stroke.'],
                    ['title' => 'Electrolytically zinc plated', 'text' => 'Corrosion protection and an even appearance, on the group’s zinc plating line.'],
                    ['title' => 'Custom versions', 'text' => 'Equal or unequal flanges, thicknesses and holes to your drawing.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Do you need angle brackets in series?',
                'text' => 'Send the drawing or the basic dimensions, the material and the annual volume.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Post bases',
                'secondary_url' => '{page:papuci-de-reazem}',
            ]],
        ],
    ],

    'fixari-fotovoltaice' => [
        'template' => 'standard',
        'title' => 'Solar panel mounting parts',
        'nav' => 'Solar mounting parts',
        'lead' => 'Roof tile hooks, flat roof fixings and brackets for metal roofs, stamped from steel and electrolytically zinc plated within the group.',
        'meta_title' => 'Solar panel mounting parts | ARGENTO GROUP',
        'meta_description' => 'Roof tile hooks, flat roof fixings and brackets for metal roofs for solar panels, stamped from steel and electrolytically zinc plated within the group.',
        'sections' => [
            ['text', [
                'heading' => 'What the range includes',
                'body' => "- **Adjustable hook for universal roof tiles**\n- **Fixed hook for universal roof tiles**\n- **Flat roof mounting parts**\n- **Bracket for metal sheet roofs**\n\nThe parts are stamped from steel strip and electrolytically zinc plated on the group's line. Dimensions, thickness and holes are set to suit the mounting system and the roof type. For your own series, send the drawing or a reference part.",
            ]],
            ['gallery', [
                'heading' => 'Examples from production',
                'intro' => '',
                'images' => ['fixare-fv-carlig-tigla.jpg', 'fixare-fv-carlig-profil.jpg', 'fixare-fv-prindere-panou.jpg', 'fixare-fv-prindere-profil.jpg'],
            ]],
            ['cta', [
                'heading' => 'Need mounting parts in series?',
                'text' => 'Send the drawing or a reference part, the material and the annual volume.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese&intrare=desen#formular',
                'secondary_label' => 'All parts',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'industrii' => [
        'template' => 'industries',
        'title' => 'Industries',
        'nav' => 'Industries',
        'lead' => 'The sectors we target with stamping, machining and zinc plating. We show proven experience separately, in documented projects.',
        'meta_title' => 'Industries: automotive, construction, farm, electrical | ARGENTO GROUP',
        'meta_description' => 'Stamped, machined and zinc-plated metal components for the automotive industry, construction, agricultural machinery and electrical equipment.',
        'sections' => [
            ['cards', [
                'heading' => 'Target sectors',
                'intro' => '',
                'claim' => 'stantare.sectoare-vizate',
                'items' => [
                    ['title' => 'Automotive', 'text' => 'Supports, clips, brackets and other parts stamped from strip, in stable series over several years. The trial batch is approved before series production.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progressive die stamping', 'illus' => 'icon-auto'],
                    ['title' => 'Construction', 'text' => 'Zinc-plated sheet metal fixings for timber and steel structures, such as post bases and angle brackets.', 'url' => '{page:piese}', 'label' => 'Parts and applications', 'illus' => 'icon-build'],
                    ['title' => 'Agricultural machinery', 'text' => 'Bent or deep-drawn sheet metal parts and machined parts, zinc plated for outdoor use.', 'url' => '{tech:productie_piese}', 'label' => 'Parts production', 'illus' => 'icon-agri'],
                    ['title' => 'Electrical equipment', 'text' => 'Contacts, clamps, brackets and sheet metal housings, with dense hole patterns and dimensions that repeat from one part to the next.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progressive die stamping', 'illus' => 'icon-electric'],
                    ['title' => 'Household appliances', 'text' => 'Hinges, panels, brackets and sheet metal housings for household appliances, stamped in series and zinc plated where needed.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progressive die stamping', 'illus' => 'icon-press'],
                    ['title' => 'Industrial equipment and petrochemicals', 'text' => 'Turned, milled and EDM-machined parts for machinery, installations and industrial equipment, including the petrochemical industry.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'CNC machining', 'illus' => 'icon-die'],
                ],
                'note' => 'These are the sectors we target commercially, not a client list. Completed projects appear on the [Projects]({page:proiecte}) page, only with the clients’ consent.',
            ]],
            ['steps', [
                'heading' => 'What we need for any request, whatever the industry',
                'intro' => '',
                'items' => [
                    ['title' => 'Volume', 'text' => 'Estimated annual quantity, batch size and project lifetime.'],
                    ['title' => 'Material', 'text' => 'Grade, standard and thickness of the sheet or bar.'],
                    ['title' => 'Critical dimensions', 'text' => 'The dimensions that matter for assembly, and their tolerances.'],
                    ['title' => 'Finish', 'text' => 'Zinc plating, passivation or another treatment, and the environment in which the part works.'],
                    ['title' => 'Delivery', 'text' => 'Country of delivery and the required packaging.'],
                ],
                'note' => '',
            ]],
            ['cta', [
                'heading' => 'Working in another sector?',
                'text' => 'What matters is the part, not the industry label. Send the drawing.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guide: preparing the drawing',
                'secondary_url' => '{page:ghid-desen}',
            ]],
        ],
    ],

    'proiecte' => [
        'template' => 'projects',
        'title' => 'Projects',
        'nav' => 'Projects',
        'lead' => 'Case studies with the requirement, the solution and the result. We publish a project only with the client’s consent.',
        'meta_title' => 'Projects and case studies | ARGENTO GROUP',
        'meta_description' => 'ARGENTO GROUP case studies: requirement, material, geometry, solution, finish, inspection and result for each part, published with the client’s consent.',
        'sections' => [
            ['steps', [
                'heading' => 'What each documented project covers',
                'intro' => '',
                'items' => [
                    ['title' => 'Requirement', 'text' => 'What the part had to do and what constraints the project had.'],
                    ['title' => 'Material', 'text' => 'Material grade and thickness, and the reason for the choice.'],
                    ['title' => 'Geometry', 'text' => 'The features that decided the process: bends, deep-drawn features, holes, critical dimensions.'],
                    ['title' => 'Solution', 'text' => 'The process and tool chosen, and why.'],
                    ['title' => 'Finish', 'text' => 'The coating applied and the corrosion requirement.'],
                    ['title' => 'Inspection', 'text' => 'How the part was checked: trial batch, measured dimensions, coating thickness.'],
                    ['title' => 'Result', 'text' => 'What was delivered and what the client gained.'],
                ],
                'note' => '',
            ]],
            ['projects', [
                'heading' => 'Published projects',
                'intro' => '',
                'empty' => 'The first case studies are being prepared together with the clients who approve them. In the meantime, we can show you parts similar to yours on request.',
            ]],
            ['cta', [
                'heading' => 'Do you have a similar part?',
                'text' => 'Send the drawing and we will tell you which solution we would use.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Parts and applications',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'calitate' => [
        'template' => 'quality',
        'title' => 'Quality and certification',
        'nav' => 'Quality',
        'lead' => 'Certified management systems, a trial batch approved before series production and a chemical laboratory for the zinc plating line.',
        'meta_title' => 'Quality and ISO certification | ARGENTO GROUP',
        'meta_description' => 'ISO 9001, ISO 14001 and ISO 45001 certification at Grup Simex, a trial batch approved by the client before series production and a chemical lab for zinc plating.',
        'sections' => [
            ['certificates', [
                'heading' => 'Certification',
                'intro' => '',
                'claim' => 'grup.iso',
                'holder' => 'GRUP SIMEX SRL',
                'issuer' => 'SYSTEMA România',
                'items' => [
                    ['standard' => 'ISO 9001', 'title' => 'Quality management system'],
                    ['standard' => 'ISO 14001', 'title' => 'Environmental management system'],
                    ['standard' => 'ISO 45001', 'title' => 'Occupational health and safety management system'],
                ],
                'note' => 'We send copies of the certificates, with scope and validity, on request, as part of supplier qualification.',
            ]],
            ['steps', [
                'heading' => 'How we check the part',
                'intro' => '',
                'items' => [
                    ['title' => 'Drawing review', 'text' => 'Critical dimensions, tolerances and finish are agreed with you before quoting.'],
                    ['title' => 'Tool tryout', 'text' => 'The first parts from the die are measured, and the tool is corrected until the dimensions are within tolerance.'],
                    ['title' => 'Trial batch', 'text' => 'Every new part goes through a trial batch sent for approval. Series production starts after your approval.'],
                    ['title' => 'In-series inspection', 'text' => 'Critical dimensions are checked throughout the series, at a frequency agreed with you.'],
                    ['title' => 'Zinc plating inspection', 'text' => 'The baths are analysed in the chemical laboratory, and the thickness of the deposited zinc layer is determined in the laboratory.'],
                ],
                'note' => '',
            ]],
            ['intro', [
                'heading' => 'The chemical laboratory of the zinc plating line',
                'body' => 'The concentrations of the active baths are analysed regularly in the laboratory of the zinc plating line in Târgu Mureș, and the process parameters are monitored electronically. This keeps the zinc layer consistent from one batch to the next.',
                'image' => 'laborator-chimic.jpg',
                'image_side' => 'left',
            ]],
            ['documents', [
                'heading' => 'Documents',
                'intro' => '',
                'category' => 'certificat',
            ]],
            ['cta', [
                'heading' => 'Qualifying a new supplier?',
                'text' => 'Tell us which documents your purchasing procedure requires.',
                'button_label' => 'Write to us',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Request a quote',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'resurse' => [
        'template' => 'standard',
        'title' => 'Technical resources',
        'nav' => 'Resources',
        'lead' => 'Guides for buyers and engineers, and a glossary of cold pressworking operations.',
        'meta_title' => 'Technical resources: guides and glossary | ARGENTO GROUP',
        'meta_description' => 'Guides on stamping versus laser cutting, preparing drawings, tooling cost and specifying zinc plating, plus a glossary of cold pressworking operations.',
        'sections' => [
            ['cards', [
                'heading' => 'Guides',
                'intro' => 'Answers to the questions we are asked most often before a quotation.',
                'items' => [
                    ['title' => 'Stamping or laser cutting?', 'text' => 'Volume, geometry and the right moment for a dedicated tool.', 'url' => '{page:ghid-stantare-laser}', 'label' => 'Read the guide', 'illus' => 'laser-stamp'],
                    ['title' => 'Preparing your drawing for a quotation', 'text' => 'Which files and data to send so that the quotation arrives quickly.', 'url' => '{page:ghid-desen}', 'label' => 'Read the guide', 'illus' => 'drawing'],
                    ['title' => 'Tooling cost versus volume', 'text' => 'How the die is amortised and from what volume it becomes cheaper.', 'url' => '{page:ghid-cost-stanta}', 'label' => 'Read the guide', 'illus' => 'cost-curve'],
                    ['title' => 'Specifying zinc plating', 'text' => 'Layer thickness, passivation and the parts that need attention.', 'url' => '{page:ghid-zincare}', 'label' => 'Read the guide', 'illus' => 'zinc-layer'],
                ],
            ]],
            ['glossary', [
                'heading' => 'Glossary',
                'intro' => 'Cold pressworking operations and the terms used in our quotations.',
                'items' => [
                    ['term' => 'Progressive stamping die', 'text' => 'A cold forming tool with several stations. The strip advances by one pitch with every press stroke, and the part is completed in the last station.'],
                    ['term' => 'Pitch (feed)', 'text' => 'The distance the strip advances between two press strokes.'],
                    ['term' => 'Strip', 'text' => 'Sheet metal slit to the required width, from which the parts are stamped.'],
                    ['term' => 'Pilot', 'text' => 'An element that locates the strip in each station before the tool works.'],
                    ['term' => 'Punch', 'text' => 'The active part of the tool that enters the material and cuts or forms it.'],
                    ['term' => 'Die plate', 'text' => 'The plate with the cutting openings that the punches enter.'],
                    ['term' => 'Stripper plate', 'text' => 'The plate that strips the strip off the punches after every stroke.'],
                    ['term' => 'Die clearance', 'text' => 'The gap between punch and die plate. It affects the burr and the tool life.'],
                    ['term' => 'Burr', 'text' => 'The ridge of material left on the cut edge.'],
                    ['term' => 'Shearing', 'text' => 'Separating material along an open contour, with two mating cutting edges.'],
                    ['term' => 'Cutting off', 'text' => 'Cutting along an open contour, across the length of the strip.'],
                    ['term' => 'Blanking', 'text' => 'Cutting along a closed contour, by which the part is fully separated from the strip.'],
                    ['term' => 'Piercing', 'text' => 'Cutting along a closed contour in which the separated part is scrap.'],
                    ['term' => 'Lancing', 'text' => 'Cutting along an open contour without fully separating the material.'],
                    ['term' => 'Trimming', 'text' => 'Removing excess material from the edge of deep-drawn parts.'],
                    ['term' => 'Bending', 'text' => 'Changing the shape of the blank without removing material.'],
                    ['term' => 'Roll bending', 'text' => 'Bending sheet or strip into a cylindrical or conical shape.'],
                    ['term' => 'Curling', 'text' => 'Bending the edge of a blank into a circular shape.'],
                    ['term' => 'Deep drawing', 'text' => 'Turning a flat blank into a hollow part, or deepening a hollow part.'],
                    ['term' => 'Flanging / collar drawing', 'text' => 'Forming a collar or a flange around a hole or along an edge.'],
                    ['term' => 'Embossing', 'text' => 'Shallow forming for stiffening ribs, lettering or markings.'],
                    ['term' => 'Seaming', 'text' => 'Joining two sheets by bends parallel to the edge.'],
                    ['term' => 'Eyelet and collar riveting', 'text' => 'Joining parts by deforming eyelets or the collar of one of the parts.'],
                    ['term' => 'Cutting die and forming die', 'text' => 'In current practice, a cutting die performs only cutting operations, while a forming die performs at least one plastic forming operation. Both work cold, on a press, and are not injection or casting moulds.'],
                    ['term' => 'Cold and hot deep drawing', 'text' => 'Cold drawing, without heating the blank, is used for thin sheet. Hot drawing, with the blank heated first, is used for thick or hard material and simple shapes.'],
                    ['term' => 'Shaving', 'text' => 'Cutting the excess material from the part contour to reach the final dimension and a clean edge.'],
                    ['term' => 'Tab joining', 'text' => 'Joining two parts by bending one over the other or by lancing them together.'],
                    ['term' => 'Coining', 'text' => 'Imprinting a profile or pattern on the part surface by plastic deformation between punch and die, as with coins and medals.'],
                    ['term' => 'Trial batch', 'text' => 'The first parts produced with the new tool, sent to the client for approval before series production.'],
                    ['term' => 'Electrolytic zinc plating', 'text' => 'Depositing a zinc layer on the part by electrolysis, in a bath of zinc salts.'],
                    ['term' => 'Passivation', 'text' => 'A conversion treatment after zinc plating that slows down zinc corrosion and gives the final colour.'],
                    ['term' => 'Barrel', 'text' => 'A rotating container in which small parts are zinc plated in bulk.'],
                    ['term' => 'Plating rack', 'text' => 'A support on which large or sensitive parts are fixed individually in the bath.'],
                    ['term' => 'Hydrogen embrittlement', 'text' => 'Loss of toughness in hard steels caused by hydrogen absorbed during the process. It is prevented by heat treatment after zinc plating.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Have a question that is not covered here?',
                'text' => 'Write to us. An engineer will reply.',
                'button_label' => 'Contact',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Request a quote',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'ghid-stantare-laser' => [
        'template' => 'standard',
        'title' => 'Stamping or laser cutting?',
        'nav' => 'Stamping or laser',
        'lead' => 'How to choose between laser cutting with press brake bending and progressive die stamping: volume, geometry, tolerances and the right moment for a dedicated tool.',
        'meta_title' => 'Progressive die stamping or laser cutting? Guide | ARGENTO GROUP',
        'meta_description' => 'When a progressive stamping die pays off and when to stay with laser cutting and bending: tooling cost, piece price, shapes, tolerances and time to first part.',
        'sections' => [
            ['intro', [
                'heading' => 'In short',
                'body' => "Laser cutting needs no tool: the part can be made directly from the DXF file, and a drawing change only means a new program. Progressive die stamping requires a dedicated tool, but then produces a finished part with every press stroke, with very good repeatability.\n\nThe rule of thumb: **laser wins for prototypes, small series and drawings that are still changing; the die wins when the annual volume is high and the drawing is stable.** The break-even point depends on the part and is calculated, not guessed.",
                'illus' => 'laser-stamp',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'The deciding criteria',
                'body' => "| Criterion | Laser cutting and bending | Progressive die stamping |\n|---|---|---|\n| Tooling cost | No dedicated tool | Dedicated tool, amortised over the series |\n| Piece price | Higher; rises with contour length and number of bends | Low; one part per stroke |\n| Time to first part | Days | Weeks, for tool design and manufacture |\n| Drawing changes | Simple: the program is changed | Require tool modification |\n| Shapes | Complex contours; bends on a press brake | Bends, deep-drawn features, ribs, embossing and dense hole patterns in the same tool |\n| Edge | No mechanical burr; heat-affected zone | Sheared zone and fracture zone; burr controlled by the die clearance |\n| Repeatability | Good; depends on each bend | Very good; the geometry is set by the tool |",
            ]],
            ['text', [
                'heading' => 'When the die pays off',
                'body' => "- The annual volume is high and recurring – typically tens of thousands of parts a year, but the threshold depends on the part.\n- The drawing is stable for several years.\n- The part has formed features – deep-drawn features, ribs, embossing – that are hard to produce on a press brake.\n- The piece price matters more than the initial investment.\n- Dimensions must be identical from one batch to the next.",
            ]],
            ['text', [
                'heading' => 'When to stay with laser',
                'body' => "- Prototypes and pre-series.\n- Small volumes or irregular orders.\n- The drawing is still changing.\n- Parts that are large for a die, with a simple contour and low quantities.",
            ]],
            ['text', [
                'heading' => 'The mixed route',
                'body' => "A common route: the pre-series is made by laser cutting and bending while the drawing is being validated; the progressive die is built once the drawing is frozen. It pays to design the part from the start so that it can be stamped without redesign: realistic bend radii, sufficient distances between holes and edges, no sharp internal corners.\n\nIn the quotation we tell you which route we recommend and what the recommendation is based on. Costs are compared in the guide [Tooling cost versus volume]({page:ghid-cost-stanta}).",
            ]],
            ['cta', [
                'heading' => 'Not sure which process fits?',
                'text' => 'Send the drawing and the annual volume. We will recommend a route and explain why.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Progressive die stamping',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'ghid-desen' => [
        'template' => 'standard',
        'title' => 'Preparing your drawing for a quotation',
        'nav' => 'Preparing the drawing',
        'lead' => 'Which files and information to send so that the quotation arrives quickly and without follow-up questions.',
        'meta_title' => 'How to prepare your drawing for a quotation | ARGENTO GROUP',
        'meta_description' => 'What to send for a metal parts quotation: STEP 3D model, PDF drawing, material, volumes, tolerances, finish and delivery. The checklist our engineers use.',
        'sections' => [
            ['intro', [
                'heading' => 'In short',
                'body' => 'A correct quotation for a metal part depends on four things: geometry, material, volume and finish. If one of them is missing, the quotation is delayed or based on assumptions. The list below is also the list checked by the engineer who receives your request.',
                'illus' => 'drawing',
                'image_side' => 'right',
            ]],
            ['steps', [
                'heading' => 'What to send',
                'intro' => '',
                'items' => [
                    ['title' => '3D model', 'text' => 'STEP: the exact geometry, which we measure directly. For sheet metal parts, the flat pattern is also derived from the model.'],
                    ['title' => '2D drawing', 'text' => 'PDF: the dimensions, tolerances and notes that are not visible in the model. Where the model and the drawing differ, the drawing takes precedence.'],
                    ['title' => 'Flat pattern', 'text' => 'DXF, optional, for sheet metal parts. We check it against the model anyway.'],
                    ['title' => 'Material', 'text' => 'Grade and standard, for example DC01 to EN 10130 or S355MC to EN 10149-2, the nominal thickness and any existing coating on the sheet.'],
                    ['title' => 'Volumes', 'text' => 'Estimated annual quantity, batch size and project lifetime in years. They show whether a dedicated tool pays off.'],
                    ['title' => 'Finish', 'text' => 'Zinc plating, passivation or another treatment, and the environment in which the part works.'],
                    ['title' => 'Delivery', 'text' => 'Country of delivery, delivery terms and the required packaging.'],
                ],
                'note' => '',
            ]],
            ['text', [
                'heading' => 'Tolerances: what matters',
                'body' => "- Mark the **critical dimensions**, the ones that matter for assembly. The rest can follow a general tolerance, for example ISO 2768-m.\n- Very tight tolerances across the whole part increase tooling and inspection costs with no real benefit.\n- For stamped parts, specify the **burr side** if it matters to you.\n- For zinc-plated parts, state whether the dimensions apply before or after coating: the zinc layer adds thickness on every face.",
            ]],
            ['text', [
                'heading' => 'File formats and confidentiality',
                'body' => 'The quotation form accepts STEP, DXF and PDF files. Files are used only for technical review and quotation. If the drawing cannot be sent before a non-disclosure agreement is in place, tick the option in the form: we sign the agreement first, then receive the drawing.',
            ]],
            ['text', [
                'heading' => 'No drawing yet?',
                'body' => 'We can also start from a dimensioned sketch, a sample part or a description of the function. Choose “I need design work” in the form, and an engineer will contact you for details.',
            ]],
            ['cta', [
                'heading' => 'Have everything ready?',
                'text' => 'The form asks for exactly the data in this list.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'I need design work',
                'secondary_url' => '{page:solicita-oferta}?intrare=proiectare#formular',
            ]],
        ],
    ],

    'ghid-cost-stanta' => [
        'template' => 'standard',
        'title' => 'Tooling cost versus volume',
        'nav' => 'Tooling cost',
        'lead' => 'How a dedicated tool compares with the piece price, and from what volume progressive die stamping becomes the cheaper option.',
        'meta_title' => 'Stamping die cost versus volume: guide | ARGENTO GROUP',
        'meta_description' => 'How to calculate cost per part with the tool amortised, and the break-even volume between progressive die stamping and laser cutting. Formula, example, cost drivers.',
        'sections' => [
            ['intro', [
                'heading' => 'In short',
                'body' => 'The cost of a stamped part has two components: the tool, paid once, and the piece price, paid for every part. The larger the series, the smaller the tool’s share in each part. That is why a fair comparison with a process without tooling (laser cutting, machining) is made over the whole project lifetime, not on the first batch.',
                'illus' => 'cost-curve',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'The formula',
                'body' => "**Cost per part = piece price + tooling cost ÷ total number of parts**\n\nThe total number of parts is the annual volume multiplied by the project lifetime in years. Two processes cost the same at the break-even volume:\n\n**Break-even volume = tooling cost ÷ (piece price without tool − stamped piece price)**\n\nAbove this volume, the die is cheaper; below it, the process without tooling.",
            ]],
            ['text', [
                'heading' => 'An example',
                'body' => "The values are illustrative; they are not ARGENTO GROUP prices.\n\n| | Laser cutting and bending | Progressive die stamping |\n|---|---|---|\n| Tooling cost | – | €12,000 |\n| Piece price | €1.10 | €0.20 |\n| Volume: 20,000 parts/year × 3 years | 60,000 parts | 60,000 parts |\n| Cost per part, tooling included | €1.10 | €0.20 + €12,000 ÷ 60,000 = €0.40 |\n| Total project cost | €66,000 | €24,000 |\n\nThe break-even volume is €12,000 ÷ (€1.10 − €0.20) ≈ 13,300 parts. At 60,000 parts, the die saves €42,000. At 5,000 parts, laser would have been cheaper.",
            ]],
            ['features', [
                'heading' => 'What drives tooling cost',
                'intro' => '',
                'items' => [
                    ['title' => 'Number of stations', 'text' => 'Each operation – piercing, bending, deep drawing – adds a station to the die.'],
                    ['title' => 'Part size', 'text' => 'A wider strip needs larger plates and a larger press.'],
                    ['title' => 'Material', 'text' => 'Hard or thick sheet wears the punches faster and requires better materials for the active elements.'],
                    ['title' => 'Tolerances', 'text' => 'Tight dimensions require additional guiding and control in the tool.'],
                    ['title' => 'Total volume', 'text' => 'The number of parts over the whole project lifetime decides the construction and the materials of the tool.'],
                ],
            ]],
            ['text', [
                'heading' => 'How tooling appears in our quotation',
                'body' => 'In ARGENTO GROUP quotations, the tooling cost is a separate line item from the piece price, so that you can do the calculation above yourself. If you do not yet know the volume, we quote several quantity tiers.',
            ]],
            ['cta', [
                'heading' => 'Want the calculation for your part?',
                'text' => 'Send the drawing, the annual volume and the project lifetime.',
                'button_label' => 'Send the drawing',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Guide: stamping or laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'ghid-zincare' => [
        'template' => 'standard',
        'title' => 'Specifying electrolytic zinc plating',
        'nav' => 'Specifying zinc plating',
        'lead' => 'What to write on the drawing or in the order for electrolytic zinc plating: layer thickness, passivation, corrosion resistance and the parts that need attention.',
        'meta_title' => 'How to specify electrolytic zinc plating | ARGENTO GROUP',
        'meta_description' => 'Zinc layer thickness to ISO 2081, Cr(VI)-free passivation types, salt spray testing, hydrogen embrittlement and an example of a drawing note.',
        'sections' => [
            ['intro', [
                'heading' => 'In short',
                'body' => 'Electrolytic zinc plating deposits a thin, even layer of zinc on steel parts. A complete specification has three elements: **layer thickness**, **passivation type** and, if needed, **sealing (top coat)**. The reference standard for steel parts is ISO 2081; for threaded fasteners, ISO 4042.',
                'illus' => 'zinc-layer',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Layer thickness',
                'body' => "The thickness is chosen according to the environment in which the part works:\n\n| Service environment | Indicative minimum thickness |\n|---|---|\n| Dry indoor | 5 µm |\n| Indoor, with occasional condensation | 8 µm |\n| Outdoor, moderate climate | 12 µm |\n| Aggressive outdoor | 25 µm |\n\nThe values follow the service conditions in ISO 2081 and are indicative; the actual service conditions decide. On the drawing, state the minimum thickness on significant surfaces.",
            ]],
            ['text', [
                'heading' => 'Passivation',
                'body' => "After zinc plating, the parts are passivated. Passivation slows down the white corrosion of zinc and gives the final colour:\n\n- **clear (bluish)** – silver appearance, for indoor use;\n- **thick-film (iridescent)** – higher corrosion resistance, iridescent tint;\n- **black** – for appearance, usually with sealing.\n\nCurrent passivations do not contain hexavalent chromium (Cr VI), in line with European requirements (RoHS, ELV, REACH). We confirm the combinations available on our line in the quotation.",
            ]],
            ['text', [
                'heading' => 'Corrosion resistance',
                'body' => 'If the requirement is expressed in hours of salt spray (ISO 9227, NSS test), state the number of hours to white corrosion and to red rust. The test compares coatings with each other; it does not translate directly into years of real service.',
            ]],
            ['text', [
                'heading' => 'Parts that need attention',
                'body' => "- **High-strength steels** (indicatively above 1000 MPa or above 320 HV, including springs and hardened parts): there is a risk of hydrogen embrittlement, and a de-embrittlement heat treatment is required after zinc plating. Tell us the hardness of the part.\n- **Threads:** the zinc layer reduces the thread clearance; threads are dimensioned with the coating taken into account.\n- **Cavities and blind holes:** less zinc is deposited inside, and the solution must be able to drain.\n- **Small parts in bulk:** these are zinc plated in a barrel; large or impact-sensitive parts on plating racks.\n- **Part size:** the maximum dimensions for rack plating are on the [Capabilities and equipment]({page:capacitati}) page.",
            ]],
            ['text', [
                'heading' => 'Example of a drawing note',
                'body' => "> Electrolytic zinc plating to ISO 2081, zinc layer min. 8 µm on significant surfaces, clear Cr(VI)-free passivation, no sealing.\n\nA note like this answers all the questions we would ask before quoting.",
            ]],
            ['cta', [
                'heading' => 'Do you have parts to zinc plate?',
                'text' => 'Plating-only requests go directly to the zinc plating line and are quoted separately.',
                'button_label' => 'Request a zinc plating quote',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Electrolytic zinc plating',
                'secondary_url' => '{tech:zincare_electrolitica}',
            ]],
        ],
    ],
];
