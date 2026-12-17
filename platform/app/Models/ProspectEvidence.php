<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProspectEvidence extends Model
{
    protected $table = 'prospect_evidence';

    protected $guarded = ['id'];

    protected $casts = ['published_at' => 'date', 'observed_at' => 'datetime'];

    public function prospect()
    {
        return $this->belongsTo(Prospect::class);
    }
}
