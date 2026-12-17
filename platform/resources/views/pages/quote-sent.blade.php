@extends('layouts.site')
@push('head')
    @vite('resources/css/rfq.css')
@endpush
@section('content')
    @php $isContact = ($kind ?? 'oferta') === 'contact'; @endphp
    @include('partials.page-head', ['title' => $ref ? ($isContact ? __('Mesajul a fost înregistrat') : __('Cererea a fost înregistrată')) : __('Cerere de ofertă'), 'lead' => null, 'crumbs' => [[__('Cerere de ofertă'), page_url('solicita-oferta')], [__('Confirmare'), null]]])
    <section class="rfq rfq--done">
        <div class="rfq__wrap rfq__wrap--narrow">
            {{-- data-rfq-track există doar la prima afișare (flash de sesiune): o reîncărcare nu mai emite evenimentul --}}
            <div class="rfq__sheet rfq-done" @if (! empty($track)) data-rfq-track="{{ json_encode($track) }}" @endif>
                @if ($ref)
                    <p class="rfq-kicker">{{ $isContact ? __('Mesaj înregistrat') : __('Cerere de ofertă înregistrată') }}</p>
                    <p class="rfq-done__label" id="rfq-ref-label">{{ $isContact ? __('Numărul mesajului dumneavoastră') : __('Numărul cererii dumneavoastră (RFQ)') }}</p>
                    <p class="rfq-done__ref" data-lead-ref="{{ $kind }}" aria-labelledby="rfq-ref-label">{{ $ref }}</p>
                    <p>{{ $isContact ? __('Am salvat mesajul dumneavoastră.') : __('Am salvat cererea și fișierele atașate.') }} @if ($mailQueued){{ __('Veți primi și o confirmare pe email.') }}@endif</p>
                    <h2 class="rfq-done__h">{{ __('Ce urmează') }}</h2>
                    @if ($isContact)
                        <ol class="rfq-next rfq-next--light">
                            <li><strong>{{ __('Mesajul ajunge la echipa FEPO') }}</strong><span>{{ __('Îl citește persoana care vă poate răspunde.') }}</span></li>
                            <li><strong>{{ __('Vă răspundem pe email sau telefonic') }}</strong><span>{{ __('La datele de contact pe care ni le-ați lăsat.') }}</span></li>
                        </ol>
                    @else
                        <ol class="rfq-next rfq-next--light">
                            <li><strong>{{ __('Cererea ajunge la departamentul comercial') }}</strong><span>{{ __('Datele tehnice și documentația sunt analizate de un inginer.') }}</span></li>
                            <li><strong>{{ __('Vă contactăm pentru clarificări') }}</strong><span>{{ __('Dacă lipsesc date sau, după caz, pentru acordul de confidențialitate (NDA).') }}</span></li>
                            <li><strong>{{ __('Primiți oferta') }}</strong><span>{{ __('Întocmită pe baza analizei tehnice a cererii.') }}</span></li>
                        </ol>
                    @endif
                    <p class="rfq-note">{{ __('Păstrați numărul pentru orice discuție despre această solicitare.') }}</p>
                    <div class="rfq-submit"><a class="rfq-btn rfq-btn--ghost" href="{{ lurl('/') }}">{{ __('Înapoi la pagina principală') }}</a></div>
                @else
                    <p>{{ __('Confirmarea a fost afișată deja. Dacă ați trimis o cerere, numărul ei se află în emailul de confirmare.') }}</p>
                    <div class="rfq-submit"><a class="rfq-btn rfq-btn--primary" href="{{ page_url('solicita-oferta') }}">{{ __('Trimite o cerere nouă') }}</a></div>
                @endif
            </div>
        </div>
    </section>
@endsection
