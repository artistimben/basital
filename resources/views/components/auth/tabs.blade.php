@props([
    'active' => 'register',
])

<div class="flex gap-0 border-b border-gray-200">
    @if ($active === 'login')
        <span class="relative flex-1 pb-3 text-center text-sm font-semibold text-gray-900 sm:text-base">
            Giriş yap
            <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full bg-orange-500"></span>
        </span>
        <a href="{{ route('register') }}"
           class="flex-1 pb-3 text-center text-sm font-semibold text-gray-500 transition hover:text-gray-800 sm:text-base">
            Üye ol
        </a>
    @else
        <a href="{{ route('login') }}"
           class="flex-1 pb-3 text-center text-sm font-semibold text-gray-500 transition hover:text-gray-800 sm:text-base">
            Giriş yap
        </a>
        <span class="relative flex-1 pb-3 text-center text-sm font-semibold text-gray-900 sm:text-base">
            Üye ol
            <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full bg-orange-500"></span>
        </span>
    @endif
</div>
