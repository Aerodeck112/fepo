<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_production' => 'boolean'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
