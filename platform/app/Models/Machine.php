<?php

namespace App\Models;

use App\Models\Concerns\HasI18n;
use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    use HasI18n;

    protected $guarded = ['id'];

    protected $casts = ['i18n' => 'array', 'is_published' => 'boolean'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function technology()
    {
        return $this->belongsTo(Technology::class);
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class);
    }

    /** Un utilaj apare public doar publicat și cu afirmația (capacitate, model) aprobată. */
    public function isPublic(): bool
    {
        return $this->is_published && $this->claim?->isPublishable();
    }
}
