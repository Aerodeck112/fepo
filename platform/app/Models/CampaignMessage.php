<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignMessage extends Model
{
    protected $table = 'campaign_messages';

    protected $guarded = ['id'];

    protected $casts = ['scheduled_at' => 'datetime', 'processed_at' => 'datetime', 'approved_at' => 'datetime'];

    public const STATUSES = ['ciorna' => 'Ciornă', 'aprobat' => 'Aprobat', 'programat' => 'Programat', 'trimis' => 'Trimis', 'simulat' => 'Simulat (fără trimitere)', 'exclus' => 'Exclus la verificare', 'eroare' => 'Eroare'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function prospect()
    {
        return $this->belongsTo(Prospect::class);
    }

    public function contact()
    {
        return $this->belongsTo(ProspectContact::class, 'contact_id');
    }

    public function evidence()
    {
        return $this->belongsTo(ProspectEvidence::class, 'evidence_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
