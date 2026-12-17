<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>{{ __('Dezabonare') }} – ARGENTO GROUP</title>
<style nonce="{{ csp_nonce() }}">body{margin:0;font-family:Montserrat,Arial,sans-serif;background:#0F1011;color:#fff;display:grid;place-items:center;min-height:100vh}main{max-width:34rem;padding:2rem}h1{font-family:'Bebas Neue',Arial,sans-serif;letter-spacing:.04em;font-size:2.4rem;margin:0 0 1rem;border-bottom:3px solid #FFC40E;padding-bottom:.4rem}button{background:#FFC40E;color:#0F1011;border:0;padding:.8rem 1.4rem;font-weight:700;cursor:pointer;font-size:1rem}p{line-height:1.6}</style></head>
<body><main>
<h1>ARGENTO GROUP</h1>
@if ($done)
    <p>{{ __('Adresa :email a fost exclusă. Nu veți mai primi mesaje de la noi.', ['email' => $email]) }}</p>
@else
    <p>{{ __('Confirmați că nu mai doriți mesaje de la ARGENTO GROUP la adresa :email.', ['email' => $email]) }}</p>
    <form method="post" action="{{ $action }}"><button type="submit">{{ __('Confirm dezabonarea') }}</button></form>
@endif
</main></body></html>
