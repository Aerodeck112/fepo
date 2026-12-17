<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProspectContact extends Model
{
    protected $table = 'prospect_contacts';

    protected $guarded = ['id'];

    protected $casts = ['collected_at' => 'datetime'];

    public function prospect()
    {
        return $this->belongsTo(Prospect::class);
    }
}
