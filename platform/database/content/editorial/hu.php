<?php

/**
 * ARGENTO GROUP editorial pages, Hungarian (translated from ro.php; same keys and order).
 * Non-translatable fields (template, company, claim, url, illus, image, ...) must match ro.php.
 */
return [

    'tehnologii' => [
        'template' => 'standard',
        'title' => 'Technológiák',
        'nav' => 'Technológiák',
        'lead' => 'A sajtolószerszám tervezésétől a horganyzott alkatrészig: az ARGENTO GROUP által végzett eljárások sorozatgyártott fémalkatrészekhez.',
        'meta_title' => 'Technológiák: sajtolás, megmunkálás, horganyzás | ARGENTO GROUP',
        'meta_description' => 'Progresszív sajtolás, sajtolószerszámok tervezése és gyártása, fémalkatrészek, CNC-megmunkálás, szikraforgácsolás és galvanikus horganyzás egy csoporton belül.',
        'sections' => [
            ['technologies', ['heading' => '', 'intro' => '']],
            ['features', [
                'heading' => 'Hogyan választjuk ki az eljárást',
                'intro' => 'Nem a gépből indulunk ki, hanem az alkatrészből. Három kérdés dönti el az útvonalat:',
                'items' => [
                    ['title' => 'Mekkora a sorozat?', 'text' => 'Az éves mennyiség és a projekt időtartama mutatja meg, hogy megéri-e egy egyedi szerszám, vagy az alkatrész szerszám nélkül olcsóbban elkészíthető.'],
                    ['title' => 'Milyen az alkatrész formája?', 'text' => 'A hajlítások, mélyhúzások, bordák és sűrű furatok hatékonyan elkészülnek ugyanabban a progresszív sajtolószerszámban. A forgástestek és a pontos üregek forgácsolásra vagy szikraforgácsolásra kerülnek.'],
                    ['title' => 'Hol dolgozik az alkatrész?', 'text' => 'A felhasználási környezet határozza meg a felületkezelést. A horganyzást már az elején megtervezzük: a befoglaló méret, a függesztés módja és az oldat lefolyása a geometriától függ.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Nem tudja, melyik eljárás a megfelelő?',
                'text' => 'Küldje el a rajzot és az éves mennyiséget. Javaslatot teszünk az útvonalra, és elmondjuk, miért.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Útmutató: sajtolás vagy lézer',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'grup' => [
        'template' => 'standard',
        'title' => 'Egyetlen partner az alkatrész teljes útjához',
        'nav' => 'Csoport',
        'lead' => 'Az ARGENTO GROUP három Maros megyei céget fog össze: Grup Simex, FEPO és ELGAROM. A szerszámtervezés, az alkatrészgyártás és a horganyzás ugyanabban a csoportban, egyetlen kapcsolattartóval történik.',
        'meta_title' => 'A csoport: Grup Simex, FEPO és ELGAROM | ARGENTO GROUP',
        'meta_description' => 'Az ARGENTO GROUP tagjai: Grup Simex, FEPO és ELGAROM. Sajtolószerszám-tervezés, sajtolás és megmunkálás, galvanikus horganyzás. Egy ajánlatkérés, egy kapcsolattartó.',
        'sections' => [
            ['group_flow', [
                'heading' => 'Ki mit végez',
                'intro' => 'Minden alkatrész a gyártási sorrendben halad át a csoport cégein. Önnek egyetlen ajánlatkérés és egyetlen kapcsolattartó marad.',
                'items' => [
                    ['company' => 'fepo', 'title' => 'Megtervezi és legyártja a sajtolószerszámot', 'text' => 'Szalagterv, a szerszám szerkezete, próba és korrekciók minden új alkatrésznél.'],
                    ['company' => 'grup-simex', 'title' => 'Sajtol és megmunkál', 'text' => 'Progresszív sorozatsajtolás, esztergálás, marás és szikraforgácsolás.'],
                    ['company' => 'elgarom', 'title' => 'Horganyoz', 'text' => 'Gyengén savas galvanikus horganyzás függesztve vagy dobban, passziválással.'],
                ],
                'note' => 'A kész alkatrész eljut Önhöz.',
            ]],
            ['cards', [
                'heading' => 'A csoport cégei',
                'intro' => '',
                'items' => [
                    ['title' => 'Grup Simex', 'text' => 'A csoport törzscége: progresszív sajtolás, alkatrészgyártás, esztergálás, marás és szikraforgácsolás.', 'url' => '{page:grup-simex}', 'label' => 'A cég bemutatása', 'illus' => 'icon-press'],
                    ['title' => 'FEPO', 'text' => 'Megtervezi és legyártja a csoport progresszív sajtolószerszámait és hidegalakító szerszámait.', 'url' => '{page:fepo}', 'label' => 'A cég bemutatása', 'illus' => 'icon-die'],
                    ['title' => 'ELGAROM', 'text' => 'A csoport galvanikus horganyzó sora Marosvásárhelyen (Târgu Mureș), saját vegyi laboratóriummal.', 'url' => '{page:elgarom}', 'label' => 'A cég bemutatása', 'illus' => 'icon-bath'],
                ],
            ]],
            ['cards', [
                'heading' => 'Vezetőség',
                'intro' => 'Hisszük, hogy minőségi termékeket és szolgáltatásokat csak minőségi emberek tudnak létrehozni.',
                'items' => [
                    ['title' => 'Narcis Pop', 'text' => 'Vezérigazgató', 'image' => 'portret-narcis-pop.jpg'],
                    ['title' => 'Horațiu Abrudan', 'text' => 'Műszaki gyártási igazgató', 'image' => 'portret-horatiu-abrudan.jpg'],
                    ['title' => 'Dorin Boțog', 'text' => 'Értékesítési igazgató', 'image' => 'portret-dorin-botog.jpg'],
                ],
            ]],
            ['features', [
                'heading' => 'Hogyan dolgozunk Önnel',
                'intro' => '',
                'items' => [
                    ['title' => 'Egyetlen ajánlatkérés', 'text' => 'A rajzot egyszer küldi el. A kérés a fő eljárásért felelős céghez kerül, a többi cég belsőleg kapcsolódik be.'],
                    ['title' => 'Teljes műszaki válasz', 'text' => 'A szerszámot, a gyártást és a felületkezelést együtt elemezzük, nem egymás után, és az ajánlat mindhármat tartalmazza.'],
                    ['title' => 'Ellenőrzött értékek', 'text' => 'A közzétett kapacitások belső nyilvántartásból származnak, forrással, felelőssel és felülvizsgálati dátummal.'],
                    ['title' => 'Védett rajzok', 'text' => 'A fájlokat csak elemzésre és ajánlatadásra használjuk. Kérésre előbb titoktartási megállapodást írunk alá.'],
                ],
            ]],
            ['text', [
                'heading' => 'Hol vagyunk',
                'body' => "- **Náznánfalva (Nazna), Marosszentkirály (Sâncraiu de Mureș) község** – a Grup Simex székhelye, Str. Mureșului nr. 1/A.\n- **Marosvásárhely (Târgu Mureș)** – az ELGAROM horganyzó sora, Str. Barajului nr. 3.\n\nMindkét telephely Maros megyében, Románia közepén található. Minden ajánlatkérést ugyanazon a címen és ugyanazon a telefonszámon fogadunk; ezeket a [Kapcsolat]({page:contact}) oldalon találja.",
            ]],
            ['cta', [
                'heading' => 'Gyártandó alkatrésze van?',
                'text' => 'Küldje el a rajzot. Mérnök válaszol, nem automatikus űrlap.',
                'button_label' => 'Ajánlatkérés',
                'button_url' => '{page:solicita-oferta}#formular',
                'secondary_label' => 'Minőség és tanúsítványok',
                'secondary_url' => '{page:calitate}',
            ]],
        ],
    ],

    'grup-simex' => [
        'template' => 'standard',
        'title' => 'Grup Simex',
        'nav' => 'Grup Simex',
        'lead' => 'Az ARGENTO GROUP törzscége: progresszív sajtolás, fémalkatrész-gyártás és forgácsoló megmunkálás.',
        'meta_title' => 'Grup Simex: sajtolás és forgácsolás | ARGENTO GROUP',
        'meta_description' => 'A Grup Simex az ARGENTO GROUP törzscége: progresszív sajtolás, sorozatgyártott fémalkatrészek, esztergálás, marás és szikraforgácsolás Náznánfalván, Maros megyében.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'grup-simex',
                'body' => "A Grup Simex a csoport törzscége. Itt sajtolják sorozatban a lemezszalagból készülő alkatrészeket, a FEPO által tervezett és gyártott progresszív sajtolószerszámokkal, és itt végzik a forgácsoló megmunkálást: esztergálást, marást és szikraforgácsolást.\n\nA csoport irányítási rendszereinek tanúsítványai a Grup Simex nevére szólnak; a részleteket a [Minőség és tanúsítványok]({page:calitate}) oldalon találja. A Grup Simex egyben az ezen a weboldalon keresztül gyűjtött személyes adatok adatkezelője.",
            ]],
            ['photo_band', [
                'image' => 'cladire-grup-simex.jpg',
                'caption' => 'A Grup Simex gyártócsarnoka',
            ]],
            ['cta', [
                'heading' => 'Sajtolandó vagy megmunkálandó alkatrésze van?',
                'text' => 'Küldje el a rajzot és az éves mennyiséget. A kérés a felelős mérnökhöz kerül.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Progresszív sajtolás',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'fepo' => [
        'template' => 'standard',
        'title' => 'FEPO',
        'nav' => 'FEPO',
        'lead' => 'Progresszív sajtolószerszámok és hidegalakító szerszámok tervezése és gyártása az ARGENTO GROUP-on belül.',
        'meta_title' => 'FEPO: sajtolószerszámok tervezése és gyártása | ARGENTO GROUP',
        'meta_description' => 'A FEPO tervezi és gyártja az ARGENTO GROUP progresszív sajtolószerszámait és hidegalakító szerszámait: szalagterv, 3D-tervezés, gyártás és próba.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'fepo',
                'body' => "A FEPO tervezi és gyártja a progresszív sajtolószerszámokat és azokat a további hidegalakító szerszámokat, amelyekkel a csoport alkatrészei készülnek. Minden új alkatrésznél ugyanaz az út: az alkatrész elemzése, a szalagterv, a szerszám 3D-tervezése, a gyártás, a próba és a korrekciók, egészen az ügyfél által jóváhagyott próbasorozatig.\n\nA FEPO szerszámai hidegen vágnak, lyukasztanak, hajlítanak és mélyhúznak. Nem műanyag-fröccsöntő szerszámok és nem öntőformák.",
            ]],
            ['cta', [
                'heading' => 'Új sajtolószerszámra van szüksége?',
                'text' => 'Kiindulhatunk rajzból, 3D-modellből vagy egy meglévő alkatrészből.',
                'button_label' => 'Tervezést kérek',
                'button_url' => '{page:solicita-oferta}?proces=proiectare_stante&intrare=proiectare#formular',
                'secondary_label' => 'Sajtolószerszám-tervezés és -gyártás',
                'secondary_url' => '{tech:proiectare_stante}',
            ]],
        ],
    ],

    'elgarom' => [
        'template' => 'standard',
        'title' => 'ELGAROM',
        'nav' => 'ELGAROM',
        'lead' => 'Az ARGENTO GROUP galvanikus horganyzó sora Marosvásárhelyen (Târgu Mureș).',
        'meta_title' => 'ELGAROM: galvanikus horganyzás, Marosvásárhely | ARGENTO GROUP',
        'meta_description' => 'Az ELGAROM az ARGENTO GROUP horganyzó cége: gyengén savas galvanikus horganyzás függesztve és dobban, passziválás és vegyi laboratórium Marosvásárhelyen.',
        'sections' => [
            ['company', [
                'heading' => '',
                'company' => 'elgarom',
                'body' => "Az ELGAROM üzemelteti a csoport galvanikus horganyzó sorát. Az eljárás gyengén savas: a nagy vagy ütésre érzékeny alkatrészeket függesztve, a kis, ömlesztett alkatrészeket dobban horganyozzuk. Ezt passziválás követi, a kis alkatrészeknél kérésre top coat bevonat is. A fürdőket a sor vegyi laboratóriumában elemzik.\n\nA horganyzás külön is megrendelhető, máshol gyártott alkatrészekhez: a csak horganyzásra szóló ajánlatkérés közvetlenül az ELGAROM-hoz kerül, és nem jár együtt az alkatrész megrendelésével.\n\nA sort európai partnerekkel közösen tervezték és építették. Az öblítővizet elvezetés előtt kezeljük, hogy eltávolítsuk belőle a környezetre káros vegyi anyagokat.",
            ]],
            ['cta', [
                'heading' => 'Horganyzandó alkatrészei vannak?',
                'text' => 'Küldje el az alkatrész rajzát vagy fényképét, az anyaggal és a mennyiséggel együtt.',
                'button_label' => 'Horganyzási ajánlatot kérek',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Útmutató: a horganyzás előírása',
                'secondary_url' => '{page:ghid-zincare}',
            ]],
        ],
    ],

    'capacitati' => [
        'template' => 'capabilities',
        'title' => 'Kapacitások és gépek',
        'nav' => 'Kapacitások',
        'lead' => 'Mit tudunk elkészíteni, és milyen határok között. Minden itt szereplő érték a műszaki állítások belső nyilvántartásából származik, forrással, felelőssel és felülvizsgálati dátummal.',
        'meta_title' => 'Kapacitások és gépek | ARGENTO GROUP',
        'meta_description' => 'A progresszív sajtolás és a galvanikus horganyzás megerősített határai, az ARGENTO GROUP egyes cégeinek eljárásai és a gépek listája.',
        'sections' => [
            ['claims_table', [
                'heading' => 'Megerősített határok',
                'intro' => 'Az értékek csak a nyilvántartásban történt jóváhagyásuk után jelennek meg. Határeseti alkatrésznél küldje el a rajzot: az adott gépen ellenőrizzük.',
                'items' => [
                    ['label' => 'A progresszív sajtoláshoz használt prések préserője', 'claim' => 'stantare.prese'],
                    ['label' => 'Legnagyobb alkatrészméret függesztett horganyzásnál (H × Sz × M)', 'claim' => 'zincare.gabarit'],
                    ['label' => 'Legnagyobb dobtöltet', 'claim' => 'zincare.tambur'],
                ],
            ]],
            ['process_matrix', [
                'heading' => 'Az egyes cégek eljárásai',
                'intro' => 'Ki végzi az egyes eljárásokat, és ki működik közre bennük.',
            ]],
            ['machines', [
                'heading' => 'Gépek',
                'intro' => '',
                'empty' => 'A gépek listáját gyártóval, típussal és kapacitással a leltár elkészülte után tesszük közzé. Addig az egyes alkatrészekhez megfelelő gépet a műszaki ajánlatban erősítjük meg.',
            ]],
            ['cta', [
                'heading' => 'Alkatrésze a határon van?',
                'text' => 'Küldje el a rajzot, és az ajánlat előtt az adott gépen ellenőrizzük.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Technológiák',
                'secondary_url' => '{page:tehnologii}',
            ]],
        ],
    ],

    'piese' => [
        'template' => 'standard',
        'title' => 'Alkatrészek és alkalmazások',
        'nav' => 'Alkatrészek',
        'lead' => 'Saját termékek horganyzott acéllemezből, valamint megrendelésre, az Ön rajza alapján gyártott alkatrészek.',
        'meta_title' => 'Fémalkatrészek és alkalmazások | ARGENTO GROUP',
        'meta_description' => 'Oszloptalpak és sarokelemek horganyzott acéllemezből, valamint egyedi alkatrészek: sajtolva, hajlítva, mélyhúzva, CNC-n megmunkálva és galvanikusan horganyozva.',
        'sections' => [
            ['cards', [
                'heading' => 'Katalógustermékek',
                'intro' => 'Rögzítőelemek acéllemezből, galvanikusan horganyozva.',
                'items' => [
                    ['title' => 'Oszloptalpak', 'text' => 'U alakú tartók fa oszlopokhoz és gerendákhoz: rúddal vagy anélkül, 4 és 5 mm vastagságban.', 'url' => '{page:papuci-de-reazem}', 'label' => 'Műszaki adatlap', 'image' => 'papuc-de-reazem-tija.jpg'],
                    ['title' => 'Fém sarokelem', 'text' => 'Két, derékszögben álló szárú elem sarokkötések megerősítésére és védelmére.', 'url' => '{page:coltar-metalic}', 'label' => 'Részletek', 'image' => 'coltar-metalic.jpg'],
                    ['title' => 'Napelem-rögzítő elemek', 'text' => 'Cserépkampók, lapostetős rögzítők és trapézlemezes tetőkhöz való tartók, sajtolva és horganyozva.', 'url' => '{page:fixari-fotovoltaice}', 'label' => 'Részletek', 'image' => 'fixare-fv-carlig-tigla.jpg'],
                ],
            ]],
            ['cards', [
                'heading' => 'Egyedi alkatrészek',
                'intro' => 'Az alkatrész rajzából vagy 3D-modelljéből indulunk ki. Az eljárást a geometria, az anyag és az éves mennyiség alapján választjuk ki.',
                'items' => [
                    ['title' => 'Szalagból sajtolt alkatrészek', 'text' => 'Lemezalkatrészek vágással, lyukasztással és hajlítással, ugyanabban a progresszív sajtolószerszámban készre gyártva.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progresszív sajtolás', 'illus' => 'strip-layout'],
                    ['title' => 'Hajlított és mélyhúzott alkatrészek', 'text' => 'Lemezalkatrészek peremekkel, üregekkel és bordákkal, kész alkatrészként szállítva.', 'url' => '{tech:productie_piese}', 'label' => 'Fémalkatrész-gyártás', 'illus' => 'icon-press'],
                    ['title' => 'Esztergált és mart alkatrészek', 'text' => 'Perselyek, tengelyek, karimák és prizmatikus alkatrészek, szerszámelemek is.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'CNC-megmunkálás', 'illus' => 'cnc-lathe'],
                    ['title' => 'Szikraforgácsolt kontúrok', 'text' => 'Kontúrok és üregek kemény anyagokban, ahová a forgácsoló szerszám nem ér el.', 'url' => '{tech:electroeroziune}', 'label' => 'Szikraforgácsolás', 'illus' => 'edm-wire'],
                    ['title' => 'Horganyzás meglévő alkatrészekhez', 'text' => 'Galvanikus horganyzás a csoportban gyártott vagy az Ön által szállított alkatrészekhez.', 'url' => '{tech:zincare_electrolitica}', 'label' => 'Galvanikus horganyzás', 'illus' => 'icon-bath'],
                    ['title' => 'Sajtolószerszám az Ön alkatrészéhez', 'text' => 'A szerszám tervezése és gyártása a szalagtervtől a próbasorozatig.', 'url' => '{tech:proiectare_stante}', 'label' => 'Sajtolószerszám-tervezés', 'illus' => 'icon-die'],
                ],
            ]],
            ['cta', [
                'heading' => 'Olyan alkatrésze van, amely itt nem szerepel?',
                'text' => 'A lista nem teljes. Küldje el a rajzot, és megmondjuk, hogyan tudjuk legyártani.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Iparágak',
                'secondary_url' => '{page:industrii}',
            ]],
        ],
    ],

    'papuci-de-reazem' => [
        'template' => 'standard',
        'title' => 'Oszloptalpak',
        'nav' => 'Oszloptalpak',
        'lead' => 'U alakú tartók galvanikusan horganyzott acéllemezből, fa oszlopok és gerendák rögzítésére. Öt sorozat, rúddal vagy anélkül, 4 és 5 mm vastagságban.',
        'meta_title' => 'Horganyzott acél oszloptalpak | ARGENTO GROUP',
        'meta_description' => 'U alakú oszloptalpak rúddal vagy anélkül, galvanikusan horganyzott acélból: cikkszámok, A, B, C méretek, vastagságok és rögzítőfuratok.',
        'sections' => [
            ['intro', [
                'heading' => 'Mik ezek, és hol használják őket',
                'body' => "Az oszloptalp egy fa oszlop vagy gerenda végét fogja meg, és az alaphoz vagy egy másik faelemhez rögzíti.\n\n- **Alkalmazási terület:** nem tartószerkezeti sarokkötések, oszlopok, kötések megerősítése, bútorok.\n- **Alapanyag:** tömör fa, rétegelt lemez vagy rétegelt ragasztott fa.\n- **Rögzítés a fában:** Ø10 × 80 mm-es horgonyszegek.\n- **Anyag és felület:** acél, galvanikusan horganyozva.",
                'image' => 'papuc-de-reazem-placa.jpg',
                'image_side' => 'right',
            ]],
            ['spec_table', [
                'heading' => 'U alakú, talplemezzel, 4 mm vastag',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cikkszám|A (mm)|B (mm)|C (mm)|Vastagság (mm)|A szár furatai|A szár Ø (mm)|B szár furatai|B szár Ø (mm)',
                'rows' => "71217|101|60|102|4|2/1|Ø11 / ovális 12 × 25|6/6|Ø6 / Ø11\n71218|121|60|102|4|2/1|Ø11 / ovális 12 × 25|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U alakú, talplemezzel, 5 mm vastag',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cikkszám|A (mm)|B (mm)|C (mm)|Vastagság (mm)|A szár furatai|A szár Ø (mm)|B szár furatai|B szár Ø (mm)',
                'rows' => "71286|71|60|125|5|2/1|Ø11 / ovális 12 × 25|6/6|Ø6,5 / Ø11\n71287|81|60|125|5|2/1|Ø11 / ovális 12 × 25|6/6|Ø6,5 / Ø11\n71288|91|60|125|5|2/1|Ø11 / ovális 12 × 25|6/6|Ø6,5 / Ø11\n71289|101|60|125|5|2/1|Ø11 / ovális 12 × 25|6/6|Ø6,5 / Ø11\n71290|121|60|125|5|2/1|Ø11 / ovális 12 × 25|6/6|Ø6,5 / Ø11\n71400 700|141|60|125|5|2/1|Ø11 / ovális 12 × 25|6/6|Ø6,5 / Ø11\n71324 150|151|60|125|5|2/1|Ø11 / ovális 12 × 25|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U alakú, rúddal, 4 mm vastag',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cikkszám|A (mm)|B (mm)|C (mm)|Vastagság (mm)|B szár furatai|B szár Ø (mm)',
                'rows' => "71315|81|60|102|4|6/6|Ø6 / Ø11\n71316|91|60|102|4|6/6|Ø6 / Ø11\n71317|101|60|102|4|6/6|Ø6 / Ø11\n71318|121|60|102|4|6/6|Ø6 / Ø11\n71320|141|60|102|4|6/6|Ø6 / Ø11\n71321 150|151|60|102|4|6/6|Ø6 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U alakú, rúddal, 5 mm vastag',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cikkszám|A (mm)|B (mm)|C (mm)|Vastagság (mm)|A szár furatai|A szár Ø (mm)|B szár furatai|B szár Ø (mm)',
                'rows' => "71296|91|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71297|101|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71298|121|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71300|141|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11\n71322 150|151|60|125|5|2|Ø11|6/6|Ø6,5 / Ø11",
                'note' => '',
            ]],
            ['spec_table', [
                'heading' => 'U alakú, rúddal és alaplemezzel, 5 mm vastag',
                'intro' => '',
                'claim' => 'produs.papuci.catalog',
                'columns' => 'Cikkszám|A (mm)|B (mm)|C (mm)|Vastagság (mm)|B szár furatai|B szár Ø (mm)',
                'rows' => "71517|101|60|102|5|6|Ø11\n71518|121|60|102|5|6|Ø11\n71520|141|60|102|5|6|Ø11\n71521|151|60|102|5|6|Ø11",
                'note' => 'A – a szárak közötti belső nyílás; B – a szárak szélessége; C – a szárak magassága. A cikkszámok az ARGENTO GROUP katalógusa szerintiek.',
            ]],
            ['features', [
                'heading' => 'Miért galvanikus horganyzás',
                'intro' => '',
                'items' => [
                    ['title' => 'Egyenletes megjelenés', 'text' => 'A galvanikus réteg vékony és sima, ezért a látható helyen maradó elemekhez is megfelelő.'],
                    ['title' => 'Szabályozott vastagság', 'text' => 'A cinkréteg vastagságát a folyamatparaméterekkel állítjuk be, a beépítési környezetnek megfelelően.'],
                    ['title' => 'Felületkezelés a csoporton belül', 'text' => 'A horganyzás az ARGENTO GROUP marosvásárhelyi során történik, így a sorozatot és a felületkezelést együtt tervezzük.'],
                ],
            ]],
            ['text', [
                'heading' => 'Bemutató állványok',
                'body' => 'Üzletek számára az oszloptalpakat felszerelt bemutató állványokon is szállítjuk, két szabványos szélességben: 700 mm és 1000 mm. Az állvány egyszerűen összeszerelhető, és az üzlet termékkínálatához igazítható.',
            ]],
            ['cta', [
                'heading' => 'Kérjen ajánlatot oszloptalpakra',
                'text' => 'Adja meg a cikkszámokat, a mennyiségeket és a szállítási országot.',
                'button_label' => 'Ajánlatkérés',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese#formular',
                'secondary_label' => 'Összes alkatrész',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'coltar-metalic' => [
        'template' => 'standard',
        'title' => 'Fém sarokelem',
        'nav' => 'Fém sarokelem',
        'lead' => 'Két, derékszögben álló szárú lemezalkatrész, amely sarokkötések megerősítésére és védelmére szolgál.',
        'meta_title' => 'Perforált fém sarokelem horganyzott lemezből | ARGENTO GROUP',
        'meta_description' => 'Perforált fém sarokelemek fa- és fémszerkezetek sarokkötéseihez: szalagból sajtolva, galvanikusan horganyozva, rajz szerinti egyedi változatokban is.',
        'sections' => [
            ['intro', [
                'heading' => 'Alkalmazás',
                'body' => "A perforált fém sarokelem két, derékszögben álló elemet köt össze, leggyakrabban faszerkezetekben: gerendákat, szarufákat, oszlopokat, polcokat és bútorokat. A két szár furatai szeges vagy csavaros rögzítést tesznek lehetővé.\n\nA méreteket, a vastagságot és a furatkiosztást az alkalmazáshoz igazítjuk. Saját sorozathoz küldje el a rajzot vagy az alapméreteket és az éves mennyiséget.",
                'image' => 'coltar-metalic.jpg',
                'image_side' => 'right',
            ]],
            ['features', [
                'heading' => 'Hogyan készül',
                'intro' => '',
                'items' => [
                    ['title' => 'Szalagból sajtolva', 'text' => 'A kontúr, a furatok és a hajlítás ugyanabban a progresszív sajtolószerszámban, minden préslöketnél elkészülhet.'],
                    ['title' => 'Galvanikusan horganyozva', 'text' => 'Korrózióvédelem és egyenletes megjelenés, a csoport horganyzó során.'],
                    ['title' => 'Egyedi változatok', 'text' => 'Egyenlő vagy eltérő szárak, vastagságok és furatok az Ön rajza szerint.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Sorozatban van szüksége sarokelemekre?',
                'text' => 'Küldje el a rajzot vagy az alapméreteket, az anyagot és az éves mennyiséget.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?proces=stantare_progresiva&intrare=desen#formular',
                'secondary_label' => 'Oszloptalpak',
                'secondary_url' => '{page:papuci-de-reazem}',
            ]],
        ],
    ],

    'fixari-fotovoltaice' => [
        'template' => 'standard',
        'title' => 'Napelem-rögzítő elemek',
        'nav' => 'Napelem-rögzítők',
        'lead' => 'Cserépkampók, lapostetős rögzítők és lemeztetőkhöz való tartók, acélból sajtolva és a csoporton belül galvanikusan horganyozva.',
        'meta_title' => 'Napelem-rögzítő elemek | ARGENTO GROUP',
        'meta_description' => 'Cserépkampók, lapostetős rögzítők és lemeztetős tartók napelemekhez, acélból sajtolva és a csoporton belül galvanikusan horganyozva.',
        'sections' => [
            ['text', [
                'heading' => 'Mit tartalmaz a választék',
                'body' => "- **Állítható kampó univerzális cseréphez**\n- **Fix kampó univerzális cseréphez**\n- **Rögzítőelemek lapostetőhöz**\n- **Tartó lemeztetőhöz**\n\nAz alkatrészeket acélszalagból sajtoljuk, és a csoport horganyzósorán galvanikusan horganyozzuk. A méreteket, a vastagságot és a furatokat a szerelési rendszerhez és a tető típusához igazítjuk. Saját sorozathoz küldje el a rajzot vagy egy mintadarabot.",
            ]],
            ['gallery', [
                'heading' => 'Példák a gyártásból',
                'intro' => '',
                'images' => ['fixare-fv-carlig-tigla.jpg', 'fixare-fv-carlig-profil.jpg', 'fixare-fv-prindere-panou.jpg', 'fixare-fv-prindere-profil.jpg'],
            ]],
            ['cta', [
                'heading' => 'Rögzítőelemekre van szüksége sorozatban?',
                'text' => 'Küldje el a rajzot vagy egy mintadarabot, az anyagot és az éves mennyiséget.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?proces=productie_piese&intrare=desen#formular',
                'secondary_label' => 'Összes alkatrész',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'industrii' => [
        'template' => 'industries',
        'title' => 'Iparágak',
        'nav' => 'Iparágak',
        'lead' => 'Azok az ágazatok, amelyeknek sajtolást, megmunkálást és horganyzást kínálunk. A bizonyított tapasztalatot külön, dokumentált projektekben mutatjuk be.',
        'meta_title' => 'Iparágak: autóipar, építőipar, mezőgép, villamos | ARGENTO GROUP',
        'meta_description' => 'Sajtolt, megmunkált és horganyzott fémalkatrészek az autóipar, az építőipar, a mezőgazdasági gépek és a villamos berendezések számára.',
        'sections' => [
            ['cards', [
                'heading' => 'Célágazatok',
                'intro' => '',
                'claim' => 'stantare.sectoare-vizate',
                'items' => [
                    ['title' => 'Autóipar', 'text' => 'Szalagból sajtolt tartók, kapcsok, konzolok és más alkatrészek, több évig stabil sorozatokban. A próbasorozatot a sorozatgyártás előtt hagyják jóvá.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progresszív sajtolás', 'illus' => 'icon-auto'],
                    ['title' => 'Építőipar', 'text' => 'Horganyzott lemez rögzítőelemek fa- és fémszerkezetekhez, például oszloptalpak és sarokelemek.', 'url' => '{page:piese}', 'label' => 'Alkatrészek és alkalmazások', 'illus' => 'icon-build'],
                    ['title' => 'Mezőgazdasági gépek', 'text' => 'Hajlított vagy mélyhúzott lemezalkatrészek és forgácsolt alkatrészek, kültéri használatra horganyozva.', 'url' => '{tech:productie_piese}', 'label' => 'Fémalkatrész-gyártás', 'illus' => 'icon-agri'],
                    ['title' => 'Villamos berendezések', 'text' => 'Lemezből készült érintkezők, bilincsek, tartók és házak, sűrű lyukasztással és darabról darabra ismételhető méretekkel.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progresszív sajtolás', 'illus' => 'icon-electric'],
                    ['title' => 'Háztartási gépek', 'text' => 'Zsanérok, panelek, tartók és lemezházak háztartási gépekhez, sorozatban sajtolva és szükség szerint horganyozva.', 'url' => '{tech:stantare_progresiva}', 'label' => 'Progresszív sajtolás', 'illus' => 'icon-press'],
                    ['title' => 'Ipari berendezések és petrolkémia', 'text' => 'Esztergált, mart és szikraforgácsolt alkatrészek gépekhez, létesítményekhez és ipari berendezésekhez, a petrolkémiai ipart is beleértve.', 'url' => '{tech:prelucrari_cnc}', 'label' => 'CNC-megmunkálás', 'illus' => 'icon-die'],
                ],
                'note' => 'Ezek a kereskedelmileg megcélzott ágazatok, nem ügyféllista. A megvalósult projektek a [Projektek]({page:proiecte}) oldalon jelennek meg, kizárólag az ügyfelek hozzájárulásával.',
            ]],
            ['steps', [
                'heading' => 'Amire minden ajánlatkérésnél szükségünk van, iparágtól függetlenül',
                'intro' => '',
                'items' => [
                    ['title' => 'Mennyiség', 'text' => 'A becsült éves mennyiség, a sorozatnagyság és a projekt időtartama.'],
                    ['title' => 'Anyag', 'text' => 'A lemez vagy a rúd anyagminősége, szabványa és vastagsága.'],
                    ['title' => 'Kritikus méretek', 'text' => 'A szerelésnél fontos méretek és tűréseik.'],
                    ['title' => 'Felületkezelés', 'text' => 'Horganyzás, passziválás vagy más kezelés, és a környezet, amelyben az alkatrész dolgozik.'],
                    ['title' => 'Szállítás', 'text' => 'A szállítási ország és az előírt csomagolás.'],
                ],
                'note' => '',
            ]],
            ['cta', [
                'heading' => 'Más ágazatban dolgozik?',
                'text' => 'Az alkatrész számít, nem az iparági címke. Küldje el a rajzot.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Útmutató: a rajz előkészítése',
                'secondary_url' => '{page:ghid-desen}',
            ]],
        ],
    ],

    'proiecte' => [
        'template' => 'projects',
        'title' => 'Projektek',
        'nav' => 'Projektek',
        'lead' => 'Esettanulmányok a követelménnyel, a megoldással és az eredménnyel. Projektet csak az ügyfél hozzájárulásával teszünk közzé.',
        'meta_title' => 'Projektek és esettanulmányok | ARGENTO GROUP',
        'meta_description' => 'ARGENTO GROUP esettanulmányok: minden alkatrész követelménye, anyaga, geometriája, megoldása, felületkezelése, ellenőrzése és eredménye, az ügyfél hozzájárulásával.',
        'sections' => [
            ['steps', [
                'heading' => 'Mit tartalmaz minden dokumentált projekt',
                'intro' => '',
                'items' => [
                    ['title' => 'Követelmény', 'text' => 'Mit kellett az alkatrésznek teljesítenie, és milyen korlátai voltak a projektnek.'],
                    ['title' => 'Anyag', 'text' => 'Az anyag minősége és vastagsága, valamint a választás oka.'],
                    ['title' => 'Geometria', 'text' => 'Az eljárást meghatározó formák: hajlítások, mélyhúzások, furatok, kritikus méretek.'],
                    ['title' => 'Megoldás', 'text' => 'A választott eljárás és szerszám, és hogy miért.'],
                    ['title' => 'Felületkezelés', 'text' => 'A felvitt bevonat és a korrózióvédelmi követelmény.'],
                    ['title' => 'Ellenőrzés', 'text' => 'Hogyan ellenőriztük az alkatrészt: próbasorozat, mért méretek, rétegvastagság.'],
                    ['title' => 'Eredmény', 'text' => 'Mit szállítottunk, és mit nyert vele az ügyfél.'],
                ],
                'note' => '',
            ]],
            ['projects', [
                'heading' => 'Közzétett projektek',
                'intro' => '',
                'empty' => 'Az első esettanulmányokat az azokat jóváhagyó ügyfelekkel közösen készítjük elő. Addig kérésre bemutatunk az Önéhez hasonló alkatrészeket.',
            ]],
            ['cta', [
                'heading' => 'Hasonló alkatrésze van?',
                'text' => 'Küldje el a rajzot, és megmondjuk, milyen megoldást alkalmaznánk.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Alkatrészek és alkalmazások',
                'secondary_url' => '{page:piese}',
            ]],
        ],
    ],

    'calitate' => [
        'template' => 'quality',
        'title' => 'Minőség és tanúsítványok',
        'nav' => 'Minőség',
        'lead' => 'Tanúsított irányítási rendszerek, a sorozatgyártás előtt jóváhagyott próbasorozat és vegyi laboratórium a horganyzó sorhoz.',
        'meta_title' => 'Minőség és ISO-tanúsítványok | ARGENTO GROUP',
        'meta_description' => 'ISO 9001, ISO 14001 és ISO 45001 tanúsítványok a Grup Simexnél, az ügyfél által a sorozat előtt jóváhagyott próbasorozat és vegyi laboratórium a horganyzáshoz.',
        'sections' => [
            ['certificates', [
                'heading' => 'Tanúsítványok',
                'intro' => '',
                'claim' => 'grup.iso',
                'holder' => 'GRUP SIMEX SRL',
                'issuer' => 'SYSTEMA România',
                'items' => [
                    ['standard' => 'ISO 9001', 'title' => 'Minőségirányítási rendszer'],
                    ['standard' => 'ISO 14001', 'title' => 'Környezetirányítási rendszer'],
                    ['standard' => 'ISO 45001', 'title' => 'Munkahelyi egészségvédelmi és biztonsági irányítási rendszer'],
                ],
                'note' => 'A tanúsítványok másolatát, a tanúsítás alkalmazási területével és érvényességével, kérésre megküldjük a beszállítói minősítés során.',
            ]],
            ['steps', [
                'heading' => 'Hogyan ellenőrizzük az alkatrészt',
                'intro' => '',
                'items' => [
                    ['title' => 'A rajz elemzése', 'text' => 'A kritikus méreteket, a tűréseket és a felületkezelést az ajánlat előtt Önnel egyeztetjük.'],
                    ['title' => 'Szerszámpróba', 'text' => 'A szerszámból kikerülő első alkatrészeket bemérjük, és a szerszámot addig korrigáljuk, amíg a méretek tűrésen belülre nem kerülnek.'],
                    ['title' => 'Próbasorozat', 'text' => 'Minden új alkatrész próbasorozaton megy át, amelyet jóváhagyásra küldünk. A sorozatgyártás az Ön jóváhagyása után indul.'],
                    ['title' => 'Gyártásközi ellenőrzés', 'text' => 'A kritikus méreteket a sorozatgyártás során, az Önnel egyeztetett gyakorisággal ellenőrizzük.'],
                    ['title' => 'A horganyzás ellenőrzése', 'text' => 'A fürdőket a vegyi laboratóriumban elemzik, a leválasztott cinkréteg vastagságát pedig laboratóriumban határozzák meg.'],
                ],
                'note' => '',
            ]],
            ['intro', [
                'heading' => 'A horganyzó sor vegyi laboratóriuma',
                'body' => 'Az aktív fürdők koncentrációját rendszeresen elemzik a marosvásárhelyi horganyzó sor laboratóriumában, a folyamatparamétereket pedig elektronikusan felügyelik. Így a cinkréteg tételről tételre állandó marad.',
                'image' => 'laborator-chimic.jpg',
                'image_side' => 'left',
            ]],
            ['documents', [
                'heading' => 'Dokumentumok',
                'intro' => '',
                'category' => 'certificat',
            ]],
            ['cta', [
                'heading' => 'Új beszállítót minősít?',
                'text' => 'Írja meg, milyen dokumentumokat kér a beszerzési eljárásuk.',
                'button_label' => 'Írjon nekünk',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Ajánlatkérés',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'resurse' => [
        'template' => 'standard',
        'title' => 'Műszaki források',
        'nav' => 'Források',
        'lead' => 'Útmutatók beszerzőknek és mérnököknek, valamint a hidegalakítási műveletek szószedete.',
        'meta_title' => 'Műszaki források: útmutatók és szószedet | ARGENTO GROUP',
        'meta_description' => 'Útmutatók a sajtolás és a lézervágás közötti választásról, a rajz előkészítéséről, a szerszámköltségről és a horganyzás előírásáról, plusz hidegalakítási szószedet.',
        'sections' => [
            ['cards', [
                'heading' => 'Útmutatók',
                'intro' => 'Válaszok azokra a kérdésekre, amelyeket ajánlatadás előtt a leggyakrabban kapunk.',
                'items' => [
                    ['title' => 'Sajtolás vagy lézervágás?', 'text' => 'A mennyiség, a geometria és az egyedi szerszám megfelelő időpontja.', 'url' => '{page:ghid-stantare-laser}', 'label' => 'Az útmutató megnyitása', 'illus' => 'laser-stamp'],
                    ['title' => 'A rajz előkészítése ajánlatkéréshez', 'text' => 'Milyen fájlokat és adatokat küldjön, hogy gyorsan megkapja az ajánlatot.', 'url' => '{page:ghid-desen}', 'label' => 'Az útmutató megnyitása', 'illus' => 'drawing'],
                    ['title' => 'Szerszámköltség és darabszám', 'text' => 'Hogyan térül meg a sajtolószerszám, és milyen mennyiségtől olcsóbb.', 'url' => '{page:ghid-cost-stanta}', 'label' => 'Az útmutató megnyitása', 'illus' => 'cost-curve'],
                    ['title' => 'A horganyzás előírása', 'text' => 'Rétegvastagság, passziválás és a különös figyelmet igénylő alkatrészek.', 'url' => '{page:ghid-zincare}', 'label' => 'Az útmutató megnyitása', 'illus' => 'zinc-layer'],
                ],
            ]],
            ['glossary', [
                'heading' => 'Szószedet',
                'intro' => 'A hidegalakítási műveletek és az ajánlatainkban használt kifejezések.',
                'items' => [
                    ['term' => 'Progresszív sajtolószerszám', 'text' => 'Többállomásos hidegalakító szerszám. A szalag minden préslöketnél egy lépéssel halad előre, az alkatrész az utolsó állomáson készül el.'],
                    ['term' => 'Lépésköz (előtolás)', 'text' => 'Az a távolság, amennyivel a szalag két préslöket között előrehalad.'],
                    ['term' => 'Szalag', 'text' => 'A szükséges szélességre vágott lemez, amelyből az alkatrészeket sajtolják.'],
                    ['term' => 'Pozicionáló tüske (pilot)', 'text' => 'Elem, amely minden állomáson központosítja a szalagot, mielőtt a szerszám dolgozik.'],
                    ['term' => 'Bélyeg', 'text' => 'A szerszám aktív része, amely behatol az anyagba, és elvágja vagy alakítja azt.'],
                    ['term' => 'Vágólap', 'text' => 'A vágónyílásokat tartalmazó lap, amelybe a bélyegek belépnek.'],
                    ['term' => 'Lehúzólap', 'text' => 'A lap, amely minden löket után lehúzza a szalagot a bélyegekről.'],
                    ['term' => 'Vágórés', 'text' => 'A bélyeg és a vágólap közötti távolság. Befolyásolja a sorját és a szerszám élettartamát.'],
                    ['term' => 'Sorja', 'text' => 'A vágott kontúron visszamaradó anyagél.'],
                    ['term' => 'Vágás', 'text' => 'Az anyag szétválasztása nyitott kontúr mentén, két együttműködő vágóéllel.'],
                    ['term' => 'Levágás', 'text' => 'Vágás nyitott kontúr mentén, a szalag hosszirányára merőlegesen.'],
                    ['term' => 'Kivágás', 'text' => 'Vágás zárt kontúr mentén, amellyel az alkatrész teljesen leválik a szalagról.'],
                    ['term' => 'Lyukasztás', 'text' => 'Vágás zárt kontúr mentén, amelynél a leválasztott rész a hulladék.'],
                    ['term' => 'Bevágás', 'text' => 'Vágás nyitott kontúr mentén, az anyag teljes leválasztása nélkül.'],
                    ['term' => 'Körülvágás', 'text' => 'A felesleges anyag eltávolítása a mélyhúzott alkatrészek széléről.'],
                    ['term' => 'Hajlítás', 'text' => 'A munkadarab alakjának megváltoztatása anyageltávolítás nélkül.'],
                    ['term' => 'Hengerítés', 'text' => 'A lemez vagy a szalag hengeres vagy kúpos formára hajlítása.'],
                    ['term' => 'Peremgöngyölítés', 'text' => 'A munkadarab szélének körív alakú behajlítása.'],
                    ['term' => 'Mélyhúzás', 'text' => 'Sík munkadarab üreges alkatrésszé alakítása, vagy egy üreges alkatrész mélyítése.'],
                    ['term' => 'Peremezés', 'text' => 'Gallér vagy perem kialakítása egy furat körül vagy a szélen.'],
                    ['term' => 'Domborítás', 'text' => 'Kis mélységű alakítás merevítő bordák, feliratok vagy jelölések készítéséhez.'],
                    ['term' => 'Korcolás', 'text' => 'Két lemez összekötése az élükkel párhuzamos hajlításokkal.'],
                    ['term' => 'Csőszegecselés', 'text' => 'Alkatrészek összekötése csőszegecsek vagy az egyik alkatrész gallérjának alakításával.'],
                    ['term' => 'Vágószerszám és alakítószerszám', 'text' => 'A mai gyakorlatban a vágószerszám csak vágási műveleteket végez, az alakítószerszám legalább egy képlékeny alakítást. Mindkettő hidegen, présen dolgozik, és nem fröccsöntő- vagy öntőforma.'],
                    ['term' => 'Hideg és meleg mélyhúzás', 'text' => 'Hidegen, a munkadarab melegítése nélkül, vékony lemezekhez. Melegen, előzetes melegítéssel, nagy vastagsághoz vagy kemény anyagokhoz és egyszerű formákhoz.'],
                    ['term' => 'Utánvágás', 'text' => 'A felesleges anyag levágása az alkatrész kontúrjáról a végső méret és a tiszta él érdekében.'],
                    ['term' => 'Fülhajlításos kötés', 'text' => 'Két alkatrész összekötése az egyik ráhajlításával a másikra vagy közös bevágásukkal.'],
                    ['term' => 'Prégelés', 'text' => 'Profil vagy minta benyomása az alkatrész felületébe képlékeny alakítással, bélyeg és matrica között, mint az érméknél és érmeknél.'],
                    ['term' => 'Próbasorozat', 'text' => 'Az új szerszámmal készült első alkatrészek, amelyeket a sorozatgyártás előtt jóváhagyásra küldünk az ügyfélnek.'],
                    ['term' => 'Galvanikus horganyzás', 'text' => 'Cinkréteg leválasztása az alkatrészre elektrolízissel, cinksókat tartalmazó fürdőben.'],
                    ['term' => 'Passziválás', 'text' => 'Horganyzás utáni konverziós kezelés, amely lassítja a cink korrózióját, és megadja a végső színt.'],
                    ['term' => 'Dob', 'text' => 'Forgó tartály, amelyben a kis alkatrészeket ömlesztve horganyozzák.'],
                    ['term' => 'Függesztőkeret', 'text' => 'Tartó, amelyre a nagy vagy érzékeny alkatrészeket egyenként rögzítik a fürdőben.'],
                    ['term' => 'Hidrogénridegedés', 'text' => 'A kemény acélok szívósságának csökkenése a folyamat során elnyelt hidrogén miatt. Horganyzás utáni hőkezeléssel előzhető meg.'],
                ],
            ]],
            ['cta', [
                'heading' => 'Kérdése nem szerepel itt?',
                'text' => 'Írjon nekünk. Mérnök válaszol.',
                'button_label' => 'Kapcsolat',
                'button_url' => '{page:contact}',
                'secondary_label' => 'Ajánlatkérés',
                'secondary_url' => '{page:solicita-oferta}#formular',
            ]],
        ],
    ],

    'ghid-stantare-laser' => [
        'template' => 'standard',
        'title' => 'Sajtolás vagy lézervágás?',
        'nav' => 'Sajtolás vagy lézer',
        'lead' => 'Hogyan válasszon a lézervágás élhajlítással és a progresszív sajtolás között: mennyiség, geometria, tűrések és az egyedi szerszám megfelelő időpontja.',
        'meta_title' => 'Progresszív sajtolás vagy lézervágás? Útmutató | ARGENTO GROUP',
        'meta_description' => 'Mikor éri meg a progresszív sajtolószerszám, és mikor maradjon a lézervágásnál és hajlításnál: szerszámköltség, darabár, formák, tűrések, átfutás.',
        'sections' => [
            ['intro', [
                'heading' => 'Röviden',
                'body' => "A lézervágáshoz nem kell szerszám: az alkatrész közvetlenül a DXF-fájlból elkészíthető, a rajz módosítása pedig csak új programot jelent. A progresszív sajtoláshoz egyedi szerszám kell, de utána minden préslöket egy kész alkatrészt ad, nagyon jó ismételhetőséggel.\n\nGyakorlati szabály: **a lézer a prototípusoknál, a kis sorozatoknál és a még változó rajzoknál nyer; a sajtolószerszám akkor, ha az éves mennyiség nagy, és a rajz stabil.** A fordulópont az alkatrésztől függ, és kiszámítjuk, nem találgatjuk.",
                'illus' => 'laser-stamp',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'A döntő szempontok',
                'body' => "| Szempont | Lézervágás és hajlítás | Progresszív sajtolás |\n|---|---|---|\n| Szerszámköltség | Nincs egyedi szerszám | Egyedi szerszám, a sorozatra amortizálva |\n| Darabár | Magasabb; a kontúr hosszával és a hajlítások számával nő | Alacsony; minden löket egy alkatrész |\n| Idő az első alkatrészig | Napok | Hetek, a szerszám tervezése és gyártása miatt |\n| Rajzmódosítás | Egyszerű: új program | A szerszám módosítását igényli |\n| Formák | Összetett kontúrok; hajlítás élhajlító présen | Hajlítások, mélyhúzások, bordák, domborítások és sűrű furatok ugyanabban a szerszámban |\n| Vágott él | Nincs mechanikus sorja; hőhatásövezet | Nyírt és szakadt zóna; a sorját a vágórés szabályozza |\n| Ismételhetőség | Jó; minden hajlítástól függ | Nagyon jó; a geometriát a szerszám adja |",
            ]],
            ['text', [
                'heading' => 'Mikor éri meg a sajtolószerszám',
                'body' => "- Az éves mennyiség nagy és ismétlődő – jellemzően évi több tízezer darab, de a küszöb az alkatrésztől függ.\n- A rajz több évig változatlan.\n- Az alkatrészen alakított formák vannak – mélyhúzások, bordák, domborítások –, amelyek élhajlító présen nehezen készíthetők el.\n- A darabár fontosabb, mint a kezdeti beruházás.\n- A méreteknek tételről tételre azonosnak kell lenniük.",
            ]],
            ['text', [
                'heading' => 'Mikor maradjon a lézernél',
                'body' => "- Prototípusok és nullszériák.\n- Kis mennyiségek vagy rendszertelen rendelések.\n- A rajz még változik.\n- Sajtolószerszámhoz túl nagy, egyszerű kontúrú alkatrészek kis darabszámban.",
            ]],
            ['text', [
                'heading' => 'Vegyes útvonal',
                'body' => "Gyakori útvonal: a nullszéria lézervágással és hajlítással készül, amíg a rajzot validálják; a progresszív sajtolószerszám a rajz véglegesítése után épül meg. Fontos, hogy az alkatrészt már az elején úgy tervezze, hogy újratervezés nélkül sajtolható legyen: reális hajlítási sugarak, elegendő távolság a furatok és a szélek között, éles belső sarkok nélkül.\n\nAz ajánlatban megírjuk, melyik útvonalat javasoljuk, és mire alapozzuk a javaslatot. A költségeket a [Szerszámköltség és darabszám]({page:ghid-cost-stanta}) útmutató hasonlítja össze.",
            ]],
            ['cta', [
                'heading' => 'Nem tudja, melyik eljárás a megfelelő?',
                'text' => 'Küldje el a rajzot és az éves mennyiséget. Javaslatot teszünk az útvonalra, és elmondjuk, miért.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Progresszív sajtolás',
                'secondary_url' => '{tech:stantare_progresiva}',
            ]],
        ],
    ],

    'ghid-desen' => [
        'template' => 'standard',
        'title' => 'A rajz előkészítése ajánlatkéréshez',
        'nav' => 'A rajz előkészítése',
        'lead' => 'Milyen fájlokat és információkat küldjön, hogy az ajánlat gyorsan és további kérdések nélkül megérkezzen.',
        'meta_title' => 'Hogyan készítse elő a rajzot ajánlatkéréshez | ARGENTO GROUP',
        'meta_description' => 'Mit küldjön fémalkatrész-ajánlatkéréshez: STEP 3D-modell, PDF-rajz, anyag, mennyiségek, tűrések, felületkezelés és szállítás. A mérnökeink listája.',
        'sections' => [
            ['intro', [
                'heading' => 'Röviden',
                'body' => 'Egy fémalkatrészre adott pontos ajánlat négy dologtól függ: a geometriától, az anyagtól, a mennyiségtől és a felületkezeléstől. Ha egy hiányzik, az ajánlat késik, vagy feltételezésekre épül. Az alábbi lista egyben az a lista, amelyet az Ön kérését átvevő mérnök ellenőriz.',
                'illus' => 'drawing',
                'image_side' => 'right',
            ]],
            ['steps', [
                'heading' => 'Mit küldjön',
                'intro' => '',
                'items' => [
                    ['title' => '3D-modell', 'text' => 'STEP: a pontos geometria, amelyen közvetlenül mérhetünk. Lemezalkatrészeknél a modellből a kiterített alak is előáll.'],
                    ['title' => '2D-rajz', 'text' => 'PDF: a méretek, a tűrések és azok a megjegyzések, amelyek a modellben nem láthatók. Ha a modell és a rajz eltér, a rajz az irányadó.'],
                    ['title' => 'Kiterített alak', 'text' => 'DXF, opcionálisan, lemezalkatrészekhez. A modellel mindenképp összevetjük.'],
                    ['title' => 'Anyag', 'text' => 'Az anyagminőség és a szabvány, például DC01 az EN 10130 szerint vagy S355MC az EN 10149-2 szerint, a névleges vastagság és a lemez esetleges meglévő bevonata.'],
                    ['title' => 'Mennyiségek', 'text' => 'A becsült éves mennyiség, a sorozatnagyság és a projekt időtartama években. Ezekből derül ki, hogy megéri-e egy egyedi szerszám.'],
                    ['title' => 'Felületkezelés', 'text' => 'Horganyzás, passziválás vagy más kezelés, és a környezet, amelyben az alkatrész dolgozik.'],
                    ['title' => 'Szállítás', 'text' => 'A szállítási ország, a szállítási feltételek és az előírt csomagolás.'],
                ],
                'note' => '',
            ]],
            ['text', [
                'heading' => 'Tűrések: ami számít',
                'body' => "- Jelölje meg a **kritikus méreteket**, amelyek a szerelésnél számítanak. A többi követhet egy általános tűrést, például ISO 2768-m.\n- A teljes alkatrészre előírt nagyon szűk tűrések növelik a szerszám és az ellenőrzés költségét, valódi haszon nélkül.\n- Sajtolt alkatrészeknél adja meg a **sorja oldalát**, ha ez fontos Önnek.\n- Horganyzott alkatrészeknél jelezze, hogy a méretek a bevonat előtt vagy után értendők: a cinkréteg minden oldalon vastagságot ad hozzá.",
            ]],
            ['text', [
                'heading' => 'Formátumok és titoktartás',
                'body' => 'Az ajánlatkérő űrlap STEP, DXF és PDF fájlokat fogad. A fájlokat csak a műszaki elemzéshez és az ajánlathoz használjuk. Ha a rajz titoktartási megállapodás nélkül nem küldhető el, jelölje be az erre szolgáló lehetőséget az űrlapon: előbb aláírjuk a megállapodást, és csak utána kapjuk meg a rajzot.',
            ]],
            ['text', [
                'heading' => 'Még nincs rajza?',
                'body' => 'Kiindulhatunk méretezett vázlatból, mintadarabból vagy a funkció leírásából is. Válassza az űrlapon a „Tervezésre van szükségem” lehetőséget, és egy mérnök felveszi Önnel a kapcsolatot a részletek miatt.',
            ]],
            ['cta', [
                'heading' => 'Minden készen áll?',
                'text' => 'Az űrlap pontosan az ebben a listában szereplő adatokat kéri.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Tervezésre van szükségem',
                'secondary_url' => '{page:solicita-oferta}?intrare=proiectare#formular',
            ]],
        ],
    ],

    'ghid-cost-stanta' => [
        'template' => 'standard',
        'title' => 'Szerszámköltség és darabszám',
        'nav' => 'Szerszámköltség',
        'lead' => 'Hogyan viszonyul az egyedi szerszám költsége a darabárhoz, és milyen mennyiségtől lesz a progresszív sajtolás az olcsóbb megoldás.',
        'meta_title' => 'Sajtolószerszám-költség és darabszám: útmutató | ARGENTO GROUP',
        'meta_description' => 'Hogyan számítsa ki a darabköltséget amortizált szerszámmal, és a progresszív sajtolás és a lézervágás megtérülési mennyiségét. Képlet, példa, költségtényezők.',
        'sections' => [
            ['intro', [
                'heading' => 'Röviden',
                'body' => 'Egy sajtolt alkatrész költsége két részből áll: a szerszámból, amelyet egyszer fizet ki, és a darabárból, amelyet minden darabnál. Minél nagyobb a sorozat, annál kisebb a szerszám részesedése egy alkatrészen. Ezért a szerszám nélküli eljárással (lézervágás, forgácsolás) való helyes összehasonlítás a projekt teljes időtartamára vonatkozik, nem az első tételre.',
                'illus' => 'cost-curve',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'A képlet',
                'body' => "**Darabköltség = darabár + szerszámköltség ÷ összes darabszám**\n\nAz összes darabszám az éves mennyiség szorozva a projekt éveinek számával. Két eljárás költsége a megtérülési mennyiségnél egyenlő:\n\n**Megtérülési mennyiség = szerszámköltség ÷ (darabár szerszám nélkül − sajtolt darabár)**\n\nE mennyiség felett a sajtolószerszám olcsóbb; alatta a szerszám nélküli eljárás.",
            ]],
            ['text', [
                'heading' => 'Egy példa',
                'body' => "Az értékek szemléltető jellegűek; nem az ARGENTO GROUP árai.\n\n| | Lézervágás és hajlítás | Progresszív sajtolás |\n|---|---|---|\n| Szerszámköltség | – | 12 000 € |\n| Darabár | 1,10 € | 0,20 € |\n| Mennyiség: 20 000 db/év × 3 év | 60 000 db | 60 000 db |\n| Darabköltség a szerszámmal együtt | 1,10 € | 0,20 € + 12 000 € ÷ 60 000 = 0,40 € |\n| A projekt teljes költsége | 66 000 € | 24 000 € |\n\nA megtérülési mennyiség 12 000 € ÷ (1,10 € − 0,20 €) ≈ 13 300 darab. 60 000 darabnál a sajtolószerszám 42 000 € megtakarítást hoz. 5000 darabnál a lézer lett volna olcsóbb.",
            ]],
            ['features', [
                'heading' => 'Mi befolyásolja a szerszám költségét',
                'intro' => '',
                'items' => [
                    ['title' => 'Az állomások száma', 'text' => 'Minden művelet – lyukasztás, hajlítás, mélyhúzás – egy újabb állomással bővíti a szerszámot.'],
                    ['title' => 'Az alkatrész mérete', 'text' => 'A szélesebb szalaghoz nagyobb lapok és nagyobb prés kell.'],
                    ['title' => 'Az anyag', 'text' => 'A kemény vagy vastag lemezek gyorsabban koptatják a bélyegeket, és jobb anyagot igényelnek az aktív elemekhez.'],
                    ['title' => 'A tűrések', 'text' => 'A szűk tűrésű méretek további vezetést és ellenőrzést igényelnek a szerszámban.'],
                    ['title' => 'A teljes mennyiség', 'text' => 'A projekt teljes időtartamára számított darabszám határozza meg a szerszám kialakítását és anyagait.'],
                ],
            ]],
            ['text', [
                'heading' => 'Hogyan jelenik meg a szerszám az ajánlatunkban',
                'body' => 'Az ARGENTO GROUP ajánlataiban a szerszám költsége a darabártól külön tételként szerepel, így a fenti számítást Ön is elvégezheti. Ha a mennyiséget még nem ismeri, több mennyiségi sávra adunk ajánlatot.',
            ]],
            ['cta', [
                'heading' => 'Szeretné látni a számítást az Ön alkatrészére?',
                'text' => 'Küldje el a rajzot, az éves mennyiséget és a projekt időtartamát.',
                'button_label' => 'Rajz küldése',
                'button_url' => '{page:solicita-oferta}?intrare=desen#formular',
                'secondary_label' => 'Útmutató: sajtolás vagy lézer',
                'secondary_url' => '{page:ghid-stantare-laser}',
            ]],
        ],
    ],

    'ghid-zincare' => [
        'template' => 'standard',
        'title' => 'A galvanikus horganyzás előírása',
        'nav' => 'A horganyzás előírása',
        'lead' => 'Mit írjon a rajzra vagy a megrendelésbe galvanikus horganyzásnál: rétegvastagság, passziválás, korrózióállóság és a különös figyelmet igénylő alkatrészek.',
        'meta_title' => 'Hogyan írja elő a galvanikus horganyzást | ARGENTO GROUP',
        'meta_description' => 'Cinkréteg-vastagság az ISO 2081 szerint, Cr(VI)-mentes passziválási típusok, sóködteszt, hidrogénridegedés és egy példa a rajzi jelölésre.',
        'sections' => [
            ['intro', [
                'heading' => 'Röviden',
                'body' => 'A galvanikus horganyzás vékony, egyenletes cinkréteget visz fel az acélalkatrészekre. A teljes előírás három elemből áll: **rétegvastagság**, **a passziválás típusa** és szükség esetén **lezárás (top coat)**. Acélalkatrészeknél az irányadó szabvány az ISO 2081; menetes kötőelemeknél az ISO 4042.',
                'illus' => 'zinc-layer',
                'image_side' => 'right',
            ]],
            ['text', [
                'heading' => 'Rétegvastagság',
                'body' => "A vastagságot az alkatrész felhasználási környezete alapján kell megválasztani:\n\n| Felhasználási környezet | Irányadó minimális vastagság |\n|---|---|\n| Száraz beltér | 5 µm |\n| Beltér, időnkénti páralecsapódással | 8 µm |\n| Kültér, mérsékelt éghajlat | 12 µm |\n| Agresszív kültér | 25 µm |\n\nAz értékek az ISO 2081 üzemi feltételeit követik, és tájékoztató jellegűek; a valós felhasználási körülmények döntenek. A rajzon a lényeges felületekre vonatkozó minimális vastagságot adja meg.",
            ]],
            ['text', [
                'heading' => 'Passziválás',
                'body' => "Horganyzás után az alkatrészeket passziválják. A passziválás lassítja a cink fehér korrózióját, és megadja a végső színt:\n\n- **átlátszó (kékes)** – ezüstös megjelenés, beltérre;\n- **vastagrétegű (irizáló)** – nagyobb korrózióállóság, irizáló árnyalat;\n- **fekete** – esztétikai célra, általában lezárással.\n\nA mai passziválások nem tartalmaznak hat vegyértékű krómot (Cr VI), összhangban az európai követelményekkel (RoHS, ELV, REACH). A sorunkon elérhető kombinációkat az ajánlatban erősítjük meg.",
            ]],
            ['text', [
                'heading' => 'Korrózióállóság',
                'body' => 'Ha a követelményt sóködteszt-órákban adják meg (ISO 9227, NSS-teszt), adja meg a fehér korrózió és a vörös korrózió megjelenéséig eltelt órák számát. A teszt a bevonatokat hasonlítja össze egymással; nem fordítható le közvetlenül valós használati évekre.',
            ]],
            ['text', [
                'heading' => 'Különös figyelmet igénylő alkatrészek',
                'body' => "- **Nagy szilárdságú acélok** (tájékoztatásul 1000 MPa vagy 320 HV felett, beleértve a rugókat és az edzett alkatrészeket): fennáll a hidrogénridegedés veszélye, ezért horganyzás után hidrogénmentesítő hőkezelés szükséges. Adja meg az alkatrész keménységét.\n- **Menetek:** a cinkréteg csökkenti a menethézagot; a meneteket a bevonat figyelembevételével kell méretezni.\n- **Üregek és zsákfuratok:** belül kevesebb cink válik le, és az oldatnak ki kell tudnia folyni.\n- **Kis, ömlesztett alkatrészek:** dobban horganyozzuk őket; a nagy vagy ütésre érzékeny alkatrészeket függesztőkereten.\n- **Befoglaló méret:** a függesztett horganyzás legnagyobb méretei a [Kapacitások és gépek]({page:capacitati}) oldalon találhatók.",
            ]],
            ['text', [
                'heading' => 'Példa a rajzi jelölésre',
                'body' => "> Galvanikus horganyzás az ISO 2081 szerint, min. 8 µm cinkréteg a lényeges felületeken, átlátszó, Cr(VI)-mentes passziválás, lezárás nélkül.\n\nEgy ilyen megjegyzés minden kérdésre választ ad, amelyet az ajánlat előtt feltennénk.",
            ]],
            ['cta', [
                'heading' => 'Horganyzandó alkatrészei vannak?',
                'text' => 'A csak horganyzásra szóló ajánlatkérések közvetlenül a horganyzó sorhoz kerülnek, és külön ajánlatot kapnak.',
                'button_label' => 'Horganyzási ajánlatot kérek',
                'button_url' => '{page:solicita-oferta}?proces=zincare_electrolitica#formular',
                'secondary_label' => 'Galvanikus horganyzás',
                'secondary_url' => '{tech:zincare_electrolitica}',
            ]],
        ],
    ],
];
