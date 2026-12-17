<?php

namespace App\Models;

use App\Models\Concerns\HasI18n;
use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    use HasI18n;

    protected $guarded = ['id'];

    protected $casts = ['i18n' => 'array', 'has_demo' => 'boolean', 'is_finish' => 'boolean', 'is_published' => 'boolean'];

    public function companies()
    {
        return $this->belongsToMany(Company::class)->withPivot(['role', 'claim_id'])->withTimestamps();
    }

    public function machines()
    {
        return $this->hasMany(Machine::class);
    }

    public static function byProcess(?string $process): ?self
    {
        return $process ? self::where('process', $process)->first() : null;
    }

    /** Tehnologia publicată în limba dată, după slug-ul tradus. */
    public static function findPublished(string $slug, string $locale): ?self
    {
        return self::where('is_published', true)->get()
            ->first(fn (self $t) => $t->tr('slug', $locale) === $slug && $t->availableIn($locale, ['slug', 'title', 'lead']));
    }

    public function url(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $slug = $this->tr('slug', $locale);

        return $slug ? \App\Support\Locales::prefix($locale).'/'.\App\Support\Locales::segment('technologies', $locale).'/'.$slug : null;
    }
}
