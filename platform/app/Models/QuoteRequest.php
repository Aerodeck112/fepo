<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuoteRequest extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'meta' => 'array',
        'marketing_consent' => 'boolean',
        'privacy_accepted_at' => 'datetime',
        'deadline' => 'date',
        'assigned_at' => 'datetime',
        'needs_recommendation' => 'boolean',
        'drawing_after_nda' => 'boolean',
    ];

    /** Cele două puncte de intrare din brief. */
    public const ENTRIES = [
        'desen' => 'Am un desen',
        'proiectare' => 'Am nevoie de proiectare',
    ];

    public const FINISHES = [
        'fara' => 'Fără finisaj',
        'zincare_electrolitica' => 'Zincare electrolitică',
        'alt_finisaj' => 'Alt finisaj',
        'recomandare' => 'Am nevoie de recomandare',
    ];

    public const STATUSES = [
        'nou' => 'Nouă',
        'in_analiza' => 'În analiză',
        'info_necesare' => 'Informații necesare',
        'oferta_trimisa' => 'Ofertă trimisă',
        'castigata' => 'Câștigată',
        'pierduta' => 'Pierdută',
        'anulata' => 'Anulată / spam',
    ];

    public const PART_TYPES = [
        'piese_stantate' => 'Piese ștanțate / tăiate',
        'piese_ambutisate' => 'Piese ambutisate',
        'subansamble_sudate' => 'Subansamble și construcții sudate',
        'piese_prelucrate' => 'Piese prelucrate mecanic',
        'scula' => 'Ștanță / matriță',
        'piese_de_zincat' => 'Piese existente, doar pentru zincare',
        'altele' => 'Altele / nu știu',
    ];

    /** Procesele cerute; codurile corespund coloanei technologies.process. */
    public const PROCESSES = [
        'nu_stiu' => 'Nu știu – recomandați-mi',
        'stantare_progresiva' => 'Ștanțare progresivă',
        'proiectare_stante' => 'Proiectare și execuție ștanțe și matrițe',
        'productie_piese' => 'Producție piese metalice',
        'zincare_electrolitica' => 'Zincare electrolitică',
        'prelucrari_cnc' => 'Prelucrări mecanice CNC',
        'electroeroziune' => 'Electroeroziune',
        'proiect_integrat' => 'Proiect integrat (mai multe procese)',
    ];

    /** Mod de execuție la zincare (păstrat din platforma ELGAROM). */
    public const ZINC_MODES = [
        'nu_stiu' => 'Nu știu – recomandați-mi',
        'dispozitiv' => 'Pe dispozitive (piese agățate)',
        'tambur' => 'În tambur (piese mici, în vrac)',
    ];

    public function technology()
    {
        return $this->belongsTo(Technology::class);
    }

    /** Compania din grup responsabilă (coloana `company` este numele firmei clientului). */
    public function owner()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'quote_request_company')->withPivot('role')->withTimestamps();
    }

    public function scopeVisibleTo($q, User $user)
    {
        $ids = $user->companyIds();

        return $ids === null ? $q : $q->where(fn ($q) => $q->whereIn('company_id', $ids)
            ->orWhereHas('companies', fn ($c) => $c->whereIn('companies.id', $ids))
            ->orWhere('assignee_id', $user->id));
    }

    public function offers()
    {
        return $this->hasMany(Offer::class)->orderByDesc('revision');
    }

    public function files()
    {
        return $this->hasMany(QuoteFile::class);
    }

    public function events()
    {
        return $this->hasMany(QuoteEvent::class)->latest();
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Unique, human readable reference: ARG-2026-00042.
     * Generated inside the insert transaction from the auto-increment id, so it can never collide.
     */
    public static function createWithReference(array $attributes): self
    {
        return DB::transaction(function () use ($attributes) {
            $q = self::create($attributes + ['reference' => 'TMP-'.bin2hex(random_bytes(8))]);
            $q->reference = sprintf('ARG-%s-%05d', now()->format('Y'), $q->id);
            $q->save();

            return $q;
        });
    }
}
