{{-- Ikon Phosphor. Pemakaian: <x-ikon nama="coffee" :ukuran="24" /> --}}
@props(['nama', 'ukuran' => 24])
@php
    $svg = file_get_contents(resource_path("svg/phosphor/{$nama}.svg"));
    $atribut = $attributes->class('ikon')->merge(['width' => $ukuran, 'height' => $ukuran, 'aria-hidden' => 'true']);
@endphp
{!! preg_replace('/<svg /', '<svg ' . $atribut->toHtml() . ' ', $svg, 1) !!}
