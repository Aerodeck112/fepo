<?php

namespace App\Models\Concerns;

/**
 * Texte traductibile într-o coloană JSON `i18n`: {"ro": {"title": …}, "en": {…}}.
 * Nu există fallback tăcut spre altă limbă: o traducere lipsă înseamnă că entitatea
 * nu este disponibilă în acea limbă (nu publicăm pagini pe jumătate traduse).
 */
trait HasI18n
{
    public function tr(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $v = $this->i18n[$locale][$field] ?? null;

        return is_string($v) && trim($v) !== '' ? $v : null;
    }

    /** Valoare structurată (listă, obiect) dintr-o limbă. */
    public function trData(string $field, ?string $locale = null): mixed
    {
        return $this->i18n[$locale ?? app()->getLocale()][$field] ?? null;
    }

    public function availableIn(string $locale, array $required = ['title']): bool
    {
        foreach ($required as $f) {
            if ($this->tr($f, $locale) === null) {
                return false;
            }
        }

        return true;
    }
}
