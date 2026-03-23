@extends('layouts.app')

@section('content')
<style>[x-cloak] { display: none !important; }</style>
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8" x-data="catalogFilter('{{ $category->slug }}', '{{ route('api.products.filter') }}')" x-init="fetchData()">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-400 mb-6 flex items-center gap-2 flex-wrap">
        <a href="/" class="hover:text-gaming-400 transition">Ana Sayfa</a>
        <span>/</span>
        @foreach($category->breadcrumb_path as $cat)
            @if(!$loop->last)
                <a href="{{ route('products.category', $cat->slug) }}" class="hover:text-gaming-400 transition">{{ $cat->name }}</a>
                <span>/</span>
            @else
                <span class="text-gray-200">{{ $cat->name }}</span>
            @endif
        @endforeach
    </nav>

    <h1 class="text-3xl font-extrabold text-white mb-6 border-l-4 border-gaming-500 pl-4">{{ $category->name }}</h1>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Filtreler --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 sticky top-4 space-y-6">
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider border-b border-gray-600 pb-2">Filtreler</h3>

                <div class="space-y-5">
                    {{-- Alt Kategoriler --}}
                    <template x-if="subcategories.length > 0">
                        <div>
                            <p class="text-xs font-medium text-gray-400 mb-2">Alt Kategoriler</p>
                            <ul class="space-y-1">
                                <template x-for="sub in subcategories" :key="sub.slug">
                                    <li>
                                        <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300 hover:text-white">
                                            <input type="radio" :name="'alt_'+categorySlug" :value="sub.slug"
                                                :checked="altKategori === sub.slug"
                                                @change="altKategori = sub.slug; fetchData()"
                                                class="rounded border-gray-500 bg-gray-700 text-gaming-500 focus:ring-gaming-500">
                                            <span x-text="sub.name"></span>
                                            <span class="text-gray-500 text-xs" x-text="'(' + sub.count + ')'"></span>
                                        </label>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </template>

                    {{-- Ürün Özellikleri --}}
                    <div x-show="Object.keys(filters).length > 0">
                        <p class="text-xs font-medium text-gray-400 mb-2">Ürün Özellikleri</p>
                        <div class="space-y-4">
                            <template x-for="(values, attrName) in filters" :key="attrName">
                                <div>
                                    <p class="text-xs text-gray-500 mb-1.5 font-medium" x-text="attrName"></p>
                                    <ul class="space-y-1 max-h-40 overflow-y-auto">
                                        <template x-for="opt in values" :key="opt.id">
                                            <li>
                                                <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300 hover:text-white">
                                                    <input type="checkbox"
                                                        :checked="selectedFilters.includes(opt.id)"
                                                        @change="toggleFilter(opt.id)"
                                                        class="rounded border-gray-500 bg-gray-700 text-gaming-500 focus:ring-gaming-500">
                                                    <span x-text="opt.value"></span>
                                                    <span class="text-gray-500 text-xs" x-text="'(' + opt.count + ')'"></span>
                                                </label>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400 mb-2">Fiyat Aralığı</p>
                        <div class="flex items-center gap-2">
                            <input type="number" x-model.number="minFiyat" @input.debounce.500ms="fetchData()"
                                min="0" step="0.01" placeholder="Min"
                                class="w-full bg-gray-700 border border-gray-600 text-white text-sm rounded-lg px-3 py-2 focus:outline-none focus:border-gaming-500">
                            <span class="text-gray-500">-</span>
                            <input type="number" x-model.number="maxFiyat" @input.debounce.500ms="fetchData()"
                                min="0" step="0.01" placeholder="Max"
                                class="w-full bg-gray-700 border border-gray-600 text-white text-sm rounded-lg px-3 py-2 focus:outline-none focus:border-gaming-500">
                        </div>
                        <p class="text-xs text-gray-500 mt-1" x-show="priceRange && priceRange.max_price > 0"
                            x-text="'₺' + (priceRange?.min_price ?? 0).toLocaleString('tr-TR', {maximumFractionDigits:0}) + ' - ₺' + (priceRange?.max_price ?? 0).toLocaleString('tr-TR', {maximumFractionDigits:0})"></p>
                    </div>

                    <div>
                        <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300 hover:text-white">
                            <input type="checkbox" x-model="stokta" @change="fetchData()"
                                class="rounded border-gray-500 bg-gray-700 text-gaming-500 focus:ring-gaming-500">
                            Sadece stokta olanlar
                        </label>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400 mb-2">Sıralama</p>
                        <select x-model="sira" @change="fetchData()"
                            class="w-full bg-gray-700 border border-gray-600 text-white text-sm rounded-lg px-3 py-2 focus:outline-none focus:border-gaming-500">
                            <option value="">Varsayılan</option>
                            <option value="fiyat_artan">Fiyat (artan)</option>
                            <option value="fiyat_azalan">Fiyat (azalan)</option>
                            <option value="isim">İsim (A-Z)</option>
                            <option value="yeni">Yeniden eskiye</option>
                        </select>
                    </div>

                    <button type="button" @click="clearFilters()"
                        class="w-full text-center bg-gray-600 hover:bg-gray-500 text-white text-sm font-semibold py-2 px-4 rounded-lg transition">
                        Filtreleri temizle
                    </button>
                </div>
            </div>
        </aside>

        {{-- Ürün listesi --}}
        <div class="flex-1 min-w-0">
            <div x-show="loading" class="text-gray-400 text-center py-12">Yükleniyor...</div>

            <div x-show="!loading && products.length === 0" class="text-gray-500 text-center py-12">
                Bu kategoride seçilen filtreye uygun ürün bulunamadı. Filtreleri temizleyebilir veya başka seçenekler deneyebilirsiniz.
            </div>

            <div x-show="!loading && products.length > 0" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                <template x-for="product in products" :key="product.id">
                    <a :href="product.product_url"
                        class="bg-gray-800 border border-gray-700 hover:border-gaming-500 rounded-xl overflow-hidden transition group block">
                        <div class="h-52 overflow-hidden bg-gray-900 relative">
                            <img x-show="product.image_url" :src="product.image_url" :alt="product.name"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <template x-if="!product.image_url">
                                <div class="w-full h-full min-h-52 flex flex-col items-center justify-center bg-gray-900 text-gray-500">
                                    <span class="text-3xl font-bold" x-text="(product.name || '').charAt(0)"></span>
                                </div>
                            </template>
                        </div>
                        <div class="p-5">
                            <span class="text-xs text-gaming-400 font-semibold uppercase" x-text="product.category_name || '-'"></span>
                            <h3 class="text-white font-semibold text-base mt-1 mb-2 line-clamp-2" x-text="product.name"></h3>
                            <p class="text-gray-400 text-sm mb-4 line-clamp-2" x-text="product.description_preview || ''"></p>
                            <div class="flex items-center justify-between">
                                <span class="text-xl font-bold text-green-400" x-text="'₺' + (product.price || 0).toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span>
                                <span class="text-xs" :class="product.stock > 0 ? 'text-green-400' : 'text-red-400'" x-text="product.stock > 0 ? 'Stokta' : 'Tükendi'"></span>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

            {{-- Sayfalama --}}
            <div x-show="!loading && pagination && pagination.last_page > 1" class="mt-8 flex flex-wrap items-center justify-center gap-2">
                <template x-for="link in paginationLinks" :key="link.label">
                    <a :href="link.url" @click.prevent="goToPage(link.page)"
                        class="px-4 py-2 rounded-lg border transition"
                        :class="link.active ? 'bg-gaming-600 border-gaming-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:border-gaming-500'"
                        x-text="link.label"></a>
                </template>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
@include('products.partials.catalog-filter-alpine')
@endpush
@endsection
