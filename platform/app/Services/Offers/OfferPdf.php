<?php

namespace App\Services\Offers;

use App\Models\Offer;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * PDF-ul ofertei, în limba clientului. Fontul DejaVu Sans (inclus în dompdf) acoperă diacriticele
 * maghiare și chirilica bulgară. Fără resurse externe: dompdf nu are voie să descarce nimic.
 */
class OfferPdf
{
    public function render(Offer $offer, bool $draft = false): string
    {
        $prev = app()->getLocale();
        app()->setLocale($offer->locale ?: 'ro');
        try {
            $html = view('pdf.offer', ['o' => $offer->loadMissing(['quote', 'issuer', 'rateCard', 'engineerApprover', 'salesApprover']), 'draft' => $draft])->render();
        } finally {
            app()->setLocale($prev);
        }
        $opt = new Options;
        $opt->set('isRemoteEnabled', false);
        $opt->set('isPhpEnabled', false);
        $opt->set('isJavascriptEnabled', false);
        $opt->set('defaultFont', 'DejaVu Sans');
        $opt->set('chroot', [resource_path('pdf')]);
        $opt->set('tempDir', storage_path('framework/cache'));
        $opt->set('fontCache', storage_path('framework/cache'));
        $pdf = new Dompdf($opt);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->addInfo('Title', $offer->number());
        $pdf->addInfo('Creator', 'ARGENTO GROUP');
        $pdf->render();

        return $pdf->output();
    }

    public function store(Offer $offer): void
    {
        $bytes = $this->render($offer);
        $rel = 'offers/'.$offer->created_at->format('Y').'/'.$offer->number().'.pdf';
        $abs = storage_path('app/private/'.$rel);
        if (! is_dir(dirname($abs))) {
            mkdir(dirname($abs), 0750, true);
        }
        file_put_contents($abs, $bytes);
        $offer->forceFill(['pdf_path' => $rel, 'pdf_sha256' => hash('sha256', $bytes)])->save();
    }
}
