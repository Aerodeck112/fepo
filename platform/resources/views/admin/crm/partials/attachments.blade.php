{{-- Atașamente private. Variabile: $subject --}}
@php $canManage = auth()->user()->can_('crm.manage'); $sid = $subject->crmKey().'-'.$subject->getKey(); @endphp
<div class="panel" id="atasamente"><h2>Atașamente ({{ $subject->attachments->count() }})</h2>
    @if ($subject->attachments->isEmpty())<p class="muted">Niciun fișier atașat.</p>
    @elseif (! $canManage)<p class="muted">{{ $subject->attachments->count() }} fișier(e). Nu aveți permisiunea de a le descărca.</p>
    @else
    <ul class="files">@foreach ($subject->attachments as $f)
        <li><a href="{{ route('admin.crm.attachments.download', $f) }}">{{ $f->original_name }}</a>
            <span class="small muted">({{ number_format($f->size / 1048576, 2, ',', '') }} MB, {{ $f->created_at->format('d.m.Y') }}{{ $f->uploader ? ', '.$f->uploader->name : '' }})</span>
            @if (in_array($f->mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true)) – <a href="{{ route('admin.crm.attachments.download', $f) }}?view=1" target="_blank" rel="noopener">vizualizează</a>@endif
            <form method="post" action="{{ route('admin.crm.attachments.destroy', $f) }}" data-confirm="Ștergeți definitiv fișierul „{{ $f->original_name }}”?" style="display:inline">@csrf @method('DELETE')<button class="link-btn link-btn--danger small" type="submit">șterge</button></form></li>
    @endforeach</ul>
    @endif
    @if ($canManage)
    <form method="post" action="{{ route('admin.crm.attachments.store') }}" enctype="multipart/form-data" class="crm-inline-form">@csrf
        <input type="hidden" name="subject_type" value="{{ $subject->crmKey() }}"><input type="hidden" name="subject_id" value="{{ $subject->getKey() }}">
        <div class="field"><label for="file-{{ $sid }}">Fișier nou</label><input class="input" type="file" id="file-{{ $sid }}" name="file" required accept=".{{ implode(',.', config('fepo.uploads.quote_extensions')) }}">
            <p class="hint">{{ strtoupper(implode(', ', config('fepo.uploads.quote_extensions'))) }}, cel mult {{ round(config('fepo.uploads.quote_max_kb') / 1024) }} MB. Fișierele sunt private și se descarcă doar din panou.</p></div>
        <button class="btn btn--line btn--sm" type="submit">Atașează</button>
    </form>
    @endif
</div>
