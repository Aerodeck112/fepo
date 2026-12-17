{{-- Sarcini legate de o înregistrare. Variabile: $subject, $users --}}
@php $canManage = auth()->user()->can_('crm.manage'); $sid = $subject->crmKey().'-'.$subject->getKey(); @endphp
<div class="panel" id="sarcini"><h2>Sarcini</h2>
    @forelse ($subject->tasks as $t)
        <div class="task {{ $t->done_at ? 'task--done' : '' }}">
            <div><strong>{{ $t->title }}</strong>
                <p class="small muted">{{ $t->assignee?->name ?? 'Nealocată' }}@if ($t->due_at) · termen {{ $t->due_at->format('d.m.Y H:i') }}@endif
                @if ($t->done_at) · <span class="tag tag--ok">finalizată</span>@elseif ($t->isOverdue()) · <span class="tag tag--err">întârziată</span>@endif</p>
                @if ($t->description)<p class="small pre">{{ $t->description }}</p>@endif
            </div>
            @if ($canManage)
            <form method="post" action="{{ route('admin.crm.tasks.complete', $t) }}">@csrf @if ($t->done_at)<input type="hidden" name="reopen" value="1">@endif
                <button class="btn btn--line btn--sm" type="submit">{{ $t->done_at ? 'Redeschide' : 'Finalizează' }}</button></form>
            @endif
        </div>
    @empty
        <p class="muted">Nicio sarcină.</p>
    @endforelse
    @if ($canManage)
    <details class="crm-details"><summary>Adaugă sarcină</summary>
    <form method="post" action="{{ route('admin.crm.tasks.store') }}">@csrf
        <input type="hidden" name="subject_type" value="{{ $subject->crmKey() }}"><input type="hidden" name="subject_id" value="{{ $subject->getKey() }}">
        <div class="field"><label for="task-title-{{ $sid }}">Ce este de făcut</label><input class="input" id="task-title-{{ $sid }}" name="title" required maxlength="255"></div>
        <div class="field"><label for="task-desc-{{ $sid }}">Detalii (opțional)</label><textarea class="textarea" id="task-desc-{{ $sid }}" name="description" rows="2" maxlength="4000"></textarea></div>
        <div class="field"><label for="task-who-{{ $sid }}">Responsabil</label><select class="select" id="task-who-{{ $sid }}" name="assignee_id">@foreach ($users as $u)<option value="{{ $u->id }}" @selected($u->id === auth()->id())>{{ $u->name }}</option>@endforeach</select></div>
        <div class="grid-2">
            <div class="field"><label for="task-due-{{ $sid }}">Termen</label><input class="input" type="datetime-local" id="task-due-{{ $sid }}" name="due_at"></div>
            <div class="field"><label for="task-prio-{{ $sid }}">Prioritate</label><select class="select" id="task-prio-{{ $sid }}" name="priority">@foreach (\App\Models\Crm\Concerns::PRIORITIES as $k => $l)<option value="{{ $k }}" @selected($k === 'normala')>{{ $l }}</option>@endforeach</select></div>
        </div>
        <button class="btn btn--line btn--sm" type="submit">Adaugă sarcina</button>
    </form></details>
    @endif
</div>
