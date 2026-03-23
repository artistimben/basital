@php
    $alt = config('app.name', 'basital.com');
@endphp

<img src="{{ asset('images/site-logo.png') }}" alt="{{ $alt }}"
     {{ $attributes->merge(['class' => 'h-auto w-auto object-contain']) }}
     width="120" height="120" decoding="async" />
