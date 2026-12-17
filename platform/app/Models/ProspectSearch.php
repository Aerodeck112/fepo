<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProspectSearch extends Model
{
    protected $table = 'prospect_searches';

    protected $guarded = ['id'];

    protected $casts = ['countries' => 'array', 'industries' => 'array', 'processes' => 'array', 'queue' => 'array', 'next_attempt_at' => 'datetime'];

    public const STATUSES = ['in_asteptare' => 'În așteptare', 'ruleaza' => 'Rulează', 'gata' => 'Gata', 'eroare' => 'Eroare', 'oprita' => 'Oprită'];

    public function prospects()
    {
        return $this->hasMany(Prospect::class, 'search_id');
    }
}
