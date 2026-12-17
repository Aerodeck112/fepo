<?php

namespace App\Models;

use App\Models\Concerns\HasI18n;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasI18n;

    protected $guarded = ['id'];

    protected $casts = ['i18n' => 'array', 'is_published' => 'boolean', 'in_hub' => 'boolean'];

    public function technologies()
    {
        return $this->belongsToMany(Technology::class)->withPivot(['role', 'claim_id'])->withTimestamps();
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public function machines()
    {
        return $this->hasMany(Machine::class);
    }

    public static function byKey(string $key): ?self
    {
        return self::where('key', $key)->first();
    }
}
