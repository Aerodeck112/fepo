@props(['name', 'dark' => false, 'decorative' => false])
{{-- Ilustrație tehnică animată (SVG inline). Animația rulează doar cât ilustrația e vizibilă (clasa is-playing, din motion.js)
     și niciodată în modul cu mișcare redusă; fără JavaScript rămâne imaginea statică, completă. --}}
@php
    $labels = [
        'cnc-lathe' => __('Ilustrație: strunjire CNC – cuțitul avansează de-a lungul piesei care se rotește'),
        'cnc-mill' => __('Ilustrație: frezare CNC – freza parcurge buzunarul piesei după traiectoria programată'),
        'edm-wire' => __('Ilustrație: electroeroziune cu fir – firul taie conturul piesei prin descărcări electrice'),
        'edm-sinker' => __('Ilustrație: electroeroziune cu electrod – electrodul pătrunde în piesă, în lichid dielectric'),
        'strip-layout' => __('Ilustrație: dispunerea piesei în bandă – stațiile ștanței progresive, de la pilotare la separare'),
        'drawing' => __('Ilustrație: desen tehnic cotat al unei piese'),
        'corner-bracket' => __('Ilustrație: colțar metalic fixat cu șuruburi în îmbinarea dintre un stâlp și o grindă din lemn'),
        'laser-stamp' => __('Ilustrație: în stânga, capul laser parcurge conturul piesei; în dreapta, presa ștanțează banda la fiecare cursă'),
        'cost-curve' => __('Ilustrație: costul pe piesă scade cu volumul la ștanțare și rămâne constant fără ștanță; curbele se intersectează la volumul de echilibru'),
        'zinc-layer' => __('Ilustrație: secțiune prin piesa zincată – oțel, strat de zinc, pasivare și etanșare'),
    ];
    $uid = 'il'.substr(md5($name.microtime()), 0, 6);
@endphp
<figure {{ $attributes->class(['illus', 'illus--'.$name, 'illus--dark' => $dark]) }} data-anim>
    @include('illus.'.$name, ['uid' => $uid, 'label' => $decorative ? null : ($labels[$name] ?? null)])
</figure>
