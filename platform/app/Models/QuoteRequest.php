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
        'needs_consulting' => 'boolean',
        'operations' => 'array',
    ];

    /** Configuratorul RFQ: tipul proiectului (chei ASCII, stocate în `project_type`). */
    public const PROJECT_TYPES = [
        'proiectare_stanta' => 'Proiectare ștanță',
        'fabricare_stanta' => 'Fabricare ștanță',
        'proiectare_fabricare_stanta' => 'Proiectare și fabricare ștanță',
        'matrita' => 'Matriță (proiectare și/sau fabricare)',
        'analiza_tehnica' => 'Analiză tehnică / studiu de fezabilitate',
        'alt_proiect' => 'Alt proiect industrial',
    ];

    /** Tipul operațiunii (selecție multiplă, stocată ca listă JSON în `operations`). */
    public const OPERATIONS = [
        'decupare' => 'Decupare',
        'perforare' => 'Perforare',
        'indoire' => 'Îndoire',
        'ambutisare' => 'Ambutisare',
        'fasonare' => 'Fasonare',
        'combinata_progresiva' => 'Combinată / progresivă',
        'nu_stiu' => 'Nu știu',
    ];

    public const DIE_TYPES = [
        'simpla' => 'Simplă',
        'combinata' => 'Combinată',
        'progresiva' => 'Progresivă',
        'transfer' => 'Transfer',
        'nu_stiu' => 'Nu știu',
    ];

    /** Rezultatul verificării fișierelor (quote_files.scan_status). */
    public const SCAN_STATUSES = [
        'not_scanned' => 'Nescanat antivirus',
        'clean' => 'Scanat: curat',
        'flagged' => 'Atenție: conținut activ',
        'infected' => 'INFECTAT',
        'error' => 'Scanare eșuată',
    ];

    /** Cheile de atribuire păstrate în `meta` (vezi App\Http\Middleware\CaptureAttribution). */
    public const ATTRIBUTION_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'landing', 'referrer'];

    public function projectTypeLabel(): ?string
    {
        return $this->project_type ? (self::PROJECT_TYPES[$this->project_type] ?? $this->project_type) : null;
    }

    /** Etichetele operațiunilor alese, în ordinea din formular. */
    public function operationLabels(): array
    {
        return array_values(array_intersect_key(self::OPERATIONS, array_flip((array) $this->operations)));
    }

    public function attribution(): array
    {
        return array_filter(array_intersect_key((array) $this->meta, array_flip(self::ATTRIBUTION_KEYS)), fn ($v) => $v !== null && $v !== '');
    }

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
     * Unique, human readable reference: RFQ-2026-00042 for quote requests, MSG-2026-00043 for contact messages.
     * Generated inside the insert transaction from the auto-increment id, so it can never collide.
     */
    public static function createWithReference(array $attributes): self
    {
        return DB::transaction(function () use ($attributes) {
            $q = self::create($attributes + ['reference' => 'TMP-'.bin2hex(random_bytes(8))]);
            $q->reference = sprintf('%s-%s-%05d', $q->kind === 'contact' ? 'MSG' : 'RFQ', now()->format('Y'), $q->id);
            $q->save();

            return $q;
        });
    }
}
