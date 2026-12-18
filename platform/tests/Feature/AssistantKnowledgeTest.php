<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\QuoteRequest;
use App\Services\Ai\Assistant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Baza de cunoștințe a asistentului se construiește din conținutul publicat (fără apel către API):
 * paginile publice în limba implicită, întrebările frecvente și glosarul Engineering Lab – fără politici legale.
 */
class AssistantKnowledgeTest extends TestCase
{
    use RefreshDatabase;

    public function test_knowledge_contains_published_service_pages_faqs_and_the_lab_glossary(): void
    {
        $a = new Assistant;
        $entries = collect($a->knowledgeEntries());
        $text = $a->knowledgeText();

        // textul real al paginilor de serviciu, cu adresa paginii ca sursă
        $this->assertStringContainsString('<entry title="Pagină: Proiectare industrială" source="'.url('/proiectare').'">', $text);
        $this->assertStringContainsString('Echipele de proiectare și de simulare lucrează împreună, cu software specializat.', $text);
        $this->assertStringContainsString('Ștanțe pentru producția de serie', $text);
        $this->assertStringContainsString('Matrița îl deformează fără să îl taie', $text, 'marcajele Markdown sunt eliminate');
        foreach (['analize-tehnice', 'proiectare', 'realizare-stante', 'matrite', 'proiecte-industriale-speciale'] as $slug) {
            $this->assertNotNull($entries->firstWhere('source', url('/'.$slug)), "pagina lipsește: $slug");
        }
        // întrebări frecvente și glosar
        $this->assertStringContainsString('Întrebare frecventă: Ce formate de fișiere acceptați?', $text);
        $this->assertStringContainsString('<entry title="Glosar: Poanson" source="'.url('/engineering-lab').'#glosar">', $text);

        // fără politici, fără pagina de ofertă, fără marcaje
        $this->assertNull($entries->first(fn ($e) => str_contains($e['source'], 'politica')));
        $this->assertNull($entries->firstWhere('source', url('/solicita-oferta')));
        $legal = Page::where('slug', 'politica-de-confidentialitate')->first()->published_data;
        $this->assertStringNotContainsString($legal['title'], $text);
        $this->assertStringNotContainsString('Politica de cookies', $text);
        foreach ($entries as $e) {
            $this->assertSame(strip_tags($e['text']), $e['text']);
            $this->assertStringNotContainsString('**', $e['text']);
            $this->assertStringNotContainsString('](', $e['text']);
            $this->assertStringNotContainsString('{page:', $e['text']);
        }
        $this->assertLessThanOrEqual(Assistant::KNOWLEDGE_MAX_CHARS, mb_strlen($text));
        $this->assertStringContainsString("<knowledge>\n".mb_substr($text, 0, 200), $a->systemPrompt());
    }

    public function test_unpublished_noindex_pages_and_a_disabled_lab_are_left_out_and_the_size_is_capped(): void
    {
        Page::where('slug', 'matrite')->update(['status' => 'draft']);
        Page::where('slug', 'calitate')->update(['noindex' => true]);
        \App\Models\Setting::put('lab.enabled', false);
        $a = new Assistant;
        $sources = array_column($a->knowledgeEntries(), 'source');
        $this->assertNotContains(url('/matrite'), $sources);
        $this->assertNotContains(url('/calitate'), $sources);
        $this->assertContains(url('/proiectare'), $sources);
        $this->assertStringNotContainsString('Glosar:', $a->knowledgeText());

        $short = $a->knowledgeText(3000);
        $this->assertLessThanOrEqual(3000, mb_strlen($short));
        $this->assertStringEndsWith('</entry>', $short);
        $this->assertSame(app()->getLocale(), 'ro');
    }

    public function test_quote_proposal_keeps_only_the_wizard_fields_and_no_contact_data(): void
    {
        $a = new Assistant;
        $clean = $a->cleanPrefill([
            'project_type' => 'proiectare_stanta', 'part_name' => ' Suport ', 'material' => 'DC01', 'thickness' => '1,5 mm',
            'deadline' => now()->addMonth()->toDateString(), 'deadline_note' => '', 'quantity' => str_repeat('9', 100),
            'email' => 'cineva@example.com', 'phone' => '0700000000', 'name' => 'Cineva', 'part_type' => 'scula',
        ]);
        $this->assertSame(['project_type', 'part_name', 'material', 'thickness', 'quantity', 'deadline'], array_keys($clean));
        $this->assertSame('Suport', $clean['part_name']);
        $this->assertSame(60, mb_strlen($clean['quantity']));
        $this->assertSame([], $a->cleanPrefill(['project_type' => 'altceva', 'deadline' => '2020-01-01']));
        $this->assertSame([], $a->cleanPrefill(['deadline' => 'luna viitoare']));

        // schema instrumentului = câmpurile precompletate de formular (resources/js/wizard.js) + tipul proiectului
        $schema = (new \ReflectionMethod($a, 'toolDefinition'))->invoke($a)['inputSchema'];
        preg_match("~const PREFILL_FIELDS = \[(.*?)\];~", file_get_contents(resource_path('js/wizard.js')), $m);
        $wizard = array_map(fn ($f) => trim($f, " '"), explode(',', $m[1]));
        $expected = array_merge(['project_type'], $wizard);
        sort($expected);
        $props = array_keys($schema['properties']);
        sort($props);
        $required = $schema['required'];
        sort($required);
        $this->assertSame($expected, $props);
        $this->assertSame($expected, $required);
        $this->assertSame(array_merge(array_keys(QuoteRequest::PROJECT_TYPES), ['']), $schema['properties']['project_type']['enum']);
    }
}
