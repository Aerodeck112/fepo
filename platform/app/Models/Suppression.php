<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suppression extends Model
{
    protected $table = 'suppressions';

    protected $guarded = ['id'];

    public const REASONS = ['opozitie' => 'Opoziție', 'dezabonare' => 'Dezabonare', 'bounce' => 'Adresă invalidă (bounce)', 'manual' => 'Excludere manuală'];

    /** Adresa sau domeniul ei sunt pe lista de excludere. */
    public static function blocks(?string $email): ?self
    {
        if (! $email) {
            return null;
        }
        $email = strtolower(trim($email));
        $domain = substr(strrchr($email, '@') ?: '', 1);

        return self::where('email', $email)->orWhere(fn ($q) => $q->whereNotNull('domain')->where('domain', $domain))->first();
    }
}
