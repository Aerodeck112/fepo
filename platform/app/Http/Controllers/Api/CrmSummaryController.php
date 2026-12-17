<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Crm\CrmOpportunity;
use Illuminate\Http\Request;

/**
 * Punct de integrare pentru grup (ciot): doar citire, doar numărul de oportunități pe etape.
 * Fără date personale, fără denumiri de clienți, fără valori. Dezactivat implicit.
 */
class CrmSummaryController extends Controller
{
    public function __invoke(Request $request)
    {
        if (! setting('crm.api_enabled', false)) {
            return response()->json(['error' => 'not_found'], 404);
        }
        $hash = (string) setting('crm.api_token_hash', '');
        $token = (string) $request->bearerToken();
        if ($hash === '' || $token === '' || ! hash_equals($hash, hash('sha256', $token))) {
            return response()->json(['error' => 'unauthorized'], 401, ['WWW-Authenticate' => 'Bearer']);
        }
        $counts = CrmOpportunity::query()->selectRaw('stage, count(*) as n')->groupBy('stage')->pluck('n', 'stage');
        $stages = [];
        foreach (CrmOpportunity::STAGES as $key => $label) {
            $stages[] = ['key' => $key, 'label' => $label, 'count' => (int) ($counts[$key] ?? 0)];
        }

        return response()->json(['version' => 1, 'generated_at' => now()->toIso8601String(), 'stages' => $stages], 200, ['Cache-Control' => 'no-store']);
    }
}
