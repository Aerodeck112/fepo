<?php

namespace App\Models\Crm;

/** Model atașat unui subiect CRM (activitate, sarcină, atașament). Cheile scurte vin din morphMap (AppServiceProvider). */
trait HasCrmSubject
{
    public function subject()
    {
        return $this->morphTo();
    }
}
