<?php

namespace App\Models\Crm;

use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CrmLead extends Model
{
    use IsCrmSubject;

    protected $table = 'crm_leads';

    protected $guarded = ['id'];

    public const STATUSES = [
        'nou' => 'Nou',
        'calificat' => 'Calificat',
        'descalificat' => 'Descalificat',
        'convertit' => 'Convertit',
    ];

    public const FORM_KINDS = [
        'rfq' => 'Cerere de ofertă',
        'contact' => 'Formular de contact',
        'assistant' => 'Asistent AI',
        'manual' => 'Introdus manual',
    ];

    public function company()
    {
        return $this->belongsTo(CrmCompany::class, 'company_id');
    }

    public function contact()
    {
        return $this->belongsTo(CrmContact::class, 'contact_id');
    }

    public function quote()
    {
        return $this->belongsTo(QuoteRequest::class, 'quote_request_id');
    }

    public function opportunities()
    {
        return $this->hasMany(CrmOpportunity::class, 'lead_id');
    }

    /** Ca la cereri: un utilizator limitat la anumite companii din grup nu vede lead-urile venite din cererile altora. */
    public function scopeVisibleTo($q, User $user)
    {
        return $user->companyIds() === null ? $q : $q->where(fn ($w) => $w->whereNull('quote_request_id')
            ->orWhereHas('quote', fn ($r) => $r->visibleTo($user)));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function kindLabel(): string
    {
        return self::FORM_KINDS[$this->form_kind] ?? $this->form_kind;
    }

    public function crmLabel(): string
    {
        return 'Lead #'.$this->id.($this->company ? ' – '.$this->company->name : ($this->contact ? ' – '.$this->contact->name : ''));
    }
}
