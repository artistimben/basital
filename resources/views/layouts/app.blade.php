<!DOCTYPE html>
<html lang="tr" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @include('partials.favicon')

        <title>@yield('title', 'basital.com')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            gaming: { 400: '#a78bfa', 500: '#8b5cf6', 600: '#7c3aed', 900: '#4c1d95' }
                        }
                    }
                }
            }
        </script>
        <style>
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-900 text-white">
        @include('partials.header')

        <!-- Flash Mesajları -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-green-700 text-white px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-red-700 text-white px-4 py-3 rounded-lg text-sm">{{ session('error') }}</div>
            </div>
        @endif

        <!-- Sayfa İçeriği -->
        <main>
            @isset($slot)
                {{ $slot }}
            @endisset
            @yield('content')
        </main>

        @include('partials.footer')
        @stack('scripts')
    </body>
</html>
