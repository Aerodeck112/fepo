<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'inputs' => 'array',
        'result' => 'array',
        'engineer_approved_at' => 'datetime',
        'sales_approved_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public const STATUSES = [
        'ciorna' => 'Ciornă',
        'aprobata' => 'Aprobată, gata de trimis',
        'trimisa' => 'Trimisă',
        'inlocuita' => 'Înlocuită de o revizie nouă',
        'anulata' => 'Anulată',
    ];

    public const CURRENCIES = ['EUR', 'RON', 'HUF', 'BGN', 'USD'];

    public function quote()
    {
        return $this->belongsTo(QuoteRequest::class, 'quote_request_id');
    }

    public function rateCard()
    {
        return $this->belongsTo(RateCard::class);
    }

    public function issuer()
    {
        return $this->belongsTo(Company::class, 'issuer_company_id');
    }

    public function engineerApprover()
    {
        return $this->belongsTo(User::class, 'engineer_approved_by');
    }

    public function salesApprover()
    {
        return $this->belongsTo(User::class, 'sales_approved_by');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isEditable(): bool
    {
        return $this->status === 'ciorna';
    }

    /** ARG-2026-00042-R2 */
    public function number(): string
    {
        return $this->quote->reference.'-R'.$this->revision;
    }

    public function validUntil(): ?\Illuminate\Support\Carbon
    {
        return ($this->sales_approved_at ?? $this->updated_at)?->copy()->addDays($this->validity_days);
    }

    /** Amprenta a tot ce aprobă inginerul și comercialul: orice schimbare anulează aprobările. */
    public function computeHash(): string
    {
        return hash('sha256', json_encode([
            $this->inputs, $this->rate_card_id, $this->currency, $this->locale, $this->issuer_company_id,
            $this->validity_days, $this->lead_time, $this->payment_terms, $this->incoterm, $this->client_notes,
        ], JSON_UNESCAPED_UNICODE));
    }
}
