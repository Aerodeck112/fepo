<?php

namespace App\Http\Controllers;

use App\Support\LabContent;
use App\Support\Locales;
use App\Support\StructuredData;

/**
 * FEPO Engineering Lab: vizualizator 3D demonstrativ al unei ștanțe ilustrative.
 * Conținutul vine din database/content/lab.php (ro + en); celelalte limbi primesc varianta în engleză.
 * Textele pot fi modificate din administrare (App\Support\LabContent); fișierul rămâne varianta implicită.
 */
class LabController extends Controller
{
    public function show()
    {
        abort_unless((bool) setting('lab.enabled', true), 404); // laboratorul se poate opri din administrare
        $loc = app()->getLocale();
        $lab = LabContent::for($loc); // textele din fișier + modificările din administrare

        $alternates = [];
        try {
            foreach (Locales::enabled() as $code) {
                $alternates[$code] = url(Locales::prefix($code).'/'.Locales::segment('lab', $code));
            }
        } catch (\Throwable) {
            $alternates = [];
        }
        $canonical = url(Locales::prefix($loc).'/'.Locales::segment('lab', $loc));

        // Datele pentru JS: fără meta; JS-ul nu știe de unde vine JSON-ul (fișier acum, bază de date mai târziu).
        $payload = [
            'locale' => $loc,
            'ui' => $lab['ui'],
            'phases' => $lab['phases'],
            'components' => $lab['components'],
            'tour' => $lab['tour'],
        ];

        return view('pages.lab', [
            'lab' => $lab,
            'payload' => $payload,
            'crumbs' => [[$lab['crumb'], null]],
            'metaTitle' => $lab['meta']['title'],
            'metaDescription' => $lab['meta']['description'],
            'canonical' => $canonical,
            'alternates' => $alternates,
            'bodyClass' => 'page-lab',
            'structured' => [
                StructuredData::breadcrumbs([[__('Acasă'), lurl('/')], [$lab['crumb'], $canonical]]),
            ],
        ]);
    }
}
