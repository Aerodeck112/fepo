<?php

namespace App\Support;

use App\Models\Claim;

/**
 * Afișarea afirmațiilor din registru. Public apare doar o afirmație aprobată, cu revizia neexpirată.
 * Pe staging, cu setarea „claims.preview”, se pot vedea și cele nevalidate, marcate vizibil ca atare;
 * în producție (APP_ENV=production) previzualizarea este ignorată.
 */
class Claims
{
    public static function preview(): bool
    {
        return ! app()->environment('production') && (bool) setting('claims.preview', false);
    }

    /** @return array{claim: Claim, pending: bool}|null */
    public static function show(string $key): ?array
    {
        $c = Claim::where('key', $key)->first(); // fără cache static: aprobarea sau expirarea se văd imediat
        if (! $c || $c->status === 'respins') {
            return null;
        }
        if ($c->isPublishable()) {
            return ['claim' => $c, 'pending' => false];
        }

        return self::preview() ? ['claim' => $c, 'pending' => true] : null;
    }
}
