{{-- Tabel compact de oportunități. Variabile: $rows --}}
@if ($rows->isEmpty())<p class="muted">Nicio oportunitate.</p>@else
<div class="table-wrap"><table class="t"><thead><tr><th>Oportunitate</th><th>Etapă</th><th>Responsabil</th><th>Termen</th></tr></thead><tbody>
@foreach ($rows as $o)
<tr><td><a href="{{ route('admin.crm.opportunities.show', $o) }}"><strong>{{ $o->title }}</strong></a></td>
    <td><span class="tag stage stage--{{ $o->stage }}">{{ $o->stageLabel() }}</span></td>
    <td class="small">{{ $o->assignee?->name ?? '—' }}</td>
    <td class="small">{{ $o->due_date?->format('d.m.Y') ?? '—' }}</td></tr>
@endforeach
</tbody></table></div>
@endif
