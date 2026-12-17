<?php

/**
 * Propunerea de colaborare, pe limbi. Se completează doar cu ce s-a observat pe site-ul firmei
 * (:observed, :url) și cu o capabilitate publicată a grupului (:capability, :tech_url).
 * :optout este înlocuit la trimitere cu linkul semnat de dezabonare.
 * De revizuit de echipa beneficiarului înainte de prima campanie reală.
 */
return [
    'ro' => [
        'subject' => 'Piese metalice la desen – o sursă suplimentară din România',
        'body' => "Bună ziua,\n\nPe site-ul dumneavoastră (:url) am văzut produse precum „:observed”. ARGENTO GROUP realizează în România :capability. Detalii: :tech_url\n\nDacă evaluați un furnizor suplimentar pentru astfel de piese, ne puteți trimite un desen: răspundem cu o analiză tehnică, apoi cu o ofertă.\n\nCu stimă,\n:sender\nARGENTO GROUP · :site",
        'footer' => "Primiți acest mesaj pentru că adresa :email este publicată pe :source. Dacă nu doriți alte mesaje de la noi: :optout",
        'capability' => [
            'stantare_progresiva' => 'piese ștanțate în serie, cu ștanțe progresive proiectate și executate în cadrul grupului',
            'productie_piese' => 'piese și subansamble metalice la desen, în serii mici și mari',
            'zincare_electrolitica' => 'zincare electrolitică slab acidă, pe dispozitive și în tamburi',
            'prelucrari_cnc' => 'piese strunjite și frezate pe mașini CNC',
        ],
    ],
    'en' => [
        'subject' => 'Metal parts to drawing – an additional source in Romania',
        'body' => "Hello,\n\nOn your website (:url) we noticed products such as “:observed”. In Romania, ARGENTO GROUP offers :capability. Details: :tech_url\n\nIf you are assessing an additional supplier for parts like these, feel free to send us a drawing: we will reply with a technical review and then a quotation.\n\nKind regards,\n:sender\nARGENTO GROUP · :site",
        'footer' => "You are receiving this message because the address :email is published on :source. If you do not wish to hear from us again: :optout",
        'capability' => [
            'stantare_progresiva' => 'stamped parts in series, using progressive stamping dies designed and built within the group',
            'productie_piese' => 'metal parts and sub-assemblies to drawing, in small and large batches',
            'zincare_electrolitica' => 'weak-acid electrolytic zinc plating, rack and barrel',
            'prelucrari_cnc' => 'CNC turned and milled parts',
        ],
    ],
    'de' => [
        'subject' => 'Metallteile nach Zeichnung – eine zusätzliche Bezugsquelle in Rumänien',
        'body' => "Guten Tag,\n\nauf Ihrer Website (:url) haben wir Produkte wie „:observed“ gesehen. Unser Angebot aus Rumänien: :capability. Details: :tech_url\n\nWenn Sie für solche Teile einen zusätzlichen Lieferanten prüfen, senden Sie uns gern eine Zeichnung: Wir antworten mit einer technischen Bewertung und danach mit einem Angebot.\n\nMit freundlichen Grüßen\n:sender\nARGENTO GROUP · :site",
        'footer' => "Sie erhalten diese Nachricht, weil die Adresse :email auf :source veröffentlicht ist. Wenn Sie keine weiteren Nachrichten von uns wünschen: :optout",
        'capability' => [
            'stantare_progresiva' => 'Stanzteile in Serie, mit Folgeverbundwerkzeugen, die innerhalb der Gruppe konstruiert und gebaut werden',
            'productie_piese' => 'Metallteile und Baugruppen nach Zeichnung, in kleinen und großen Serien',
            'zincare_electrolitica' => 'schwach saure galvanische Verzinkung, im Gestell und in der Trommel',
            'prelucrari_cnc' => 'CNC-Dreh- und Frästeile',
        ],
    ],
    'hu' => [
        'subject' => 'Fém alkatrészek rajz szerint – kiegészítő beszállító Romániából',
        'body' => "Jó napot kívánok!\n\nAz Önök weboldalán (:url) olyan termékeket láttunk, mint „:observed”. Az ARGENTO GROUP Romániában :capability kínál. Részletek: :tech_url\n\nHa kiegészítő beszállítót keresnek ilyen alkatrészekhez, küldjenek nekünk egy rajzot: műszaki értékeléssel, majd árajánlattal válaszolunk.\n\nÜdvözlettel:\n:sender\nARGENTO GROUP · :site",
        'footer' => "Azért kapja ezt az üzenetet, mert a(z) :email cím nyilvánosan szerepel itt: :source. Ha nem kíván több üzenetet kapni tőlünk: :optout",
        'capability' => [
            'stantare_progresiva' => 'sorozatban sajtolt alkatrészeket, a csoporton belül tervezett és gyártott sorozatsajtoló szerszámokkal',
            'productie_piese' => 'rajz szerinti fém alkatrészeket és részegységeket, kis és nagy sorozatban',
            'zincare_electrolitica' => 'gyengén savas galvanikus horganyzást, függesztve és dobban',
            'prelucrari_cnc' => 'CNC-n esztergált és mart alkatrészeket',
        ],
    ],
    'bg' => [
        'subject' => 'Метални детайли по чертеж – допълнителен доставчик от Румъния',
        'body' => "Добър ден,\n\nНа Вашия сайт (:url) видяхме продукти като „:observed“. ARGENTO GROUP предлага в Румъния :capability. Подробности: :tech_url\n\nАко оценявате допълнителен доставчик за такива детайли, изпратете ни чертеж: ще отговорим с техническа оценка, а след това с оферта.\n\nС уважение,\n:sender\nARGENTO GROUP · :site",
        'footer' => "Получавате това съобщение, защото адресът :email е публикуван на :source. Ако не желаете други съобщения от нас: :optout",
        'capability' => [
            'stantare_progresiva' => 'щанцовани детайли в серия, с прогресивни щанци, проектирани и изработени в групата',
            'productie_piese' => 'метални детайли и възли по чертеж, в малки и големи серии',
            'zincare_electrolitica' => 'слабо кисело електролитно поцинковане, на окачване и в барабан',
            'prelucrari_cnc' => 'струговани и фрезовани детайли на CNC машини',
        ],
    ],
    'it' => [
        'subject' => 'Pezzi metallici a disegno – una fonte aggiuntiva in Romania',
        'body' => "Buongiorno,\n\nsul vostro sito (:url) abbiamo visto prodotti come “:observed”. In Romania ARGENTO GROUP realizza :capability. Dettagli: :tech_url\n\nSe state valutando un fornitore aggiuntivo per pezzi di questo tipo, potete inviarci un disegno: risponderemo con un’analisi tecnica e poi con un’offerta.\n\nCordiali saluti,\n:sender\nARGENTO GROUP · :site",
        'footer' => "Ricevete questo messaggio perché l’indirizzo :email è pubblicato su :source. Se non desiderate altri messaggi da parte nostra: :optout",
        'capability' => [
            'stantare_progresiva' => 'pezzi tranciati in serie, con stampi progressivi progettati e costruiti all’interno del gruppo',
            'productie_piese' => 'pezzi e sottoassiemi metallici a disegno, in piccole e grandi serie',
            'zincare_electrolitica' => 'zincatura elettrolitica acida debole, a telaio e a rotobarile',
            'prelucrari_cnc' => 'pezzi torniti e fresati su macchine CNC',
        ],
    ],
    'fr' => [
        'subject' => 'Pièces métalliques sur plan – une source supplémentaire en Roumanie',
        'body' => "Bonjour,\n\nSur votre site (:url), nous avons vu des produits tels que « :observed ». En Roumanie, ARGENTO GROUP réalise :capability. Détails : :tech_url\n\nSi vous évaluez un fournisseur supplémentaire pour ce type de pièces, envoyez-nous un plan : nous répondrons par une analyse technique, puis par une offre.\n\nCordialement,\n:sender\nARGENTO GROUP · :site",
        'footer' => "Vous recevez ce message parce que l’adresse :email est publiée sur :source. Si vous ne souhaitez plus recevoir de messages de notre part : :optout",
        'capability' => [
            'stantare_progresiva' => 'des pièces découpées en série, avec des outils à suivre conçus et fabriqués au sein du groupe',
            'productie_piese' => 'des pièces et sous-ensembles métalliques sur plan, en petites et grandes séries',
            'zincare_electrolitica' => 'le zingage électrolytique en bain faiblement acide, à l’attache et au tonneau',
            'prelucrari_cnc' => 'des pièces tournées et fraisées sur machines CNC',
        ],
    ],
];
