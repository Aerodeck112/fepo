<?php

namespace App\Services\Offers;

use App\Models\Offer;
use App\Models\QuoteRequest;

/**
 * Întrebările de clarificare propuse inginerului. Se aleg după ce lipsește din cerere și din
 * ipotezele ofertei; textul pleacă la client tradus în limba cererii (fișierele lang/*.json).
 * Regulile sunt deterministe: nu se presupune nimic din fișierele CAD.
 */
class Clarifications
{
    public const QUESTIONS = [
        'material' => 'Ce material folosiți, cu standardul lui (de exemplu DC01, S235JR, inox 1.4301)?',
        'thickness' => 'Ce grosime are tabla sau ce dimensiune are semifabricatul?',
        'annual_volume' => 'Care este volumul anual estimat, în bucăți?',
        'lot_size' => 'Ce mărime are un lot de livrare și cât de des comandați?',
        'tolerances' => 'Care sunt toleranțele critice și cotele funcționale ale piesei?',
        'finish' => 'Ce finisaj cereți (de exemplu zincare electrolitică, grosimea stratului, pasivare)?',
        'drawing' => 'Ne puteți trimite desenul 2D (PDF sau DXF) și modelul 3D (STEP)?',
        'mass' => 'Cât cântărește o piesă (sau care sunt dimensiunile de gabarit)?',
        'delivery' => 'În ce țară livrăm piesele și ce condiție de livrare preferați?',
        'deadline' => 'Când aveți nevoie de prima livrare?',
        'application' => 'În ce ansamblu sau aplicație se montează piesa?',
    ];

    /** @return array<string> cheile întrebărilor sugerate */
    public static function suggest(QuoteRequest $q, ?Offer $offer = null): array
    {
        $s = [];
        $blank = fn ($v) => trim((string) $v) === '';
        if ($blank($q->material)) {
            $s[] = 'material';
        }
        if ($blank($q->thickness) && $q->process !== 'zincare_electrolitica') {
            $s[] = 'thickness';
        }
        if ($blank($q->annual_volume) && $blank($q->quantity)) {
            $s[] = 'annual_volume';
        }
        if ($blank($q->lot_size)) {
            $s[] = 'lot_size';
        }
        if ($blank($q->tolerances) && $q->process !== 'zincare_electrolitica') {
            $s[] = 'tolerances';
        }
        if ($blank($q->finish) || $q->finish === 'recomandare') {
            $s[] = 'finish';
        }
        if (! $q->files()->exists()) {
            $s[] = 'drawing';
        }
        if ($blank($q->delivery_country)) {
            $s[] = 'delivery';
        }
        if (! $q->deadline && $blank($q->deadline_note)) {
            $s[] = 'deadline';
        }
        if ($blank($q->application)) {
            $s[] = 'application';
        }
        $missing = $offer ? ($offer->result['missing'] ?? []) : [];
        if (array_intersect($missing, ['net_mass_kg', 'gross_mass_kg']) && $blank($q->weight)) {
            $s[] = 'mass';
        }

        return array_values(array_unique($s));
    }
}
