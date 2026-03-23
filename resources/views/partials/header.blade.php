{{-- Üst menü: görseldeki iki sütunlu kategori yapısı --}}
<header class="sticky top-0 z-50 bg-gray-800 border-b border-gray-700">
    {{-- 1. Üst yardımcı bar (sadece admin'den öğe eklenmişse göster) --}}
    @if(count($topBarItems ?? []) > 0)
    <div class="bg-gray-700/60 border-b border-gray-600/50">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-5 lg:px-6">
            <div class="flex flex-wrap items-center justify-end gap-x-1 py-2 text-xs text-gray-400">
                @foreach($topBarItems as $item)
                    <a href="{{ $item->display_url }}"
                       @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif
                       class="hover:text-gaming-400 transition px-2 {{ $item->css_class ?? '' }}">
                        {{ $item->display_title }}
                    </a>
                    @if(!$loop->last)
                        <span class="text-gray-600">|</span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- 2. Ana header: logo + arama + hesap/sepet --}}
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-5 lg:px-6 py-4">
        <div class="flex items-center gap-4 md:gap-6">
            <a href="/" class="flex-shrink-0 flex items-center gap-2" aria-label="basital.com — Ana sayfa">
                <img src="{{ asset('images/site-logo.png') }}" alt="" width="48" height="48" class="h-10 w-auto md:h-11 object-contain rounded-md" decoding="async" />
                <span class="text-lg md:text-xl font-semibold text-white tracking-tight">basital.com</span>
            </a>

            <form action="{{ route('products.index') }}" method="get" class="flex-1 max-w-2xl mx-4 hidden sm:block">
                <div class="relative rounded-lg border border-gray-600 bg-gray-900 focus-within:border-gaming-500 transition">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Ürün, kategori veya marka ara"
                           class="w-full bg-transparent pl-10 pr-4 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none rounded-lg">
                </div>
            </form>

            <div class="flex items-center gap-2 md:gap-4 flex-shrink-0">
                {{-- Hesap kutusu --}}
                <div class="rounded-lg border border-gray-600 bg-gray-900/50 px-3 py-2 min-w-0">
                    @auth
                        <a href="/dashboard" class="flex items-center gap-2 text-gray-300 hover:text-white transition">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="hidden md:inline text-sm">Hesabım</span>
                            <span class="text-xs text-gray-500 truncate max-w-16">{{ Str::limit(auth()->user()->name, 12) }}</span>
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="/admin" class="ml-2 text-xs text-gaming-400 hover:text-gaming-300">Yönetim</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-2 text-gray-300 hover:text-white transition">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="text-sm">Giriş Yap</span>
                        </a>
                    @endauth
                </div>

                {{-- Sepet kutusu --}}
                <a href="{{ route('cart.index') }}" class="flex items-center gap-2 rounded-lg border border-gray-600 bg-gray-900/50 px-3 py-2 text-gray-300 hover:text-white hover:border-gray-500 transition">
                    <span class="relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        @if(isset($cartCount) && $cartCount > 0)
                            <span class="absolute -top-2 -right-2 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                        @endif
                    </span>
                    <span class="hidden md:inline text-sm">Sepetim</span>
                </a>

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-gray-500 hover:text-red-400 transition">Çıkış</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="text-sm text-gaming-400 hover:text-gaming-300 hidden md:inline">Kayıt Ol</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- 3. Renkli şerit + kategori satırı (Kategoriler dropdown veya admin menü öğeleri) --}}
    @if(count($categoryBarItems ?? []) > 0 || count($rootCategories ?? []) > 0)
    <div class="border-t border-gray-700">
        <div class="h-1.5 w-full bg-gradient-to-r from-orange-500 via-sky-400 via-purple-500 to-emerald-500"></div>
        <div class="bg-gray-800/80 relative z-[60]">
            <div class="max-w-screen-2xl mx-auto px-4 sm:px-5 lg:px-6 py-2">
                <div class="flex flex-wrap items-center gap-x-1 gap-y-1">
                    {{-- Kategoriler: görseldeki iki sütunlu yapı (sol: ana liste, sağ: alt kategoriler grid) --}}
                    @if(count($rootCategories ?? []) > 0)
                    <div class="relative group flex-shrink-0">
                        <button type="button" class="px-3 py-1.5 rounded text-sm font-bold bg-clip-text text-transparent bg-gradient-to-r from-gaming-500 to-pink-500 hover:opacity-90 hover:bg-gray-700/50 transition flex items-center gap-1 [&>svg]:text-gray-400 [&>svg]:flex-shrink-0">
                            Kategoriler
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="cat-mega absolute left-0 top-full mt-0.5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-[100] flex rounded-xl shadow-2xl border border-gray-600 bg-gray-800 min-w-[640px] max-w-[95vw]" id="cat-mega-dropdown">
                            {{-- Sol sütun: ana kategoriler (sabit genişlik, kaydırılabilir) --}}
                            <div class="cat-mega-left w-60 flex-shrink-0 border-r border-gray-600 bg-gray-800/95 rounded-l-xl overflow-y-auto py-2" style="max-height: 70vh;">
                                @foreach($rootCategories as $root)
                                    @if($root->children->isEmpty())
                                        <a href="{{ route('products.category', $root->slug) }}" class="cat-mega-row flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-700 hover:text-white transition" data-cat-id="{{ $root->id }}">
                                            <span class="w-9 h-9 rounded-full bg-gray-700 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                                @if($root->menu_image_url)<img src="{{ $root->menu_image_url }}" alt="" class="w-full h-full object-cover" onerror="this.style.display='none';this.nextElementSibling?.classList.remove('hidden')"><span class="text-sm font-medium text-gray-500 hidden">{{ Str::limit($root->name, 1) }}</span>@else<span class="text-sm font-medium text-gray-500">{{ Str::limit($root->name, 1) }}</span>@endif
                                            </span>
                                            <span class="flex-1 min-w-0 text-left">{{ $root->name }}</span>
                                        </a>
                                    @else
                                        <div class="cat-mega-row flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-700 hover:text-white transition cursor-pointer" data-cat-id="{{ $root->id }}">
                                            <span class="w-9 h-9 rounded-full bg-gray-700 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                                @if($root->menu_image_url)<img src="{{ $root->menu_image_url }}" alt="" class="w-full h-full object-cover" onerror="this.style.display='none';this.nextElementSibling?.classList.remove('hidden')"><span class="text-sm font-medium text-gray-500 hidden">{{ Str::limit($root->name, 1) }}</span>@else<span class="text-sm font-medium text-gray-500">{{ Str::limit($root->name, 1) }}</span>@endif
                                            </span>
                                            <span class="flex-1 min-w-0 text-left">{{ $root->name }}</span>
                                            <svg class="w-4 h-4 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            {{-- Sağ sütun: seçilen ana kategorinin alt kategorileri (içeriğe göre yükseklik) --}}
                            <div class="cat-mega-right flex-1 min-w-[360px] p-4 rounded-r-xl bg-gray-800">
                                @foreach($rootCategories as $root)
                                    @if($root->children->isNotEmpty())
                                        <div class="cat-mega-panel hidden" data-cat-id="{{ $root->id }}">
                                            <div class="font-semibold text-gray-300 mb-3">{{ $root->name }}</div>
                                            <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3">
                                                @foreach($root->children as $child)
                                                    <a href="{{ route('products.category', $child->slug) }}" class="flex flex-col items-center gap-2 p-2 rounded-lg hover:bg-gray-700/80 transition text-center">
                                                        <span class="w-14 h-14 rounded-full bg-gray-700 flex items-center justify-center overflow-hidden flex-shrink-0 hover:ring-2 hover:ring-gaming-500">
                                                            @if($child->menu_image_url)<img src="{{ $child->menu_image_url }}" alt="" class="w-full h-full object-cover" onerror="this.style.display='none';this.nextElementSibling?.classList.remove('hidden')"><span class="text-lg font-medium text-gray-500 hidden">{{ Str::limit($child->name, 1) }}</span>@else<span class="text-lg font-medium text-gray-500">{{ Str::limit($child->name, 1) }}</span>@endif
                                                        </span>
                                                        <span class="text-xs text-gray-300 leading-tight line-clamp-2">{{ $child->name }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-x-1 gap-y-1 overflow-x-auto min-w-0 flex-1">
                    @foreach($categoryBarItems ?? [] as $item)
                        @php
                            $currentSlug = request()->routeIs('products.category') ? request()->route('slug') : null;
                            $isActive = $item->category_id && $item->category && $currentSlug === $item->category->slug;
                            if (!$isActive && !$item->category_id) {
                                $isActive = request()->fullUrl() === url($item->url);
                            }
                        @endphp
                        <a href="{{ $item->display_url }}"
                           @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif
                           class="px-3 py-1.5 rounded text-sm font-bold bg-clip-text text-transparent bg-gradient-to-r from-gaming-500 to-pink-500 transition {{ $isActive ? 'ring-1 ring-gaming-500/60 ring-inset' : 'hover:opacity-90 hover:bg-gray-700/30' }}">
                            {{ $item->display_title }}
                        </a>
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</header>
<script>
(function() {
    var mega = document.getElementById('cat-mega-dropdown');
    if (!mega) return;
    var rows = mega.querySelectorAll('.cat-mega-row');
    var panels = mega.querySelectorAll('.cat-mega-panel');
    function showPanel(catId) {
        catId = String(catId);
        panels.forEach(function(p) {
            p.classList.toggle('hidden', p.getAttribute('data-cat-id') !== catId);
        });
    }
    rows.forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            showPanel(row.getAttribute('data-cat-id'));
        });
    });
    if (panels.length) showPanel(rows[0] ? rows[0].getAttribute('data-cat-id') : panels[0].getAttribute('data-cat-id'));
})();
</script>
