@props(['category', 'filterData'])
@php
    $subcategories = $filterData->subcategories ?? collect();
    $minPrice = $filterData->min_price ?? 0;
    $maxPrice = $filterData->max_price ?? 0;
    $specFilters = $filterData->spec_filters ?? collect();
    $currentMin = request('min_fiyat', '');
    $currentMax = request('max_fiyat', '');
    $stokta = request('stokta', false);
    $currentSort = request('sira', '');
    $currentSub = request('alt_kategori', '');
    $currentSpecs = request('spec', []);
@endphp
<aside class="w-full lg:w-64 flex-shrink-0">
    <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 sticky top-4 space-y-6">
        <h3 class="text-sm font-semibold text-white uppercase tracking-wider border-b border-gray-600 pb-2">Filtreler</h3>

        <form method="get" action="{{ route('products.category', $category->slug) }}" id="filter-form" class="space-y-5">
            @if($subcategories->isNotEmpty())
                <div>
                    <p class="text-xs font-medium text-gray-400 mb-2">Alt Kategoriler</p>
                    <ul class="space-y-1">
                        <li>
                            <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300 hover:text-white">
                                <input type="radio" name="alt_kategori" value="" {{ $currentSub === '' ? 'checked' : '' }} class="rounded border-gray-500 bg-gray-700 text-gaming-500 focus:ring-gaming-500">
                                Tümü
                            </label>
                        </li>
                        @foreach($subcategories as $sub)
                            <li>
                                <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300 hover:text-white">
                                    <input type="radio" name="alt_kategori" value="{{ $sub->slug }}" {{ $currentSub === $sub->slug ? 'checked' : '' }} class="rounded border-gray-500 bg-gray-700 text-gaming-500 focus:ring-gaming-500">
                                    {{ $sub->name }} ({{ $sub->products_count ?? 0 }})
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($specFilters->isNotEmpty())
                <div>
                    <p class="text-xs font-medium text-gray-400 mb-2">Ürün Özellikleri</p>
                    <div class="space-y-4">
                        @foreach($specFilters as $specName => $values)
                            <div>
                                <p class="text-xs text-gray-500 mb-1.5 font-medium">{{ $specName }}</p>
                                <ul class="space-y-1 max-h-40 overflow-y-auto">
                                    @foreach($values as $row)
                                        @php
                                            $val = $row->spec_value;
                                            $count = $row->product_count ?? 0;
                                            $checked = in_array($val, (array)($currentSpecs[$specName] ?? []), true);
                                        @endphp
                                        <li>
                                            <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300 hover:text-white">
                                                <input type="checkbox" name="spec[{{ e($specName) }}][]" value="{{ e($val) }}" {{ $checked ? 'checked' : '' }} class="rounded border-gray-500 bg-gray-700 text-gaming-500 focus:ring-gaming-500">
                                                <span>{{ $val }}</span>
                                                @if($count > 0)
                                                    <span class="text-gray-500 text-xs">({{ $count }})</span>
                                                @endif
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <p class="text-xs font-medium text-gray-400 mb-2">Fiyat Aralığı</p>
                <div class="flex items-center gap-2">
                    <input type="number" name="min_fiyat" value="{{ $currentMin }}" min="0" step="0.01" placeholder="Min"
                           class="w-full bg-gray-700 border border-gray-600 text-white text-sm rounded-lg px-3 py-2 focus:outline-none focus:border-gaming-500">
                    <span class="text-gray-500">-</span>
                    <input type="number" name="max_fiyat" value="{{ $currentMax }}" min="0" step="0.01" placeholder="Max"
                           class="w-full bg-gray-700 border border-gray-600 text-white text-sm rounded-lg px-3 py-2 focus:outline-none focus:border-gaming-500">
                </div>
                @if($maxPrice > 0)
                    <p class="text-xs text-gray-500 mt-1">₺{{ number_format($minPrice, 0, ',', '.') }} - ₺{{ number_format($maxPrice, 0, ',', '.') }}</p>
                @endif
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300 hover:text-white">
                    <input type="checkbox" name="stokta" value="1" {{ $stokta ? 'checked' : '' }} class="rounded border-gray-500 bg-gray-700 text-gaming-500 focus:ring-gaming-500">
                    Sadece stokta olanlar
                </label>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 mb-2">Sıralama</p>
                <select name="sira" class="w-full bg-gray-700 border border-gray-600 text-white text-sm rounded-lg px-3 py-2 focus:outline-none focus:border-gaming-500">
                    <option value="" {{ $currentSort === '' ? 'selected' : '' }}>Varsayılan</option>
                    <option value="fiyat_artan" {{ $currentSort === 'fiyat_artan' ? 'selected' : '' }}>Fiyat (artan)</option>
                    <option value="fiyat_azalan" {{ $currentSort === 'fiyat_azalan' ? 'selected' : '' }}>Fiyat (azalan)</option>
                    <option value="isim" {{ $currentSort === 'isim' ? 'selected' : '' }}>İsim (A-Z)</option>
                    <option value="yeni" {{ $currentSort === 'yeni' ? 'selected' : '' }}>Yeniden eskiye</option>
                </select>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('products.category', $category->slug) }}" class="flex-1 text-center bg-gray-600 hover:bg-gray-500 text-white text-sm font-semibold py-2 px-4 rounded-lg transition">
                    Temizle
                </a>
            </div>
        </form>
    </div>
</aside>
<script>
(function() {
    var form = document.getElementById('filter-form');
    if (!form) return;
    var priceTimeout;
    function submitForm() { form.submit(); }
    function submitFormDebounced(ms) {
        clearTimeout(priceTimeout);
        priceTimeout = setTimeout(submitForm, ms || 400);
    }
    form.addEventListener('change', function(e) {
        var t = e.target;
        if (t.name === 'min_fiyat' || t.name === 'max_fiyat') {
            submitFormDebounced(500);
        } else {
            submitForm();
        }
    });
    form.querySelectorAll('input[name="min_fiyat"], input[name="max_fiyat"]').forEach(function(inp) {
        inp.addEventListener('input', function() { submitFormDebounced(500); });
    });
})();
</script>
