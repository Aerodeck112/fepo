<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** API-ul de sinteză pentru grup: dezactivat implicit, doar citire, doar numărători pe etape. */
class IntegrationController extends CrmController
{
    public function index()
    {
        return view('admin.crm.integration', [
            'enabled' => (bool) setting('crm.api_enabled', false),
            'hasToken' => filled(setting('crm.api_token_hash')),
            'rotatedAt' => setting('crm.api_token_rotated_at'),
        ]);
    }

    public function update(Request $request)
    {
        $d = $request->validate(['action' => 'required|in:enable,disable,token']);
        if ($d['action'] === 'token') {
            $token = 'fepo_'.Str::random(48);
            Setting::put('crm.api_token_hash', hash('sha256', $token));
            Setting::put('crm.api_token_rotated_at', now()->toDateTimeString());
            AuditLog::record('crm.api.cheie_generata');

            // Cheia se arată o singură dată; în baza de date rămâne doar amprenta SHA-256.
            return back()->with('status', 'A fost generată o cheie nouă. Cea veche nu mai este valabilă.')->with('crm_api_token', $token);
        }
        Setting::put('crm.api_enabled', $d['action'] === 'enable');
        AuditLog::record($d['action'] === 'enable' ? 'crm.api.activat' : 'crm.api.dezactivat');

        return back()->with('status', $d['action'] === 'enable' ? 'API-ul de sinteză a fost activat.' : 'API-ul de sinteză a fost dezactivat.');
    }
}
