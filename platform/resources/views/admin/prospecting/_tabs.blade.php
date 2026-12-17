<nav class="btn-row" aria-label="Prospectare" style="margin-bottom:1.25rem">
@foreach ([['admin.prospects.index', 'Firme identificate'], ['admin.prospects.searches', 'Căutări'], ['admin.campaigns.index', 'Campanii'], ['admin.prospects.suppressions', 'Listă de excludere'], ['admin.prospects.rules', 'Reguli de contact']] as [$r, $l])
    <a class="btn btn--sm {{ request()->routeIs($r) ? 'btn--dark' : 'btn--line' }}" href="{{ route($r) }}" @if (request()->routeIs($r)) aria-current="page" @endif>{{ $l }}</a>
@endforeach
</nav>
@unless (\App\Services\Prospecting\Outreach::realSending())
<div class="alert alert--warn">Trimiterea reală este <strong>dezactivată</strong>. Campaniile rulează în simulare: fiecare verificare se face, dar niciun mesaj nu pleacă. Activarea cere mediu de producție, <code>OUTREACH_REAL_SENDING=true</code> pe server și bifa din Setări › Prospectare.</div>
@endunless
