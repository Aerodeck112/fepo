<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\Company;
use App\Models\Location;
use App\Models\RfqRoute;
use App\Models\Technology;
use Illuminate\Database\Seeder;

/**
 * Datele grupului: companiile din hub, tehnologiile, cine execută ce, rutele RFQ și registrul afirmațiilor.
 *
 * Afirmațiile provin din site-ul vechi (captura din 08.12.2026), din brief sau din confirmările beneficiarului.
 * Decizia beneficiarului din 08.12.2026: toate se aprobă global acum și se verifică ulterior, una câte una,
 * în admin (Afirmații). O afirmație găsită greșită se trece pe „respins” sau „nevalidat” și dispare de pe site.
 * Seeder-ul este idempotent: nu suprascrie ce a fost editat în admin.
 */
class GroupSeeder extends Seeder
{

    /** Sectoarele vizate (site-ul vechi: auto, agricol, petrochimic, construcții, electrocasnice, echipamente industriale). */
    public const SECTOARE = 'Sectoare vizate: industria auto, construcții, mașini agricole, echipamente electrice, electrocasnice, echipamente industriale și petrochimie.';

    /** Afirmații preluate de pe site-ul vechi la verificarea de paritate (09.12.2026): [cheie, enunț, fișier sursă, adresa veche]. */
    public const CLAIMS_PARITATE = [
        ['productie.sudura', 'Reperele pot fi completate prin debitare, îndoire și sudare, inclusiv sudură robotizată.', 'furnizor-de-piese-ambutisate-in-domeniul-auto.txt și index.txt', 'https://www.argento-group.com/furnizor-de-piese-ambutisate-in-domeniul-auto'],
        ['zincare.parteneri-europeni', 'Linia de zincare a fost proiectată și construită împreună cu parteneri europeni.', 'index.txt', 'https://www.argento-group.com/'],
        ['zincare.tratare-ape', 'Apele de spălare ale liniei de zincare se tratează înainte de deversare, pentru a extrage elementele chimice dăunătoare.', 'zincare-electrolitica.txt', 'https://www.argento-group.com/zincare-electrolitica'],
        ['produs.fixari-fotovoltaice', 'Elemente de fixare pentru panouri fotovoltaice: cârlige fixe și ajustabile pentru țiglă universală, elemente pentru acoperiș plat și pentru tablă.', 'productie-piese-metalice-cnc.txt', 'https://www.argento-group.com/productie-piese-metalice-cnc'],
        ['proiectare.consultanta', 'Consultanță de proiectare, modelare 3D și optimizarea procesului de ștanțare.', 'stantare-argento-group.txt', 'https://www.argento-group.com/stantare-argento-group'],
    ];
    private const ARHIVA = 'arhiva/2026-12-08-captura-publica';

    /** Decizia beneficiarului: toate cererile ajung pe această adresă, indiferent de compania responsabilă. */
    private const INBOX = 'contact@argentometal.ro';

    private const OWNER = 'Responsabil tehnic grup (de numit)';

    private const APPROVAL = 'Aprobare globală la decizia beneficiarului (08.12.2026); de verificat ulterior.';

    private const CONFIRMED = 'Confirmare beneficiar, 08.12.2026';

    public function run(): void
    {
        if (Company::exists()) {
            $this->command?->warn('Datele grupului există deja – GroupSeeder nu suprascrie.');

            return;
        }
        $review = now()->addMonths(3)->toDateString();
        $claim = function (string $key, string $statement, string $source, ?string $url = null, ?string $value = null, ?string $unit = null, ?string $notes = null) use ($review): Claim {
            return Claim::create([
                'key' => $key, 'statement' => $statement, 'value' => $value, 'unit' => $unit,
                'source_label' => $source, 'source_url' => $url, 'owner_name' => self::OWNER,
                'status' => 'aprobat', 'review_due_at' => $review, 'notes' => trim(($notes ? $notes.' ' : '').self::APPROVAL),
            ]);
        };
        $old = 'Site-ul vechi argento-group.com, '.self::ARHIVA;

        // --- Companii ---------------------------------------------------------------------------------------
        $simex = Company::create([
            'key' => 'grup-simex', 'name' => 'Grup Simex', 'legal_name' => 'GRUP SIMEX SRL', 'cui' => 'RO14953210',
            'website' => null, 'rfq_email' => self::INBOX, 'phone' => '+40 265 320 083',
            'is_published' => true, 'in_hub' => true, 'sort' => 10,
            'i18n' => [
                'ro' => ['role' => 'Ștanțare, prelucrări mecanice și producție de piese', 'summary' => 'Ștanțare progresivă, strunjire, frezare și electroeroziune. Compania de bază a grupului.'],
                'en' => ['role' => 'Stamping, machining and parts production', 'summary' => 'Progressive die stamping, turning, milling and EDM. The group\'s core company.'],
                'de' => ['role' => 'Stanzen, Zerspanung und Teilefertigung', 'summary' => 'Folgeverbundstanzen, Drehen, Fräsen und Funkenerosion. Das Stammunternehmen der Gruppe.'],
                'hu' => ['role' => 'Sajtolás, forgácsolás és alkatrészgyártás', 'summary' => 'Progresszív sajtolás, esztergálás, marás és szikraforgácsolás. A csoport törzsvállalata.'],
                'bg' => ['role' => 'Щанцоване, механична обработка и производство на детайли', 'summary' => 'Прогресивно щанцоване, струговане, фрезоване и електроерозия. Основната компания на групата.'],
                'it' => ['role' => 'Tranciatura, lavorazioni meccaniche e produzione di pezzi', 'summary' => 'Tranciatura con stampo progressivo, tornitura, fresatura ed elettroerosione. L\'azienda principale del gruppo.'],
                'fr' => ['role' => 'Découpage, usinage et production de pièces', 'summary' => 'Découpage-emboutissage en outil à suivre, tournage, fraisage et électroérosion. La société principale du groupe.'],
            ],
        ]);
        $fepo = Company::create([
            'key' => 'fepo', 'name' => 'FEPO', 'legal_name' => null, 'cui' => null,
            'website' => 'https://fepo.ro/', 'rfq_email' => self::INBOX, 'phone' => null,
            'is_published' => true, 'in_hub' => true, 'sort' => 20,
            'i18n' => [
                'ro' => ['role' => 'Proiectare și producție de ștanțe', 'summary' => 'Proiectează și produce ștanțele progresive și matrițele de deformare la rece cu care se fabrică piesele grupului.'],
                'en' => ['role' => 'Stamping die design and manufacture', 'summary' => 'Designs and builds the progressive stamping dies and cold-forming tools used to make the group\'s parts.'],
                'de' => ['role' => 'Konstruktion und Bau von Stanzwerkzeugen', 'summary' => 'Konstruiert und baut die Folgeverbundwerkzeuge und Kaltumformwerkzeuge, mit denen die Teile der Gruppe gefertigt werden.'],
                'hu' => ['role' => 'Sajtolószerszámok tervezése és gyártása', 'summary' => 'Megtervezi és legyártja azokat a progresszív sajtolószerszámokat és hidegalakító szerszámokat, amelyekkel a csoport alkatrészei készülnek.'],
                'bg' => ['role' => 'Проектиране и изработка на щанци', 'summary' => 'Проектира и изработва прогресивните щанци и инструментите за студено деформиране, с които се произвеждат детайлите на групата.'],
                'it' => ['role' => 'Progettazione e costruzione di stampi', 'summary' => 'Progetta e costruisce gli stampi progressivi e gli altri stampi per la deformazione a freddo con cui si producono i pezzi del gruppo.'],
                'fr' => ['role' => 'Conception et fabrication d\'outils de presse', 'summary' => 'Conçoit et fabrique les outils à suivre et les outils de formage à froid avec lesquels sont produites les pièces du groupe.'],
            ],
        ]);
        $elgarom = Company::create([
            'key' => 'elgarom', 'name' => 'ELGAROM', 'legal_name' => null, 'cui' => null,
            'website' => 'https://elgarom.ro/', 'rfq_email' => self::INBOX, 'phone' => '+40 752 144 291',
            'is_published' => true, 'in_hub' => true, 'sort' => 30,
            'i18n' => [
                'ro' => ['role' => 'Zincare electrolitică', 'summary' => 'Zincare electrolitică slab acidă, pe dispozitive și în tamburi, cu pasivare.'],
                'en' => ['role' => 'Electrolytic zinc plating', 'summary' => 'Weak-acid electrolytic zinc plating, rack and barrel, with passivation.'],
                'de' => ['role' => 'Galvanische Verzinkung', 'summary' => 'Schwachsaure galvanische Verzinkung, Gestell- und Trommelware, mit Passivierung.'],
                'hu' => ['role' => 'Galvanikus horganyzás', 'summary' => 'Gyengén savas galvanikus horganyzás, függesztve és dobban, passziválással.'],
                'bg' => ['role' => 'Електролитно поцинковане', 'summary' => 'Слабокисело електролитно поцинковане, на окачване и в барабан, с пасивиране.'],
                'it' => ['role' => 'Zincatura elettrolitica', 'summary' => 'Zincatura elettrolitica in bagno debolmente acido, a telaio e a rotobarile, con passivazione.'],
                'fr' => ['role' => 'Zingage électrolytique', 'summary' => 'Zingage électrolytique en bain faiblement acide, à l\'attache et au tonneau, avec passivation.'],
            ],
        ]);

        Location::create(['company_id' => $simex->id, 'name' => 'Nazna', 'street' => 'Str. Mureșului nr. 1/A', 'city' => 'Nazna, com. Sâncraiu de Mureș', 'county' => 'Mureș', 'country' => 'RO',
            'claim_id' => $claim('locatie.grup-simex.nazna', 'Grup Simex are sediul în Nazna, județul Mureș.', 'ANAF, date publice CUI 14953210 (sediu social: Str. Mureșului nr. 1/A, sat Nazna, com. Sâncraiu de Mureș), verificat 08.12.2026', null)->id]);
        Location::create(['company_id' => $elgarom->id, 'name' => 'Târgu Mureș', 'street' => 'Str. Barajului nr. 3', 'city' => 'Târgu Mureș', 'county' => 'Mureș', 'country' => 'RO',
            'claim_id' => $claim('locatie.elgarom.barajului', 'Linia de zincare ELGAROM se află pe Str. Barajului nr. 3, Târgu Mureș.', 'Site-ul elgarom.ro (platforma Elgarom)', 'https://elgarom.ro/contact')->id]);

        // --- Registrul afirmațiilor (din site-ul vechi și din brief) ----------------------------------------
        $claim('grup.structura', 'ARGENTO GROUP reunește Grup Simex (compania de bază), FEPO și ELGAROM.', $old.'/texte/www.argento-group.com/grupsimex.txt', 'https://www.argento-group.com/grupsimex',
            notes: 'Pagina veche spune „Argento-Group este parte dintr-un grup de firme format din GrupSimex SRL, firma de bază, alături de FEPO și Elgarom”. De confirmat formularea juridică (grup de firme, nu holding).');
        $claim('grup.vechime', 'Peste 20 de ani de experiență în producția de elemente ștanțate și componente metalice.', $old.'/texte/www.argento-group.com/despre-noi.txt', 'https://www.argento-group.com/despre-noi', '20', 'ani',
            notes: 'Fraza veche era atribuită „Argento Metal”. De stabilit compania și anul de început.');
        $claim('grup.iso', 'GRUP SIMEX SRL deține certificările ISO 9001, ISO 14001 și ISO 45001, emise de SYSTEMA România.', $old.'/texte/www.argento-group.com/index.txt; titularul: '.self::CONFIRMED, 'https://www.argento-group.com/',
            notes: 'De adăugat pentru fiecare certificat: domeniul, numărul și valabilitatea (copie în Documente).');
        $claim('grup.laborator', 'Control al calității și laborator de testare.', $old.'/texte/www.argento-group.com/grupsimex.txt', 'https://www.argento-group.com/grupsimex',
            notes: 'De precizat ce laborator (ELGAROM are laborator chimic confirmat; pentru piese ștanțate: ce mijloace de măsurare).');
        $claim('stantare.prese', 'Prese pentru ștanțare progresivă între 63 și 315 tf.', 'Brief-ul proiectului (docs/BRIEF.md), valoare de validat', null, '63–315', 'tf',
            notes: 'De completat lista preselor (producător, model, forță, masă, cursă, avans bandă) și compania care le deține.');
        $claim('stantare.lot-proba', 'Fiecare reper nou trece printr-un lot de probă aprobat de client înainte de serie.', $old.'/texte/www.argento-group.com/stantare-argento-group.txt', 'https://www.argento-group.com/stantare-argento-group',
            notes: 'Pagina veche: „Pe baza lotului de probă, stabilim ultimele amănunte conform cerințelor tale.”');
        $claim('stantare.proiectare-interna', 'Ștanțele progresive sunt proiectate și produse în grup, de FEPO.', self::CONFIRMED.'; site-ul vechi fepo.ro și argento-group.com/stante-proiectare-productie', 'https://www.argento-group.com/stante-proiectare-productie');
        $claim('stantare.sectoare-vizate', self::SECTOARE, $old.'/texte/www.argento-group.com/index.txt, grupsimex.txt și produse-stantate.txt', 'https://www.argento-group.com/',
            notes: 'Sectoare VIZATE, nu experiență demonstrată. Experiența se publică doar prin proiecte documentate, cu acordul clientului.');
        $claim('zincare.gabarit', 'Piesele zincate pe dispozitive pot avea până la 1950 × 1000 × 450 mm.', $old.'/texte/www.argento-group.com/zincare-electrolitica.txt; '.self::CONFIRMED.': rămâne valoarea de pe argento-group.com', 'https://www.argento-group.com/zincare-electrolitica', '1950 × 1000 × 450', 'mm',
            notes: 'elgarom.ro afișează încă 1900 × 1200 × 450 mm: de aliniat pe platforma Elgarom.');
        foreach (self::CLAIMS_PARITATE as [$k, $st, $src, $u]) {
            $claim($k, $st, $old.'/texte/www.argento-group.com/'.$src, $u);
        }
        $claim('zincare.tambur', 'Încărcare maximă în tambur: 100 kg de piese.', $old.'/texte/www.argento-group.com/zincare-electrolitica.txt și elgarom.ro (aceeași valoare)', 'https://www.argento-group.com/zincare-electrolitica', '100', 'kg');

        // --- Tehnologii -----------------------------------------------------------------------------------
        // Conținutul fiecărei tehnologii, în cele 7 limbi (database/content/*.php). Toate sunt publicate (decizia beneficiarului, 08.12.2026).
        $c = fn (string $file) => require database_path('content/'.$file.'.php');
        $techs = [
            ['stantare-progresiva', 'stantare_progresiva', $c('stantare-progresiva'), true, false, true, 10],
            ['proiectare-stante', 'proiectare_stante', $c('proiectare-stante'), false, false, true, 20],
            ['productie-piese', 'productie_piese', $c('productie-piese'), false, false, true, 30],
            ['zincare-electrolitica', 'zincare_electrolitica', $c('zincare-electrolitica'), false, true, true, 40],
            ['prelucrari-cnc', 'prelucrari_cnc', $c('prelucrari-cnc'), false, false, true, 50],
            ['electroeroziune', 'electroeroziune', $c('electroeroziune'), false, false, true, 60],
        ];
        $t = [];
        foreach ($techs as [$key, $process, $i18n, $demo, $finish, $published, $sort]) {
            $t[$process] = Technology::create(['key' => $key, 'process' => $process, 'i18n' => $i18n, 'has_demo' => $demo,
                'is_finish' => $finish, 'is_published' => $published, 'sort' => $sort]);
        }

        // Cine execută ce (confirmat de beneficiar pe 08.12.2026): ștanțarea la Grup Simex; FEPO proiectează și produce ștanțele.
        $exec = function (Company $c, string $process, string $claimKey, string $statement, string $source, string $role = 'executant') use ($t, $claim) {
            $c->technologies()->attach($t[$process]->id, ['role' => $role, 'claim_id' => $claim($claimKey, $statement, $source)->id]);
        };
        $exec($simex, 'stantare_progresiva', 'executant.stantare.grup-simex', 'Grup Simex execută ștanțarea progresivă a reperelor.', self::CONFIRMED);
        $exec($fepo, 'stantare_progresiva', 'colaborare.stantare.fepo', 'FEPO proiectează și produce ștanța progresivă pentru fiecare reper nou.', self::CONFIRMED, 'colaborare');
        $exec($simex, 'productie_piese', 'executant.productie.grup-simex', 'Grup Simex produce piese metalice în serie.', $old.'/texte/www.argento-group.com/grupsimex.txt');
        $exec($simex, 'prelucrari_cnc', 'executant.cnc.grup-simex', 'Grup Simex execută strunjire și frezare.', $old.'/texte/www.argento-group.com/grupsimex.txt');
        $exec($simex, 'electroeroziune', 'executant.edm.grup-simex', 'Grup Simex execută electroeroziune.', $old.'/texte/www.argento-group.com/grupsimex.txt');
        $exec($fepo, 'proiectare_stante', 'executant.proiectare.fepo', 'FEPO proiectează și produce ștanțe și matrițe de deformare la rece.', self::CONFIRMED.'; site-ul vechi fepo.ro');
        $exec($elgarom, 'zincare_electrolitica', 'executant.zincare.elgarom', 'ELGAROM execută zincarea electrolitică.', 'Platforma elgarom.ro');

        // --- Rute RFQ: cea mai specifică rută activă câștigă -----------------------------------------------
        // Toate cererile ajung pe contact@argentometal.ro (decizia beneficiarului, 08.12.2026); ruta stabilește doar
        // compania responsabilă. Responsabilul (user_id) se setează în admin după crearea conturilor.
        RfqRoute::create(['technology_id' => null, 'company_id' => $simex->id, 'notify_email' => self::INBOX, 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['stantare_progresiva']->id, 'company_id' => $simex->id, 'notify_email' => self::INBOX, 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['productie_piese']->id, 'company_id' => $simex->id, 'notify_email' => self::INBOX, 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['prelucrari_cnc']->id, 'company_id' => $simex->id, 'notify_email' => self::INBOX, 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['electroeroziune']->id, 'company_id' => $simex->id, 'notify_email' => self::INBOX, 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['proiectare_stante']->id, 'company_id' => $fepo->id, 'notify_email' => self::INBOX, 'priority' => 100]);
        // Cererile doar pentru zincare merg la ELGAROM (brief: un client care cere doar zincare ajunge la ELGAROM).
        // Notificarea merge tot pe adresa comună (decizia beneficiarului); ELGAROM rămâne compania responsabilă.
        RfqRoute::create(['technology_id' => $t['zincare_electrolitica']->id, 'company_id' => $elgarom->id, 'notify_email' => self::INBOX, 'priority' => 100]);
    }
}
