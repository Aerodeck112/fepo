<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProspectEvent extends Model
{
    protected $table = 'prospect_events';

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
