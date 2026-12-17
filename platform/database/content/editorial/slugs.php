<?php

/**
 * Adresele paginilor editoriale, pe limbi. O pagină copil are adresa „părinte/copil” (de ex. grup/fepo).
 * Ordinea contează: părintele trebuie creat înaintea copiilor.
 */
return [
    'tehnologii' => ['ro' => 'tehnologii', 'en' => 'technologies', 'de' => 'technologien', 'hu' => 'technologiak', 'bg' => 'tehnologii', 'it' => 'tecnologie', 'fr' => 'technologies'],
    'grup' => ['ro' => 'grup', 'en' => 'group', 'de' => 'gruppe', 'hu' => 'csoport', 'bg' => 'grupa', 'it' => 'gruppo', 'fr' => 'groupe'],
    'grup-simex' => ['parent' => 'grup', '*' => 'grup-simex'],
    'fepo' => ['parent' => 'grup', '*' => 'fepo'],
    'elgarom' => ['parent' => 'grup', '*' => 'elgarom'],
    'capacitati' => ['ro' => 'capacitati-si-utilaje', 'en' => 'capabilities-equipment', 'de' => 'kapazitaeten-maschinen', 'hu' => 'kapacitasok-gepek', 'bg' => 'kapatsiteti-oborudvane', 'it' => 'capacita-macchinari', 'fr' => 'capacites-equipements'],
    'piese' => ['ro' => 'piese-si-aplicatii', 'en' => 'parts-applications', 'de' => 'teile-anwendungen', 'hu' => 'alkatreszek-alkalmazasok', 'bg' => 'detaili-prilozheniya', 'it' => 'pezzi-applicazioni', 'fr' => 'pieces-applications'],
    'papuci-de-reazem' => ['parent' => 'piese', 'ro' => 'papuci-de-reazem', 'en' => 'post-bases', 'de' => 'pfostentraeger', 'hu' => 'oszloptalpak', 'bg' => 'osnovi-za-koloni', 'it' => 'supporti-per-pilastri', 'fr' => 'pieds-de-poteau'],
    'coltar-metalic' => ['parent' => 'piese', 'ro' => 'coltar-metalic', 'en' => 'angle-bracket', 'de' => 'winkelverbinder', 'hu' => 'fem-sarokelem', 'bg' => 'metalen-agal', 'it' => 'angolare-metallico', 'fr' => 'equerre-metallique'],
    'fixari-fotovoltaice' => ['parent' => 'piese', 'ro' => 'fixari-fotovoltaice', 'en' => 'solar-mounting-parts', 'de' => 'pv-befestigungsteile', 'hu' => 'napelem-rogzitoelemek', 'bg' => 'elementi-za-fotovoltaici', 'it' => 'staffaggi-fotovoltaico', 'fr' => 'fixations-photovoltaiques'],
    'industrii' => ['ro' => 'industrii', 'en' => 'industries', 'de' => 'branchen', 'hu' => 'iparagak', 'bg' => 'industrii', 'it' => 'settori', 'fr' => 'secteurs'],
    'proiecte' => ['ro' => 'proiecte', 'en' => 'projects', 'de' => 'projekte', 'hu' => 'projektek', 'bg' => 'proekti', 'it' => 'progetti', 'fr' => 'projets'],
    'calitate' => ['ro' => 'calitate-si-certificari', 'en' => 'quality-certification', 'de' => 'qualitaet-zertifizierung', 'hu' => 'minoseg-tanusitvanyok', 'bg' => 'kachestvo-sertifikati', 'it' => 'qualita-certificazioni', 'fr' => 'qualite-certifications'],
    'resurse' => ['ro' => 'resurse-tehnice', 'en' => 'technical-resources', 'de' => 'technische-ressourcen', 'hu' => 'muszaki-forrasok', 'bg' => 'tehnicheski-resursi', 'it' => 'risorse-tecniche', 'fr' => 'ressources-techniques'],
    'ghid-stantare-laser' => ['parent' => 'resurse', 'ro' => 'stantare-sau-taiere-laser', 'en' => 'stamping-or-laser-cutting', 'de' => 'stanzen-oder-laserschneiden', 'hu' => 'sajtolas-vagy-lezervagas', 'bg' => 'shtantsovane-ili-lazerno-ryazane', 'it' => 'tranciatura-o-taglio-laser', 'fr' => 'decoupe-presse-ou-laser'],
    'ghid-desen' => ['parent' => 'resurse', 'ro' => 'pregatirea-desenului-pentru-oferta', 'en' => 'preparing-drawings-for-quotation', 'de' => 'zeichnung-fuer-anfrage-vorbereiten', 'hu' => 'rajz-elokeszitese-ajanlatkereshez', 'bg' => 'podgotovka-na-chertezh-za-oferta', 'it' => 'preparare-il-disegno-per-offerta', 'fr' => 'preparer-le-plan-pour-devis'],
    'ghid-cost-stanta' => ['parent' => 'resurse', 'ro' => 'costul-stantei-si-seria', 'en' => 'tooling-cost-and-volume', 'de' => 'werkzeugkosten-und-stueckzahl', 'hu' => 'szerszamkoltseg-es-darabszam', 'bg' => 'tsena-na-instrumenta-i-seriya', 'it' => 'costo-stampo-e-volumi', 'fr' => 'cout-outillage-et-serie'],
    'ghid-zincare' => ['parent' => 'resurse', 'ro' => 'specificarea-zincarii', 'en' => 'specifying-zinc-plating', 'de' => 'verzinkung-spezifizieren', 'hu' => 'horganyzas-eloirasa', 'bg' => 'spetsifikatsiya-na-potsinkovane', 'it' => 'specificare-la-zincatura', 'fr' => 'specifier-le-zingage'],
];
