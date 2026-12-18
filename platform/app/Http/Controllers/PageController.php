<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Support\StructuredData;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(Request $request)
    {
        $page = Page::findPublished('/');
        abort_unless($page, 404);

        return $this->render($page, $page->published_data);
    }

    public function show(string $slug)
    {
        $page = Page::findPublished($slug);
        if (! $page || ! $page->published_data) {
            return $this->card($slug) ?? app(SeoController::class)->fallback(request());
        }
        if ($page->template === 'home') {
            return redirect('/', 301);
        }

        return $this->render($page, $page->published_data);
    }

    /**
     * Carte de vizită digitală (/narcis-pop, /en/narcis-pop…): adresa din codul QR al cărții tipărite, preluată de pe site-ul vechi.
     * Datele vin din setarea cards.people; pagina nu se indexează și nu intră în sitemap.
     */
    private function card(string $slug)
    {
        $person = collect(setting('cards.people', []))->first(fn ($p) => ($p['slug'] ?? null) === $slug && ! empty($p['name']));
        if (! $person) {
            return null;
        }
        return response()->view('pages.card', [
            'person' => $person,
            'photo' => ctype_digit((string) ($person['photo'] ?? '')) ? media_item((int) $person['photo']) : (! empty($person['photo']) ? media_named($person['photo']) : null),
            'metaTitle' => $person['name'].' – '.__($person['role'] ?? '').' | '.setting('seo.site_name', 'FEPO'),
            'metaDescription' => __('Carte de vizită digitală: :name, :role, ARGENTO GROUP.', ['name' => $person['name'], 'role' => __($person['role'] ?? '')]),
            'canonical' => url(\App\Support\Locales::prefix(app()->getLocale()).'/'.$slug),
            'noindex' => true,
            'alternates' => [],
        ])->header('X-Robots-Tag', 'noindex');
    }

    public function render(Page $page, array $data, bool $preview = false)
    {
        $crumbs = [[$data['title'], null]];
        $trail = [[__('Acasă'), lurl('/')]];
        // Subpagină (părinte/copil): firul de navigare trece prin pagina părinte, dacă e publicată.
        if (str_contains($page->slug, '/') && ($parent = Page::findPublished(strtok($page->slug, '/'), $page->locale)) && $parent->published_data) {
            $label = ($parent->published_data['nav_title'] ?? null) ?: ($parent->nav_title ?: $parent->published_data['title']); // numele scurt din meniu
            array_unshift($crumbs, [$label, $parent->url()]);
            $trail[] = [$label, $parent->url()];
        }
        $structured = [];
        if ($page->slug !== '/') {
            $trail[] = [$data['title'], $page->url()];
            $structured[] = StructuredData::breadcrumbs($trail);
        }
        $metaDescription = ($data['meta_description'] ?? null) ?: setting('seo.default_description');
        if (! $preview) {
            // FAQPage: doar întrebările afișate efectiv de secțiunile „faq” ale acestei pagini.
            $faqs = StructuredData::faqsShown($data['sections'] ?? []);
            if ($faqs->isNotEmpty()) {
                $structured[] = StructuredData::faq($faqs);
            }
            if (in_array($page->translation_key, StructuredData::SERVICE_PAGES, true)) {
                $structured[] = StructuredData::servicePage($data['title'], $metaDescription, $page->url());
            }
        }
        $view = $page->template === 'home' ? 'pages.home' : 'pages.page';

        return response()->view($view, [
            'page' => $page,
            'data' => $data,
            'crumbs' => $crumbs,
            'structured' => $structured,
            'metaTitle' => ($data['meta_title'] ?? null) ?: $data['title'].' | '.setting('seo.site_name', 'FEPO'),
            'metaDescription' => $metaDescription,
            'ogImageId' => $data['og_image_id'] ?? null,
            'canonical' => $page->url(),
            'noindex' => $page->noindex || $preview,
            'alternates' => $preview ? [] : $page->alternates(),
            'preview' => $preview,
        ]);
    }

    public function service(string $slug)
    {
        $service = Service::published()->where('slug', $slug)->firstOrFail();
        $others = Service::published()->where('id', '!=', $service->id)->get();

        return view('pages.service', [
            'service' => $service,
            'others' => $others,
            'metaTitle' => $service->title.' | '.setting('seo.site_name', 'FEPO'),
            'metaDescription' => $service->summary,
            'ogImageId' => $service->image_id,
            'canonical' => service_url($service),
            'alternates' => $this->alternatesFor(Service::class, $service),
            'structured' => [
                StructuredData::service($service),
                StructuredData::breadcrumbs([[__('Acasă'), lurl('/')], [__('Servicii'), page_url('servicii')], [$service->title, service_url($service)]]),
            ],
        ]);
    }

    public function project(string $slug)
    {
        $project = Project::published()->where('slug', $slug)->firstOrFail();

        return view('pages.project', [
            'project' => $project,
            'metaTitle' => $project->title.' | '.setting('seo.site_name', 'FEPO'),
            // Rezumatele proiectelor sunt scurte (din site-ul vechi avem doar titlul și fotografiile); descrierea adaugă doar contextul, fără date noi.
            'metaDescription' => mb_strlen((string) $project->summary) >= 70 ? $project->summary
                : __(':summary Proiect din portofoliul FEPO, cu fotografii ale sculei.', ['summary' => rtrim((string) ($project->summary ?: $project->title), '. ').'.']),
            'ogImageId' => $project->cover_id,
            'canonical' => project_url($project),
            'alternates' => $this->alternatesFor(Project::class, $project),
        ]);
    }

    private function alternatesFor(string $model, $item): array
    {
        if (! $item->translation_key) {
            return [];
        }
        $out = [];
        foreach ($model::where('translation_key', $item->translation_key)->where('is_published', true)->whereIn('locale', \App\Support\Locales::enabled())->get() as $t) {
            $out[$t->locale] = $model === Service::class ? service_url($t) : project_url($t);
        }

        return $out;
    }
}
