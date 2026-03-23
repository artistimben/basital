<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @include('partials.favicon')

        <title>basital.com — Giriş</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|outfit:600,700&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN because npm is unavailable -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-['DM_Sans',ui-sans-serif,system-ui,sans-serif] text-gray-900 antialiased">
        <div @class([
            'min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 pb-10 px-4',
            'bg-gradient-to-br from-slate-100 via-orange-50/35 to-violet-100/40' => $wide,
            'bg-gray-100 dark:bg-gray-900' => ! $wide,
        ])>
            <div class="shrink-0">
                <a href="/" class="inline-flex rounded-2xl ring-1 ring-gray-200/80 bg-white/80 p-2 shadow-sm backdrop-blur-sm">
                    <x-application-logo class="h-14 w-auto max-w-[7rem] sm:h-16 sm:max-w-[8rem]" />
                </a>
            </div>

            <div @class([
                'w-full mt-6',
                'max-w-5xl px-5 sm:px-8 lg:px-10 py-8 sm:py-10 bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden' => $wide,
                'sm:max-w-md px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg' => ! $wide,
            ])>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
