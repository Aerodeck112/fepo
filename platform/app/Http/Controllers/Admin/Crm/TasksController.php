<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\Concerns;
use App\Models\Crm\CrmNotification;
use App\Models\Crm\CrmTask;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TasksController extends CrmController
{
    public function index(Request $request)
    {
        $scope = $request->query('scope', 'mine') === 'all' ? 'all' : 'mine';
        $state = in_array($request->query('state'), ['open', 'done', 'all'], true) ? $request->query('state') : 'open';
        $q = CrmTask::query()->with(['assignee', 'subject'])->orderByRaw('done_at is not null')->orderByRaw('due_at is null')->orderBy('due_at')->orderByDesc('id');
        if ($scope === 'mine') {
            $q->where('assignee_id', $request->user()->id);
        }
        if ($state !== 'all') {
            $state === 'open' ? $q->whereNull('done_at') : $q->whereNotNull('done_at');
        }

        return view('admin.crm.tasks.index', ['items' => $q->paginate(40)->withQueryString(), 'scope' => $scope, 'state' => $state, 'users' => $this->staff()]);
    }

    public function store(Request $request)
    {
        $subject = $this->subject($request, false);
        $d = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:4000',
            'assignee_id' => $this->staffRule(),
            'due_at' => 'nullable|date',
            'priority' => ['nullable', Rule::in(array_keys(Concerns::PRIORITIES))],
        ]);
        $task = CrmTask::create([
            'subject_type' => $subject?->getMorphClass(), 'subject_id' => $subject?->getKey(),
            'title' => $d['title'], 'description' => $d['description'] ?? null,
            'assignee_id' => $d['assignee_id'] ?? $request->user()->id, 'due_at' => $d['due_at'] ?? null,
            'priority' => $d['priority'] ?? 'normala', 'created_by' => $request->user()->id,
        ]);
        AuditLog::record('crm.sarcina.creata', $task, ['titlu' => $task->title]);
        if ($task->assignee_id !== $request->user()->id) {
            CrmNotification::notify($task->assignee_id, 'sarcina', 'Sarcină nouă: '.$task->title, $subject?->crmUrl() ?? route('admin.crm.tasks.index', [], false));
        }

        return back()->with('status', 'Sarcina a fost adăugată.');
    }

    public function complete(Request $request, CrmTask $task)
    {
        $done = ! $request->boolean('reopen');
        $task->update(['done_at' => $done ? now() : null]);
        AuditLog::record($done ? 'crm.sarcina.finalizata' : 'crm.sarcina.redeschisa', $task);
        if ($done && $task->created_by && $task->created_by !== $request->user()->id) {
            CrmNotification::notify($task->created_by, 'sarcina', 'Sarcină finalizată: '.$task->title, $task->subject?->crmUrl() ?? route('admin.crm.tasks.index', [], false));
        }

        return back()->with('status', $done ? 'Sarcina a fost finalizată.' : 'Sarcina a fost redeschisă.');
    }

    public function destroy(CrmTask $task)
    {
        AuditLog::record('crm.sarcina.stearsa', $task, ['titlu' => $task->title]);
        $task->delete();

        return back()->with('status', 'Sarcina a fost ștearsă.');
    }
}
