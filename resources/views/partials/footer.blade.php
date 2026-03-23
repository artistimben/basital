@php
    $trim = fn ($v) => trim((string) ($v ?? ''));
    $footerTitle = $trim(\App\Models\Setting::get('footer_title', 'Basital.com'));
    $footerCopyright = $trim(\App\Models\Setting::get('footer_copyright', "© 2026 Türkiye'nin Lider Oyuncu Platformu. Tüm Hakları Saklıdır."));
    $footerAddress = $trim(\App\Models\Setting::get('footer_address', ''));
    $footerPhone = $trim(\App\Models\Setting::get('footer_phone', ''));
    $footerEmail = $trim(\App\Models\Setting::get('footer_email', ''));
    $socialFb = $trim(\App\Models\Setting::get('footer_social_facebook', ''));
    $socialIg = $trim(\App\Models\Setting::get('footer_social_instagram', ''));
    $socialTw = $trim(\App\Models\Setting::get('footer_social_twitter', ''));
    $socialYt = $trim(\App\Models\Setting::get('footer_social_youtube', ''));
    $socialLi = $trim(\App\Models\Setting::get('footer_social_linkedin', ''));
    $hasContact = $footerAddress !== '' || $footerPhone !== '' || $footerEmail !== '';
    $hasSocial = $socialFb !== '' || $socialIg !== '' || $socialTw !== '' || $socialYt !== '' || $socialLi !== '';

    $kurumsalJson = \App\Models\Setting::get('footer_links_kurumsal', '');
    $yardimJson = \App\Models\Setting::get('footer_links_yardim', '');
    $footerLinksKurumsal = ($kurumsalJson !== '' && $kurumsalJson !== '[]') ? json_decode($kurumsalJson, true) : [];
    $footerLinksYardim = ($yardimJson !== '' && $yardimJson !== '[]') ? json_decode($yardimJson, true) : [];
    if (!is_array($footerLinksKurumsal)) $footerLinksKurumsal = [];
    if (!is_array($footerLinksYardim)) $footerLinksYardim = [];

    $normalizeItem = function ($item) {
        if (!is_array($item)) return null;
        $url = trim((string) ($item['url'] ?? $item[1] ?? ''));
        $label = trim((string) ($item['label'] ?? $item[0] ?? ''));
        if ($url === '') return null;
        return ['label' => $label !== '' ? $label : $url, 'url' => $url];
    };
    $footerLinksKurumsal = array_values(array_filter(array_map($normalizeItem, $footerLinksKurumsal)));
    $footerLinksYardim = array_values(array_filter(array_map($normalizeItem, $footerLinksYardim)));

    if (empty($footerLinksKurumsal)) {
        $o = fn ($k) => trim((string) \App\Models\Setting::get($k, ''));
        foreach ([
            ['label' => 'Hakkımızda', 'url' => $o('footer_link_about')],
            ['label' => 'İletişim', 'url' => $o('footer_link_contact')],
            ['label' => 'Kariyer', 'url' => $o('footer_link_career')],
            ['label' => 'Gizlilik Politikası', 'url' => $o('footer_link_privacy')],
            ['label' => 'Kullanım Koşulları', 'url' => $o('footer_link_terms')],
            ['label' => 'Mesafeli Satış Sözleşmesi', 'url' => $o('footer_link_terms_sale')],
            ['label' => 'Çerez Politikası', 'url' => $o('footer_link_cookie')],
            ['label' => 'Banka Hesapları', 'url' => $o('footer_link_bank')],
        ] as $i) {
            if ($i['url'] !== '') $footerLinksKurumsal[] = $i;
        }
    }
    if (empty($footerLinksYardim)) {
        $o = fn ($k) => trim((string) \App\Models\Setting::get($k, ''));
        foreach ([
            ['label' => 'Sıkça Sorulan Sorular', 'url' => $o('footer_link_faq')],
            ['label' => 'İade Koşulları', 'url' => $o('footer_link_returns')],
            ['label' => 'Bize Ulaşın', 'url' => $o('footer_link_contact')],
        ] as $i) {
            if ($i['url'] !== '') $footerLinksYardim[] = $i;
        }
    }

    $link = function ($url, $label) {
        if ($url === '') return null;
        $text = trim((string) $label) !== '' ? $label : $url;
        $href = (str_starts_with($url, 'http') || str_starts_with($url, '//')) ? $url : url($url);
        return '<a href="' . e($href) . '" class="text-gray-400 hover:text-gaming-400 transition text-sm">' . e($text) . '</a>';
    };
    $linkLi = function ($url, $label) {
        $a = $link($url, $label);
        return $a ? '<li>' . $a . '</li>' : '';
    };
@endphp
<footer class="bg-gray-900 border-t border-gray-800 mt-16">
    {{-- Üst renkli ayırıcı çubuk (örnek sitelerdeki gibi) --}}
    <div class="h-1 flex">
        <span class="flex-1 bg-orange-500"></span>
        <span class="flex-1 bg-cyan-500"></span>
        <span class="flex-1 bg-gaming-500"></span>
        <span class="flex-1 bg-emerald-500"></span>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
            {{-- Kurumsal --}}
            <div>
                <h4 class="text-sm font-bold text-gaming-400 uppercase tracking-wider mb-4">Kurumsal</h4>
                <ul class="space-y-2.5 text-sm">
                    @foreach($footerLinksKurumsal as $item)
                        {!! $linkLi($item['url'], $item['label'] ?? '') !!}
                    @endforeach
                </ul>
            </div>

            {{-- Hesabım --}}
            <div>
                <h4 class="text-sm font-bold text-gaming-400 uppercase tracking-wider mb-4">Hesabım</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('cart.index') }}" class="text-gray-400 hover:text-gaming-400 transition">Sepetim</a></li>
                    @auth
                        <li><a href="{{ route('account.index') }}" class="text-gray-400 hover:text-gaming-400 transition">Hesabım</a></li>
                        <li><a href="{{ route('account.orders.index') }}" class="text-gray-400 hover:text-gaming-400 transition">Siparişlerim</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-gaming-400 transition">Giriş Yap</a></li>
                    @endauth
                </ul>
            </div>

            {{-- Yardım --}}
            <div>
                <h4 class="text-sm font-bold text-gaming-400 uppercase tracking-wider mb-4">Yardım</h4>
                <ul class="space-y-2.5 text-sm">
                    @foreach($footerLinksYardim as $item)
                        {!! $linkLi($item['url'], $item['label'] ?? '') !!}
                    @endforeach
                </ul>
            </div>

            {{-- İletişim + Marka --}}
            <div>
                <div class="mb-4">
                    <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-gaming-500 to-pink-500">{{ $footerTitle }}</span>
                    <p class="text-gray-500 text-xs mt-1">Türkiye'nin Lider Oyuncu Ekipmanları ve PC Toplama Platformu</p>
                </div>
                @if($footerPhone !== '')
                    <p class="text-sm text-gray-400 mt-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gaming-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <a href="tel:{{ preg_replace('/\s+/', '', $footerPhone) }}" class="hover:text-gaming-400 transition font-medium">{{ $footerPhone }}</a>
                    </p>
                @endif
                @if($footerEmail !== '')
                    <p class="text-sm text-gray-400 mt-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gaming-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <a href="mailto:{{ $footerEmail }}" class="hover:text-gaming-400 transition">{{ $footerEmail }}</a>
                    </p>
                @endif
                @if($footerAddress !== '')
                    <p class="text-sm text-gray-400 mt-2 flex items-start gap-2">
                        <svg class="w-4 h-4 text-gaming-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>{{ $footerAddress }}</span>
                    </p>
                @endif
                @if($hasSocial)
                    <div class="flex flex-wrap gap-3 mt-4">
                        @if($socialFb !== '')<a href="{{ $socialFb }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-700 hover:bg-gaming-500 flex items-center justify-center text-gray-300 hover:text-white transition" aria-label="Facebook"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>@endif
                        @if($socialIg !== '')<a href="{{ $socialIg }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-700 hover:bg-gaming-500 flex items-center justify-center text-gray-300 hover:text-white transition" aria-label="Instagram"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>@endif
                        @if($socialTw !== '')<a href="{{ $socialTw }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-700 hover:bg-gaming-500 flex items-center justify-center text-gray-300 hover:text-white transition" aria-label="X (Twitter)"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>@endif
                        @if($socialYt !== '')<a href="{{ $socialYt }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-700 hover:bg-gaming-500 flex items-center justify-center text-gray-300 hover:text-white transition" aria-label="YouTube"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>@endif
                        @if($socialLi !== '')<a href="{{ $socialLi }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-700 hover:bg-gaming-500 flex items-center justify-center text-gray-300 hover:text-white transition" aria-label="LinkedIn"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>@endif
                    </div>
                @endif
            </div>
        </div>

        {{-- Alt çizgi + Copyright --}}
        <div class="mt-10 pt-8 border-t border-gray-800 text-center">
            <p class="text-gray-500 text-sm">{{ $footerCopyright }}</p>
        </div>
    </div>
</footer>
