<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prospect extends Model
{
    protected $table = 'prospects';

    protected $guarded = ['id'];

    protected $casts = ['score_reasons' => 'array', 'next_action_at' => 'date'];

    /** Procesele ARGENTO GROUP pe care le poate indica o dovadă (cheile din argento.prospecting.process_hints). */
    public const PROCESSES = ['stantare_progresiva' => 'Ștanțare progresivă', 'productie_piese' => 'Piese și subansamble din tablă', 'zincare_electrolitica' => 'Zincare electrolitică', 'prelucrari_cnc' => 'Prelucrări CNC'];

    public const STATUSES = ['nou' => 'Nou', 'calificat' => 'Calificat', 'contactat' => 'Contactat', 'exclus' => 'Exclus', 'client' => 'Client'];

    public function evidence()
    {
        return $this->hasMany(ProspectEvidence::class)->orderByDesc('kind')->orderBy('id');
    }

    public function contacts()
    {
        return $this->hasMany(ProspectContact::class);
    }

    public function events()
    {
        return $this->hasMany(ProspectEvent::class)->latest();
    }

    public function messages()
    {
        return $this->hasMany(CampaignMessage::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function search()
    {
        return $this->belongsTo(ProspectSearch::class, 'search_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
