<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RfqRoute extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function technology()
    {
        return $this->belongsTo(Technology::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
