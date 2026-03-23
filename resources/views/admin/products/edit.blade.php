@extends('layouts.admin')

@section('header', 'Ürünü Düzenle')

@section('content')
<div class="max-w-6xl">
    <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-white text-sm mb-6 inline-flex items-center gap-2 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Ürün Listesine Dön
    </a>

    @if(session('error'))
        <div class="mb-4 p-4 rounded-xl bg-red-900/30 border border-red-700 text-red-200 text-sm">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-900/30 border border-green-700 text-green-200 text-sm">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6 mt-4">
        @csrf @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Sol Kolon: Temel Bilgiler --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        📋 Genel Bilgiler
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-gray-400 text-sm mb-1.5 ml-1">Ürün Adı *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                   placeholder="Ürün başlığını girin..."
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gaming-500/50 focus:border-gaming-500 transition" required>
                            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-400 text-sm mb-1.5 ml-1">Kategori</label>
                            <select name="category_id"
                                    class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition">
                                <option value="">-- Kategori seç --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-400 text-sm mb-1.5 ml-1">Marka</label>
                            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                                   placeholder="Örn: MSI, Apple"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-gray-400 text-sm mb-1.5 ml-1">Barkod Numarası</label>
                            <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}"
                                   placeholder="Barkod veya Seri No"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-gray-400 text-sm mb-1.5 ml-1">Ürün Açıklaması</label>
                            <textarea name="description" rows="5"
                                      placeholder="Ürün özelliklerini ve detaylarını burada anlatın..."
                                      class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Teknik Özellikler Bölümü --}}
                <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl p-6">
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                        <h3 class="text-white font-semibold flex items-center gap-2">
                            ⚙️ Teknik Özellikler
                        </h3>
                        <div class="flex items-center gap-2">
                            @if($product->description && (stripos($product->description, '<table') !== false) && (stripos($product->description, '<td') !== false))
                                <form action="{{ route('admin.products.extractSpecsFromDescription', $product) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs bg-amber-600/20 text-amber-400 hover:bg-amber-600 hover:text-white px-3 py-1.5 rounded-lg transition font-medium border border-amber-600/30">
                                        Açıklamadan çıkar
                                    </button>
                                </form>
                            @endif
                            <button type="button" onclick="addSpecRow()" class="text-xs bg-gaming-600/20 text-gaming-400 hover:bg-gaming-600 hover:text-white px-3 py-1.5 rounded-lg transition font-medium border border-gaming-600/30">
                                + Yeni Özellik Ekle
                            </button>
                        </div>
                    </div>
                    
                    <div id="specs-container" class="space-y-3">
                        @php $specIndex = 0; @endphp
                        @foreach($product->specs as $spec)
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="specs[{{ $specIndex }}][key]" value="{{ $spec->spec_name }}" class="bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-gaming-500 transition">
                            <input type="text" name="specs[{{ $specIndex }}][val]" value="{{ $spec->spec_value }}" class="bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-gaming-500 transition">
                        </div>
                        @php $specIndex++; @endphp
                        @endforeach
                        
                        @if($product->specs->isEmpty())
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="specs[0][key]" placeholder="Özellik Adı" class="bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-gaming-500 transition">
                            <input type="text" name="specs[0][val]" placeholder="Değer" class="bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-gaming-500 transition">
                        </div>
                        @php $specIndex = 1; @endphp
                        @endif
                    </div>
                </div>

                {{-- Ürün Resim Galerisi --}}
                <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        🖼️ Ürün Resim Galerisi
                    </h3>
                    
                    @if(!empty($product->additional_images))
                    <div class="grid grid-cols-4 md:grid-cols-6 gap-3 mb-6">
                        @foreach($product->additional_images as $img)
                        <div class="relative group aspect-square rounded-lg overflow-hidden border border-gray-700 bg-gray-900">
                            <img src="{{ $img }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <span class="text-[8px] text-white px-1 break-all text-center">Mevcut</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-400 text-[10px] uppercase mb-1.5">Yeni Resimler Yükle</label>
                            <input type="file" name="additional_images_files[]" multiple accept="image/*"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-gaming-500 transition mb-2">
                            <p class="text-gray-500 text-[9px]">Yeni yüklenenler mevcut galerinin üstüne eklenir.</p>
                        </div>
                        <div>
                            <label class="block text-gray-400 text-[10px] uppercase mb-1.5">Galeriyi URL ile Düzenle / Ekle</label>
                            <textarea name="additional_images_txt" rows="4" 
                                      placeholder="https://example.com/resim1.jpg"
                                      class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 focus:outline-none focus:border-gaming-500 transition text-[10px] font-mono leading-tight">{{ implode("\n", $product->additional_images ?? []) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sağ Kolon: Fiyat ve Stok --}}
            <div class="space-y-6">
                <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2 text-sm">
                        💰 Fiyatlandırma
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-400 text-xs mb-1.5 ml-1">Alış Fiyatı</label>
                            <div class="flex gap-2">
                                <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}"
                                       class="flex-1 bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">
                                <select name="purchase_currency" class="w-24 bg-gray-900 border border-gray-700 text-white rounded-xl px-2 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">
                                    <option value="TRY" {{ old('purchase_currency', $product->purchase_currency ?? 'TRY') == 'TRY' ? 'selected' : '' }}>TL</option>
                                    <option value="USD" {{ old('purchase_currency', $product->purchase_currency ?? 'TRY') == 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ old('purchase_currency', $product->purchase_currency ?? 'TRY') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-white text-xs mb-1.5 ml-1 font-bold">Satış Fiyatı *</label>
                            <div class="flex gap-2">
                                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                                       class="flex-1 bg-gray-900 border border-gaming-500/50 text-white rounded-xl px-4 py-3 focus:outline-none focus:ring-1 focus:ring-gaming-500 transition text-sm" required>
                                <select name="currency" class="w-24 bg-gray-900 border border-gray-700 text-white rounded-xl px-2 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">
                                    <option value="TRY" {{ old('currency', $product->currency) == 'TRY' ? 'selected' : '' }}>TL</option>
                                    <option value="USD" {{ old('currency', $product->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ old('currency', $product->currency) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                </select>
                            </div>
                            @if($product->currency != 'TRY')
                            <p class="text-gaming-400 text-[10px] mt-1 text-right">Müşteriye: {{ $product->formatted_tl_price }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-gray-400 text-xs mb-1.5 ml-1">KDV Oranı</label>
                            <select name="vat" class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">
                                <option value="20" {{ old('vat', $product->vat) == 20 ? 'selected' : '' }}>%20 (Standart)</option>
                                <option value="10" {{ old('vat', $product->vat) == 10 ? 'selected' : '' }}>%10</option>
                                <option value="1" {{ old('vat', $product->vat) == 1 ? 'selected' : '' }}>%1</option>
                                <option value="0" {{ old('vat', $product->vat) == 0 ? 'selected' : '' }}>%0 (Muaf)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl p-6 text-sm">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        📦 Stok ve Kargo
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-400 text-xs mb-1.5 ml-1">Mevcut Stok *</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-sm" required>
                        </div>
                        <div>
                            <label class="block text-gray-400 text-xs mb-1.5 ml-1">Desi (Hacimsel Ağırlık)</label>
                            <input type="number" step="0.1" name="desi" value="{{ old('desi', $product->desi) }}"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-sm">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl p-6 text-sm">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        ⚙️ Ayarlar
                    </h3>
                    <div class="space-y-4">
                        <label class="flex items-center gap-3 cursor-pointer p-1">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                   class="w-5 h-5 rounded border-gray-700 bg-gray-900 text-gaming-600 focus:ring-gaming-500 transition">
                            <span class="text-gray-300 text-sm font-medium">Satışa Açık</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer p-1">
                            <input type="checkbox" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}
                                   class="w-5 h-5 rounded border-gray-700 bg-gray-900 text-yellow-500 focus:ring-yellow-500 transition">
                            <span class="text-gray-300 text-sm font-medium">Öne Çıkarılan</span>
                        </label>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl p-6 text-sm">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        🖼️ Kapak Görseli
                    </h3>
                    
                    @if($product->image)
                    <div class="mb-4 rounded-xl overflow-hidden border border-gray-700 bg-gray-900 p-1">
                        <img src="{{ $product->image }}" class="w-full h-32 object-contain" alt="Mevcut Kapak">
                        <p class="text-[9px] text-gray-500 mt-1 text-center truncate px-2">{{ $product->image }}</p>
                    </div>
                    @endif

                    <div class="space-y-3">
                        <div>
                            <label class="block text-gray-400 text-[10px] mb-1 uppercase">Yeni Kapak Yükle</label>
                            <input type="file" name="image_file" accept="image/*"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-xs focus:outline-none focus:border-gaming-500 transition">
                        </div>
                        <div>
                            <label class="block text-gray-400 text-[10px] mb-1 uppercase">Veya URL Değiştir</label>
                            <input type="text" name="image" value="{{ old('image', $product->image) }}"
                                   placeholder="Ana görsel URL"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gaming-500 transition text-[10px]">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4 pt-10">
            <a href="{{ route('admin.products.index') }}" class="px-8 py-4 rounded-2xl border border-gray-700 text-gray-400 font-medium hover:bg-gray-800 transition">
                Vazgeç
            </a>
            <button type="submit" class="px-16 py-4 rounded-2xl bg-gaming-600 hover:bg-gaming-500 text-white font-bold shadow-2xl shadow-gaming-600/30 transition transform hover:-translate-y-1">
                Değişiklikleri Kaydet
            </button>
        </div>
    </form>
</div>

<script>
let specIndex = {{ $specIndex }};
function addSpecRow() {
    const container = document.getElementById('specs-container');
    const row = document.createElement('div');
    row.className = 'grid grid-cols-2 gap-4 animate-fadeIn';
    row.innerHTML = `
        <input type="text" name="specs[${specIndex}][key]" placeholder="Özellik Adı" class="bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-gaming-500 transition">
        <input type="text" name="specs[${specIndex}][val]" placeholder="Değer" class="bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 text-sm focus:outline-none focus:border-gaming-500 transition">
    `;
    container.appendChild(row);
    specIndex++;
}
</script>
@endsection
