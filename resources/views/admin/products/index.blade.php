@extends('layouts.admin')

@section('header', 'Ürünler')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-200">Ürün Listesi</h2>
    <div class="flex gap-2">
        <form action="{{ route('admin.products.deleteAll') }}" method="POST"
              onsubmit="return confirm('TÜM ÜRÜNLER silinecek! Bu işlem geri alınamaz. Emin misiniz?')">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-600 hover:bg-red-500 text-white font-semibold px-4 py-2 rounded-lg transition">
                🗑 Tümünü Sil
            </button>
        </form>
        <a href="{{ route('admin.products.create') }}"
           class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition">
            + Yeni Ürün
        </a>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

{{-- Filtreler --}}
<form method="GET" class="flex flex-wrap gap-3 mb-4 items-end">
    <div>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ürün ara..."
               class="bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500 w-64">
    </div>

    <div>
        <select name="category"
                class="bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500">
            <option value="">Tüm Kategoriler</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col">
        <label class="text-xs text-gray-400 mb-1">Fiyat (TL min)</label>
        <input type="number" step="0.01" min="0" name="min_price" value="{{ request('min_price') }}"
               class="bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500 w-28">
    </div>
    <div class="flex flex-col">
        <label class="text-xs text-gray-400 mb-1">Fiyat (TL max)</label>
        <input type="number" step="0.01" min="0" name="max_price" value="{{ request('max_price') }}"
               class="bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500 w-28">
    </div>

    <div class="flex flex-col">
        <label class="text-xs text-gray-400 mb-1">Stok</label>
        <select name="stock_status"
                class="bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500 w-36">
            <option value="">Tümü</option>
            <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Stok yok (0)</option>
            <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Düşük (1-4)</option>
            <option value="in" {{ request('stock_status') === 'in' ? 'selected' : '' }}>Var (>=5)</option>
        </select>
    </div>

    <div class="flex flex-col">
        <label class="text-xs text-gray-400 mb-1">Durum</label>
        <select name="status"
                class="bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500 w-36">
            <option value="">Tümü</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Pasif</option>
        </select>
    </div>

    <div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm transition">
            Filtrele
        </button>
    </div>

    <div>
        <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg text-sm border border-gray-600 transition">
            Temizle
        </a>
    </div>
</form>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left">#</th>
                <th class="px-4 py-3 text-left">Ürün Adı</th>
                <th class="px-4 py-3 text-left">Kategori</th>
                <th class="px-4 py-3 text-left">Fiyat</th>
                <th class="px-4 py-3 text-left">Stok</th>
                <th class="px-4 py-3 text-left">Durum</th>
                <th class="px-4 py-3 text-left">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($products as $product)
            <tr class="hover:bg-gray-750 transition">
                <td class="px-4 py-3 text-gray-400">{{ $product->id }}</td>
                <td class="px-4 py-3 text-white font-medium">{{ $product->name }}</td>
                <td class="px-4 py-3 text-gray-400">{{ $product->category->name ?? '-' }}</td>
                <td class="px-4 py-3 text-green-400 font-bold whitespace-nowrap">
                    @if($product->currency == 'USD') $ @elseif($product->currency == 'EUR') € @else ₺ @endif
                    {{ number_format($product->price, 2, ',', '.') }}
                    <span class="text-[10px]">{{ $product->currency }}</span>
                    @if($product->currency != 'TRY' && $product->currency != 'TL')
                        <div class="text-[10px] text-gray-400 font-normal mt-0.5">≈ {{ $product->formatted_tl_price }}</div>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <span class="{{ $product->stock < 5 ? 'text-red-400' : 'text-blue-400' }}">{{ $product->stock }}</span>
                </td>
                <td class="px-4 py-3">
                    @if($product->is_active)
                        <span class="bg-green-700 text-green-200 text-xs px-2 py-1 rounded-full">Aktif</span>
                    @else
                        <span class="bg-gray-600 text-gray-300 text-xs px-2 py-1 rounded-full">Pasif</span>
                    @endif
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}"
                       class="text-yellow-400 hover:text-yellow-300 text-xs border border-yellow-600 px-2 py-1 rounded transition">
                        Düzenle
                    </a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('Bu ürünü silmek istediğinize emin misiniz?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-300 text-xs border border-red-600 px-2 py-1 rounded transition">
                            Sil
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-500">Henüz ürün bulunmuyor.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection
