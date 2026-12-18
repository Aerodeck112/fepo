<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Module moștenite din platforma de grup care nu fac parte din livrarea FEPO (prospectare, calculator de oferte).
 * Rămân în cod, dar sunt oprite din config/fepo.php → modules; cât timp sunt oprite, adresele lor răspund 404.
 */
class ModuleEnabled
{
    public function handle(Request $request, Closure $next, string $module)
    {
        abort_unless((bool) config('fepo.modules.'.$module, false), 404);

        return $next($request);
    }
}
