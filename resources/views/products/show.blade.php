@extends('layouts.app')

@section('title', $product->name . ' | basital.com')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-xs text-gray-400 mb-5 flex items-center gap-2 flex-wrap">
        <a href="/" class="hover:text-gaming-400">Ana Sayfa</a><span>/</span>
        @if($product->category)
            @foreach($product->category->breadcrumb_path as $cat)
                <a href="{{ route('products.category', $cat->slug) }}" class="hover:text-gaming-400">{{ $cat->name }}</a><span>/</span>
            @endforeach
        @endif
        <span class="text-gray-200">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <div class="xl:col-span-7 bg-gray-800/60 border border-gray-700 rounded-2xl p-4">
            @php
                $galleryImages = $product->gallery_images ?? [];
                $mainGalleryImage = $galleryImages[0] ?? null;
            @endphp
            <div class="grid grid-cols-[72px,1fr] gap-4">
                <div class="space-y-3">
                    @forelse($galleryImages as $img)
                        <button type="button"
                                class="gallery-thumb w-16 h-16 rounded-lg border border-gray-600 overflow-hidden {{ $loop->first ? 'ring-2 ring-orange-500' : '' }}"
                                data-image="{{ $img }}">
                            <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </button>
                    @empty
                        <div class="w-16 h-16 rounded-lg border border-gray-600 bg-gray-900"></div>
                    @endforelse
                </div>
                <div class="bg-gray-900 border border-gray-700 rounded-xl p-3 min-h-[420px] flex items-center justify-center relative">
                    @if($mainGalleryImage)
                        <img id="product-main-image" src="{{ $mainGalleryImage }}" alt="{{ $product->name }}"
                             class="max-h-[390px] w-auto object-contain cursor-zoom-in">
                    @else
                        @include('products.partials.product-image-placeholder', ['class' => 'w-full h-96 min-h-96'])
                    @endif
                </div>
            </div>

            @if($related->isNotEmpty())
                <div class="mt-5 border-t border-gray-700 pt-4">
                    <h3 class="text-[22px] font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-gaming-500 to-pink-500 mb-3">Bu ürüne bakanlar bunları da inceledi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($related->take(4) as $rel)
                            <a href="{{ route('products.show', $rel->slug) }}" class="group flex items-center gap-3 rounded-lg border border-gray-700 bg-gray-900/40 p-2.5 hover:border-gaming-500/60 transition-colors">
                                <div class="w-14 h-14 rounded-md bg-gray-900 border border-gray-700 overflow-hidden flex items-center justify-center shrink-0">
                                    @if($rel->hasImage())
                                        <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-contain">
                                    @else
                                        <div class="w-full h-full bg-gray-900"></div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs text-gray-200 leading-snug line-clamp-2 group-hover:text-white transition-colors">{{ $rel->name }}</div>
                                    <div class="mt-1 text-sm font-semibold text-green-300">₺{{ number_format((float) $rel->price, 2, ',', '.') }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="xl:col-span-5 bg-gray-800/40 border border-gray-700 rounded-2xl p-5">
            <div class="flex items-start justify-between gap-3">
                <h1 class="text-lg md:text-xl font-semibold leading-snug tracking-tight text-gray-100 break-words max-w-full">
                    {{ $product->name }}
                </h1>
                @if($product->category)
                    <span class="text-[10px] px-2 py-1 rounded-md bg-gaming-700/30 text-gaming-200 whitespace-nowrap shrink-0">{{ $product->category->name }}</span>
                @endif
            </div>

            <div class="mt-3 flex items-center gap-3 text-sm">
                @php
                    $avgRating = (float) ($reviewStats->avg_rating ?? 0);
                    $totalReviews = (int) ($reviewStats->total_reviews ?? 0);
                @endphp
                <div class="text-amber-400">
                    @for($i=1;$i<=5;$i++)
                        <span>{{ $i <= round($avgRating) ? '★' : '☆' }}</span>
                    @endfor
                </div>
                <span class="text-gray-300">{{ number_format($avgRating, 1) }}</span>
                <span class="text-gray-500">({{ $totalReviews }} değerlendirme)</span>
            </div>

            <div class="mt-5">
                <div class="text-3xl md:text-[34px] font-bold text-green-400 leading-none">₺{{ number_format($product->price, 2, ',', '.') }}</div>
                <div class="mt-2 text-sm {{ $product->stock > 0 ? 'text-green-300' : 'text-red-300' }}">
                    {{ $product->stock > 0 ? 'Stokta var (' . $product->stock . ' adet)' : 'Stok tükendi' }}
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-2.5">
                <form action="{{ route('cart.addFromBuilder') }}" method="POST">
                    @csrf
                    <input type="hidden" name="parts" value='{"urun": {{ $product->id }}}'>
                    <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-400 text-white text-sm font-medium py-2.5 rounded-lg transition-colors {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        Sepete Ekle
                    </button>
                </form>

                @if($comparisonEnabled)
                    @if(in_array($product->id, $comparedIds))
                        <form method="POST" action="{{ route('products.compare.remove', $product) }}">
                            @csrf
                            <button class="w-full border border-gray-600 hover:border-red-500 text-gray-200 text-sm font-medium py-2.5 rounded-lg transition-colors">
                                Karşılaştırmadan Çıkar
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('products.compare.add', $product) }}">
                            @csrf
                            <button class="w-full border border-gray-600 hover:border-blue-500 text-gray-200 text-sm font-medium py-2.5 rounded-lg transition-colors">
                                Karşılaştırmaya Ekle
                            </button>
                        </form>
                    @endif
                @endif
            </div>

            <div class="mt-6 border-t border-gray-700 pt-4 text-sm text-gray-400 space-y-1">
                <div>Marka: <span class="text-gray-200">{{ $product->brand ?: '-' }}</span></div>
                <div>SKU: <span class="text-gray-200">{{ $product->sku ?: '-' }}</span></div>
                <div>Barkod: <span class="text-gray-200">{{ $product->barcode ?: '-' }}</span></div>
            </div>
            <div class="mt-6 border-t border-gray-700 pt-4">
                <h3 class="text-sm font-semibold text-gray-200 mb-3">Hızlı Bilgiler</h3>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <li class="flex items-center justify-between rounded-lg border border-gray-700 bg-gray-900/40 px-3 py-2">
                        <span class="text-gray-400">Kargo</span>
                        <span class="text-green-300">Hızlı Teslimat</span>
                    </li>
                    <li class="flex items-center justify-between rounded-lg border border-gray-700 bg-gray-900/40 px-3 py-2">
                        <span class="text-gray-400">İade</span>
                        <span class="text-gray-200">14 Gün</span>
                    </li>
                    <li class="flex items-center justify-between rounded-lg border border-gray-700 bg-gray-900/40 px-3 py-2">
                        <span class="text-gray-400">Ödeme</span>
                        <span class="text-gray-200">Taksitli</span>
                    </li>
                    <li class="flex items-center justify-between rounded-lg border border-gray-700 bg-gray-900/40 px-3 py-2">
                        <span class="text-gray-400">Satıcı</span>
                        <span class="text-gray-200">basital.com</span>
                    </li>
                </ul>
                @if($comparisonEnabled)
                    <div class="mt-4">
                        <a href="{{ route('products.compare.index') }}" class="inline-flex items-center justify-center bg-gaming-600 hover:bg-gaming-500 px-4 py-2 rounded-md text-xs font-semibold tracking-wide transition-colors">
                            Karşılaştırma Listesi ({{ count($comparedIds) }})
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div id="image-lightbox" class="fixed inset-0 z-[120] hidden">
        <div id="image-lightbox-backdrop" class="absolute inset-0 bg-black/80"></div>
        <div class="relative z-[121] h-full w-full flex items-center justify-center p-4">
            <button type="button" id="lightbox-close-btn" class="absolute top-4 right-4 text-white/90 hover:text-white text-2xl leading-none bg-gray-900/70 border border-gray-600 rounded-full w-10 h-10 flex items-center justify-center">
                &times;
            </button>
            <button type="button" id="lightbox-prev-btn" class="absolute left-4 md:left-8 text-white/90 hover:text-white text-2xl leading-none bg-gray-900/70 border border-gray-600 rounded-full w-10 h-10 flex items-center justify-center">
                &#10094;
            </button>
            <button type="button" id="lightbox-next-btn" class="absolute right-4 md:right-8 text-white/90 hover:text-white text-2xl leading-none bg-gray-900/70 border border-gray-600 rounded-full w-10 h-10 flex items-center justify-center">
                &#10095;
            </button>

            <div class="max-w-[92vw] max-h-[88vh] flex flex-col items-center gap-3">
                <img id="lightbox-image" src="" alt="{{ $product->name }}" class="max-w-[92vw] max-h-[78vh] object-contain select-none cursor-grab">
                <div class="flex items-center gap-2">
                    <button type="button" id="lightbox-zoom-out-btn" class="px-3 py-1 rounded-md text-sm border border-gray-500 text-gray-200 hover:border-gray-300">-</button>
                    <span id="lightbox-zoom-level" class="text-xs text-gray-300 min-w-[64px] text-center">100%</span>
                    <button type="button" id="lightbox-zoom-in-btn" class="px-3 py-1 rounded-md text-sm border border-gray-500 text-gray-200 hover:border-gray-300">+</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 border border-gray-700 rounded-2xl overflow-hidden" id="product-tabs">
        <div class="bg-gray-900 text-gaming-300 border-b border-gray-700 overflow-x-auto">
            <div class="min-w-max flex items-stretch">
                <button type="button" class="product-tab-btn px-6 py-3 text-sm font-medium border-b-2 border-orange-500 text-gaming-300 bg-gray-800/80" data-tab="description">Ürün Açıklaması</button>
                @if($reviewsEnabled)
                    <button type="button" class="product-tab-btn px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gaming-300 hover:bg-gray-800/70" data-tab="reviews">Değerlendirmeler <span class="ml-1 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-orange-500/20 text-orange-300 text-[11px]">{{ (int) ($reviewStats->total_reviews ?? 0) }}</span></button>
                @endif
                <button type="button" class="product-tab-btn px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gaming-300 hover:bg-gray-800/70" data-tab="qa">Soru Cevap <span class="ml-1 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-orange-500/20 text-orange-300 text-[11px]">{{ (int) $questionCount }}</span></button>
                <button type="button" class="product-tab-btn px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gaming-300 hover:bg-gray-800/70" data-tab="card">Kredi Kartı Taksitleri</button>
                <button type="button" class="product-tab-btn px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gaming-300 hover:bg-gray-800/70" data-tab="return">İptal ve İade Koşulları</button>
            </div>
        </div>

        <div class="bg-gray-800/40 p-6">
            @if(session('error'))
                <div class="mb-4 bg-red-500/10 border border-red-500/40 text-red-300 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="mb-4 bg-green-500/10 border border-green-500/40 text-green-300 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-red-500/10 border border-red-500/40 text-red-300 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="product-tab-panel" data-panel="description">
                @php
                    $descriptionHtml = (string) ($product->description_for_display ?? '');
                    $hasDescription = trim(strip_tags($descriptionHtml)) !== '';
                @endphp
                <div class="grid grid-cols-1 {{ $hasDescription ? 'lg:grid-cols-3' : 'lg:grid-cols-1' }} gap-6">
                    @if($hasDescription)
                    <div class="lg:col-span-2">
                        <h2 class="text-lg font-semibold mb-3">Ürün Açıklaması</h2>
                        <div class="prose prose-invert max-w-none text-sm text-gray-300 overflow-x-auto leading-relaxed">
                            {!! $descriptionHtml !!}
                        </div>
                    </div>
                    @else
                    <div class="border border-dashed border-gray-700 rounded-xl p-4 text-sm text-gray-500">
                        Bu ürün için henüz açıklama eklenmemiş.
                    </div>
                    @endif
                    <div class="{{ $hasDescription ? '' : 'max-w-3xl' }}">
                        <h3 class="text-lg font-semibold mb-3">Öne Çıkan Özellikler</h3>
                        <div class="space-y-2">
                            @forelse($product->specs->take(10) as $spec)
                                <div class="flex justify-between gap-2 text-xs border-b border-gray-700 pb-2">
                                    <span class="text-gray-400">{{ $spec->spec_name }}</span>
                                    <span class="text-gray-200 text-right">{{ $spec->spec_value }}</span>
                                </div>
                            @empty
                                <p class="text-gray-500 text-sm">Henüz özellik girilmemiş.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            @if($reviewsEnabled)
            <section class="product-tab-panel hidden" data-panel="reviews">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <form action="{{ route('products.reviews.store', $product->slug) }}" method="POST" class="space-y-3">
                            @csrf
                            <input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off">
                            <input type="hidden" name="form_ts" value="{{ now()->timestamp }}">
                            <div>
                                <label class="block text-xs text-gray-400 mb-1">Puan</label>
                                <select name="rating" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-sm">
                                    @for($i=5;$i>=1;$i--)
                                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} Yıldız</option>
                                    @endfor
                                </select>
                            </div>
                            @guest
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Adınız" class="bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-sm">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="E-posta" class="bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-sm">
                            </div>
                            @endguest
                            <textarea name="comment" rows="4" placeholder="Ürün hakkındaki görüşünüz..." class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-sm">{{ old('comment') }}</textarea>
                            <button class="bg-blue-600 hover:bg-blue-500 px-5 py-2 rounded-lg text-sm font-medium">Değerlendirme Gönder</button>
                        </form>
                    </div>
                    <div class="space-y-3" id="reviews-list">
                        @php
                            $reviews = $product->approvedReviews;
                        @endphp
                        @forelse($reviews as $review)
                            <div class="border border-gray-700 rounded-xl p-3 {{ $loop->index >= 2 ? 'hidden extra-review' : '' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="text-sm text-gray-200">
                                        {{ $review->name ?: 'Kullanıcı' }}
                                    </div>
                                    <div class="text-amber-400 text-xs whitespace-nowrap">{{ str_repeat('★', (int) $review->rating) }}</div>
                                </div>
                                <p class="text-sm text-gray-300 mt-2">{{ $review->comment }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Henüz onaylanmış değerlendirme yok.</p>
                        @endforelse
                        @if($reviews->count() > 2)
                            <button type="button" id="toggle-all-reviews" class="text-sm text-blue-400 hover:text-blue-300 underline">
                                Bütün değerlendirmeleri gör
                            </button>
                        @endif
                    </div>
                </div>
            </section>
            @endif

            <section class="product-tab-panel hidden" data-panel="qa">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        @auth
                            <form action="{{ route('products.questions.store', $product->slug) }}" method="POST" class="space-y-3">
                                @csrf
                                <input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off">
                                <input type="hidden" name="form_ts" value="{{ now()->timestamp }}">
                                <label class="block text-xs text-gray-400 mb-1">Sorunuz</label>
                                <textarea name="question" rows="4" required placeholder="Ürün hakkında sorunuzu yazın..."
                                          class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-sm">{{ old('question') }}</textarea>
                                <button class="bg-blue-600 hover:bg-blue-500 px-5 py-2 rounded-lg text-sm font-medium">Soru Gönder</button>
                                <p class="text-xs text-gray-500">Sorular admin onayından geçtikten sonra yayınlanır.</p>
                            </form>
                        @else
                            <div class="border border-gray-700 rounded-xl p-4 text-sm text-gray-300">
                                Soru sorabilmek için giriş yapmalısınız.
                                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300">Giriş Yap</a>
                            </div>
                        @endauth
                    </div>
                    <div class="space-y-3" id="qa-list">
                        @php
                            $questions = $product->approvedQuestions;
                        @endphp
                        @forelse($questions as $q)
                            <div class="border border-gray-700 rounded-xl p-3 {{ $loop->index >= 2 ? 'hidden extra-question' : '' }}">
                                <div class="text-xs text-gray-400 mb-1">
                                    {{ $q->name ?: 'Kullanıcı' }}
                                </div>
                                <p class="text-sm text-gray-100 font-medium">{{ $q->question }}</p>
                                @if($q->answer)
                                    <div class="mt-2 text-xs text-blue-300">Cevap</div>
                                    <p class="text-sm text-gray-300">{{ $q->answer }}</p>
                                @else
                                    <p class="text-xs text-gray-500 mt-2">Henüz cevaplanmadı.</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Henüz onaylanmış soru yok.</p>
                        @endforelse
                        @if($questions->count() > 2)
                            <button type="button" id="toggle-all-qa" class="text-sm text-blue-400 hover:text-blue-300 underline">
                                Bütün soru-cevapları gör
                            </button>
                        @endif
                    </div>
                </div>
            </section>
            <section class="product-tab-panel hidden" data-panel="card">
                <h3 class="text-lg font-semibold mb-3">Kredi Kartı Taksit Seçenekleri</h3>
                @php
                    $hasInstallmentData = $cardInstallments->contains(function($opt){
                        return !empty($opt->installment_options);
                    });
                @endphp
                @if(!$hasInstallmentData)
                    <p class="text-sm text-gray-400">Şu an taksit bilgisi tanımlanmamış. Admin panelden ödeme yöntemlerinde sanal POS için taksit satırları ekleyebilirsiniz.</p>
                @else
                    <div class="space-y-4">
                        @foreach($cardInstallments as $opt)
                            @if(!empty($opt->installment_options))
                                <div class="border border-gray-700 rounded-xl overflow-hidden">
                                    <div class="bg-gray-900 px-4 py-2 text-sm text-gray-200 font-medium">
                                        {{ $opt->title }} @if($opt->pos_provider) <span class="text-gray-500 font-normal">({{ $opt->pos_provider }})</span>@endif
                                    </div>
                                    <div class="divide-y divide-gray-700">
                                        @foreach($opt->installment_options as $row)
                                            <div class="px-4 py-2 text-sm flex items-center justify-between">
                                                <span class="text-gray-300">{{ $row['months'] ?? '-' }} taksit</span>
                                                <span class="text-gray-200">{{ $row['label'] ?? '-' }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </section>
            <section class="product-tab-panel hidden" data-panel="return">
                <div class="space-y-4 text-sm text-gray-300 leading-relaxed">
                    <h3 class="text-lg font-semibold text-white">İptal ve İade Koşulları</h3>
                    <p>basital.com üzerinden verilen siparişlerde, yasal mevzuata uygun olarak 14 gün içinde cayma hakkınız bulunur. Ürün iade sürecinde fatura ve tüm aksesuarların eksiksiz olması gerekir.</p>
                    <p>İade edilecek ürünler kullanılmamış, tekrar satılabilir durumda ve orijinal kutusunda olmalıdır. Kullanım kaynaklı deformasyon, eksik parça veya hasarlı ürünler için iade reddedilebilir.</p>
                    <p>Elektronik ürünlerde aktivasyon yapılmış, yazılım lisansı kullanılmış veya hijyen nedeniyle tekrar satışı mümkün olmayan ürünlerde iade sınırlamaları uygulanabilir.</p>
                    <p>Onaylanan iadelerde ödeme, kullanılan ödeme yöntemine göre bankanızın süreçlerine bağlı olarak 1-10 iş günü içinde hesabınıza yansır.</p>
                    <p>Detaylı destek için hesabınızdaki siparişler bölümünden talep açabilir veya destek ekibimize ulaşabilirsiniz.</p>
                </div>
            </section>
        </div>
    </div>

    @if($related->count())
        <div class="mt-10">
            <h2 class="text-xl font-bold text-white mb-5">Benzer Ürünler</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($related as $rel)
                    <a href="{{ route('products.show', $rel->slug) }}" class="bg-gray-800/60 border border-gray-700 hover:border-gaming-500 rounded-xl overflow-hidden transition">
                        <div class="h-40 bg-gray-900 flex items-center justify-center p-3">
                            @if($rel->hasImage())
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-contain">
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="text-sm text-gray-200 line-clamp-2 min-h-[42px]">{{ $rel->name }}</div>
                            <div class="mt-2 text-green-400 font-bold">₺{{ number_format($rel->price, 2, ',', '.') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('product-tabs');
    const mainImg = document.getElementById('product-main-image');
    const thumbs = document.querySelectorAll('.gallery-thumb');
    const gallerySources = Array.from(thumbs).map((b) => b.dataset.image).filter(Boolean);
    const lightbox = document.getElementById('image-lightbox');
    const lightboxBackdrop = document.getElementById('image-lightbox-backdrop');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxCloseBtn = document.getElementById('lightbox-close-btn');
    const lightboxPrevBtn = document.getElementById('lightbox-prev-btn');
    const lightboxNextBtn = document.getElementById('lightbox-next-btn');
    const zoomInBtn = document.getElementById('lightbox-zoom-in-btn');
    const zoomOutBtn = document.getElementById('lightbox-zoom-out-btn');
    const zoomLevelEl = document.getElementById('lightbox-zoom-level');
    let lightboxIndex = 0;
    let zoomLevel = 1;
    let panX = 0;
    let panY = 0;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartY = 0;
    let panStartX = 0;
    let panStartY = 0;

    function applyZoom() {
        if (!lightboxImage) return;
        lightboxImage.style.transform = 'translate(' + panX + 'px, ' + panY + 'px) scale(' + zoomLevel + ')';
        if (zoomLevelEl) {
            zoomLevelEl.textContent = Math.round(zoomLevel * 100) + '%';
        }
    }

    function setLightboxImageByIndex(index) {
        if (!gallerySources.length || !lightboxImage) return;
        if (index < 0) index = gallerySources.length - 1;
        if (index >= gallerySources.length) index = 0;
        lightboxIndex = index;
        lightboxImage.src = gallerySources[lightboxIndex];
        zoomLevel = 1;
        panX = 0;
        panY = 0;
        applyZoom();
    }

    function openLightbox(index) {
        if (!lightbox || !gallerySources.length) return;
        setLightboxImageByIndex(index);
        lightbox.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    if (mainImg && thumbs.length) {
        thumbs.forEach((btn) => {
            btn.addEventListener('click', function () {
                const src = this.dataset.image;
                if (!src) return;
                mainImg.src = src;
                thumbs.forEach((el) => el.classList.remove('ring-2', 'ring-orange-500'));
                this.classList.add('ring-2', 'ring-orange-500');
            });
        });

        mainImg.addEventListener('click', function () {
            const currentSrc = mainImg.getAttribute('src');
            const currentIndex = gallerySources.findIndex((s) => s === currentSrc);
            openLightbox(currentIndex >= 0 ? currentIndex : 0);
        });
    }

    if (lightboxBackdrop) {
        lightboxBackdrop.addEventListener('click', closeLightbox);
    }
    if (lightboxCloseBtn) {
        lightboxCloseBtn.addEventListener('click', closeLightbox);
    }
    if (lightboxPrevBtn) {
        lightboxPrevBtn.addEventListener('click', function () {
            setLightboxImageByIndex(lightboxIndex - 1);
        });
    }
    if (lightboxNextBtn) {
        lightboxNextBtn.addEventListener('click', function () {
            setLightboxImageByIndex(lightboxIndex + 1);
        });
    }
    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', function () {
            zoomLevel = Math.min(3, zoomLevel + 0.2);
            applyZoom();
        });
    }
    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', function () {
            zoomLevel = Math.max(0.6, zoomLevel - 0.2);
            if (zoomLevel <= 1) {
                panX = 0;
                panY = 0;
            }
            applyZoom();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (!lightbox || lightbox.classList.contains('hidden')) return;
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowRight') {
            setLightboxImageByIndex(lightboxIndex + 1);
        } else if (e.key === 'ArrowLeft') {
            setLightboxImageByIndex(lightboxIndex - 1);
        } else if (e.key === '+') {
            zoomLevel = Math.min(3, zoomLevel + 0.2);
            applyZoom();
        } else if (e.key === '-') {
            zoomLevel = Math.max(0.6, zoomLevel - 0.2);
            applyZoom();
        }
    });

    if (lightboxImage) {
        lightboxImage.addEventListener('wheel', function (e) {
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.12 : -0.12;
            zoomLevel = Math.min(3, Math.max(0.6, zoomLevel + delta));
            if (zoomLevel <= 1) {
                panX = 0;
                panY = 0;
            }
            applyZoom();
        }, { passive: false });

        lightboxImage.addEventListener('mousedown', function (e) {
            if (zoomLevel <= 1) return;
            isDragging = true;
            dragStartX = e.clientX;
            dragStartY = e.clientY;
            panStartX = panX;
            panStartY = panY;
            lightboxImage.classList.remove('cursor-grab');
            lightboxImage.classList.add('cursor-grabbing');
            e.preventDefault();
        });

        document.addEventListener('mousemove', function (e) {
            if (!isDragging || !lightboxImage) return;
            panX = panStartX + (e.clientX - dragStartX);
            panY = panStartY + (e.clientY - dragStartY);
            applyZoom();
        });

        document.addEventListener('mouseup', function () {
            if (!isDragging || !lightboxImage) return;
            isDragging = false;
            lightboxImage.classList.remove('cursor-grabbing');
            lightboxImage.classList.add('cursor-grab');
        });

        lightboxImage.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    if (!root) return;
    const buttons = root.querySelectorAll('.product-tab-btn');
    const panels = root.querySelectorAll('.product-tab-panel');

    function activate(tab) {
        buttons.forEach((btn) => {
            const active = btn.dataset.tab === tab;
            btn.classList.toggle('border-orange-500', active);
            btn.classList.toggle('text-gaming-300', active);
            btn.classList.toggle('bg-gray-800/80', active);
            btn.classList.toggle('border-transparent', !active);
            btn.classList.toggle('bg-transparent', !active);
        });
        panels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.panel !== tab);
        });
    }

    buttons.forEach((btn) => btn.addEventListener('click', () => activate(btn.dataset.tab)));
    const initialTab = @json(session('active_tab', 'description'));
    const exists = Array.from(buttons).some((btn) => btn.dataset.tab === initialTab);
    activate(exists ? initialTab : 'description');

    const toggleQaBtn = document.getElementById('toggle-all-qa');
    if (toggleQaBtn) {
        let qaExpanded = false;
        toggleQaBtn.addEventListener('click', function () {
            qaExpanded = !qaExpanded;
            root.querySelectorAll('.extra-question').forEach((el) => el.classList.toggle('hidden', !qaExpanded));
            toggleQaBtn.textContent = qaExpanded ? 'Daha az göster' : 'Bütün soru-cevapları gör';
        });
    }

    const toggleReviewsBtn = document.getElementById('toggle-all-reviews');
    if (toggleReviewsBtn) {
        let reviewsExpanded = false;
        toggleReviewsBtn.addEventListener('click', function () {
            reviewsExpanded = !reviewsExpanded;
            root.querySelectorAll('.extra-review').forEach((el) => el.classList.toggle('hidden', !reviewsExpanded));
            toggleReviewsBtn.textContent = reviewsExpanded ? 'Daha az göster' : 'Bütün değerlendirmeleri gör';
        });
    }
});
</script>
@endpush
