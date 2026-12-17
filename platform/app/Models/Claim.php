<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Registrul afirmațiilor tehnice și comerciale. O valoare apare public doar cu status „aprobat”
 * și cu revizia neexpirată; altfel rămâne în listă ca „de validat”.
 */
class Claim extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['approved_at' => 'datetime', 'review_due_at' => 'date'];

    public const STATUSES = ['nevalidat' => 'De validat', 'aprobat' => 'Aprobat', 'respins' => 'Respins'];

    protected static function booted(): void
    {
        // Aprobarea se înregistrează cu cine și când; orice altă stare o anulează.
        static::saving(function (self $c) {
            if ($c->isDirty('status')) {
                $approved = $c->status === 'aprobat';
                $c->approved_by = $approved ? auth()->id() : null;
                $c->approved_at = $approved ? now() : null;
            }
        });
    }

    public function isPublishable(): bool
    {
        return $this->status === 'aprobat' && (! $this->review_due_at || $this->review_due_at->isFuture() || $this->review_due_at->isToday());
    }

    public static function publishable(?string $key): ?self
    {
        $c = $key ? self::where('key', $key)->first() : null;

        return $c && $c->isPublishable() ? $c : null;
    }
}
