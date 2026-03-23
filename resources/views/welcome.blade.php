<!DOCTYPE html>
<html lang="tr" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.favicon')
    <title>basital.com — Oyuncu Ekipmanları & PC Toplama</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gaming: {
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            900: '#4c1d95',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">
    @include('partials.header')

    @php
        $slides = $slides ?? collect();
        $banners = $banners ?? collect();
        $bottomBanners = $bottomBanners ?? collect();
        $bestSelling = $bestSelling ?? collect();
        $featuredProducts = $featuredProducts ?? collect();
        $recommendedProducts = $recommendedProducts ?? collect();
        $opportunityItems = $opportunityItems ?? collect();
        $opportunityChunks = $opportunityItems->chunk(2)->values();
    @endphp

    <!-- Slider + Yan Banner -->
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-5 lg:px-6 pt-6 pb-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6 items-stretch">
            <!-- Sol: Ana slider (sinematik tam genişlik, overlay metin – referans şekil) -->
            <div class="lg:col-span-2 flex h-full min-h-0">
                <div class="relative w-full rounded-2xl overflow-hidden border border-gray-700 flex flex-col" style="aspect-ratio: 21/9; min-height: 240px;">
                    <div id="main-slider" class="relative flex-1 flex min-h-0 w-full">
                        <div class="slider-track flex transition-transform duration-700 ease-in-out w-full h-full">
                            @forelse($slides as $slide)
                            <div class="slide min-w-full flex-shrink-0 h-full relative">
                                <!-- Arka plan: görsel tam alan, kırpılmadan tam görünsün -->
                                <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                                    @if($slide->image_url)
                                        @php
                                            $pos = $slide->image_position ?? 'center';
                                            $positionClass = $pos === 'left' ? 'object-left' : ($pos === 'right' ? 'object-right' : 'object-center');
                                        @endphp
                                        <img src="{{ $slide->image_url }}" alt="" class="w-full h-full object-contain {{ $positionClass }}">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-gray-800 via-gray-900 to-black"></div>
                                    @endif
                                </div>
                                <!-- Sol tarafta koyu gradient (metin okunabilir olsun) -->
                                <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/50 to-transparent pointer-events-none"></div>
                                <!-- Sol overlay: başlık + liste + CTA -->
                                <div class="absolute inset-y-0 left-0 flex flex-col justify-center p-6 md:p-10 max-w-xl lg:max-w-2xl pointer-events-auto">
                                    @if($slide->subtitle)<p class="text-amber-400/90 text-sm font-medium tracking-wide">{{ $slide->subtitle }}</p>@endif
                                    @if($slide->title)<h2 class="text-white font-bold text-2xl md:text-4xl lg:text-5xl mt-1 drop-shadow-lg leading-tight">{{ $slide->title }}</h2>@endif
                                    @if($slide->overlay_content)
                                        <ul class="mt-4 space-y-1.5 text-amber-200/90 text-sm md:text-base font-medium">
                                            @foreach(array_filter(explode("\n", $slide->overlay_content)) as $line)
                                                <li>{{ trim($line) }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    @if($slide->badge_text)<div class="mt-5 inline-flex items-center gap-2 bg-amber-500 text-gray-900 font-bold text-lg md:text-xl px-5 py-2.5 rounded-lg w-fit shadow-lg">{{ $slide->badge_text }}</div>@endif
                                    @if($slide->link_url)<a href="{{ $slide->link_url }}" class="mt-4 inline-flex items-center gap-2 text-amber-400 hover:text-amber-300 text-sm font-semibold transition">{{ $slide->link_text ?: 'Devamı →' }} <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>@endif
                                </div>
                            </div>
                            @empty
                            <div class="slide min-w-full flex-shrink-0 h-full relative">
                                <div class="absolute inset-0 bg-gradient-to-br from-gray-800 via-gaming-900/80 to-black"></div>
                                <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent"></div>
                                <div class="absolute inset-y-0 left-0 flex flex-col justify-center p-8 max-w-md">
                                    <p class="text-amber-400/90 text-sm font-medium">Oyun Ekipmanlarında</p>
                                    <h2 class="text-white font-bold text-3xl md:text-4xl mt-1">X-GEAR'A ÖZEL</h2>
                                    <div class="mt-5 inline-flex bg-amber-500 text-gray-900 font-bold text-xl px-5 py-2.5 rounded-lg w-fit">%10 İndirim</div>
                                    <a href="/urunler" class="mt-4 text-amber-400 hover:text-amber-300 font-semibold transition">Alışverişe Başla →</a>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                    @if($slides->isNotEmpty())
                    <button type="button" id="slider-prev" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/50 hover:bg-black/70 flex items-center justify-center transition text-white" aria-label="Önceki">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button type="button" id="slider-next" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/50 hover:bg-black/70 flex items-center justify-center transition text-white" aria-label="Sonraki">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                    <!-- Altta nokta navigasyonu (referans görseldeki gibi) -->
                    <div id="slider-dots" class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
                        @foreach($slides as $i => $s)
                        <button type="button" class="slider-dot w-2.5 h-2.5 rounded-full transition {{ $i === 0 ? 'bg-white scale-110' : 'bg-white/50 hover:bg-white/80' }}" data-index="{{ $i }}" aria-label="Slayt {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- Sağ: Fırsat Ürünleri (slide ile aynı yükseklik, 6 saniyede bir döner, sadece resimli ürünler) -->
            <div class="lg:col-span-1 flex min-h-0 min-w-0">
                <div class="rounded-2xl overflow-hidden bg-gray-800 border border-gray-700 shadow-xl w-full min-w-0 h-full flex flex-col min-h-[280px]">
                    <div class="px-4 py-3 border-b border-gray-700 flex items-center justify-between gap-2 flex-shrink-0">
                        <button type="button" id="firsat-prev" class="p-1 rounded hover:bg-gray-700 text-gray-400 hover:text-white transition" aria-label="Önceki"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
                        <h2 class="text-base font-bold text-white whitespace-nowrap truncate">FIRSAT ÜRÜNLERİ</h2>
                        <div class="flex items-center gap-1">
                            <button type="button" id="firsat-next" class="p-1 rounded hover:bg-gray-700 text-gray-400 hover:text-white transition" aria-label="Sonraki"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
                            <a href="/urunler" class="text-xs font-semibold text-gaming-400 hover:text-gaming-300 whitespace-nowrap transition">TÜMÜNÜ GÖSTER</a>
                        </div>
                    </div>
                    <div class="flex-1 overflow-x-clip overflow-y-hidden p-3 min-h-0 min-w-0 relative isolate">
                        @if($opportunityChunks->isEmpty())
                        <div class="grid grid-cols-2 gap-3 items-stretch h-full">
                            <a href="/urunler" class="flex flex-col h-full bg-gray-700/50 rounded-xl p-2.5 border border-gray-600 justify-center items-center text-gray-400 text-sm hover:border-gaming-500/50 transition">Ürün bulunamadı</a>
                        </div>
                        @else
                        <div id="firsat-viewport" class="w-full h-full min-h-0 min-w-0 overflow-hidden">
                        <div id="firsat-track"
                             class="flex h-full transition-transform duration-500 ease-in-out will-change-transform">
                            @foreach($opportunityChunks as $chunk)
                            <div class="firsat-slide flex min-w-0 overflow-hidden box-border gap-2 sm:gap-3 h-full flex-none">
                                @foreach($chunk as $item)
                                @php
                                    $isBanner = $item instanceof \App\Models\HomeBanner;
                                    $href = $isBanner ? $item->display_url : '/urun/'.$item->slug;
                                    $title = $isBanner ? $item->display_title : $item->name;
                                    $imgUrl = $isBanner ? $item->image_url : $item->image_url;
                                    $price = $isBanner && $item->product ? $item->product->price : ($item->price ?? null);
                                @endphp
                                <a href="{{ $href }}" class="flex-1 min-w-0 overflow-hidden flex flex-col bg-gray-700/50 rounded-xl p-2.5 border border-gray-600 hover:border-gaming-500/60 hover:bg-gray-700 transition">
                                    <div class="flex flex-col flex-1 min-h-0">
                                        <div class="aspect-square w-full rounded-lg bg-gray-900 overflow-hidden relative flex items-center justify-center mb-2 flex-shrink-0">
                                            <img src="{{ $imgUrl }}" alt="" class="w-full h-full object-contain">
                                        </div>
                                        <h3 class="text-white font-medium text-xs line-clamp-2 leading-tight flex-shrink-0">{{ $title }}</h3>
                                        @if($price !== null)<p class="text-gaming-400 font-bold text-sm mt-1 flex-shrink-0">₺{{ number_format($price, 2, ',', '.') }}</p>@endif
                                        <span class="inline-block mt-auto pt-2 text-xs bg-gaming-500/30 text-gaming-300 px-2 py-0.5 rounded w-fit font-medium border border-gaming-500/40">Sepete Ekle</span>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Altta 4'lü banner satırı (admin: Slide ve Banner Yönetimi) -->
        @if($bottomBanners->isNotEmpty())
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            @foreach($bottomBanners as $bb)
            <a href="{{ $bb->link_url ?: url('/urunler') }}" class="group rounded-2xl overflow-hidden bg-gray-800 border border-gray-700 hover:border-gaming-500 transition flex flex-col min-h-[120px]">
                <div class="flex-1 relative w-full min-h-[100px] aspect-[4/3] bg-gradient-to-br from-gray-700/50 to-gray-800 overflow-hidden">
                    @if($bb->image_url)
                        <img src="{{ $bb->image_url }}" alt="{{ $bb->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-14 h-14 text-gaming-500 opacity-80 group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </div>
                <div class="px-4 py-3 bg-gray-800 border-t border-gray-700">
                    <span class="text-white font-semibold text-sm group-hover:text-gaming-400 transition">{{ $bb->title }}</span>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>

    <script>
    (function() {
        var track = document.querySelector('#main-slider .slider-track');
        var slideEls = document.querySelectorAll('#main-slider .slide');
        var total = slideEls.length;
        var idx = 0;
        var autoPlayTimer = null;
        var AUTO_PLAY_MS = 5000;

        function update() {
            if (!track || total === 0) return;
            track.style.transform = 'translateX(-' + (idx * 100) + '%)';
            document.querySelectorAll('.slider-dot').forEach(function(dot, i) {
                dot.classList.toggle('bg-white', i === idx);
                dot.classList.toggle('scale-110', i === idx);
                dot.classList.toggle('bg-white/50', i !== idx);
            });
        }

        function next() {
            idx = (idx + 1) % total;
            update();
            resetAutoPlay();
        }

        function resetAutoPlay() {
            if (autoPlayTimer) clearInterval(autoPlayTimer);
            if (total <= 1) return;
            autoPlayTimer = setInterval(next, AUTO_PLAY_MS);
        }

        document.getElementById('slider-prev')?.addEventListener('click', function() {
            idx = (idx - 1 + total) % total;
            update();
            resetAutoPlay();
        });
        document.getElementById('slider-next')?.addEventListener('click', function() {
            next();
        });
        document.querySelectorAll('.slider-dot').forEach(function(dot) {
            dot.addEventListener('click', function() {
                var i = parseInt(this.getAttribute('data-index'), 10);
                if (!isNaN(i) && i >= 0 && i < total) { idx = i; update(); resetAutoPlay(); }
            });
        });
        update();
        resetAutoPlay();
    })();

    (function() {
        var viewport = document.getElementById('firsat-viewport');
        var track = document.getElementById('firsat-track');
        var slides = document.querySelectorAll('.firsat-slide');
        var total = slides.length;
        var idx = 0;
        var timer = null;
        var slideW = 0;
        var FIRSAT_INTERVAL_MS = 6000;

        function layoutFirsat() {
            if (!viewport || !track || total <= 0) return;
            var w = Math.floor(viewport.getBoundingClientRect().width);
            if (w < 1) return;
            slideW = w;
            slides.forEach(function(sl) {
                sl.style.flex = '0 0 ' + w + 'px';
                sl.style.width = w + 'px';
                sl.style.maxWidth = w + 'px';
            });
            track.style.width = (w * total) + 'px';
            updateFirsat();
        }

        function updateFirsat() {
            if (!track || total <= 0 || slideW < 1) return;
            track.style.transform = 'translate3d(-' + (idx * slideW) + 'px, 0, 0)';
        }

        function nextFirsat() {
            idx = (idx + 1) % total;
            updateFirsat();
            resetFirsatTimer();
        }

        function resetFirsatTimer() {
            if (timer) clearInterval(timer);
            if (total <= 1) return;
            timer = setInterval(nextFirsat, FIRSAT_INTERVAL_MS);
        }

        document.getElementById('firsat-prev')?.addEventListener('click', function() {
            idx = (idx - 1 + total) % total;
            updateFirsat();
            resetFirsatTimer();
        });
        document.getElementById('firsat-next')?.addEventListener('click', function() {
            nextFirsat();
        });

        if (viewport && track && total > 0) {
            layoutFirsat();
            window.addEventListener('resize', function() {
                layoutFirsat();
                resetFirsatTimer();
            });
            if (typeof ResizeObserver !== 'undefined') {
                var ro = new ResizeObserver(function() {
                    layoutFirsat();
                    resetFirsatTimer();
                });
                ro.observe(viewport);
            }
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function() { layoutFirsat(); });
            }
            requestAnimationFrame(function() { layoutFirsat(); resetFirsatTimer(); });
        }
        resetFirsatTimer();
    })();
    </script>

    @php
        $productCardClass = 'bg-gray-900 rounded-xl shadow-lg overflow-hidden border border-gray-700 hover:border-gaming-500 transition duration-300 group block relative';
        $productGridClass = 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 lg:gap-6';
    @endphp

    <!-- En Çok Satılanlar -->
    <div class="bg-gray-800 py-12 lg:py-16">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-5 lg:px-6">
            <div class="flex justify-between items-center mb-6 lg:mb-8">
                <h2 class="text-2xl lg:text-3xl font-extrabold text-white border-l-4 border-gaming-500 pl-4">En Çok Satılanlar</h2>
                <a href="/urunler" class="text-gaming-400 hover:text-gaming-300 text-sm font-semibold transition">Tümünü Gör →</a>
            </div>
            <div class="{{ $productGridClass }}">
                @foreach ($bestSelling->take(12) as $product)
                <a href="/urun/{{ $product->slug }}" class="{{ $productCardClass }}">
                    <div class="h-36 lg:h-40 overflow-hidden bg-gray-800 relative">
                        @if($product->hasImage())
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.style.display='none';this.nextElementSibling?.classList.remove('hidden')">
                            <span class="hidden w-full h-full min-h-full flex items-center justify-center bg-gray-800 text-gray-500 text-2xl font-bold">{{ mb_substr($product->name, 0, 1) }}</span>
                        @else
                            <span class="w-full h-full flex items-center justify-center bg-gray-800 text-gray-500 text-2xl font-bold">{{ mb_substr($product->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="p-3 lg:p-4">
                        <span class="text-xs text-gaming-400 font-semibold uppercase">{{ $product->category->name ?? '' }}</span>
                        <h3 class="text-sm font-semibold text-white mt-0.5 mb-1 line-clamp-2 leading-tight">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-xs mb-2 line-clamp-2">{{ Str::limit(strip_tags($product->description ?? ''), 80) }}</p>
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-base font-bold text-green-400">₺{{ number_format($product->price, 2, ',', '.') }}</span>
                            <span class="bg-gray-700 group-hover:bg-gaming-600 text-white w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Öne Çıkan Ürünler -->
    <div class="bg-gray-800 pt-0 pb-12 lg:pb-16">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-5 lg:px-6">
            <div class="flex justify-between items-center mb-6 lg:mb-8">
                <h2 class="text-2xl lg:text-3xl font-extrabold text-white border-l-4 border-gaming-500 pl-4">Öne Çıkan Ürünler</h2>
                <a href="/urunler" class="text-gaming-400 hover:text-gaming-300 text-sm font-semibold transition">Tümünü Gör →</a>
            </div>
            <div class="{{ $productGridClass }}">
                @foreach ($featuredProducts->take(12) as $product)
                <a href="/urun/{{ $product->slug }}" class="{{ $productCardClass }}">
                    @if($product->featured)
                    <div class="absolute top-2 left-2 z-10 bg-gaming-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">ÖNE ÇIKAN</div>
                    @endif
                    <div class="h-36 lg:h-40 overflow-hidden bg-gray-800 relative">
                        @if($product->hasImage())
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.style.display='none';this.nextElementSibling?.classList.remove('hidden')">
                            <span class="hidden w-full h-full min-h-full flex items-center justify-center bg-gray-800 text-gray-500 text-2xl font-bold">{{ mb_substr($product->name, 0, 1) }}</span>
                        @else
                            <span class="w-full h-full flex items-center justify-center bg-gray-800 text-gray-500 text-2xl font-bold">{{ mb_substr($product->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="p-3 lg:p-4">
                        <span class="text-xs text-gaming-400 font-semibold uppercase">{{ $product->category->name ?? '' }}</span>
                        <h3 class="text-sm font-semibold text-white mt-0.5 mb-1 line-clamp-2 leading-tight">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-xs mb-2 line-clamp-2">{{ Str::limit(strip_tags($product->description ?? ''), 80) }}</p>
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-base font-bold text-green-400">₺{{ number_format($product->price, 2, ',', '.') }}</span>
                            <span class="bg-gray-700 group-hover:bg-gaming-600 text-white w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Tavsiye Edilen Ürünler -->
    <div class="bg-gray-800 pt-0 pb-16">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-5 lg:px-6">
            <div class="flex justify-between items-center mb-6 lg:mb-8">
                <h2 class="text-2xl lg:text-3xl font-extrabold text-white border-l-4 border-gaming-500 pl-4">Tavsiye Edilen Ürünler</h2>
                <a href="/urunler" class="text-gaming-400 hover:text-gaming-300 text-sm font-semibold transition">Tümünü Gör →</a>
            </div>
            <div class="{{ $productGridClass }}">
                @foreach ($recommendedProducts->take(12) as $product)
                <a href="/urun/{{ $product->slug }}" class="{{ $productCardClass }}">
                    <div class="h-36 lg:h-40 overflow-hidden bg-gray-800 relative">
                        @if($product->hasImage())
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.style.display='none';this.nextElementSibling?.classList.remove('hidden')">
                            <span class="hidden w-full h-full min-h-full flex items-center justify-center bg-gray-800 text-gray-500 text-2xl font-bold">{{ mb_substr($product->name, 0, 1) }}</span>
                        @else
                            <span class="w-full h-full flex items-center justify-center bg-gray-800 text-gray-500 text-2xl font-bold">{{ mb_substr($product->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="p-3 lg:p-4">
                        <span class="text-xs text-gaming-400 font-semibold uppercase">{{ $product->category->name ?? '' }}</span>
                        <h3 class="text-sm font-semibold text-white mt-0.5 mb-1 line-clamp-2 leading-tight">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-xs mb-2 line-clamp-2">{{ Str::limit(strip_tags($product->description ?? ''), 80) }}</p>
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-base font-bold text-green-400">₺{{ number_format($product->price, 2, ',', '.') }}</span>
                            <span class="bg-gray-700 group-hover:bg-gaming-600 text-white w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    @include('partials.footer')
</body>
</html>
