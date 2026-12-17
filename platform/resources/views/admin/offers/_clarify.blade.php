<form class="panel" method="post" action="{{ route('admin.quotes.clarify', $q) }}">@csrf
    <h2>Cere clarificări</h2>
    <p class="small muted">Emailul pleacă în limba clientului ({{ strtoupper($q->locale) }}). Întrebările bifate sunt propuse după ce lipsește din cerere{{ isset($o) ? ' și din calcul' : '' }}.</p>
    @foreach (\App\Services\Offers\Clarifications::QUESTIONS as $k => $text)
        <label class="check small"><input type="checkbox" name="questions[]" value="{{ $k }}" @checked(in_array($k, $suggested, true))> <span>{{ $text }}</span></label>
    @endforeach
    <div class="field" style="margin-top:.6rem"><label for="clar-text">Întrebare suplimentară (scrieți-o în limba clientului)</label><textarea class="textarea" id="clar-text" name="text" rows="2" maxlength="2000"></textarea></div>
    <button class="btn btn--line btn--sm" type="submit">Trimite cererea de clarificare</button>
</form>
