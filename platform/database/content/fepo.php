<?php

/*
 * Conținutul paginilor FEPO (română).
 *
 * Reguli:
 * - Afirmațiile despre FEPO vin din site-ul vechi fepo.ro (legacy-backup/pages/*.txt). Nu se adaugă utilaje, toleranțe,
 *   tonaje, certificări, clienți sau termene: acestea nu există în sursă.
 * - Explicațiile despre ștanțare (ce este un poanson, cum lucrează o ștanță progresivă) sunt noțiuni generale de
 *   inginerie, formulate fără valori numerice.
 * - „{page:cheie}” se rezolvă la adresa paginii.
 */

$legal = (require __DIR__.'/fepo-legal.php')['ro'];

$cta = fn (string $h = 'Aveți o piesă de fabricat?', string $t = 'Trimiteți desenul sau descrieți piesa. Dacă nu cunoașteți toate detaliile, bifați că aveți nevoie de consultanță tehnică și revenim cu întrebări.') => ['cta', [
    'heading' => $h, 'text' => $t,
    'button_label' => 'Solicită o ofertă', 'button_url' => '{page:solicita-oferta}',
    'secondary_label' => 'Contact', 'secondary_url' => '{page:contact}',
]];

$related = fn (array $keys) => ['cards', ['heading' => 'Servicii complementare', 'items' => array_values(array_intersect_key([
    'analize-tehnice' => ['title' => 'Analize și soluții tehnice', 'text' => 'Studiu de fezabilitate, alegerea metodei de lucru și simulare, înainte de proiectare.', 'url' => '{page:analize-tehnice}', 'label' => 'Analize tehnice'],
    'proiectare' => ['title' => 'Proiectare', 'text' => 'Proiectare 3D a ștanței sau a matriței, în echipă cu simularea.', 'url' => '{page:proiectare}', 'label' => 'Proiectare'],
    'realizare-stante' => ['title' => 'Fabricare ștanțe', 'text' => 'Execuția componentelor, asamblarea și testarea ștanței pe presă.', 'url' => '{page:realizare-stante}', 'label' => 'Fabricare ștanțe'],
    'matrite' => ['title' => 'Matrițe', 'text' => 'Scule pentru operațiile de deformare: îndoire, ambutisare, asamblare.', 'url' => '{page:matrite}', 'label' => 'Matrițe'],
    'proiecte-industriale-speciale' => ['title' => 'Proiecte industriale speciale', 'text' => 'De la conceptul inițial la produsul finit, cu toate departamentele implicate de la început.', 'url' => '{page:proiecte-industriale-speciale}', 'label' => 'Proiecte speciale'],
], array_flip($keys)))]];

$process = [
    ['title' => 'Primirea desenului sau a cerințelor', 'text' => 'Porniți de la ce aveți: desen cotat, model 3D, o piesă existentă sau doar funcția pe care trebuie să o îndeplinească. Cererea de ofertă acceptă PDF, DWG, DXF, STEP, IGES și STL.'],
    ['title' => 'Analiza fezabilității', 'text' => 'Verificăm dacă piesa se poate obține prin ștanțare sau deformare la rece și ce anume o face dificilă: forma, materialul, grosimea, volumul cerut.'],
    ['title' => 'Stabilirea soluției tehnologice', 'text' => 'Alegem metoda de lucru și succesiunea operațiilor. Rezultatul este un concept de fabricație optimizat din punctul de vedere al costurilor.'],
    ['title' => 'Proiectarea CAD', 'text' => 'Echipele de proiectare și de simulare lucrează împreună în 3D. Conceptul brut este verificat și rafinat până la ultimele detalii.'],
    ['title' => 'Fabricarea componentelor', 'text' => 'Plăcile, poansoanele și celelalte componente se execută în centrele de prelucrare și în atelierul intern.'],
    ['title' => 'Asamblarea ștanței', 'text' => 'Componentele se montează, se ajustează și se verifică față de desenul de ansamblu.'],
    ['title' => 'Testarea și validarea', 'text' => 'Montăm ștanța pe liniile noastre de presă. Identificăm zonele critice, le eliminăm sistematic și verificăm calitatea piesei obținute, în coordonare cu dumneavoastră.'],
    ['title' => 'Predarea sau integrarea în producție', 'text' => 'Ștanța validată este predată sau intră în producție în cadrul Argento Group, dacă piesele se fabrică în grup.'],
];

return [
    'pages' => [
        ['key' => 'home', 'slug' => '/', 'template' => 'home', 'title' => 'Aici începe producția.',
            'lead' => 'Proiectare și fabricare de ștanțe și matrițe pentru industria modernă.',
            'meta_title' => 'FEPO – proiectare și fabricare de ștanțe și matrițe | Târgu Mureș',
            'meta_description' => 'FEPO proiectează și fabrică ștanțe și matrițe pentru producția de piese metalice: analiză tehnică, proiectare 3D, execuție și testare pe presă. Membru Argento Group.',
            'image' => 'stanta-progresiva-elemente-metalice-izometric',
            'sections' => [
                ['scene', ['items' => [
                    ['title' => 'Model CAD', 'text' => 'Totul începe ca geometrie: fiecare placă, fiecare poanson, fiecare joc.'],
                    ['title' => 'Oțel', 'text' => 'Modelul devine componente prelucrate și rectificate.'],
                    ['title' => 'Componente', 'text' => 'Plăci, coloane de ghidare, poansoane, placă activă, arcuri.'],
                    ['title' => 'Asamblare', 'text' => 'Componentele se montează și se ajustează față de desenul de ansamblu.'],
                    ['title' => 'Banda de tablă', 'text' => 'Materialul intră între ghidaje și avansează cu un pas la fiecare cursă.'],
                    ['title' => 'Cursa de lucru', 'text' => 'Presa coboară: poansoanele perforează, apoi decupează.'],
                    ['title' => 'Piesa finită', 'text' => 'Din ultimul post iese piesa. Aici începe producția.'],
                ], 'note' => 'Model 3D ilustrativ, nu un produs FEPO.']],
                ['story', ['heading' => 'Fiecare piesă metalică începe cu ingineria.', 'intro' => 'Înainte ca o piesă să intre în producție, cineva trebuie să stabilească dacă se poate fabrica, cu ce tehnologie și cu ce sculă. Acesta este lucrul pe care îl face FEPO.', 'items' => array_map(fn ($t) => ['title' => $t], ['Concept', 'Desen tehnic', 'Proiectare CAD', 'Model 3D', 'Proiectare ștanță', 'Fabricare sculă', 'Asamblare', 'Validare', 'Ștanțare', 'Piesă finită'])]],
                ['bom', ['heading' => 'Ce face FEPO', 'intro' => 'Consultanță, proiectare, execuție și mentenanță, de peste 20 de ani.', 'items' => [
                    ['title' => 'Analize și soluții tehnice', 'text' => 'Studiu de fezabilitate, alegerea metodelor de lucru, simulare.', 'url' => '{page:analize-tehnice}'],
                    ['title' => 'Proiectare', 'text' => 'Ștanțe și matrițe proiectate în 3D, cu simularea în aceeași echipă.', 'url' => '{page:proiectare}'],
                    ['title' => 'Fabricare ștanțe', 'text' => 'Execuție în centre de prelucrare și atelier intern, testare pe presă.', 'url' => '{page:realizare-stante}'],
                    ['title' => 'Matrițe', 'text' => 'Scule pentru deformarea la rece a tablei și pentru asamblare.', 'url' => '{page:matrite}'],
                    ['title' => 'Proiecte industriale speciale', 'text' => 'Noi modalități de fabricare, de la concept la produsul finit.', 'url' => '{page:proiecte-industriale-speciale}'],
                ]]],
                ['process', ['heading' => 'Cum se realizează o ștanță', 'intro' => 'Opt etape, de la desenul piesei la ștanța validată pe presă.', 'button_label' => 'Tot procesul, pe etape', 'button_url' => '{page:procesul-de-fabricatie}', 'items' => array_map(fn ($s, $img) => $s + ['image' => $img], $process, [
                    'cartus-desen-fepo', 'analiza-desen-masa', 'echipa-planificare', 'proiectare-cad', 'masurare-centru-prelucrare', 'asamblare-stanta', 'verificare-piesa-stanta', 'stanta-progresiva-elemente-metalice-izometric',
                ])]],
                ['lab_teaser', ['heading' => 'Desfaceți o ștanță, piesă cu piesă', 'text' => 'În Engineering Lab rotiți modelul, îl descompuneți, îl secționați și urmăriți un ciclu de ștanțare. Fiecare componentă are explicația ei.', 'button_label' => 'Deschide Engineering Lab', 'note' => 'Model demonstrativ, în browser, fără instalare.']],
                ['projects', ['heading' => 'Ștanțe construite de FEPO', 'intro' => '']],
                ['chain', ['heading' => 'Primul pas din Argento Group', 'intro' => 'Ștanța proiectată de FEPO poate intra direct în producția de piese a grupului și apoi în tratamentul de suprafață.']],
                $cta('Să începem proiectul dumneavoastră', 'Trimiteți desenul sau descrieți piesa. Primiți un număr de cerere și sunteți contactat de echipa FEPO.'),
            ],
        ],

        ['key' => 'despre-noi', 'slug' => 'despre-noi', 'title' => 'Despre FEPO', 'nav' => 'Despre noi',
            'lead' => 'Inginerie, fabricare de scule și construcție de ștanțe și matrițe, la Târgu Mureș.',
            'meta_title' => 'Despre FEPO – inginerie și fabricare de ștanțe și matrițe',
            'meta_description' => 'FEPO oferă consultanță, proiectare, execuție și mentenanță pentru ștanțe și matrițe. Peste 20 de ani de experiență, parte din Argento Group.',
            'image' => 'echipa-analiza-desen',
            'sections' => [
                ['intro', ['heading' => 'Cine suntem', 'image' => 'echipa-analiza-desen', 'image_side' => 'right', 'body' => "FEPO lucrează în inginerie, în fabricarea sculelor și în construcția de ștanțe și matrițe. Suntem furnizor al industriei construcțiilor și avem peste 20 de ani de experiență.\n\nNe tratăm clienții ca parteneri. Ne bazăm munca pe rațiune și pe cunoștințe, iar rezultatul se vede în fiabilitatea produselor."]],
                ['intro', ['heading' => 'Ce facem', 'image' => 'proiectare-cad', 'image_side' => 'left', 'body' => "Oferim consultanță, proiectare, execuție și mentenanță. Planificăm de la început evoluția proiectului și îi lăsăm flexibilitate din prima zi.\n\nPreferăm soluțiile personalizate: fiecare ștanță este gândită pentru piesa și pentru producția partenerului."]],
                ['features', ['heading' => 'Cum lucrăm', 'items' => [
                    ['title' => 'Procese sigure și transparente', 'text' => 'Planificare, dezvoltare consecventă și realizare eficientă a fiecărui proiect.'],
                    ['title' => 'Proiectare și simulare în aceeași echipă', 'text' => 'Problemele de ciclu și de calitate ale piesei se rezolvă pe model, înainte de execuție.'],
                    ['title' => 'Testare pe presă', 'text' => 'Ștanțele sunt montate pe liniile noastre de presă și verificate pe piesa obținută.'],
                ]]],
                ['photo_band', ['image' => 'echipa-planificare', 'caption' => 'Planificarea unui proiect în echipa FEPO.']],
                ['group', ['heading' => 'Membru Argento Group', 'body' => "FEPO face parte din Argento Group, alături de Grup Simex și ELGAROM. În grup, ștanța proiectată de FEPO poate intra direct în producția de piese și apoi în tratamentul de suprafață.\n\n[Cum se leagă companiile grupului]({page:argento-group})", 'companies' => []]],
                $cta(),
            ],
        ],

        ['key' => 'servicii', 'slug' => 'servicii', 'title' => 'Servicii', 'nav' => 'Servicii',
            'lead' => 'De la studiul de fezabilitate la ștanța testată pe presă.',
            'meta_title' => 'Servicii FEPO – analiză tehnică, proiectare, ștanțe și matrițe',
            'meta_description' => 'Serviciile FEPO: analize și soluții tehnice, proiectare, fabricare de ștanțe și matrițe, proiecte industriale speciale. Consultanță, execuție și mentenanță.',
            'image' => 'desen-si-stanta',
            'sections' => [
                ['cards', ['heading' => 'Ce putem face pentru piesa dumneavoastră', 'intro' => 'Fiecare serviciu poate fi cerut separat sau ca parte a unui proiect complet.', 'items' => [
                    ['title' => 'Analize și soluții tehnice', 'text' => 'Studiul de fezabilitate, alegerea metodelor de lucru și simularea.', 'url' => '{page:analize-tehnice}', 'label' => 'Analize și soluții tehnice', 'image' => 'analiza-desen-masa'],
                    ['title' => 'Proiectare', 'text' => 'Soluții individuale, proiectate în 3D de echipele de proiectare și simulare.', 'url' => '{page:proiectare}', 'label' => 'Proiectare', 'image' => 'proiectare-cad'],
                    ['title' => 'Fabricare ștanțe', 'text' => 'Execuție în centrele de prelucrare și în atelierul intern, cu testare pe presă.', 'url' => '{page:realizare-stante}', 'label' => 'Fabricare ștanțe', 'image' => 'ajustare-stanta-atelier'],
                    ['title' => 'Matrițe', 'text' => 'Scule pentru operațiile de deformare la rece și pentru asamblare.', 'url' => '{page:matrite}', 'label' => 'Matrițe', 'image' => 'matrita-asamblat-balama-100'],
                    ['title' => 'Proiecte industriale speciale', 'text' => 'Noi modalități de fabricare, de la concept la produsul finit.', 'url' => '{page:proiecte-industriale-speciale}', 'label' => 'Proiecte industriale speciale', 'image' => 'desen-langa-stanta'],
                ]]],
                ['steps', ['heading' => 'Cum decurge un proiect', 'items' => array_slice($process, 0, 8), 'note' => 'Etapele sunt descrise pe larg în pagina „Procesul de fabricație”.']],
                $cta(),
            ],
        ],

        ['key' => 'analize-tehnice', 'slug' => 'analize-tehnice', 'title' => 'Analize și soluții tehnice', 'nav' => 'Analize tehnice',
            'lead' => 'Studiul de fezabilitate, alegerea metodelor de lucru și simularea sunt componentele-cheie ale procesului de inginerie.',
            'meta_title' => 'Analize și soluții tehnice – fezabilitate și simulare | FEPO',
            'meta_description' => 'Studiu de fezabilitate, alegerea metodei de lucru și simulare pentru piese ștanțate. Rezultatul: un concept de fabricație optimizat din punctul de vedere al costurilor.',
            'image' => 'analiza-desen-masa',
            'sections' => [
                ['intro', ['heading' => 'Întâi stabilim dacă și cum se poate fabrica piesa', 'image' => 'analiza-desen-masa', 'body' => "Înainte de a proiecta o sculă, trebuie stabilit dacă piesa se poate obține prin ștanțare și cu ce succesiune de operații. Această etapă cere expertiză în planificarea producției.\n\nDezvoltăm strategii de producție eficiente și oferim asistență tehnică în realizarea proiectelor. Ne bazăm pe un spectru larg de componente tehnice și pe cunoașterea materialelor."]],
                ['features', ['heading' => 'Ce cuprinde analiza', 'items' => [
                    ['title' => 'Studiul de fezabilitate', 'text' => 'Se poate obține piesa prin ștanțare sau deformare la rece? Ce o face dificilă?'],
                    ['title' => 'Alegerea metodelor de lucru', 'text' => 'Ce operații sunt necesare, în ce ordine și cu ce tip de sculă.'],
                    ['title' => 'Simularea', 'text' => 'Procesul este verificat pe model, înainte de a se executa vreo componentă.'],
                ]]],
                ['text', ['heading' => 'Ce obțineți', 'body' => "Un concept de fabricație optimizat din punctul de vedere al costurilor: știți ce sculă este necesară și cum va lucra, înainte de a investi în ea.\n\nAnaliza este utilă mai ales când piesa este nouă, când se trece de la o altă tehnologie la ștanțare sau când un reper existent are probleme de calitate ori de productivitate."]],
                ['steps', ['heading' => 'Cum lucrăm', 'items' => [
                    ['title' => 'Primim desenul și cerințele', 'text' => 'Desenul piesei, materialul, cantitățile și ce trebuie să facă piesa în ansamblul din care face parte.'],
                    ['title' => 'Analizăm piesa', 'text' => 'Identificăm zonele dificile și variantele de fabricație.'],
                    ['title' => 'Propunem soluția', 'text' => 'Metoda de lucru, tipul sculei și observațiile care pot simplifica piesa.'],
                ]]],
                ['faq', ['heading' => 'Întrebări frecvente', 'category' => 'analiza']],
                $related(['proiectare', 'realizare-stante', 'proiecte-industriale-speciale']),
                $cta('Aveți o piesă și nu știți dacă se poate ștanța?', 'Trimiteți desenul și bifați „am nevoie de consultanță tehnică”.'),
            ],
        ],

        ['key' => 'proiectare', 'slug' => 'proiectare', 'title' => 'Proiectare industrială', 'nav' => 'Proiectare',
            'lead' => 'Soluții individuale, proiectate cu precizie: know-how-ul inginerilor, împreună cu proiectarea 3D și simularea.',
            'meta_title' => 'Proiectare ștanțe și matrițe – proiectare 3D și simulare | FEPO',
            'meta_description' => 'Proiectare de ștanțe și matrițe la FEPO: echipele de proiectare și simulare lucrează împreună, de la producția manuală la liniile automatizate.',
            'image' => 'proiectare-cad',
            'sections' => [
                ['intro', ['heading' => 'Fiecare piesă metalică începe cu ingineria', 'image' => 'proiectare-cad', 'body' => "Crearea unui produs este un proces solicitant. Prin proiectare, execuție și mentenanță, inginerii și specialiștii FEPO vă ajută să îl aduceți pe piață cu încredere și rentabil.\n\nEchipele de proiectare și de simulare lucrează împreună, cu software specializat. Așa sunt rezolvate din timp etapele critice ale ciclului și problemele de calitate ale piesei finite."]],
                ['features', ['heading' => 'Ce aduce proiectarea făcută la FEPO', 'items' => [
                    ['title' => 'Proiectare și simulare împreună', 'text' => 'Soluția este verificată pe model înainte de execuție.'],
                    ['title' => 'De la manual la automatizat', 'text' => 'Proiectăm pentru producție manuală și pentru linii de producție automatizate.'],
                    ['title' => 'Management de proiect', 'text' => 'Fiecare dimensiune a proiectului este urmărită până la rezultat.'],
                ]]],
                ['photo_band', ['image' => 'desen-tehnic-subler', 'caption' => 'Desen tehnic FEPO pentru o placă de tăiere.']],
                ['steps', ['heading' => 'Procesul de lucru', 'items' => [
                    ['title' => 'Cerințe și date de intrare', 'text' => 'Desenul sau modelul piesei, materialul, volumul de producție și presa pe care va lucra scula, dacă este cunoscută.'],
                    ['title' => 'Concept', 'text' => 'Soluția tehnologică: operațiile, ordinea lor și tipul sculei.'],
                    ['title' => 'Proiectare 3D', 'text' => 'Modelul complet al ștanței sau al matriței, cu toate componentele.'],
                    ['title' => 'Simulare și rafinare', 'text' => 'Conceptul este verificat și corectat până la ultimele detalii.'],
                    ['title' => 'Documentație de execuție', 'text' => 'Desenele după care se fabrică și se asamblează scula.'],
                ]]],
                ['text', ['heading' => 'Unde se aplică', 'body' => "Proiectăm ștanțe pentru operații de tăiere (decupare, perforare, debitare) și matrițe pentru operații de deformare (îndoire, ambutisare), inclusiv scule progresive, în care banda de tablă trece prin mai multe posturi de lucru.\n\nPentru a vedea cum sunt alcătuite și cum lucrează, deschideți [FEPO Engineering Lab](/engineering-lab)."]],
                ['faq', ['heading' => 'Întrebări frecvente', 'category' => 'proiectare']],
                $related(['analize-tehnice', 'realizare-stante', 'matrite']),
                $cta(),
            ],
        ],

        ['key' => 'realizare-stante', 'slug' => 'realizare-stante', 'title' => 'Fabricare ștanțe', 'nav' => 'Ștanțe',
            'lead' => 'Ștanțe pentru producția de serie, executate în centrele de prelucrare și în atelierul intern, testate pe presă.',
            'meta_title' => 'Fabricare ștanțe – execuție, asamblare și testare pe presă | FEPO',
            'meta_description' => 'FEPO fabrică ștanțe pentru producția de serie: execuție în centre de prelucrare și atelier intern, testare pe liniile proprii de presă, inspecția componentelor.',
            'image' => 'stanta-progresiva-elemente-metalice-izometric',
            'sections' => [
                ['intro', ['heading' => 'Precizie dimensională și productivitate', 'image' => 'ajustare-stanta-atelier', 'body' => "Ștanțele și matrițele noastre răspund cerințelor producției de serie din diferite industrii, acolo unde contează precizia dimensională și productivitatea.\n\nCentrele de procesare și atelierul intern asigură execuția ștanțelor și a componentelor lor. Lucrul este făcut de angajați cu experiență, pregătiți în acest domeniu."]],
                ['features', ['heading' => 'De ce contează cum este făcută ștanța', 'items' => [
                    ['title' => 'Execuție internă', 'text' => 'Componentele se fabrică în centrele de prelucrare și în atelierul propriu.'],
                    ['title' => 'Testare pe liniile noastre de presă', 'text' => 'Ștanța este montată și încercată înainte de predare, în coordonare cu dumneavoastră și cu proiectanții.'],
                    ['title' => 'Inspecția componentelor', 'text' => 'Produsele și procesele sunt monitorizate cu tehnologie de măsurare.'],
                ]]],
                ['gallery', ['heading' => 'Din atelier', 'images' => ['asamblare-stanta', 'verificare-piesa-stanta', 'arcuri-stanta-detaliu', 'masurare-centru-prelucrare', 'maini-pe-stanta', 'desen-si-stanta']]],
                ['steps', ['heading' => 'Procesul de lucru', 'items' => [
                    ['title' => 'Fabricarea componentelor', 'text' => 'Plăcile, poansoanele, elementele de ghidare și de fixare se execută după documentația de proiectare.'],
                    ['title' => 'Asamblarea', 'text' => 'Componentele sunt montate și ajustate față de desenul de ansamblu.'],
                    ['title' => 'Testarea', 'text' => 'Ștanța este instalată pe presă. Zonele critice ale ștanței și ale componentelor sunt identificate și eliminate sistematic.'],
                    ['title' => 'Verificarea piesei', 'text' => 'Calitatea produsului finit este testată înainte ca ștanța să fie predată.'],
                ]]],
                ['text', ['heading' => 'Calitate fără compromis', 'body' => "În asigurarea calității nu facem compromisuri. Inspecția componentelor este o funcție prioritară: monitorizăm și optimizăm produsele și procesele de producție, pentru că doar așa calitatea rămâne constantă.\n\nMai multe în pagina [Calitate]({page:calitate})."]],
                ['projects', ['heading' => 'Ștanțe realizate', 'intro' => 'Câteva dintre sculele construite de FEPO.']],
                ['faq', ['heading' => 'Întrebări frecvente', 'category' => 'stante']],
                $related(['proiectare', 'matrite', 'analize-tehnice']),
                $cta(),
            ],
        ],

        ['key' => 'matrite', 'slug' => 'matrite', 'title' => 'Matrițe', 'nav' => 'Matrițe',
            'lead' => 'Scule pentru operațiile de deformare la rece a tablei și pentru asamblare, proiectate și fabricate la FEPO.',
            'meta_title' => 'Proiectare și fabricare matrițe pentru deformare la rece | FEPO',
            'meta_description' => 'FEPO proiectează și fabrică matrițe pentru deformarea la rece a tablei și pentru asamblare, cu aceeași echipă și același proces ca la ștanțe: proiectare, execuție, testare.',
            'image' => 'matrita-asamblat-balama-100',
            'sections' => [
                ['intro', ['heading' => 'Ștanță sau matriță?', 'image' => 'matrita-asamblat-balama-100', 'body' => "În prelucrarea tablei, **ștanța** taie materialul: decupează, perforează, debitează. **Matrița** îl deformează fără să îl taie: îndoaie, ambutisează, fasonează sau asamblează componente.\n\nMulte scule combină cele două tipuri de operații. De aceea FEPO le proiectează și le construiește cu aceeași echipă și în același atelier.\n\nMatrițele despre care vorbim aici sunt pentru deformarea la rece a tablei. Nu sunt matrițe de injecție sau de turnare."]],
                ['features', ['heading' => 'Ce rămâne la fel ca la ștanțe', 'items' => [
                    ['title' => 'Proiectare și simulare', 'text' => 'Conceptul este verificat pe model înainte de execuție.'],
                    ['title' => 'Execuție internă', 'text' => 'Componentele se fabrică în centrele de prelucrare și în atelierul propriu.'],
                    ['title' => 'Testare pe presă', 'text' => 'Matrița este încercată, iar piesa obținută este verificată.'],
                ]]],
                ['steps', ['heading' => 'Procesul de lucru', 'items' => array_slice($process, 0, 8)]],
                ['projects', ['heading' => 'Exemple', 'intro' => 'Scule realizate de FEPO, inclusiv matrița de asamblare pentru reperul „Balama 100”.']],
                ['faq', ['heading' => 'Întrebări frecvente', 'category' => 'matrite']],
                $related(['proiectare', 'realizare-stante', 'analize-tehnice']),
                $cta(),
            ],
        ],

        ['key' => 'proiecte-industriale-speciale', 'slug' => 'proiecte-industriale-speciale', 'title' => 'Proiecte industriale speciale', 'nav' => 'Proiecte speciale',
            'lead' => 'De la conceptul inițial la produsul finit, procesul este complex. Rolul nostru este să păstrăm imaginea de ansamblu.',
            'meta_title' => 'Proiecte industriale speciale – de la concept la produs | FEPO',
            'meta_description' => 'FEPO proiectează noi modalități de fabricare: toate departamentele sunt implicate de la început, pentru echilibrul între fezabilitate, eficiență, calitate și investiție.',
            'image' => 'desen-langa-stanta',
            'sections' => [
                ['intro', ['heading' => 'Soluția se caută cu toți cei implicați, de la început', 'image' => 'desen-langa-stanta', 'body' => "Implicăm încă de la început toate departamentele participante în planificarea proiectului. Așa găsim soluția potrivită pentru fiecare problemă.\n\nUrmărim echilibrul între fezabilitate, eficiență, calitate și investiție."]],
                ['text', ['heading' => 'Funcționarea ștanței, în centrul procesului', 'body' => "Funcționarea corectă a ștanței este centrul procesului de inginerie. Specialiștii noștri verifică conceptul brut și îl rafinează până la ultimele detalii.\n\nÎmpreună cu proiectarea 3D și cu echipa de simulare și testare, rezultă un concept global, coerent, care reflectă specificațiile și cerințele dumneavoastră."]],
                ['features', ['heading' => 'Ce urmărim', 'items' => [
                    ['title' => 'Fezabilitate', 'text' => 'Soluția poate fi construită și poate lucra în producție.'],
                    ['title' => 'Eficiență', 'text' => 'Procesul de fabricație este cât mai simplu și mai rapid.'],
                    ['title' => 'Calitate', 'text' => 'Piesa respectă cerințele, constant.'],
                    ['title' => 'Investiție', 'text' => 'Costul sculei este justificat de producția pe care o face posibilă.'],
                ]]],
                ['photo_band', ['image' => 'desen-si-stanta', 'caption' => 'Desenul de ansamblu, comparat cu ștanța executată.']],
                $related(['analize-tehnice', 'proiectare', 'realizare-stante']),
                $cta('Aveți un proiect care nu se încadrează în tipare?', 'Descrieți-l. Alegeți „Alt proiect industrial” în cererea de ofertă.'),
            ],
        ],

        ['key' => 'procesul-de-fabricatie', 'slug' => 'procesul-de-fabricatie', 'title' => 'Cum se realizează o ștanță industrială', 'nav' => 'Procesul de fabricație',
            'lead' => 'Opt etape, de la desenul piesei la ștanța validată pe presă.',
            'meta_title' => 'Cum se realizează o ștanță industrială – procesul în 8 etape | FEPO',
            'meta_description' => 'Procesul FEPO de realizare a unei ștanțe: primirea desenului, analiza fezabilității, soluția tehnologică, proiectarea CAD, fabricarea, asamblarea, testarea și predarea.',
            'image' => 'asamblare-stanta',
            'sections' => [
                ['process', ['heading' => '', 'items' => array_map(fn ($s, $img) => $s + ['image' => $img], $process, [
                    'cartus-desen-fepo', 'analiza-desen-masa', 'echipa-planificare', 'proiectare-cad', 'masurare-centru-prelucrare', 'asamblare-stanta', 'verificare-piesa-stanta', 'stanta-progresiva-elemente-metalice-izometric',
                ])]],
                ['text', ['heading' => 'Cum începeți un proiect cu FEPO', 'body' => "1. Deschideți [cererea de ofertă]({page:solicita-oferta}) și alegeți tipul proiectului.\n2. Completați ce știți despre piesă. Dacă lipsesc date, bifați că aveți nevoie de consultanță tehnică.\n3. Încărcați desenul sau modelul 3D. Fișierele sunt stocate privat. Le puteți trimite și după semnarea unui acord de confidențialitate.\n4. Primiți un număr de cerere și sunteți contactat de echipa FEPO."]],
                $cta('Începeți cu desenul piesei'),
            ],
        ],

        ['key' => 'calitate', 'slug' => 'calitate', 'title' => 'Calitate', 'nav' => 'Calitate',
            'lead' => 'În asigurarea calității nu facem compromisuri. Inspecția componentelor este o funcție prioritară.',
            'meta_title' => 'Calitate – testarea ștanțelor și inspecția componentelor | FEPO',
            'meta_description' => 'Cum asigură FEPO calitatea: testarea ștanțelor pe liniile proprii de presă, eliminarea sistematică a zonelor critice și inspecția componentelor.',
            'image' => 'masurare-centru-prelucrare',
            'sections' => [
                ['intro', ['heading' => 'Testarea ștanței', 'image' => 'verificare-piesa-stanta', 'body' => "În faza de testare identificăm toate zonele critice ale ștanței și ale componentelor ei și le eliminăm sistematic.\n\nApoi, în coordonare cu dumneavoastră și cu proiectanții noștri, instalăm ștanța pe liniile noastre de presă și testăm calitatea produsului finit."]],
                ['intro', ['heading' => 'Inspecția componentelor', 'image' => 'masurare-centru-prelucrare', 'image_side' => 'left', 'body' => "Monitorizăm și optimizăm produsele și procesele de producție cu tehnologie de măsurare. Este singura cale către o calitate constantă."]],
                ['documents', ['heading' => 'Certificări și documente', 'intro' => 'Documentele de calitate publice apar aici pe măsură ce sunt încărcate din administrare.', 'category' => '']],
                $cta(),
            ],
        ],

        ['key' => 'proiecte', 'slug' => 'proiecte', 'title' => 'Proiecte', 'nav' => 'Portofoliu',
            'lead' => 'Ștanțe și matrițe proiectate și construite de FEPO.',
            'meta_title' => 'Portofoliu – ștanțe progresive și matrițe realizate | FEPO',
            'meta_description' => 'Proiecte FEPO: ștanțe progresive, ștanțe de perforare și debitare cu pastile interschimbabile, matrițe de asamblare.',
            'image' => 'stanta-progresiva-balama-100',
            'sections' => [
                ['projects', ['heading' => '', 'intro' => '', 'empty' => 'Proiectele vor fi publicate în curând.']],
                $cta(),
            ],
        ],

        ['key' => 'argento-group', 'slug' => 'argento-group', 'title' => 'FEPO în Argento Group', 'nav' => 'Argento Group',
            'lead' => 'Trei companii din județul Mureș acoperă drumul unei piese metalice, de la inginerie la suprafața finită. FEPO este primul pas.',
            'meta_title' => 'FEPO, membru Argento Group – de la ștanță la piesa finită',
            'meta_description' => 'FEPO face parte din Argento Group, alături de Grup Simex și ELGAROM: proiectarea și fabricarea ștanțelor, producția de piese metalice și zincarea electrolitică.',
            'image' => 'stanta-progresiva-balama-100',
            'sections' => [
                ['chain', ['heading' => 'Lanțul industrial', 'intro' => 'Fiecare companie își păstrează specializarea.']],
                ['features', ['heading' => 'Ce câștigă un proiect făcut în grup', 'items' => [
                    ['title' => 'Scula și producția vorbesc între ele', 'text' => 'Ștanța este proiectată de cei care lucrează alături de producția care o va folosi.'],
                    ['title' => 'Un singur traseu', 'text' => 'Proiectarea sculei, fabricarea pieselor și tratamentul de suprafață se pot face fără schimbarea furnizorului.'],
                    ['title' => 'Confidențialitate', 'text' => 'Cererea și documentația dumneavoastră rămân la FEPO. Nu sunt transmise automat altor companii din grup.'],
                ]]],
                ['companies', ['heading' => 'Companiile grupului', 'intro' => '']],
                $cta(),
            ],
        ],

        ['key' => 'cariere', 'slug' => 'job', 'title' => 'Cariere', 'nav' => 'Cariere',
            'lead' => 'Vrei să te alături echipei FEPO?',
            'meta_title' => 'Cariere la FEPO – Târgu Mureș',
            'meta_description' => 'Lucrează la FEPO, în proiectarea și fabricarea de ștanțe și matrițe: echipamente de lucru de ultimă generație, training specializat, posibilitate de promovare.',
            'image' => 'echipa-analiza-desen',
            'sections' => [
                ['intro', ['heading' => 'Ce oferim', 'image' => 'echipa-analiza-desen', 'body' => "- Salariu atractiv\n- Echipamente de lucru de ultimă generație\n- Posibilitate de promovare\n- Training specializat\n- Mediu de lucru plăcut\n- Apartenență la o echipă de profesioniști"]],
                ['text', ['heading' => 'Cum aplici', 'body' => 'Trimite CV-ul la **office@fepo.ro** sau sună la **0756 73 75 57**. Spune-ne ce știi să faci și ce ți-ar plăcea să înveți.']],
            ],
        ],

        ['key' => 'solicita-oferta', 'slug' => 'solicita-oferta', 'template' => 'quote', 'title' => 'Solicită o ofertă', 'nav' => 'Solicită ofertă',
            'lead' => 'Completați ce știți. Ce lipsește stabilim împreună.',
            'meta_title' => 'Solicită o ofertă – ștanțe și matrițe | FEPO',
            'meta_description' => 'Cerere de ofertă pentru proiectare și fabricare de ștanțe și matrițe. Încărcați desenul (PDF, DWG, DXF, STEP, IGES, STL) sau cereți consultanță tehnică.',
            'sections' => [],
        ],

        ['key' => 'contact', 'slug' => 'contact', 'template' => 'contact', 'title' => 'Contact', 'nav' => 'Contact',
            'lead' => 'Pentru o piesă anume, cererea de ofertă ajunge cel mai repede la inginerul potrivit. Pentru orice altceva, ne găsiți aici.',
            'meta_title' => 'Contact FEPO – Str. Barajului nr. 3, Târgu Mureș',
            'meta_description' => 'Contactați FEPO: telefon 0756 73 75 57, office@fepo.ro, Str. Barajului nr. 3, Târgu Mureș.',
            'sections' => [
                ['contact', ['heading' => '', 'intro' => '']],
                ['quote_short', ['heading' => 'Trimiteți un mesaj', 'intro' => '']],
            ],
        ],

        ['key' => 'politica-de-confidentialitate', 'slug' => 'politica-de-confidentialitate', 'template' => 'legal', 'title' => 'Politica de confidențialitate',
            'meta_title' => 'Politica de confidențialitate | FEPO', 'meta_description' => 'Cum prelucrează FEPO datele transmise prin site: scopuri, temei legal, durata păstrării și drepturile dumneavoastră.',
            'sections' => [['text', ['heading' => '', 'body' => $legal['privacy']]]],
        ],
        ['key' => 'politica-cookies', 'slug' => 'politica-cookies', 'template' => 'legal', 'title' => 'Politica de cookies',
            'meta_title' => 'Politica de cookies | FEPO', 'meta_description' => 'Ce cookie-uri folosește site-ul FEPO, la ce servesc, cât timp se păstrează și cum vă schimbați oricând alegerea.',
            'sections' => [['text', ['heading' => '', 'body' => $legal['cookies']]]],
        ],
    ],

    'faqs' => [
        'analiza' => [
            ['Ce trebuie să trimit pentru o analiză tehnică?', 'Desenul sau modelul piesei, materialul și grosimea, cantitatea estimată. Dacă nu aveți toate datele, trimiteți ce aveți și bifați că aveți nevoie de consultanță tehnică.'],
            ['Pot cere doar analiza, fără proiectare și execuție?', 'Da. Analizele și soluțiile tehnice sunt un serviciu de sine stătător.'],
            ['Desenele mele rămân confidențiale?', 'Fișierele sunt stocate privat și sunt accesibile doar echipei FEPO. Le puteți trimite și după semnarea unui acord de confidențialitate.'],
        ],
        'proiectare' => [
            ['Proiectați și ștanțe care vor fi executate în altă parte?', 'Proiectarea poate fi cerută separat de execuție. Alegeți „Proiectare ștanță” în cererea de ofertă.'],
            ['Ce formate de fișiere acceptați?', 'PDF, DWG, DXF, STEP, IGES, STL, imagini JPG sau PNG și arhive ZIP.'],
            ['Trebuie să știu pe ce presă va lucra ștanța?', 'Ajută, dar nu este obligatoriu la prima discuție. Dacă știți forța, masa și cursa presei, treceți-le în cerere.'],
        ],
        'stante' => [
            ['Care este diferența dintre o ștanță și o matriță?', 'Ștanța taie tabla (decupare, perforare, debitare). Matrița o deformează fără să o taie (îndoire, ambutisare). Multe scule fac ambele tipuri de operații.'],
            ['Ce este o ștanță progresivă?', 'O ștanță în care banda de tablă avansează pas cu pas prin mai multe posturi de lucru. La fiecare cursă a presei, fiecare post execută o operație, iar din ultimul post iese piesa finită.'],
            ['Testați ștanța înainte de predare?', 'Da. Ștanța este instalată pe liniile noastre de presă, iar calitatea piesei obținute este verificată în coordonare cu dumneavoastră.'],
            ['Asigurați și mentenanța ștanțelor?', 'Da. Serviciile FEPO cuprind consultanță, proiectare, execuție și mentenanță.'],
        ],
        'matrite' => [
            ['Faceți matrițe de injecție?', 'Nu despre ele este vorba aici. Matrițele prezentate pe această pagină sunt scule pentru deformarea la rece a tablei și pentru asamblare.'],
            ['Pot cere o sculă care taie și îndoaie în același timp?', 'Da, operațiile de tăiere și de deformare pot fi combinate în aceeași sculă. Soluția se stabilește la analiza tehnică.'],
        ],
    ],

    'menu' => [
        'header' => [
            ['Despre noi', '/despre-noi'],
            ['Servicii', '/servicii'],
            ['Procesul de fabricație', '/procesul-de-fabricatie'],
            ['Engineering Lab', '/engineering-lab'],
            ['Portofoliu', '/proiecte'],
            ['Argento Group', '/argento-group'],
            ['Contact', '/contact'],
            ['Solicită o ofertă', '/solicita-oferta', true],
        ],
        'services' => [
            ['Analize și soluții tehnice', '/analize-tehnice'],
            ['Proiectare', '/proiectare'],
            ['Fabricare ștanțe', '/realizare-stante'],
            ['Matrițe', '/matrite'],
            ['Proiecte industriale speciale', '/proiecte-industriale-speciale'],
        ],
        'footer' => [
            ['Calitate', '/calitate'],
            ['Cariere', '/job'],
            ['Politica de confidențialitate', '/politica-de-confidentialitate'],
            ['Politica de cookies', '/politica-cookies'],
        ],
    ],

    // Adresele site-ului vechi fără echivalent direct. Cele cu același slug rămân neschimbate (docs/URL-MAP.md).
    'redirects' => [
        ['/sample-page', '/'],
        ['/category/uncategorized', '/'],
        ['/author/fepo', '/despre-noi'],
        ['/feed', '/'],
        ['/comments/feed', '/'],
        ['/wp-sitemap.xml', '/sitemap.xml'],
        ['/wp-login.php', '/'],
    ],
];
