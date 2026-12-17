<?php

/**
 * ARGENTO GROUP editorial pages, German translation of ro.php (Sie-form).
 *
 * Same keys and order as ro.php. Fields NOT translated: template, type, company, claim, url, button_url,
 * secondary_url, illus, image, image_side, standard, holder, issuer, category.
 * Internal links {page:key} and {tech:process} are resolved at render time, in the page language.
 */
return [

    'tehnologii' => [
        'template' => 'standard',
        'title' => 'Technologien',
        'nav' => 'Technologien',
        'lead' => 'Von der Konstruktion des Stanzwerkzeugs bis zum verzinkten Teil: die Verfahren, die ARGENTO GROUP für Metallkomponenten in Serie ausführt.',
        'meta_title' => 'Technologien: Stanzen, Zerspanung, Verzinkung | ARGENTO GROUP',
        'meta_description' => 'Folgeverbundstanzen, Konstruktion und Bau von Stanzwerkzeugen, Metallteile, CNC-Bearbeitung, Funkenerosion und galvanische Verzinkung aus einer Gruppe.',
        'sections' => [
            ['technologies', ['heading' => '', 'intro' => '']],
            ['features', [
                'heading' => 'Wie wir das Verfahren wählen',
                'intro' => 'Wir gehen nicht von der Maschine aus, sondern vom Teil. Drei Fragen bestimmen den Fertigungsweg:',
                'items' => [
                    ['title' => 'Wie groß ist die Serie?', 'text' => 'Jahresbedarf und Projektlaufzeit zeigen, ob sich ein eigenes Werkzeug lohnt oder ob das Teil ohne Werkzeug günstiger ist.'],
                    ['title' => 'Welche Form hat das Teil?', 'text' => 'Biegungen, Tiefziehformen, Sicken und dichte Lochbilder entstehen wirtschaftlich im selben Folgeverbundwerkzeug. Rotationsteile und präzise Kavitäten gehen in die Zerspanung oder Funkenerosion.'],
                    ['title' => 'Wo arbeitet das Teil?', 'text' => 'Die Einsatzumgebung bestimmt die Oberfläche. Die Verzinkung planen wir von Anfang an mit: Abmessungen, Aufhängung am Gestell und Abtropfen der Lösung hängen von der Geometrie ab.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Sie wissen nicht, welches Verfahren passt?',
                'text' => 'Senden Sie die Zeichnung und den Jahresbedarf. Wir empfehlen den Fertigungsweg und erklären Ihnen, warum.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Leitfaden: Stanzen oder Laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'grup' => [
        'template' => 'standard',
        'title' => 'Ein Partner für den gesamten Weg Ihres Teils',
        'nav' => 'Gruppe',
        'lead' => 'ARGENTO GROUP vereint drei Unternehmen im Kreis Mureș: Grup Simex, FEPO und ELGAROM. Werkzeugkonstruktion, Teilefertigung und Verzinkung erfolgen in derselben Gruppe, mit einem einzigen Ansprechpartner.',
        'meta_title' => 'Die Gruppe: Grup Simex, FEPO und ELGAROM | ARGENTO GROUP',
        'meta_description' => 'ARGENTO GROUP vereint Grup Simex, FEPO und ELGAROM: Konstruktion von Stanzwerkzeugen, Stanzen und Zerspanung, galvanische Verzinkung. Eine Anfrage, ein Kontakt.',
        'sections' => [
            ['group_flow', [
                'heading' => 'Wer was macht',
                'intro' => 'Jedes Teil durchläuft die Unternehmen der Gruppe in der Reihenfolge des Prozesses. Für Sie bleibt es bei einer Anfrage und einem Ansprechpartner.',
                'items' => [
                    ['company' => 'fepo', 'title' => 'Konstruiert und baut das Stanzwerkzeug', 'text' => 'Streifenbild, Werkzeugkonstruktion, Einarbeitung und Korrekturen, für jedes neue Teil.'],
                    ['company' => 'grup-simex', 'title' => 'Stanzt und bearbeitet', 'text' => 'Folgeverbundstanzen in Serie, Drehen, Fräsen und Funkenerosion.'],
                    ['company' => 'elgarom', 'title' => 'Verzinkt', 'text' => 'Schwachsaure galvanische Verzinkung, als Gestell- oder Trommelware, mit Passivierung.'],
                ],
                'note' => 'Das fertige Teil kommt zu Ihnen.',
            ]],
            ['cards', [
                'heading' => 'Die Unternehmen der Gruppe',
                'intro' => '',
                'items' => [
                    ['title' => 'Grup Simex', 'text' => 'Das Stammunternehmen der Gruppe: Folgeverbundstanzen, Teilefertigung, Drehen, Fräsen und Funkenerosion.', 'url' => '{page:grup-simex}', 'label' => 'Unternehmensprofil', 'illus' => 'icon-press'],
                    ['title' => 'FEPO', 'text' => 'Konstruiert und baut die Folgeverbundwerkzeuge und Kaltumformwerkzeuge der Gruppe.', 'url' => '{page:fepo}', 'label' => 'Unternehmensprofil', 'illus' => 'icon-die'],
                    ['title' => 'ELGAROM', 'text' => 'Die galvanische Verzinkungsanlage der Gruppe in Târgu Mureș, mit eigenem chemischem Labor.', 'url' => '{page:elgarom}', 'label' => 'Unternehmensprofil', 'illus' => 'icon-bath'],
                ],
            ]],
            ['cards', [
                'heading' => 'Geschäftsleitung',
                'intro' => 'Wir sind überzeugt: Qualitätsprodukte und -leistungen entstehen nur durch Menschen, die Qualität leben.',
                'items' => [
                    ['title' => 'Narcis Pop', 'text' => 'Geschäftsführer', 'image' => 'portret-narcis-pop.jpg'],
                    ['title' => 'Horațiu Abrudan', 'text' => 'Technischer Produktionsleiter', 'image' => 'portret-horatiu-abrudan.jpg'],
                    ['title' => 'Dorin Boțog', 'text' => 'Vertriebsleiter', 'image' => 'portret-dorin-botog.jpg'],
                ],
            ]],
            ['features', [
                'heading' => 'So arbeiten wir mit Ihnen',
                'intro' => '',
                'items' => [
                    ['title' => 'Eine Anfrage', 'text' => 'Sie senden die Zeichnung einmal. Die Anfrage geht an das Unternehmen, das für den Hauptprozess zuständig ist. Die anderen werden intern eingebunden.'],
                    ['title' => 'Eine vollständige technische Antwort', 'text' => 'Werkzeug, Fertigung und Oberfläche prüfen wir gemeinsam, nicht nacheinander. Das Angebot umfasst alles.'],
                    ['title' => 'Geprüfte Werte', 'text' => 'Die veröffentlichten Kapazitäten stammen aus einem internen Register, mit Quelle, Verantwortlichem und Revisionsdatum.'],
                    ['title' => 'Geschützte Zeichnungen', 'text' => 'Dateien verwenden wir nur für Prüfung und Angebot. Auf Wunsch unterzeichnen wir zuerst eine Vertraulichkeitsvereinbarung.'],
                ],
            ]],
            ['text', [
                'heading' => 'Standorte',
                'body' => "- **Nazna, Gemeinde Sâncraiu de Mureș** – Sitz von Grup Simex, Str. Mureșului nr. 1/A.\n- **Târgu Mureș** – Verzinkungsanlage von ELGAROM, Str. Barajului nr. 3.\n\nBeide Standorte liegen im Kreis Mureș, in Zentralrumänien. Alle Anfragen gehen an dieselbe Adresse und dieselbe Telefonnummer, siehe Seite [Kontakt]({page:contact}).",
            ]],
            ['cta', [
                'heading' => 'Sie haben ein Teil zu fertigen?',
                'text' => 'Senden Sie die Zeichnung. Ihnen antwortet ein Ingenieur, kein automatisches Formular.',
                'button_label' => 'Angebot anfordern',
                'button_url' => '{page:solicita-oferta}#formular',
                'secondary_label' => 'Qualität und Zertifizierung',
                'secondary_url' => '{page:calitate}',
            ]],
        ],
    ],

    'grup-simex' => [
        'template' => 'standard',
        'title' => 'Grup Simex',
        'nav' => 'Grup Simex',
        'lead' => 'Das Stammunternehmen der ARGENTO GROUP: Folgeverbundstanzen, Fertigung von Metallteilen und mechanische Bearbeitung.',
        'meta_title' => 'Grup Simex: Stanzen und mechanische Bearbeitung | ARGENTO GROUP',
        'meta_description' => 'Grup Simex, das Stammunternehmen der ARGENTO GROUP: Folgeverbundstanzen, Metallteile in Serie, Drehen, Fräsen und Funkenerosion in Nazna, Kreis Mureș.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'grup-simex',
                'body' => "Grup Simex ist das Stammunternehmen der Gruppe. Hier werden Teile aus Blechband in Serie gestanzt, auf Folgeverbundwerkzeugen, die FEPO konstruiert und baut. Hier erfolgt auch die mechanische Bearbeitung: Drehen, Fräsen und Funkenerosion.\n\nGrup Simex hält die Managementsystem-Zertifizierungen der Gruppe; Details finden Sie auf der Seite [Qualität und Zertifizierung]({page:calitate}). Grup Simex ist außerdem Verantwortlicher für die personenbezogenen Daten, die über diese Website erhoben werden.",
            ]],
            ['photo_band', [
                'image' => 'cladire-grup-simex.jpg',
                'caption' => 'Produktionshalle von Grup Simex',
            ]],
            ['cta', [
                'heading' => 'Ein Teil zum Stanzen oder Bearbeiten?',
                'text' => 'Senden Sie die Zeichnung und den Jahresbedarf. Die Anfrage geht an den zuständigen Ingenieur.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Folgeverbundstanzen',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'fepo' => [
        'template' => 'standard',
        'title' => 'FEPO',
        'nav' => 'FEPO',
        'lead' => 'Konstruktion und Bau von Folgeverbundwerkzeugen und Kaltumformwerkzeugen in der ARGENTO GROUP.',
        'meta_title' => 'FEPO: Konstruktion und Bau von Stanzwerkzeugen | ARGENTO GROUP',
        'meta_description' => 'FEPO konstruiert und baut die Folgeverbundwerkzeuge und Kaltumformwerkzeuge der ARGENTO GROUP: Streifenbild, 3D-Konstruktion, Werkzeugbau und Einarbeitung.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'fepo',
                'body' => "FEPO konstruiert und baut die Folgeverbundwerkzeuge und die weiteren Kaltumformwerkzeuge, mit denen die Teile der Gruppe gefertigt werden. Für jedes neue Teil ist der Weg derselbe: Analyse des Teils, Streifenbild, 3D-Konstruktion des Werkzeugs, Werkzeugbau, Einarbeitung und Korrekturen, bis zur vom Kunden freigegebenen Probeserie.\n\nDie Werkzeuge von FEPO arbeiten durch Schneiden, Lochen, Biegen und Tiefziehen, jeweils kalt. Es sind keine Formen für den Kunststoffspritzguss oder für das Gießen.",
            ]],
            ['cta', [
                'heading' => 'Sie brauchen ein neues Stanzwerkzeug?',
                'text' => 'Wir starten mit der Zeichnung, dem 3D-Modell oder einem vorhandenen Teil.',
                'button_label' => 'Konstruktion anfragen',
                'button_url' => '{page:solicita-oferta}?proces=proiectare_stante&intrare=proiectare#formular',
                'secondary_label' => 'Konstruktion und Bau von Stanzwerkzeugen',
                'secondary_url' => '{tech:proiectare_stante}',
            ]],
        ],
    ],

    'elgarom' => [
        'template' => 'standard',
        'title' => 'ELGAROM',
        'nav' => 'ELGAROM',
        'lead' => 'Die galvanische Verzinkungsanlage der ARGENTO GROUP in Târgu Mureș.',
        'meta_title' => 'ELGAROM: galvanische Verzinkung, Târgu Mureș | ARGENTO GROUP',
        'meta_description' => 'ELGAROM, das Verzinkungsunternehmen der ARGENTO GROUP: schwachsaure galvanische Verzinkung, Gestell und Trommel, Passivierung und chemisches Labor in Târgu Mureș.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'elgarom',
                'body' => "ELGAROM betreibt die galvanische Verzinkungsanlage der Gruppe. Das Verfahren ist schwachsauer: Große oder stoßempfindliche Teile werden am Gestell verzinkt, kleine Teile als Schüttgut in Trommeln. Danach folgt die Passivierung und bei Kleinteilen auf Wunsch eine Versiegelung (Top Coat). Die Bäder werden im chemischen Labor der Anlage analysiert.\n\nDie Verzinkung können Sie auch separat beauftragen, für anderswo gefertigte Teile: Eine reine Verzinkungsanfrage geht direkt an ELGAROM. Sie müssen dafür nicht das Teil selbst bestellen.\n\nDie Anlage wurde gemeinsam mit europäischen Partnern geplant und gebaut. Das Spülwasser wird vor der Einleitung behandelt, um umweltschädliche chemische Stoffe zu entfernen.",
            ]],
            ['cta', [
                'heading' => 'Sie haben Teile zu verzinken?',
                'text' => 'Senden Sie die Zeichnung oder ein Foto des Teils, mit Werkstoff und Menge.',
                'button_label' => 'Verzinkungsangebot anfordern',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Leitfaden: Verzinkung spezifizieren',
                'secondary_url' => '{page:ghid-zincare}',
            ]],
        ],
    ],

    'capacitati' => [
        'template' => 'capabilities',
        'title' => 'Kapazitäten und Maschinen',
        'nav' => 'Kapazitäten',
        'lead' => 'Was wir fertigen können und in welchen Grenzen. Jeder Wert auf dieser Seite stammt aus dem internen Register der technischen Angaben, mit Quelle, Verantwortlichem und Revisionsdatum.',
        'meta_title' => 'Kapazitäten und Maschinen | ARGENTO GROUP',
        'meta_description' => 'Bestätigte Grenzen für Folgeverbundstanzen und galvanische Verzinkung, die Verfahren jedes Unternehmens der ARGENTO GROUP und die Maschinenliste.',
        'sections' => [
            ['claims_table', [
                'heading' => 'Bestätigte Grenzen',
                'intro' => 'Werte erscheinen erst nach ihrer Freigabe im Register. Liegt Ihr Teil an der Grenze, senden Sie die Zeichnung: Wir prüfen es auf der konkreten Maschine.',
                'items' => [
                    ['label' => 'Presskraft für Folgeverbundstanzen', 'claim' => 'stantare.prese'],
                    ['label' => 'Maximale Teilegröße bei Gestellverzinkung (L × B × H)', 'claim' => 'zincare.gabarit'],
                    ['label' => 'Maximale Trommelbeladung', 'claim' => 'zincare.tambur'],
                ],
            ]],
            ['process_matrix', [
                'heading' => 'Verfahren je Unternehmen',
                'intro' => 'Wer welches Verfahren ausführt und wer daran mitwirkt.',
            ]],
            ['machines', [
                'heading' => 'Maschinen',
                'intro' => '',
                'empty' => 'Die Maschinenliste mit Hersteller, Modell und Kapazität veröffentlichen wir nach der Inventur. Bis dahin bestätigen wir die passende Maschine für jedes Teil im technischen Angebot.',
            ]],
            ['cta', [
                'heading' => 'Liegt Ihr Teil an der Grenze?',
                'text' => 'Senden Sie die Zeichnung. Wir prüfen es vor dem Angebot auf der konkreten Maschine.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Technologien',
                'secondary_url' => '{page:tehnologii}',
            ]],
        ],
    ],

    'piese' => [
        'template' => 'standard',
        'title' => 'Teile und Anwendungen',
        'nav' => 'Teile',
        'lead' => 'Eigene Produkte aus verzinktem Stahlblech und Teile in Lohnfertigung nach Ihrer Zeichnung.',
        'meta_title' => 'Metallteile und Anwendungen | ARGENTO GROUP',
        'meta_description' => 'Pfostenträger und Winkelverbinder aus verzinktem Stahlblech sowie Teile nach Zeichnung: gestanzt, gebogen, tiefgezogen, CNC-bearbeitet und galvanisch verzinkt.',
        'sections' => [
            ['cards', [
                'heading' => 'Katalogprodukte',
                'intro' => 'Verbindungselemente aus Stahlblech, galvanisch verzinkt.',
                'items' => [
                    ['title' => 'Pfostenträger', 'text' => 'U-förmige Träger für Holzpfosten und Holzbalken: mit oder ohne Stab, in 4 und 5 mm Dicke.', 'url' => '{page:papuci-de-reazem}', 'label' => 'Datenblatt', 'image' => 'papuc-de-reazem-tija.jpg'],
                    ['title' => 'Winkelverbinder', 'text' => 'Teil mit zwei rechtwinkligen Schenkeln zur Verstärkung und zum Schutz von Eckverbindungen.', 'url' => '{page:coltar-metalic}', 'label' => 'Details', 'image' => 'coltar-metalic.jpg'],
                    ['title' => 'Befestigungsteile für PV-Module', 'text' => 'Dachhaken für Ziegeldächer, Befestigungen für Flachdächer und Halter für Blechdächer, gestanzt und verzinkt.', 'url' => '{page:fixari-fotovoltaice}', 'label' => 'Details', 'image' => 'fixare-fv-carlig-tigla.jpg'],
                ],
            ]],
            ['cards', [
                'heading' => 'Teile nach Zeichnung',
                'intro' => 'Wir gehen von der Zeichnung oder dem 3D-Modell des Teils aus. Das Verfahren richtet sich nach Geometrie, Werkstoff und Jahresbedarf.',
                'items' => [
                    ['title' => 'Stanzteile aus Band', 'text' => 'Blechteile mit Ausschnitten, Lochungen und Biegungen, fertig im selben Folgeverbundwerkzeug.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Folgeverbundstanzen', 'illus' => 'strip-layout'],
                    ['title' => 'Biege- und Tiefziehteile', 'text' => 'Blechteile mit Flanschen, Vertiefungen und Sicken, geliefert als Fertigteile.', 'url' => '{tech:productie_piese}', 'label' => 'Teilefertigung', 'illus' => 'icon-press'],
                    ['title' => 'Dreh- und Frästeile', 'text' => 'Buchsen, Wellen, Flansche und prismatische Teile, auch Komponenten für Werkzeuge.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'CNC-Bearbeitung', 'illus' => 'cnc-lathe'],
                    ['title' => 'Konturen durch Funkenerosion', 'text' => 'Konturen und Kavitäten in harten Werkstoffen, wo kein Zerspanungswerkzeug hinkommt.', 'url' => '{tech:electroeroziune}', 'label' => 'Funkenerosion', 'illus' => 'edm-wire'],
                    ['title' => 'Verzinkung für vorhandene Teile', 'text' => 'Galvanische Verzinkung für Teile aus der Gruppe oder für von Ihnen beigestellte Teile.', 'url' => '{tech:zincare_electrolitica}', 'label' => 'Galvanische Verzinkung', 'illus' => 'icon-bath'],
                    ['title' => 'Stanzwerkzeuge für Ihr Teil', 'text' => 'Konstruktion und Bau des Werkzeugs, vom Streifenbild bis zur Probeserie.', 'url' => '{tech:proiectare_stante}', 'label' => 'Stanzwerkzeugbau', 'illus' => 'icon-die'],
                ],
            ]],
            ['cta', [
                'heading' => 'Ihr Teil ist hier nicht aufgeführt?',
                'text' => 'Die Liste ist nicht vollständig. Senden Sie die Zeichnung, und wir sagen Ihnen, wie wir es fertigen können.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Branchen',
                'secondary_url' => '{page:industrii}',
            ]],
        ],
    ],

    'papuci-de-reazem' => [
        'template' => 'standard',
        'title' => 'Pfostenträger',
        'nav' => 'Pfostenträger',
        'lead' => 'U-förmige Träger aus galvanisch verzinktem Stahlblech zur Befestigung von Holzpfosten und Holzbalken. Fünf Serien, mit oder ohne Stab, in 4 und 5 mm Dicke.',
        'meta_title' => 'Pfostenträger aus verzinktem Stahl | ARGENTO GROUP',
        'meta_description' => 'U-förmige Pfostenträger mit oder ohne Stab aus galvanisch verzinktem Stahl: Artikelnummern, Maße A, B, C, Blechdicken und Befestigungslöcher.',
        'sections' => [
            ['intro', [
                'heading' => 'Was sie sind und wo sie eingesetzt werden',
                'body' => "Der Pfostenträger nimmt das Ende eines Holzpfostens oder Holzbalkens auf und befestigt es am Fundament oder an einem anderen Holzbauteil.\n\n- **Anwendungsbereich:** nicht tragende Winkelverbindungen, Pfosten, Verstärkung von Verbindungen, Möbel.\n- **Untergrund:** Massivholz, Sperrholz oder Brettschichtholz.\n- **Befestigung im Holz:** Ankernägel Ø10 × 80 mm.\n- **Werkstoff und Oberfläche:** Stahl, galvanisch verzinkt.",
                'image' => 'papuc-de-reazem-placa.jpg',
                'image_side' => 'right',
            ]],
            ['spec_table', [
                'heading' => 'U-Form mit Fußplatte, 4 mm Dicke',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Artikelnummer|A (mm)|B (mm)|C (mm)|Dicke (mm)|Löcher Schenkel A|Ø Schenkel A (mm)|Löcher Schenkel B|Ø Schenkel B (mm)',
                'rows' => "71217|101|60|102|4|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6 / Ø11\n71218|121|60|102|4|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-Form mit Fußplatte, 5 mm Dicke',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Artikelnummer|A (mm)|B (mm)|C (mm)|Dicke (mm)|Löcher Schenkel A|Ø Schenkel A (mm)|Löcher Schenkel B|Ø Schenkel B (mm)',
                'rows' => "71286|71|60|125|5|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6,5 / Ø11\n71287|81|60|125|5|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6,5 / Ø11\n71288|91|60|125|5|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6,5 / Ø11\n71289|101|60|125|5|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6,5 / Ø11\n71290|121|60|125|5|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6,5 / Ø11\n71400 700|141|60|125|5|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6,5 / Ø11\n71324 150|151|60|125|5|2/1|Ø11 / Langloch 12 × 25|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-Form mit Stab, 4 mm Dicke',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Artikelnummer|A (mm)|B (mm)|C (mm)|Dicke (mm)|Löcher Schenkel B|Ø Schenkel B (mm)',
                'rows' => "71315|81|60|102|4|6/6|Ø6 / Ø11\n71316|91|60|102|4|6/6|Ø6 / Ø11\n71317|101|60|102|4|6/6|Ø6 / Ø11\n71318|121|60|102|4|6/6|Ø6 / Ø11\n71320|141|60|102|4|6/6|Ø6 / Ø11\n71321 150|151|60|102|4|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-Form mit Stab, 5 mm Dicke',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Artikelnummer|A (mm)|B (mm)|C (mm)|Dicke (mm)|Löcher Schenkel A|Ø Schenkel A (mm)|Löcher Schenkel B|Ø Schenkel B (mm)',
                'rows' => "71296|91|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71297|101|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71298|121|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71300|141|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71322 150|151|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U-Form mit Stab und Grundplatte, 5 mm Dicke',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Artikelnummer|A (mm)|B (mm)|C (mm)|Dicke (mm)|Löcher Schenkel B|Ø Schenkel B (mm)',
                'rows' => "71517|101|60|102|5|6|Ø11\n71518|121|60|102|5|6|Ø11\n71520|141|60|102|5|6|Ø11\n71521|151|60|102|5|6|Ø11",
                'note' => 'A – lichte Weite zwischen den Schenkeln; B – Schenkelbreite; C – Schenkelhöhe. Die Artikelnummern entsprechen dem Katalog von ARGENTO GROUP.',
            ]],
            ['features', [
                'heading' => 'Warum galvanische Verzinkung',
                'intro' => '',
                'items' => [
                    ['title' => 'Gleichmäßiges Aussehen', 'text' => 'Die galvanische Schicht ist dünn und glatt. Sie eignet sich für Bauteile, die sichtbar bleiben.'],
                    ['title' => 'Kontrollierte Schichtdicke', 'text' => 'Die Zinkschichtdicke wird über die Prozessparameter eingestellt, je nach Umgebung, in der das Teil montiert wird.'],
                    ['title' => 'Oberfläche aus der Gruppe', 'text' => 'Die Verzinkung erfolgt auf der Anlage der ARGENTO GROUP in Târgu Mureș. Serie und Oberfläche werden daher gemeinsam geplant.'],
                ],
            ]],
            ['text', [
                'heading' => 'Präsentationssysteme',
                'body' => 'Für den Handel liefern wir die Pfostenträger auch auf bestückten Präsentationssystemen, in zwei Standardbreiten: 700 mm und 1000 mm. Das System ist einfach zu montieren und lässt sich an das Sortiment des Marktes anpassen.',
            ]],
            ['cta', [
                'heading' => 'Angebot für Pfostenträger anfordern',
                'text' => 'Nennen Sie uns Artikelnummern, Mengen und Lieferland.',
                'button_label' => 'Angebot anfordern',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese#formular',
                'secondary_label' => 'Alle Teile',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'coltar-metalic' => [
        'template' => 'standard',
        'title' => 'Winkelverbinder',
        'nav' => 'Winkelverbinder',
        'lead' => 'Blechteil mit zwei rechtwinkligen Schenkeln zur Verstärkung und zum Schutz von Eckverbindungen.',
        'meta_title' => 'Gelochter Winkelverbinder aus verzinktem Blech | ARGENTO GROUP',
        'meta_description' => 'Gelochte Winkelverbinder für Eckverbindungen in Holz und Metall: aus Band gestanzt, galvanisch verzinkt, in Sonderausführungen nach Zeichnung.',
        'sections' => [
            ['intro', [
                'heading' => 'Einsatz',
                'body' => "Der gelochte Winkelverbinder verbindet zwei rechtwinklig angeordnete Bauteile, meist im Holzbau: Balken, Sparren, Pfosten, Regale und Möbel. Die Löcher in beiden Schenkeln ermöglichen die Befestigung mit Nägeln oder Schrauben.\n\nAbmessungen, Dicke und Lochbild richten sich nach der Anwendung. Für eine eigene Serie senden Sie die Zeichnung oder die Grundmaße und den Jahresbedarf.",
                'image' => 'coltar-metalic.jpg',
                'image_side' => 'right',
            ]],
            ['features', [
                'heading' => 'Wie er gefertigt wird',
                'intro' => '',
                'items' => [
                    ['title' => 'Aus Band gestanzt', 'text' => 'Kontur, Löcher und Biegung können im selben Folgeverbundwerkzeug entstehen, mit jedem Pressenhub.'],
                    ['title' => 'Galvanisch verzinkt', 'text' => 'Korrosionsschutz und gleichmäßiges Aussehen, auf der Verzinkungsanlage der Gruppe.'],
                    ['title' => 'Sonderausführungen', 'text' => 'Gleich- oder ungleichschenklig, Dicken und Lochbild nach Ihrer Zeichnung.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Sie brauchen Winkelverbinder in Serie?',
                'text' => 'Senden Sie die Zeichnung oder die Grundmaße, den Werkstoff und den Jahresbedarf.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Pfostenträger',
                'secondary_url' => '{page:papuci-de-reazem}',
            ]],
        ],
    ],

    'fixari-fotovoltaice' => [
        'template' => 'standard',
        'title' => 'Befestigungsteile für Photovoltaikmodule',
        'nav' => 'PV-Befestigungen',
        'lead' => 'Dachhaken für Ziegeldächer, Befestigungen für Flachdächer und Halter für Blechdächer, aus Stahl gestanzt und in der Gruppe galvanisch verzinkt.',
        'meta_title' => 'Befestigungsteile für PV-Module | ARGENTO GROUP',
        'meta_description' => 'Dachhaken für Ziegeldächer, Flachdachbefestigungen und Halter für Blechdächer für PV-Module, aus Stahl gestanzt und in der Gruppe galvanisch verzinkt.',
        'sections' => [
            ['text', [
                'heading' => 'Was das Sortiment umfasst',
                'body' => "- **Verstellbarer Dachhaken für Universalziegel**\n- **Fester Dachhaken für Universalziegel**\n- **Befestigungsteile für Flachdächer**\n- **Halter für Blechdächer**\n\nDie Teile werden aus Stahlband gestanzt und auf der Anlage der Gruppe galvanisch verzinkt. Maße, Dicke und Bohrungen richten sich nach dem Montagesystem und der Dachart. Für eine eigene Serie senden Sie uns die Zeichnung oder ein Referenzteil.",
            ]],
            ['gallery', [
                'heading' => 'Beispiele aus der Fertigung',
                'intro' => '',
                'images' => ['fixare-fv-carlig-tigla.jpg', 'fixare-fv-carlig-profil.jpg', 'fixare-fv-prindere-panou.jpg', 'fixare-fv-prindere-profil.jpg'],
            ]],
            ['cta', [
                'heading' => 'Befestigungsteile in Serie gesucht?',
                'text' => 'Senden Sie die Zeichnung oder ein Referenzteil, den Werkstoff und die Jahresmenge.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese&intrare=desen#formular',
                'secondary_label' => 'Alle Teile',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'industrii' => [
        'template' => 'industries',
        'title' => 'Branchen',
        'nav' => 'Branchen',
        'lead' => 'Die Branchen, an die wir uns mit Stanzen, Bearbeitung und Verzinkung richten. Nachgewiesene Erfahrung zeigen wir separat, in dokumentierten Projekten.',
        'meta_title' => 'Branchen: Automobil, Bau, Landtechnik, Elektro | ARGENTO GROUP',
        'meta_description' => 'Gestanzte, bearbeitete und verzinkte Metallkomponenten für die Automobilindustrie, das Bauwesen, Landmaschinen und elektrische Ausrüstungen.',
        'sections' => [
            ['cards', [
                'heading' => 'Zielbranchen',
                'intro' => '',
                'claim' => 'stantare.sectoare-vizate',
                'items' => [
                    ['title' => 'Automobilindustrie', 'text' => 'Halter, Klammern, Konsolen und weitere Stanzteile aus Band, in stabilen Serien über mehrere Jahre. Die Probeserie wird vor dem Serienstart freigegeben.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Folgeverbundstanzen', 'illus' => 'icon-auto'],
                    ['title' => 'Bauwesen', 'text' => 'Verbindungselemente aus verzinktem Blech für Holz- und Stahlkonstruktionen, etwa Pfostenträger und Winkelverbinder.', 'url' => '{page:piese}', 'label' => 'Teile und Anwendungen', 'illus' => 'icon-build'],
                    ['title' => 'Landmaschinen', 'text' => 'Gebogene oder tiefgezogene Blechteile und zerspante Teile, verzinkt für den Außeneinsatz.', 'url' => '{tech:productie_piese}', 'label' => 'Teilefertigung', 'illus' => 'icon-agri'],
                    ['title' => 'Elektrische Ausrüstungen', 'text' => 'Kontakte, Schellen, Halter und Gehäuse aus Blech, mit dichten Lochbildern und wiederholgenauen Maßen von Teil zu Teil.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Folgeverbundstanzen', 'illus' => 'icon-electric'],
                    ['title' => 'Haushaltsgeräte', 'text' => 'Scharniere, Blenden, Halter und Blechgehäuse für Haushaltsgeräte, in Serie gestanzt und bei Bedarf verzinkt.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Folgeverbundstanzen', 'illus' => 'icon-press'],
                    ['title' => 'Industrieanlagen und Petrochemie', 'text' => 'Gedrehte, gefräste und erodierte Teile für Maschinen, Anlagen und Industrieausrüstung, auch für die Petrochemie.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'CNC-Bearbeitung', 'illus' => 'icon-die'],
                ],
                'note' => 'Dies sind die Branchen, an die wir uns vertrieblich richten, keine Kundenliste. Realisierte Projekte erscheinen auf der Seite [Projekte]({page:proiecte}), nur mit Zustimmung der Kunden.',
            ]],
            ['steps', [
                'heading' => 'Was wir bei jeder Anfrage brauchen, unabhängig von der Branche',
                'intro' => '',
                'items' => [
                    ['title' => 'Stückzahl', 'text' => 'Geschätzter Jahresbedarf, Losgröße und Projektlaufzeit.'],
                    ['title' => 'Werkstoff', 'text' => 'Sorte, Norm und Dicke des Blechs oder des Stabmaterials.'],
                    ['title' => 'Kritische Maße', 'text' => 'Die für die Montage entscheidenden Maße und ihre Toleranzen.'],
                    ['title' => 'Oberfläche', 'text' => 'Verzinkung, Passivierung oder eine andere Behandlung, und die Umgebung, in der das Teil arbeitet.'],
                    ['title' => 'Lieferung', 'text' => 'Lieferland und geforderte Verpackung.'],
                ],
                'note' => '',
            ]],
            ['cta', [
                'heading' => 'Sie arbeiten in einer anderen Branche?',
                'text' => 'Entscheidend ist das Teil, nicht die Branche. Senden Sie die Zeichnung.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Leitfaden: Zeichnung vorbereiten',
                'secondary_url' => '{page:ghid-desen}',
            ]],
        ],
    ],

    'proiecte' => [
        'template' => 'projects',
        'title' => 'Projekte',
        'nav' => 'Projekte',
        'lead' => 'Fallstudien mit Anforderung, Lösung und Ergebnis. Wir veröffentlichen ein Projekt nur mit Zustimmung des Kunden.',
        'meta_title' => 'Projekte und Fallstudien | ARGENTO GROUP',
        'meta_description' => 'Fallstudien der ARGENTO GROUP: Anforderung, Werkstoff, Geometrie, Lösung, Oberfläche, Prüfung und Ergebnis jedes Teils, veröffentlicht mit Zustimmung des Kunden.',
        'sections' => [
            ['steps', [
                'heading' => 'Was jedes dokumentierte Projekt enthält',
                'intro' => '',
                'items' => [
                    ['title' => 'Anforderung', 'text' => 'Was das Teil leisten musste und welche Randbedingungen das Projekt hatte.'],
                    ['title' => 'Werkstoff', 'text' => 'Werkstoffsorte und Dicke und der Grund für die Wahl.'],
                    ['title' => 'Geometrie', 'text' => 'Die Formelemente, die das Verfahren bestimmt haben: Biegungen, Tiefziehformen, Löcher, kritische Maße.'],
                    ['title' => 'Lösung', 'text' => 'Das gewählte Verfahren und Werkzeug und der Grund dafür.'],
                    ['title' => 'Oberfläche', 'text' => 'Die aufgebrachte Beschichtung und die Korrosionsanforderung.'],
                    ['title' => 'Prüfung', 'text' => 'Wie das Teil geprüft wurde: Probeserie, gemessene Maße, Schichtdicke.'],
                    ['title' => 'Ergebnis', 'text' => 'Was geliefert wurde und was der Kunde gewonnen hat.'],
                ],
                'note' => '',
            ]],
            ['projects', [
                'heading' => 'Veröffentlichte Projekte',
                'intro' => '',
                'empty' => 'Die ersten Fallstudien sind in Vorbereitung, gemeinsam mit den Kunden, die sie freigeben. In der Zwischenzeit zeigen wir Ihnen auf Anfrage Teile, die Ihrem Teil ähnlich sind.',
            ]],
            ['cta', [
                'heading' => 'Sie haben ein ähnliches Teil?',
                'text' => 'Senden Sie die Zeichnung, und wir sagen Ihnen, welche Lösung wir wählen würden.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Teile und Anwendungen',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'calitate' => [
        'template' => 'quality',
        'title' => 'Qualität und Zertifizierung',
        'nav' => 'Qualität',
        'lead' => 'Zertifizierte Managementsysteme, Freigabe einer Probeserie vor dem Serienstart und ein chemisches Labor für die Verzinkungsanlage.',
        'meta_title' => 'Qualität und ISO-Zertifizierung | ARGENTO GROUP',
        'meta_description' => 'ISO 9001, ISO 14001 und ISO 45001 bei Grup Simex, Probeserie mit Kundenfreigabe vor dem Serienstart und chemisches Labor für die Verzinkung.',
        'sections' => [
            ['certificates', [
                'heading' => 'Zertifizierungen',
                'intro' => '',
                'claim' => 'grup.iso',
                'holder' => 'GRUP SIMEX SRL',
                'issuer' => 'SYSTEMA România',
                'items' => [
                    ['standard' => 'ISO 9001', 'title' => 'Qualitätsmanagementsystem'],
                    ['standard' => 'ISO 14001', 'title' => 'Umweltmanagementsystem'],
                    ['standard' => 'ISO 45001', 'title' => 'Managementsystem für Sicherheit und Gesundheit bei der Arbeit'],
                ],
                'note' => 'Kopien der Zertifikate mit Geltungsbereich und Gültigkeit senden wir Ihnen auf Anfrage, im Rahmen der Lieferantenqualifizierung.',
            ]],
            ['steps', [
                'heading' => 'Wie wir das Teil prüfen',
                'intro' => '',
                'items' => [
                    ['title' => 'Zeichnungsprüfung', 'text' => 'Kritische Maße, Toleranzen und Oberfläche legen wir vor dem Angebot mit Ihnen fest.'],
                    ['title' => 'Werkzeugeinarbeitung', 'text' => 'Die ersten Teile aus dem Werkzeug werden gemessen. Das Werkzeug wird korrigiert, bis die Maße in der Toleranz liegen.'],
                    ['title' => 'Probeserie', 'text' => 'Jedes neue Teil durchläuft eine Probeserie, die Sie zur Freigabe erhalten. Die Serie startet nach Ihrer Freigabe.'],
                    ['title' => 'Prüfung in der Serie', 'text' => 'Kritische Maße werden während der Serie geprüft, in der mit Ihnen vereinbarten Häufigkeit.'],
                    ['title' => 'Prüfung der Verzinkung', 'text' => 'Die Bäder werden im chemischen Labor analysiert. Die abgeschiedene Zinkschichtdicke wird im Labor bestimmt.'],
                ],
                'note' => '',
            ]],
            ['intro', [
                'heading' => 'Das chemische Labor der Verzinkungsanlage',
                'body' => 'Die Konzentrationen der Prozessbäder werden regelmäßig im Labor der Verzinkungsanlage in Târgu Mureș analysiert, und die Prozessparameter werden elektronisch überwacht. So bleibt die Zinkschicht von Los zu Los gleich.',
                'image' => 'laborator-chimic.jpg',
                'image_side' => 'left',
            ]],
            ['documents', [
                'heading' => 'Dokumente',
                'intro' => '',
                'category' => 'certificat',
            ]],
            ['cta', [
                'heading' => 'Sie qualifizieren einen neuen Lieferanten?',
                'text' => 'Sagen Sie uns, welche Dokumente Ihr Einkaufsprozess verlangt.',
                'button_label' => 'Schreiben Sie uns',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Angebot anfordern',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'resurse' => [
        'template' => 'standard',
        'title' => 'Technische Ressourcen',
        'nav' => 'Ressourcen',
        'lead' => 'Leitfäden für Einkäufer und Ingenieure und ein Glossar der Kaltumformung.',
        'meta_title' => 'Technische Ressourcen: Leitfäden und Glossar | ARGENTO GROUP',
        'meta_description' => 'Leitfäden zu Stanzen oder Laser, Zeichnungsvorbereitung, Werkzeugkosten und Spezifikation der Verzinkung, dazu ein Glossar der Kaltumformung.',
        'sections' => [
            ['cards', [
                'heading' => 'Leitfäden',
                'intro' => 'Antworten auf die Fragen, die wir vor einem Angebot am häufigsten erhalten.',
                'items' => [
                    ['title' => 'Stanzen oder Laserschneiden?', 'text' => 'Stückzahl, Geometrie und der richtige Zeitpunkt für ein eigenes Werkzeug.', 'url' => '{page:ghid-stantare-laser}', 'label' => 'Leitfaden lesen', 'illus' => 'laser-stamp'],
                    ['title' => 'Zeichnung für die Anfrage vorbereiten', 'text' => 'Welche Dateien und Daten Sie senden, damit das Angebot schnell kommt.', 'url' => '{page:ghid-desen}', 'label' => 'Leitfaden lesen', 'illus' => 'drawing'],
                    ['title' => 'Werkzeugkosten und Stückzahl', 'text' => 'Wie sich das Stanzwerkzeug amortisiert und ab welcher Stückzahl es günstiger wird.', 'url' => '{page:ghid-cost-stanta}', 'label' => 'Leitfaden lesen', 'illus' => 'cost-curve'],
                    ['title' => 'Verzinkung spezifizieren', 'text' => 'Schichtdicke, Passivierung und Teile, die besondere Aufmerksamkeit brauchen.', 'url' => '{page:ghid-zincare}', 'label' => 'Leitfaden lesen', 'illus' => 'zinc-layer'],
                ],
            ]],
            ['glossary', [
                'heading' => 'Glossar',
                'intro' => 'Verfahren der Kaltumformung und Begriffe aus unseren Angeboten.',
                'items' => [
                    ['term' => 'Folgeverbundwerkzeug', 'text' => 'Kaltumformwerkzeug mit mehreren Stufen. Das Band rückt bei jedem Pressenhub um einen Vorschub weiter. In der letzten Stufe ist das Teil fertig.'],
                    ['term' => 'Vorschub (Schrittweite)', 'text' => 'Der Weg, um den das Band zwischen zwei Pressenhüben weiterrückt.'],
                    ['term' => 'Band', 'text' => 'Auf die erforderliche Breite geschnittenes Blech, aus dem die Teile gestanzt werden.'],
                    ['term' => 'Suchstift', 'text' => 'Element, das das Band in jeder Stufe positioniert, bevor das Werkzeug arbeitet.'],
                    ['term' => 'Stempel', 'text' => 'Aktiver Teil des Werkzeugs, der in den Werkstoff eindringt und ihn schneidet oder umformt.'],
                    ['term' => 'Schneidplatte', 'text' => 'Die Platte mit den Schneiddurchbrüchen, in die die Stempel eintauchen.'],
                    ['term' => 'Abstreifer', 'text' => 'Die Platte, die das Band nach jedem Hub von den Stempeln abstreift.'],
                    ['term' => 'Schneidspalt', 'text' => 'Abstand zwischen Stempel und Schneidplatte. Er beeinflusst den Grat und die Standzeit des Werkzeugs.'],
                    ['term' => 'Grat', 'text' => 'Am Schnittrand verbleibende Werkstoffkante.'],
                    ['term' => 'Scherschneiden', 'text' => 'Trennen des Werkstoffs entlang einer offenen Kontur, mit zwei zusammenwirkenden Schneiden.'],
                    ['term' => 'Abschneiden', 'text' => 'Schneiden entlang einer offenen Kontur, quer zur Bandlänge.'],
                    ['term' => 'Ausschneiden', 'text' => 'Schneiden entlang einer geschlossenen Kontur. Dabei trennt sich das Teil vollständig vom Band.'],
                    ['term' => 'Lochen', 'text' => 'Schneiden entlang einer geschlossenen Kontur, bei dem das abgetrennte Stück Abfall ist.'],
                    ['term' => 'Einschneiden', 'text' => 'Schneiden entlang einer offenen Kontur, ohne den Werkstoff vollständig zu trennen.'],
                    ['term' => 'Beschneiden', 'text' => 'Entfernen von überschüssigem Werkstoff am Rand von Tiefziehteilen.'],
                    ['term' => 'Biegen', 'text' => 'Formänderung des Rohteils ohne Werkstoffabtrag.'],
                    ['term' => 'Rundbiegen', 'text' => 'Biegen von Blech oder Band zu einer zylindrischen oder kegeligen Form.'],
                    ['term' => 'Rollen (Einrollen)', 'text' => 'Kreisförmiges Umbiegen des Randes eines Rohteils.'],
                    ['term' => 'Tiefziehen', 'text' => 'Umformen eines ebenen Zuschnitts zu einem Hohlteil oder Vertiefen eines Hohlteils.'],
                    ['term' => 'Kragenziehen / Bördeln', 'text' => 'Formen eines Kragens oder Flansches um ein Loch oder an einem Rand.'],
                    ['term' => 'Prägen (Sicken)', 'text' => 'Umformung mit geringer Tiefe für Versteifungssicken, Schriftzüge oder Markierungen.'],
                    ['term' => 'Falzen', 'text' => 'Verbinden zweier Bleche durch Umbiegungen parallel zur Kante.'],
                    ['term' => 'Hohlnieten / Durchzugnieten', 'text' => 'Fügen von Teilen durch Umformen von Ösen (Hohlnieten) oder des Kragens eines der Teile.'],
                    ['term' => 'Schneidwerkzeug und Umformwerkzeug', 'text' => 'In der heutigen Praxis führt ein Schneidwerkzeug nur Schneidoperationen aus, ein Umformwerkzeug mindestens eine plastische Umformung. Beide arbeiten kalt auf der Presse und sind keine Spritzgieß- oder Gießformen.'],
                    ['term' => 'Kalt- und Warmtiefziehen', 'text' => 'Kalt, ohne Erwärmung des Zuschnitts, für dünne Bleche. Warm, mit vorheriger Erwärmung, für große Dicken oder harte Werkstoffe und einfache Formen.'],
                    ['term' => 'Nachschneiden', 'text' => 'Abschneiden des überschüssigen Werkstoffs an der Teilekontur, für das Endmaß und eine saubere Kante.'],
                    ['term' => 'Laschenfügen', 'text' => 'Verbinden zweier Teile durch Umbiegen eines Teils über das andere oder durch gemeinsames Einschneiden.'],
                    ['term' => 'Prägen', 'text' => 'Einprägen eines Profils oder Musters in die Teileoberfläche durch plastische Umformung zwischen Stempel und Matrize, wie bei Münzen und Medaillen.'],
                    ['term' => 'Probeserie', 'text' => 'Die ersten mit dem neuen Werkzeug gefertigten Teile. Sie gehen vor dem Serienstart zur Freigabe an den Kunden.'],
                    ['term' => 'Galvanische Verzinkung', 'text' => 'Abscheidung einer Zinkschicht auf dem Teil durch Elektrolyse, in einem Bad mit Zinksalzen.'],
                    ['term' => 'Passivierung', 'text' => 'Konversionsbehandlung nach dem Verzinken. Sie verlangsamt die Korrosion des Zinks und ergibt den endgültigen Farbton.'],
                    ['term' => 'Trommel', 'text' => 'Rotierender Behälter, in dem Kleinteile als Schüttgut verzinkt werden.'],
                    ['term' => 'Gestell', 'text' => 'Halterung, an der große oder empfindliche Teile einzeln im Bad befestigt werden.'],
                    ['term' => 'Wasserstoffversprödung', 'text' => 'Verlust der Zähigkeit harter Stähle durch Wasserstoff, der während des Prozesses aufgenommen wird. Vorbeugung durch eine Wärmebehandlung nach dem Verzinken.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Ihre Frage ist nicht dabei?',
                'text' => 'Schreiben Sie uns. Ein Ingenieur antwortet.',
                'button_label' => 'Kontakt',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Angebot anfordern',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'ghid-stantare-laser' => [
        'template' => 'standard',
        'title' => 'Stanzen oder Laserschneiden?',
        'nav' => 'Stanzen oder Laser',
        'lead' => 'Wie Sie zwischen Laserschneiden mit Abkanten auf der Abkantpresse und Folgeverbundstanzen wählen: Stückzahl, Geometrie, Toleranzen und der richtige Zeitpunkt für ein eigenes Werkzeug.',
        'meta_title' => 'Folgeverbundstanzen oder Laserschneiden? Leitfaden | ARGENTO GROUP',
        'meta_description' => 'Wann sich ein Folgeverbundwerkzeug lohnt und wann Laserschneiden und Abkanten: Werkzeugkosten, Stückpreis, Formen, Toleranzen und Zeit bis zum ersten Teil.',
        'sections' => [
            ['intro', [
                'heading' => 'Kurz gesagt',
                'body' => "Laserschneiden braucht kein Werkzeug: Das Teil entsteht direkt aus der DXF-Datei, und eine Zeichnungsänderung bedeutet nur ein neues Programm. Folgeverbundstanzen erfordert ein eigenes Werkzeug. Danach liefert es mit jedem Pressenhub ein fertiges Teil, mit sehr guter Wiederholgenauigkeit.\n\nDie Faustregel: **Der Laser gewinnt bei Prototypen, Kleinserien und Zeichnungen, die sich noch ändern. Das Stanzwerkzeug gewinnt bei hohem Jahresbedarf und stabiler Zeichnung.** Der Break-even-Punkt hängt vom Teil ab. Er wird berechnet, nicht geschätzt.",
                'illus' => 'laser-stamp',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Die entscheidenden Kriterien',
                'body' => "| Kriterium | Laserschneiden und Abkanten | Folgeverbundstanzen |\n|---|---|---|\n| Werkzeugkosten | Kein eigenes Werkzeug | Eigenes Werkzeug, über die Serie amortisiert |\n| Stückpreis | Höher; steigt mit der Konturlänge und der Zahl der Biegungen | Niedrig; ein Teil pro Hub |\n| Zeit bis zum ersten Teil | Tage | Wochen, für Konstruktion und Bau des Werkzeugs |\n| Zeichnungsänderungen | Einfach: Das Programm wird geändert | Erfordern eine Werkzeugänderung |\n| Formen | Komplexe Konturen; Biegungen auf der Abkantpresse | Biegungen, Tiefziehformen, Sicken, Prägungen und dichte Lochbilder im selben Werkzeug |\n| Schnittkante | Kein mechanischer Grat; Wärmeeinflusszone | Glattschnitt- und Bruchzone; Grat über den Schneidspalt gesteuert |\n| Wiederholgenauigkeit | Gut; hängt von jeder Biegung ab | Sehr gut; die Geometrie gibt das Werkzeug vor |",
            ]],
            ['text', [
                'heading' => 'Wann sich das Stanzwerkzeug lohnt',
                'body' => "- Der Jahresbedarf ist hoch und wiederkehrend – in der Regel Zehntausende Teile pro Jahr, aber die Schwelle hängt vom Teil ab.\n- Die Zeichnung bleibt über mehrere Jahre stabil.\n- Das Teil hat Umformelemente – Tiefziehformen, Sicken, Prägungen –, die auf der Abkantpresse schwer herzustellen sind.\n- Der Stückpreis zählt mehr als die Anfangsinvestition.\n- Die Maße müssen von Los zu Los identisch sein.",
            ]],
            ['text', [
                'heading' => 'Wann Sie beim Laser bleiben',
                'body' => "- Prototypen und Vorserien.\n- Kleine Stückzahlen oder unregelmäßige Bestellungen.\n- Die Zeichnung ändert sich noch.\n- Teile, die für ein Stanzwerkzeug groß sind, mit einfacher Kontur und geringer Stückzahl.",
            ]],
            ['text', [
                'heading' => 'Der gemischte Weg',
                'body' => "Ein häufiger Weg: Die Vorserie entsteht per Laserschneiden und Abkanten, solange die Zeichnung validiert wird. Das Folgeverbundwerkzeug wird gebaut, wenn die Zeichnung eingefroren ist. Wichtig ist, das Teil von Anfang an stanzgerecht zu gestalten, damit keine Neukonstruktion nötig wird: realistische Biegeradien, ausreichende Abstände zwischen Löchern und Rändern, keine scharfen Innenecken.\n\nIm Angebot sagen wir Ihnen, welchen Weg wir empfehlen und worauf die Empfehlung beruht. Die Kosten vergleicht der Leitfaden [Werkzeugkosten und Stückzahl]({page:ghid-cost-stanta}).",
            ]],
            ['cta', [
                'heading' => 'Sie wissen nicht, welches Verfahren passt?',
                'text' => 'Senden Sie die Zeichnung und den Jahresbedarf. Wir empfehlen den Fertigungsweg und erklären Ihnen, warum.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Folgeverbundstanzen',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'ghid-desen' => [
        'template' => 'standard',
        'title' => 'Zeichnung für die Anfrage vorbereiten',
        'nav' => 'Zeichnung vorbereiten',
        'lead' => 'Welche Dateien und Informationen Sie senden, damit das Angebot schnell und ohne Rückfragen kommt.',
        'meta_title' => 'So bereiten Sie Ihre Zeichnung für ein Angebot vor | ARGENTO GROUP',
        'meta_description' => 'Was Sie für ein Angebot für Metallteile senden: STEP-Modell, PDF-Zeichnung, Werkstoff, Stückzahlen, Toleranzen, Oberfläche, Lieferung. Die Checkliste unserer Ingenieure.',
        'sections' => [
            ['intro', [
                'heading' => 'Kurz gesagt',
                'body' => 'Ein korrektes Angebot für ein Metallteil hängt von vier Dingen ab: Geometrie, Werkstoff, Stückzahl und Oberfläche. Fehlt eines davon, verzögert sich das Angebot oder es beruht auf Annahmen. Die Liste unten prüft auch der Ingenieur, der Ihre Anfrage erhält.',
                'illus' => 'drawing',
                'image_side' => 'right',
            ]],
            ['steps', [
                'heading' => 'Was Sie senden',
                'intro' => '',
                'items' => [
                    ['title' => '3D-Modell', 'text' => 'STEP: die exakte Geometrie, an der wir direkt messen. Bei Blechteilen ergibt sich aus dem Modell auch die Abwicklung.'],
                    ['title' => '2D-Zeichnung', 'text' => 'PDF: Maße, Toleranzen und Hinweise, die im Modell nicht sichtbar sind. Weichen Modell und Zeichnung voneinander ab, gilt die Zeichnung.'],
                    ['title' => 'Abwicklung', 'text' => 'DXF, optional, für Blechteile. Wir prüfen sie ohnehin gegen das Modell.'],
                    ['title' => 'Werkstoff', 'text' => 'Sorte und Norm, zum Beispiel DC01 nach EN 10130 oder S355MC nach EN 10149-2, Nenndicke und eine eventuell vorhandene Beschichtung des Blechs.'],
                    ['title' => 'Stückzahlen', 'text' => 'Geschätzter Jahresbedarf, Losgröße und Projektlaufzeit in Jahren. Daraus ergibt sich, ob sich ein eigenes Werkzeug lohnt.'],
                    ['title' => 'Oberfläche', 'text' => 'Verzinkung, Passivierung oder eine andere Behandlung, und die Umgebung, in der das Teil arbeitet.'],
                    ['title' => 'Lieferung', 'text' => 'Lieferland, Lieferbedingungen und geforderte Verpackung.'],
                ],
                'note' => '',
            ]],
            ['text', [
                'heading' => 'Toleranzen: worauf es ankommt',
                'body' => "- Kennzeichnen Sie die **kritischen Maße**, die für die Montage entscheidend sind. Für den Rest genügt eine Allgemeintoleranz, zum Beispiel ISO 2768-m.\n- Sehr enge Toleranzen am ganzen Teil erhöhen die Kosten für Werkzeug und Prüfung, ohne echten Nutzen.\n- Geben Sie bei Stanzteilen die **Gratseite** an, wenn sie für Sie wichtig ist.\n- Geben Sie bei verzinkten Teilen an, ob die Maße vor oder nach der Beschichtung gelten: Die Zinkschicht trägt auf jeder Fläche auf.",
            ]],
            ['text', [
                'heading' => 'Formate und Vertraulichkeit',
                'body' => 'Das Anfrageformular nimmt STEP-, DXF- und PDF-Dateien an. Die Dateien verwenden wir nur für die technische Prüfung und das Angebot. Dürfen Sie die Zeichnung erst nach einer Vertraulichkeitsvereinbarung senden, kreuzen Sie die Option im Formular an: Wir unterzeichnen zuerst die Vereinbarung und erhalten dann die Zeichnung.',
            ]],
            ['text', [
                'heading' => 'Sie haben noch keine Zeichnung?',
                'body' => 'Wir können auch von einer bemaßten Skizze, einem Musterteil oder einer Beschreibung der Funktion ausgehen. Wählen Sie im Formular „Ich benötige eine Konstruktion“. Ein Ingenieur meldet sich dann für die Details bei Ihnen.',
            ]],
            ['cta', [
                'heading' => 'Haben Sie alles beisammen?',
                'text' => 'Das Formular fragt genau die Daten dieser Liste ab.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Ich benötige eine Konstruktion',
                'secondary_url' => '{page:solicita-oferta}?intrare=proiectare#formular',
            ]],
        ],
    ],

    'ghid-cost-stanta' => [
        'template' => 'standard',
        'title' => 'Werkzeugkosten und Stückzahl',
        'nav' => 'Werkzeugkosten',
        'lead' => 'Wie sich ein eigenes Werkzeug zum Stückpreis verhält und ab welcher Stückzahl das Folgeverbundstanzen die günstigere Variante wird.',
        'meta_title' => 'Stanzwerkzeugkosten und Stückzahl: Leitfaden | ARGENTO GROUP',
        'meta_description' => 'Wie Sie die Stückkosten mit amortisiertem Werkzeug und die Break-even-Menge zwischen Folgeverbundstanzen und Laserschneiden berechnen. Formel, Beispiel, Kostentreiber.',
        'sections' => [
            ['intro', [
                'heading' => 'Kurz gesagt',
                'body' => 'Die Kosten eines Stanzteils bestehen aus zwei Teilen: dem Werkzeug, das einmal bezahlt wird, und dem Stückpreis, der für jedes Teil anfällt. Je größer die Serie, desto kleiner der Werkzeuganteil pro Teil. Der richtige Vergleich mit einem Verfahren ohne Werkzeug (Laserschneiden, Zerspanung) erfolgt deshalb über die gesamte Projektlaufzeit, nicht über das erste Los.',
                'illus' => 'cost-curve',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Die Formel',
                'body' => "**Stückkosten = Stückpreis + Werkzeugkosten ÷ Gesamtstückzahl**\n\nDie Gesamtstückzahl ist der Jahresbedarf multipliziert mit der Projektlaufzeit in Jahren. Bei der Break-even-Menge kosten zwei Verfahren gleich viel:\n\n**Break-even-Menge = Werkzeugkosten ÷ (Stückpreis ohne Werkzeug − Stückpreis gestanzt)**\n\nOberhalb dieser Menge ist das Stanzwerkzeug günstiger, darunter das Verfahren ohne Werkzeug.",
            ]],
            ['text', [
                'heading' => 'Ein Beispiel',
                'body' => "Die Werte dienen nur der Veranschaulichung; es sind keine Preise der ARGENTO GROUP.\n\n| | Laserschneiden und Abkanten | Folgeverbundstanzen |\n|---|---|---|\n| Werkzeugkosten | – | 12.000 € |\n| Stückpreis | 1,10 € | 0,20 € |\n| Menge: 20.000 Teile/Jahr × 3 Jahre | 60.000 Teile | 60.000 Teile |\n| Stückkosten inkl. Werkzeug | 1,10 € | 0,20 € + 12.000 € ÷ 60.000 = 0,40 € |\n| Gesamtkosten des Projekts | 66.000 € | 24.000 € |\n\nDie Break-even-Menge beträgt 12.000 € ÷ (1,10 € − 0,20 €) ≈ 13.300 Teile. Bei 60.000 Teilen spart das Stanzwerkzeug 42.000 €. Bei 5.000 Teilen wäre der Laser günstiger gewesen.",
            ]],
            ['features', [
                'heading' => 'Was die Werkzeugkosten beeinflusst',
                'intro' => '',
                'items' => [
                    ['title' => 'Anzahl der Stufen', 'text' => 'Jede Operation – Lochen, Biegen, Tiefziehen – fügt dem Werkzeug eine Stufe hinzu.'],
                    ['title' => 'Teilegröße', 'text' => 'Ein breiteres Band erfordert größere Platten und eine größere Presse.'],
                    ['title' => 'Werkstoff', 'text' => 'Harte oder dicke Bleche verschleißen die Stempel schneller und erfordern bessere Werkstoffe für die Aktivteile.'],
                    ['title' => 'Toleranzen', 'text' => 'Enge Maße erfordern zusätzliche Führung und Kontrolle im Werkzeug.'],
                    ['title' => 'Gesamtstückzahl', 'text' => 'Die Zahl der Teile über die gesamte Projektlaufzeit bestimmt Bauart und Werkstoffe des Werkzeugs.'],
                ],
            ]],
            ['text', [
                'heading' => 'So erscheint das Werkzeug in unserem Angebot',
                'body' => 'In den Angeboten der ARGENTO GROUP sind die Werkzeugkosten eine eigene Position, getrennt vom Stückpreis. So können Sie die obige Rechnung selbst machen. Kennen Sie die Stückzahl noch nicht, bieten wir mehrere Mengenstaffeln an.',
            ]],
            ['cta', [
                'heading' => 'Sie möchten die Rechnung für Ihr Teil?',
                'text' => 'Senden Sie die Zeichnung, den Jahresbedarf und die Projektlaufzeit.',
                'button_label' => 'Zeichnung senden',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Leitfaden: Stanzen oder Laser',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'ghid-zincare' => [
        'template' => 'standard',
        'title' => 'Galvanische Verzinkung spezifizieren',
        'nav' => 'Verzinkung spezifizieren',
        'lead' => 'Was Sie für die galvanische Verzinkung auf die Zeichnung oder in die Bestellung schreiben: Schichtdicke, Passivierung, Korrosionsbeständigkeit und Teile, die besondere Aufmerksamkeit brauchen.',
        'meta_title' => 'So spezifizieren Sie die galvanische Verzinkung | ARGENTO GROUP',
        'meta_description' => 'Zinkschichtdicke nach ISO 2081, Cr(VI)-freie Passivierungen, Salzsprühnebeltest, Wasserstoffversprödung und ein Beispiel für die Angabe auf der Zeichnung.',
        'sections' => [
            ['intro', [
                'heading' => 'Kurz gesagt',
                'body' => 'Die galvanische Verzinkung scheidet eine dünne, gleichmäßige Zinkschicht auf Stahlteilen ab. Eine vollständige Spezifikation hat drei Elemente: **Schichtdicke**, **Art der Passivierung** und, falls nötig, **Versiegelung (Top Coat)**. Die Bezugsnorm für Stahlteile ist ISO 2081, für Verbindungselemente mit Gewinde ISO 4042.',
                'illus' => 'zinc-layer',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Schichtdicke',
                'body' => "Die Dicke richtet sich nach der Umgebung, in der das Teil arbeitet:\n\n| Einsatzumgebung | Mindestdicke (Richtwert) |\n|---|---|\n| Innenraum, trocken | 5 µm |\n| Innenraum, gelegentlich Kondensation | 8 µm |\n| Außen, gemäßigtes Klima | 12 µm |\n| Außen, aggressiv | 25 µm |\n\nDie Werte folgen den Beanspruchungsbedingungen der ISO 2081 und sind Richtwerte; maßgeblich sind die tatsächlichen Einsatzbedingungen. Geben Sie auf der Zeichnung die Mindestdicke auf den wesentlichen Flächen an.",
            ]],
            ['text', [
                'heading' => 'Passivierung',
                'body' => "Nach dem Verzinken werden die Teile passiviert. Die Passivierung verlangsamt die Weißrostbildung und ergibt den endgültigen Farbton:\n\n- **transparent (bläulich)** – silbriges Aussehen, für Innenräume;\n- **Dickschicht (irisierend)** – höhere Korrosionsbeständigkeit, irisierender Farbton;\n- **schwarz** – für die Optik, meist mit Versiegelung.\n\nAktuelle Passivierungen enthalten kein sechswertiges Chrom (Cr VI), im Einklang mit den europäischen Anforderungen (RoHS, ELV, REACH). Die auf unserer Anlage verfügbaren Kombinationen bestätigen wir im Angebot.",
            ]],
            ['text', [
                'heading' => 'Korrosionsbeständigkeit',
                'body' => 'Ist die Anforderung in Stunden Salzsprühnebel angegeben (ISO 9227, NSS-Test), nennen Sie die Stunden bis zum Auftreten von Weißrost und bis zum Auftreten von Rotrost. Der Test vergleicht Beschichtungen untereinander. Er lässt sich nicht direkt in Jahre realer Nutzung umrechnen.',
            ]],
            ['text', [
                'heading' => 'Teile, die Aufmerksamkeit brauchen',
                'body' => "- **Hochfeste Stähle** (als Richtwert über 1000 MPa oder über 320 HV, auch Federn und gehärtete Teile): Es besteht das Risiko der Wasserstoffversprödung. Nach dem Verzinken ist eine Wärmebehandlung zur Wasserstoffaustreibung erforderlich. Nennen Sie uns die Härte des Teils.\n- **Gewinde:** Die Zinkschicht verringert das Gewindespiel; Gewinde werden unter Berücksichtigung der Beschichtung ausgelegt.\n- **Hohlräume und Sacklöcher:** Innen scheidet sich weniger Zink ab, und die Lösung muss abfließen können.\n- **Kleinteile als Schüttgut:** Sie werden in der Trommel verzinkt; große oder stoßempfindliche Teile am Gestell.\n- **Abmessungen:** Die Höchstmaße für die Gestellverzinkung finden Sie auf der Seite [Kapazitäten und Maschinen]({page:capacitati}).",
            ]],
            ['text', [
                'heading' => 'Beispiel für die Angabe auf der Zeichnung',
                'body' => "> Galvanisch verzinkt nach ISO 2081, Zinkschicht min. 8 µm auf den wesentlichen Flächen, transparent passiviert, Cr(VI)-frei, ohne Versiegelung.\n\nEin solcher Hinweis beantwortet alle Fragen, die wir vor dem Angebot stellen würden.",
            ]],
            ['cta', [
                'heading' => 'Sie haben Teile zu verzinken?',
                'text' => 'Reine Verzinkungsanfragen gehen direkt an die Verzinkungsanlage und werden separat angeboten.',
                'button_label' => 'Verzinkungsangebot anfordern',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Galvanische Verzinkung',
                'secondary_url' => '{tech:zincare_electrolitica}',
            ]],
        ],
    ],
];
