@props(['disabled' => false])

@php
    $base = 'mt-1.5 block w-full rounded-xl border border-slate-600/90 bg-[#1a1d28] px-4 py-3 text-gray-100 placeholder:text-gray-500 shadow-inner transition focus:border-orange-400 focus:ring-2 focus:ring-orange-400/30 focus:outline-none disabled:opacity-50';
@endphp

<input @disabled($disabled) {{ $attributes->merge(['class' => $base]) }} />
