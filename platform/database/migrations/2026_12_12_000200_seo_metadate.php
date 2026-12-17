<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Metadate SEO în limitele proiectului (titlu ≤ 70 de caractere, descriere 70–170), după auditul din 09.12.2026:
 * titlurile prea lungi ale paginii principale și ale tehnologiilor, descrierile prea lungi sau prea scurte
 * (contact, politici) și titlul „Contact | ARGENTO GROUP”, identic în mai multe limbi.
 * Se schimbă doar valorile rămase identice cu cele vechi: ce s-a editat din admin rămâne neatins.
 */
return new class extends Migration
{
    /** [limba sau null, valoarea veche, valoarea nouă] */
    private const PAIRS = [
        [null, 'Ștanțare progresivă din bandă de tablă: ce repere se pot produce, ce date trimiteți pentru ofertă și cum se validează piesa înainte de serie. Trimiteți desenul pentru analiză.', 'Ștanțare progresivă din bandă de tablă: ce repere se pot produce, ce date trimiteți pentru ofertă și cum se validează piesa înainte de serie.'],
        [null, 'Progressive die stamping from strip: which parts suit the process, what to send for a quotation and how the part is validated before series production. Send your drawing for review.', 'Progressive die stamping from strip: which parts suit the process, what to send for a quotation and how the part is validated before series production.'],
        [null, 'Folgeverbundstanzen aus Blechband: welche Teile sich eignen, welche Daten Sie für ein Angebot senden und wie das Teil vor der Serie freigegeben wird. Senden Sie uns Ihre Zeichnung zur Prüfung.', 'Folgeverbundstanzen aus Blechband: welche Teile sich eignen, welche Daten Sie für ein Angebot senden und wie das Teil vor der Serie freigegeben wird.'],
        [null, 'Progresszív sajtolás lemezszalagból: milyen alkatrészek gyárthatók, milyen adatokat küldjön ajánlatkéréshez, és hogyan validáljuk az alkatrészt a sorozatgyártás előtt. Küldje el rajzát elemzésre.', 'Progresszív sajtolás lemezszalagból: milyen alkatrészek gyárthatók, milyen adatokat küldjön ajánlatkéréshez, és hogyan validáljuk az alkatrészt a sorozatgyártás előtt.'],
        [null, 'Прогресивно щанцоване от лента: кои детайли са подходящи, какви данни да изпратите за оферта и как детайлът се валидира преди серийното производство. Изпратете чертежа си.', 'Прогресивно щанцоване от лента: кои детайли са подходящи, какви данни да изпратите за оферта и как детайлът се валидира преди серийното производство.'],
        [null, 'Tranciatura con stampo progressivo da nastro: quali pezzi si possono produrre, quali dati inviare per un’offerta e come il pezzo viene validato prima della serie. Ci invii il disegno per l’analisi.', 'Tranciatura con stampo progressivo da nastro: quali pezzi si possono produrre, quali dati inviare per un’offerta e come il pezzo viene validato prima della serie.'],
        [null, 'Découpage-emboutissage en outil à suivre à partir de bande : quelles pièces s’y prêtent, quelles données envoyer pour un devis et comment la pièce est validée avant la série. Envoyez votre plan.', 'Découpage en outil à suivre à partir de bande : quelles pièces s’y prêtent, quelles données envoyer pour un devis et comment la pièce est validée avant la série.'],
        [null, 'Gyengén savas galvanikus horganyzás az ARGENTO GROUP-nál, Marosvásárhelyen (Târgu Mureș): függesztve vagy dobban, passziválás és top coat. Milyen adatokat küldjön az ajánlatkéréshez.', 'Gyengén savas galvanikus horganyzás az ARGENTO GROUP-nál, Marosvásárhelyen (Târgu Mureș): függesztve vagy dobban, passziválás és top coat.'],
        [null, 'ARGENTO GROUP – progressive stamping, tooling and electrolytic zinc plating', 'ARGENTO GROUP – progressive stamping, dies and zinc plating'],
        [null, 'ARGENTO GROUP – Folgeverbundstanzen, Werkzeugbau und galvanische Verzinkung', 'ARGENTO GROUP – Folgeverbundstanzen, Werkzeugbau, Verzinkung'],
        [null, 'ARGENTO GROUP – progresszív sajtolás, szerszámgyártás és galvanikus horganyzás', 'ARGENTO GROUP – progresszív sajtolás, szerszámok, horganyzás'],
        [null, 'ARGENTO GROUP – прогресивно щанцоване, инструменти и електролитно поцинковане', 'ARGENTO GROUP – прогресивно щанцоване, щанци и поцинковане'],
        [null, 'ARGENTO GROUP – tranciatura con stampo progressivo, stampi e zincatura elettrolitica', 'ARGENTO GROUP – tranciatura progressiva, stampi e zincatura'],
        [null, 'ARGENTO GROUP – découpage en outil à suivre, outillage et zingage électrolytique', 'ARGENTO GROUP – découpage outil à suivre, outillage, zingage'],
        [null, 'Hub industrial pentru componente metalice: proiectare ștanțe, ștanțare progresivă din bandă, prelucrări mecanice și zincare electrolitică. Trimiteți desenul pentru analiză tehnică.', 'Hub industrial pentru componente metalice: proiectare ștanțe, ștanțare progresivă, prelucrări mecanice și zincare electrolitică. Trimiteți desenul.'],
        [null, 'Industrie-Hub für Metallkomponenten: Stanzwerkzeugkonstruktion, Folgeverbundstanzen vom Band, Zerspanung und galvanische Verzinkung. Senden Sie Ihre Zeichnung zur technischen Prüfung.', 'Industrie-Hub für Metallkomponenten: Stanzwerkzeugbau, Folgeverbundstanzen, Zerspanung und galvanische Verzinkung. Senden Sie uns Ihre Zeichnung.'],
        [null, 'Индустриален хъб за метални компоненти: проектиране на щанци, прогресивно щанцоване от лента, механична обработка и електролитно поцинковане. Изпратете чертежа си за технически анализ.', 'Индустриален хъб за метални компоненти: проектиране на щанци, прогресивно щанцоване, механична обработка и поцинковане. Изпратете чертежа си.'],
        [null, 'Hub industriale per componenti metallici: progettazione di stampi, tranciatura con stampo progressivo da nastro, lavorazioni meccaniche e zincatura elettrolitica. Ci invii il disegno per l\'analisi tecnica.', 'Hub industriale per componenti metallici: progettazione di stampi, tranciatura progressiva, lavorazioni meccaniche e zincatura. Ci invii il disegno.'],
        [null, 'Hub industriel pour composants métalliques : conception d\'outils de presse, découpage en outil à suivre à partir de bande, usinage et zingage électrolytique. Envoyez votre plan pour analyse technique.', 'Hub industriel pour composants métalliques : outils de presse, découpage en outil à suivre, usinage et zingage électrolytique. Envoyez votre plan.'],
        ['ro', 'Contact | ARGENTO GROUP', 'Contact – Târgu Mureș, România | ARGENTO GROUP'],
        [null, 'Date de contact ARGENTO GROUP, Târgu Mureș.', 'Contactați ARGENTO GROUP la Târgu Mureș: telefon, e-mail și adresă. Pentru o ofertă, trimiteți desenul piesei prin formularul de cerere.'],
        ['en', 'Contact | ARGENTO GROUP', 'Contact – Târgu Mureș, Romania | ARGENTO GROUP'],
        [null, 'ARGENTO GROUP contact details, Târgu Mureș, Romania.', 'Contact ARGENTO GROUP in Târgu Mureș, Romania: phone, email and address. For a quotation, send the part drawing through the request form.'],
        ['de', 'Kontakt | ARGENTO GROUP', 'Kontakt – Târgu Mureș, Rumänien | ARGENTO GROUP'],
        [null, 'Kontaktdaten von ARGENTO GROUP, Târgu Mureș, Rumänien.', 'Kontakt zu ARGENTO GROUP in Târgu Mureș, Rumänien: Telefon, E-Mail und Adresse. Für ein Angebot senden Sie die Zeichnung über das Anfrageformular.'],
        ['hu', 'Kapcsolat | ARGENTO GROUP', 'Kapcsolat – Marosvásárhely, Románia | ARGENTO GROUP'],
        [null, 'Az ARGENTO GROUP elérhetőségei, Marosvásárhely (Târgu Mureș).', 'Az ARGENTO GROUP elérhetőségei Marosvásárhelyen (Târgu Mureș): telefon, e-mail és cím. Ajánlatért küldje el a rajzot az ajánlatkérő űrlapon.'],
        ['bg', 'Контакт | ARGENTO GROUP', 'Контакт – Търгу Муреш, Румъния | ARGENTO GROUP'],
        [null, 'Данни за контакт на ARGENTO GROUP, Търгу Муреш, Румъния.', 'Свържете се с ARGENTO GROUP в Търгу Муреш, Румъния: телефон, имейл и адрес. За оферта изпратете чертежа на детайла чрез формуляра за запитване.'],
        ['it', 'Contatti | ARGENTO GROUP', 'Contatti – Târgu Mureș, Romania | ARGENTO GROUP'],
        [null, 'Contatti ARGENTO GROUP, Târgu Mureș, Romania.', 'Contatti ARGENTO GROUP a Târgu Mureș, Romania: telefono, e-mail e indirizzo. Per un’offerta, ci invii il disegno del pezzo tramite il modulo di richiesta.'],
        ['fr', 'Contact | ARGENTO GROUP', 'Contact – Târgu Mureș, Roumanie | ARGENTO GROUP'],
        [null, 'Coordonnées d\'ARGENTO GROUP, Târgu Mureș, Roumanie.', 'Contactez ARGENTO GROUP à Târgu Mureș, Roumanie : téléphone, e-mail et adresse. Pour un devis, envoyez le plan de la pièce via le formulaire de demande.'],
        [null, 'Cum prelucrăm datele transmise prin site-ul ARGENTO GROUP.', 'Cum prelucrează GRUP SIMEX SRL datele transmise prin site-ul ARGENTO GROUP: scopuri, temei legal, durata păstrării și drepturile dumneavoastră.'],
        [null, 'How we process the data sent through the ARGENTO GROUP website.', 'How GRUP SIMEX SRL processes data sent through the ARGENTO GROUP website: purposes, legal basis, retention periods and your rights.'],
        [null, 'Wie wir die über die Website von ARGENTO GROUP gesendeten Daten verarbeiten.', 'Wie die GRUP SIMEX SRL die über die Website von ARGENTO GROUP gesendeten Daten verarbeitet: Zwecke, Rechtsgrundlage, Speicherdauer und Ihre Rechte.'],
        [null, 'Hogyan kezeljük az ARGENTO GROUP weboldalán keresztül küldött adatokat.', 'Hogyan kezeli a GRUP SIMEX SRL az ARGENTO GROUP weboldalán küldött adatokat: célok, jogalap, megőrzési idő és az Ön jogai.'],
        [null, 'Как обработваме данните, изпратени чрез сайта на ARGENTO GROUP.', 'Как GRUP SIMEX SRL обработва данните, изпратени чрез сайта на ARGENTO GROUP: цели, правно основание, срокове на съхранение и Вашите права.'],
        [null, 'Come trattiamo i dati inviati tramite il sito ARGENTO GROUP.', 'Come GRUP SIMEX SRL tratta i dati inviati tramite il sito ARGENTO GROUP: finalità, base giuridica, tempi di conservazione e diritti dell’interessato.'],
        [null, 'Comment nous traitons les données envoyées via le site ARGENTO GROUP.', 'Comment GRUP SIMEX SRL traite les données envoyées via le site ARGENTO GROUP : finalités, base légale, durées de conservation et vos droits.'],
        [null, 'Ce cookie-uri folosește site-ul ARGENTO GROUP.', 'Ce cookie-uri folosește site-ul ARGENTO GROUP, la ce servesc, cât timp se păstrează și cum vă schimbați oricând alegerea.'],
        [null, 'Which cookies the ARGENTO GROUP website uses.', 'Which cookies the ARGENTO GROUP website uses, what they are for, how long they are kept and how to change your choice at any time.'],
        [null, 'Welche Cookies die Website von ARGENTO GROUP verwendet.', 'Welche Cookies die Website von ARGENTO GROUP verwendet, wozu sie dienen, wie lange sie gespeichert werden und wie Sie Ihre Auswahl jederzeit ändern.'],
        [null, 'Milyen cookie-kat használ az ARGENTO GROUP weboldala.', 'Milyen cookie-kat használ az ARGENTO GROUP weboldala, mire szolgálnak, meddig tároljuk őket, és hogyan módosíthatja bármikor a választását.'],
        [null, 'Какви бисквитки използва сайтът на ARGENTO GROUP.', 'Какви бисквитки използва сайтът на ARGENTO GROUP, за какво служат, колко дълго се съхраняват и как да промените избора си по всяко време.'],
        [null, 'Quali cookie utilizza il sito ARGENTO GROUP.', 'Quali cookie utilizza il sito ARGENTO GROUP, a cosa servono, per quanto tempo vengono conservati e come modificare la scelta in qualsiasi momento.'],
        [null, 'Quels cookies utilise le site ARGENTO GROUP.', 'Quels cookies utilise le site ARGENTO GROUP, à quoi ils servent, combien de temps ils sont conservés et comment modifier votre choix à tout moment.'],
        [null, 'Progressive die stamping in Romania – series stamped parts | ARGENTO GROUP', 'Progressive die stamping in Romania – stamped parts | ARGENTO GROUP'],
        [null, 'Progresszív sajtolás Romániában – sorozatgyártott sajtolt alkatrészek | ARGENTO GROUP', 'Progresszív sajtolás Romániában | ARGENTO GROUP'],
        [null, 'Прогресивно щанцоване в Румъния – серийни щанцовани детайли | ARGENTO GROUP', 'Прогресивно щанцоване в Румъния | ARGENTO GROUP'],
        [null, 'Tranciatura con stampo progressivo – pezzi tranciati in serie | ARGENTO GROUP', 'Tranciatura con stampo progressivo in Romania | ARGENTO GROUP'],
        [null, 'Découpage en outil à suivre en Roumanie – pièces découpées en série | ARGENTO GROUP', 'Découpage en outil à suivre en Roumanie | ARGENTO GROUP'],
        [null, 'Gyengén savas galvanikus horganyzás, Marosvásárhely (Târgu Mureș) | ARGENTO GROUP', 'Gyengén savas galvanikus horganyzás, Marosvásárhely | ARGENTO GROUP'],
    ];

    public function up(): void
    {
        foreach (DB::table('pages')->get() as $page) {
            $changes = [];
            $data = json_decode((string) $page->published_data, true);
            foreach (['meta_title', 'meta_description'] as $field) {
                if ($new = $this->replacement($page->$field, $page->locale)) {
                    $changes[$field] = $new;
                }
                if (is_array($data) && ($new = $this->replacement($data[$field] ?? null, $page->locale))) {
                    $data[$field] = $new;
                    $changes['published_data'] = json_encode($data);
                }
            }
            if ($changes) {
                DB::table('pages')->where('id', $page->id)->update($changes);
            }
        }
        foreach (DB::table('technologies')->get() as $t) {
            $i18n = json_decode((string) $t->i18n, true);
            if (! is_array($i18n)) {
                continue;
            }
            $changed = false;
            foreach ($i18n as $loc => $tr) {
                foreach (['meta_title', 'meta_description'] as $field) {
                    if (is_array($tr) && ($new = $this->replacement($tr[$field] ?? null, $loc))) {
                        $i18n[$loc][$field] = $new;
                        $changed = true;
                    }
                }
            }
            if ($changed) {
                DB::table('technologies')->where('id', $t->id)->update(['i18n' => json_encode($i18n)]);
            }
        }
    }

    private function replacement(?string $value, ?string $locale): ?string
    {
        foreach (self::PAIRS as [$loc, $old, $new]) {
            if ($value === $old && ($loc === null || $loc === $locale)) {
                return $new;
            }
        }

        return null;
    }

    public function down(): void
    {
        // corectură de metadate: nu se revine
    }
};
