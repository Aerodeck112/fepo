<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\CrmOpportunity;
use App\Services\Crm\Pipeline;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Note interne și comunicare consemnată (apel, email, întâlnire) pe orice înregistrare CRM. */
class ActivitiesController extends CrmController
{
    public function store(Request $request, Pipeline $pipeline)
    {
        $subject = $this->subject($request);
        $d = $request->validate([
            'type' => ['required', Rule::in(CrmActivity::MANUAL)],
            'body' => 'required|string|max:6000',
            'happened_at' => 'nullable|date|before_or_equal:now',
        ], ['happened_at.before_or_equal' => 'Data activității nu poate fi în viitor.']);
        $a = $subject->activities()->create(['type' => $d['type'], 'body' => $d['body'], 'user_id' => $request->user()->id, 'happened_at' => $d['happened_at'] ?? now()]);
        if ($subject instanceof CrmOpportunity) {
            $pipeline->touched($subject, $d['type']);
        }
        AuditLog::record('crm.activitate.adaugata', $a, ['tip' => $d['type'], 'subiect' => $subject->crmKey().'#'.$subject->getKey()]);

        return back()->with('status', 'Activitatea a fost adăugată.');
    }
}
