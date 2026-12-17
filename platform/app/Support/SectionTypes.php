<?php

namespace App\Support;

/**
 * Registry of page section types. Each type has a label, a list of editable fields
 * (rendered by the admin form builder) and a Blade view in resources/views/sections/.
 *
 * Field types: text, textarea, markdown, url, select, checkbox, media, media_multi, repeater.
 */
class SectionTypes
{
    public static function all(): array
    {
        $heading = ['name' => 'heading', 'label' => 'Titlu secțiune', 'type' => 'text', 'max' => 160];
        $intro = ['name' => 'intro', 'label' => 'Text introductiv', 'type' => 'textarea', 'max' => 800];
        $illus = ['' => '– fără –'] + self::illustrations();
        $claim = ['name' => 'claim', 'label' => 'Afirmație din registru (cheie; gol = fără condiție)', 'type' => 'text', 'max' => 120];
        $companies = ['grup-simex' => 'Grup Simex', 'fepo' => 'FEPO', 'elgarom' => 'ELGAROM'];

        return [
            'scene' => ['label' => 'Scena 3D – textele etapelor (doar Acasă)', 'fields' => [
                ['name' => 'items', 'label' => 'Etapele ilustrației', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Titlu', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 400],
                ]],
                ['name' => 'note', 'label' => 'Notă sub ilustrație', 'type' => 'text', 'max' => 240],
            ]],
            'story' => ['label' => 'De la idee la piesă – banda cu etape (Acasă)', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Etape', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Etapă', 'type' => 'text', 'max' => 60],
                ]],
            ]],
            'bom' => ['label' => 'Tabel de servicii (ca o listă de componente)', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Rânduri', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Denumire', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Descriere', 'type' => 'textarea', 'max' => 300],
                    ['name' => 'url', 'label' => 'Link ({page:cheie} sau adresă)', 'type' => 'text', 'max' => 300],
                ]],
            ]],
            'process' => ['label' => 'Proces pe etape, cu fotografii', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Etape', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Titlu etapă', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Descriere', 'type' => 'textarea', 'max' => 800],
                    ['name' => 'image', 'label' => 'Fotografie', 'type' => 'media'],
                ]],
                ['name' => 'button_label', 'label' => 'Buton – text', 'type' => 'text', 'max' => 60],
                ['name' => 'button_url', 'label' => 'Buton – link', 'type' => 'text', 'max' => 300],
            ]],
            'lab_teaser' => ['label' => 'Invitație în Engineering Lab', 'fields' => [
                $heading,
                ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 500],
                ['name' => 'button_label', 'label' => 'Buton – text', 'type' => 'text', 'max' => 60],
                ['name' => 'note', 'label' => 'Notă (model ilustrativ)', 'type' => 'text', 'max' => 200],
            ]],
            'chain' => ['label' => 'Lanțul industrial Argento Group (companiile vin din „Companiile grupului”)', 'fields' => [
                $heading, $intro,
            ]],
            'intro' => ['label' => 'Text cu imagine', 'fields' => [
                $heading,
                ['name' => 'body', 'label' => 'Conținut', 'type' => 'markdown', 'max' => 6000],
                ['name' => 'image', 'label' => 'Imagine', 'type' => 'media'],
                ['name' => 'illus', 'label' => 'Ilustrație (dacă nu e imagine)', 'type' => 'select', 'options' => $illus],
                ['name' => 'image_side', 'label' => 'Poziția imaginii', 'type' => 'select', 'options' => ['right' => 'Dreapta', 'left' => 'Stânga']],
            ]],
            'text' => ['label' => 'Text', 'fields' => [
                $heading,
                ['name' => 'body', 'label' => 'Conținut', 'type' => 'markdown', 'max' => 12000],
            ]],
            'features' => ['label' => 'Listă de beneficii / caracteristici', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Elemente', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Titlu', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 600],
                ]],
            ]],
            'steps' => ['label' => 'Etape (secvență numerotată)', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Etape', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Titlu etapă', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Descriere', 'type' => 'textarea', 'max' => 800],
                ]],
                ['name' => 'note', 'label' => 'Notă', 'type' => 'textarea', 'max' => 500],
            ]],
            'photo_band' => ['label' => 'Fotografie pe toată lățimea', 'fields' => [
                ['name' => 'image', 'label' => 'Imagine', 'type' => 'media'],
                ['name' => 'caption', 'label' => 'Descriere', 'type' => 'text', 'max' => 200],
            ]],
            'gallery' => ['label' => 'Galerie foto', 'fields' => [
                $heading, $intro,
                ['name' => 'images', 'label' => 'Imagini', 'type' => 'media_multi'],
            ]],
            'capabilities' => ['label' => 'Date tehnice confirmate (automat)', 'fields' => [
                $heading, $intro,
                ['name' => 'group', 'label' => 'Grup (gol = toate)', 'type' => 'text', 'max' => 60],
            ]],
            'envelope' => ['label' => 'Desen gabarit piese (automat din capacități)', 'fields' => [
                $heading, $intro,
            ]],
            'durability' => ['label' => 'Durabilitate în timp', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Factori', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Factor', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Explicație', 'type' => 'textarea', 'max' => 600],
                ]],
                ['name' => 'note', 'label' => 'Notă (fără garanții)', 'type' => 'textarea', 'max' => 600],
            ]],
            'cta' => ['label' => 'Îndemn la acțiune', 'fields' => [
                $heading,
                ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 500],
                ['name' => 'button_label', 'label' => 'Buton principal – text', 'type' => 'text', 'max' => 60],
                ['name' => 'button_url', 'label' => 'Buton principal – link', 'type' => 'url'],
                ['name' => 'secondary_label', 'label' => 'Buton secundar – text', 'type' => 'text', 'max' => 60],
                ['name' => 'secondary_url', 'label' => 'Buton secundar – link', 'type' => 'url'],
            ]],
            'services' => ['label' => 'Listă servicii (automat)', 'fields' => [$heading, $intro]],
            'industries' => ['label' => 'Listă aplicații / industrii (automat)', 'fields' => [$heading, $intro]],
            'projects' => ['label' => 'Listă proiecte (automat)', 'fields' => [$heading, $intro,
                ['name' => 'empty', 'label' => 'Text când nu există proiecte publicate', 'type' => 'textarea', 'max' => 500],
            ]],
            'cards' => ['label' => 'Carduri cu legături (produse, ghiduri, sectoare)', 'fields' => [
                $heading, $intro, $claim,
                ['name' => 'items', 'label' => 'Carduri', 'type' => 'repeater', 'fields' => [
                    ['name' => 'title', 'label' => 'Titlu', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Text', 'type' => 'textarea', 'max' => 400],
                    ['name' => 'url', 'label' => 'Link ({page:cheie}, {tech:proces} sau adresă)', 'type' => 'text', 'max' => 300],
                    ['name' => 'label', 'label' => 'Textul legăturii', 'type' => 'text', 'max' => 60],
                    ['name' => 'image', 'label' => 'Imagine', 'type' => 'media'],
                    ['name' => 'illus', 'label' => 'Ilustrație (dacă nu e imagine)', 'type' => 'select', 'options' => $illus],
                ]],
                ['name' => 'note', 'label' => 'Notă sub carduri', 'type' => 'markdown', 'max' => 600],
            ]],
            'group_flow' => ['label' => 'Traseul piesei prin companiile grupului', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Etape', 'type' => 'repeater', 'fields' => [
                    ['name' => 'company', 'label' => 'Compania', 'type' => 'select', 'options' => $companies],
                    ['name' => 'title', 'label' => 'Ce face', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Detalii', 'type' => 'textarea', 'max' => 300],
                ]],
                ['name' => 'note', 'label' => 'Ultima etapă (fără companie)', 'type' => 'text', 'max' => 120],
            ]],
            'company' => ['label' => 'Profilul unei companii (procese, locații, date – automat)', 'fields' => [
                $heading,
                ['name' => 'company', 'label' => 'Compania', 'type' => 'select', 'options' => $companies],
                ['name' => 'body', 'label' => 'Descriere', 'type' => 'markdown', 'max' => 4000],
            ]],
            'claims_table' => ['label' => 'Limite tehnice din registrul afirmațiilor', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Rânduri', 'type' => 'repeater', 'fields' => [
                    ['name' => 'label', 'label' => 'Parametru', 'type' => 'text', 'max' => 160],
                    ['name' => 'claim', 'label' => 'Cheia afirmației (valoarea și unitatea vin din registru)', 'type' => 'text', 'max' => 120],
                ]],
            ]],
            'process_matrix' => ['label' => 'Procese × companii (automat)', 'fields' => [$heading, $intro]],
            'machines' => ['label' => 'Listă utilaje (automat)', 'fields' => [
                $heading, $intro,
                ['name' => 'empty', 'label' => 'Text când nu există utilaje publicate', 'type' => 'textarea', 'max' => 500],
            ]],
            'spec_table' => ['label' => 'Tabel de specificații', 'fields' => [
                $heading, $intro, $claim,
                ['name' => 'columns', 'label' => 'Coloane (separate prin |)', 'type' => 'text', 'max' => 400],
                ['name' => 'rows', 'label' => 'Rânduri (unul pe linie, celule separate prin |)', 'type' => 'textarea', 'max' => 6000],
                ['name' => 'note', 'label' => 'Notă', 'type' => 'textarea', 'max' => 500],
            ]],
            'glossary' => ['label' => 'Glosar', 'fields' => [
                $heading, $intro,
                ['name' => 'items', 'label' => 'Termeni', 'type' => 'repeater', 'fields' => [
                    ['name' => 'term', 'label' => 'Termen', 'type' => 'text', 'max' => 120],
                    ['name' => 'text', 'label' => 'Definiție', 'type' => 'textarea', 'max' => 600],
                ]],
            ]],
            'certificates' => ['label' => 'Certificări (cu afirmație din registru)', 'fields' => [
                $heading, $intro, $claim,
                ['name' => 'holder', 'label' => 'Titular', 'type' => 'text', 'max' => 120],
                ['name' => 'issuer', 'label' => 'Organism de certificare', 'type' => 'text', 'max' => 120],
                ['name' => 'items', 'label' => 'Certificate', 'type' => 'repeater', 'fields' => [
                    ['name' => 'standard', 'label' => 'Standard', 'type' => 'text', 'max' => 40],
                    ['name' => 'title', 'label' => 'Sistem', 'type' => 'text', 'max' => 160],
                ]],
                ['name' => 'note', 'label' => 'Notă (domeniu, valabilitate)', 'type' => 'textarea', 'max' => 500],
            ]],
            'documents' => ['label' => 'Listă documente publice (automat)', 'fields' => [
                $heading, $intro,
                ['name' => 'category', 'label' => 'Categorie (gol = toate)', 'type' => 'text', 'max' => 40],
            ]],
            'faq' => ['label' => 'Întrebări frecvente (automat)', 'fields' => [
                $heading,
                ['name' => 'category', 'label' => 'Categorie (gol = toate)', 'type' => 'text', 'max' => 60],
            ]],
            'group' => ['label' => 'Argento Group', 'fields' => [
                $heading,
                ['name' => 'body', 'label' => 'Conținut', 'type' => 'markdown', 'max' => 4000],
                ['name' => 'companies', 'label' => 'Companii din grup', 'type' => 'repeater', 'fields' => [
                    ['name' => 'name', 'label' => 'Nume', 'type' => 'text', 'max' => 80],
                    ['name' => 'url', 'label' => 'Website', 'type' => 'url'],
                    ['name' => 'text', 'label' => 'Descriere scurtă', 'type' => 'text', 'max' => 200],
                ]],
            ]],
            'quote_short' => ['label' => 'Formular scurt de contact', 'fields' => [$heading, $intro]],
            'contact' => ['label' => 'Date de contact și hartă', 'fields' => [$heading, $intro]],
        ];
    }

    /** Ilustrațiile tehnice disponibile (resources/views/illus), pentru câmpurile de tip „ilustrație”. */
    public static function illustrations(): array
    {
        return [
            'drawing' => 'Desen tehnic cotat', 'strip-layout' => 'Dispunerea în bandă', 'cnc-lathe' => 'Strunjire CNC', 'cnc-mill' => 'Frezare CNC',
            'edm-wire' => 'Electroeroziune cu fir', 'edm-sinker' => 'Electroeroziune cu electrod', 'corner-bracket' => 'Colțar metalic',
            'laser-stamp' => 'Laser și ștanță', 'cost-curve' => 'Curba costului pe piesă', 'zinc-layer' => 'Straturile zincării',
            'icon-press' => 'Pictogramă: presă', 'icon-die' => 'Pictogramă: ștanță', 'icon-bath' => 'Pictogramă: baie de zincare',
            'icon-auto' => 'Pictogramă: auto', 'icon-build' => 'Pictogramă: construcții', 'icon-agri' => 'Pictogramă: agricole', 'icon-electric' => 'Pictogramă: electrice',
        ];
    }

    public static function get(string $type): ?array
    {
        return self::all()[$type] ?? null;
    }

    public static function labels(): array
    {
        return array_map(fn ($t) => $t['label'], self::all());
    }
}
