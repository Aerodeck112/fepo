<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use App\Support\Locales;
use App\Support\StructuredData;

class TechnologyController extends Controller
{
    public function show(string $slug)
    {
        $loc = app()->getLocale();
        $tech = Technology::findPublished($slug, $loc);
        if (! $tech) {
            return app(SeoController::class)->fallback(request());
        }
        $alternates = [];
        foreach (Locales::enabled() as $code) {
            if ($tech->availableIn($code, ['slug', 'title', 'lead'])) {
                $alternates[$code] = url($tech->url($code));
            }
        }
        $title = $tech->tr('title');

        return view('pages.technology', [
            'tech' => $tech,
            'answers' => $tech->trData('answers') ?? [],
            'companies' => $tech->companies()->where('is_published', true)->orderBy('sort')->get(),
            'machines' => $tech->machines()->where('is_published', true)->orderBy('sort')->get()->filter(fn ($m) => $m->isPublic()),
            'metaTitle' => $tech->tr('meta_title') ?: $title.' | '.setting('seo.site_name', 'ARGENTO GROUP'),
            'metaDescription' => $tech->tr('meta_description'),
            'canonical' => url($tech->url($loc)),
            'alternates' => $alternates,
            'structured' => [
                StructuredData::breadcrumbs([[__('Acasă'), lurl('/')], [$title, url($tech->url($loc))]]),
            ],
        ]);
    }
}
