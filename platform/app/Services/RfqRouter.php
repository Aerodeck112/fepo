<?php

namespace App\Services;

use App\Models\Company;
use App\Models\RfqRoute;
use App\Models\Technology;

/**
 * Decide compania și responsabilul unei cereri.
 * Ordinea: tehnologie + țară de livrare > tehnologie > țară > ruta implicită; apoi prioritatea (mică = prima).
 * Țara de livrare e independentă de limba paginii (un cumpărător din Austria poate scrie în engleză și livra în Ungaria).
 */
class RfqRouter
{
    public function resolve(?Technology $technology, ?string $deliveryCountry): ?RfqRoute
    {
        $country = $deliveryCountry ? strtoupper($deliveryCountry) : null;

        return RfqRoute::with(['company', 'user'])
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('technology_id')->when($technology, fn ($q) => $q->orWhere('technology_id', $technology->id)))
            ->where(fn ($q) => $q->whereNull('delivery_country')->when($country, fn ($q) => $q->orWhere('delivery_country', $country)))
            ->get()
            ->sortBy(fn (RfqRoute $r) => [
                ($technology && $r->technology_id === $technology->id) ? 0 : 1,
                ($country && $r->delivery_country === $country) ? 0 : 1,
                $r->priority,
                $r->id,
            ])
            ->first();
    }

    /** Companiile implicate: cea responsabilă plus executanții tehnologiei și ai finisajului cerut. */
    public function involved(?RfqRoute $route, ?Technology $technology, ?Technology $finish): array
    {
        $ids = [];
        if ($route) {
            $ids[$route->company_id] = 'principal';
        }
        foreach ([$technology, $finish] as $t) {
            foreach ($t?->companies ?? [] as $c) {
                $ids[$c->id] ??= 'implicat';
            }
        }

        return $ids;
    }
}
