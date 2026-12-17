<?php

namespace App\Models\Crm;

use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CrmOpportunity extends Model
{
    use IsCrmSubject;

    protected $table = 'crm_opportunities';

    protected $guarded = ['id'];

    protected $casts = [
        'due_date' => 'date',
        'first_response_at' => 'datetime',
        'stage_changed_at' => 'datetime',
        'closed_at' => 'datetime',
        'estimated_value' => 'decimal:2',
        'offered_value' => 'decimal:2',
        'accepted_value' => 'decimal:2',
    ];

    /** Etapele pipeline-ului, în ordinea coloanelor kanban. */
    public const STAGES = [
        'cerere_noua' => 'Cerere nouă',
        'in_analiza' => 'În analiză',
        'documentatie_incompleta' => 'Documentație incompletă',
        'evaluare_tehnica' => 'Evaluare tehnică',
        'in_pregatire_oferta' => 'În pregătire ofertă',
        'oferta_transmisa' => 'Ofertă transmisă',
        'negociere' => 'Negociere',
        'aprobat' => 'Aprobat',
        'in_executie' => 'În execuție',
        'finalizat' => 'Finalizat',
        'pierdut' => 'Pierdut',
    ];

    public const FIRST_STAGE = 'cerere_noua';

    /** Etape în care oportunitatea nu mai este „deschisă”. */
    public const CLOSED = ['finalizat', 'pierdut'];

    /** Etape care înseamnă că oferta a fost acceptată de client. */
    public const WON = ['aprobat', 'in_executie', 'finalizat'];

    public function company()
    {
        return $this->belongsTo(CrmCompany::class, 'company_id');
    }

    public function contact()
    {
        return $this->belongsTo(CrmContact::class, 'contact_id');
    }

    public function lead()
    {
        return $this->belongsTo(CrmLead::class, 'lead_id');
    }

    public function quote()
    {
        return $this->belongsTo(QuoteRequest::class, 'quote_request_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function projects()
    {
        return $this->hasMany(CrmProject::class, 'opportunity_id');
    }

    public function scopeOpen($q)
    {
        return $q->whereNotIn('stage', self::CLOSED);
    }

    /** Aceeași regulă de vizibilitate între companiile grupului ca la cererile de ofertă. */
    public function scopeVisibleTo($q, User $user)
    {
        return $user->companyIds() === null ? $q : $q->where(fn ($w) => $w->whereNull('quote_request_id')
            ->orWhere('assignee_id', $user->id)
            ->orWhereHas('quote', fn ($r) => $r->visibleTo($user)));
    }

    public function stageLabel(): string
    {
        return self::STAGES[$this->stage] ?? $this->stage;
    }

    public function priorityLabel(): string
    {
        return Concerns::PRIORITIES[$this->priority] ?? $this->priority;
    }

    public function isOpen(): bool
    {
        return ! in_array($this->stage, self::CLOSED, true);
    }

    public function isOverdue(): bool
    {
        return $this->isOpen() && $this->due_date !== null && $this->due_date->lt(today());
    }

    public static function money($value, ?string $currency): string
    {
        return $value === null ? '—' : number_format((float) $value, 2, ',', '.').' '.($currency ?: '');
    }
}
