<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmOpportunity;
use App\Models\Crm\CrmProject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectsController extends CrmController
{
    public function index(Request $request)
    {
        $q = CrmProject::query()->with(['company', 'opportunity'])->latest();
        if ($s = $request->query('status')) {
            $s === 'active' ? $q->whereIn('status', CrmProject::ACTIVE) : $q->where('status', $s);
        }
        if ($term = trim((string) $request->query('q'))) {
            $like = $this->like($term);
            $q->where(fn ($w) => $w->where('title', 'like', $like)->orWhereHas('company', fn ($c) => $c->where('name', 'like', $like)));
        }

        return view('admin.crm.projects.index', ['items' => $q->paginate(30)->withQueryString(), 'companies' => CrmCompany::orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'nullable|integer|exists:crm_companies,id',
            'opportunity_id' => 'nullable|integer|exists:crm_opportunities,id',
        ]);
        if (! empty($d['opportunity_id'])) {
            $o = CrmOpportunity::findOrFail($d['opportunity_id']);
            $this->authorizeRecord($request, $o);
            $d['company_id'] = $d['company_id'] ?? $o->company_id;
        }
        $p = CrmProject::create($d + ['status' => 'planificat']);
        $p->log('sistem', 'Proiect creat manual.');
        AuditLog::record('crm.proiect.creat', $p, ['titlu' => $p->title]);

        return redirect()->route('admin.crm.projects.show', $p)->with('status', 'Proiectul a fost creat.');
    }

    public function show(CrmProject $project)
    {
        return view('admin.crm.projects.show', [
            'p' => $project->load(['company', 'opportunity', 'activities.user', 'tasks.assignee', 'attachments.uploader']),
            'users' => $this->staff(),
        ]);
    }

    public function update(Request $request, CrmProject $project)
    {
        $d = $request->validate([
            'title' => 'required|string|max:255',
            'status' => ['required', Rule::in(array_keys(CrmProject::STATUSES))],
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'notes' => 'nullable|string|max:10000',
        ], ['end_date.after_or_equal' => 'Data de sfârșit nu poate fi înaintea datei de început.']);
        $from = $project->statusLabel();
        $project->update($d);
        if ($project->wasChanged('status')) {
            $project->log('sistem', 'Stare: '.$from.' → '.$project->statusLabel().'.');
        }
        AuditLog::record('crm.proiect.modificat', $project, ['campuri' => array_keys($project->getChanges())]);

        return back()->with('status', 'Proiectul a fost actualizat.');
    }
}
