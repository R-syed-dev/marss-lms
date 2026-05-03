@php
    $maxHeight = $maxHeight ?? 40;
    $class = trim($class ?? '');
    $alt = $alt ?? 'MARSS';
@endphp
<img
    src="{{ asset('img/MARSS-Logo-Temp.jpg') }}"
    alt="{{ $alt }}"
    @if($class !== '') class="{{ $class }}" @endif
    style="width: auto; max-height: {{ $maxHeight }}px; height: auto; object-fit: contain;"
>
