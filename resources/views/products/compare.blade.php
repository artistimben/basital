@extends('layouts.app')

@section('title', 'Ürün Karşılaştırma | basital.com')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Ürün Karşılaştırma</h1>
        <form method="POST" action="{{ route('products.compare.clear') }}">
            @csrf
            <button class="border border-red-500 text-red-300 hover:bg-red-500/10 px-4 py-2 rounded-lg text-sm">
                Listeyi Temizle
            </button>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-8 text-gray-400">
            Karşılaştırma listesi boş. Ürün sayfasından “Karşılaştırmaya Ekle” ile ürün ekleyebilirsin.
        </div>
    @else
        @php
            $allSpecNames = $products
                ->flatMap(fn ($p) => $p->specs->pluck('spec_name'))
                ->map(fn ($name) => trim((string) $name))
                ->filter()
                ->unique()
                ->values();
        @endphp
        <div class="overflow-x-auto bg-gray-800 border border-gray-700 rounded-xl">
            <table class="w-full min-w-[900px] text-sm">
                <thead class="bg-gray-900 text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left w-48">Özellik</th>
                        @foreach($products as $p)
                            <th class="px-4 py-3 text-left min-w-[220px]">
                                <div class="font-semibold">{{ $p->name }}</div>
                                <div class="text-green-400 mt-1">₺{{ number_format($p->price, 2, ',', '.') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <tr>
                        <td class="px-4 py-3 text-gray-400">Kategori</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3 text-gray-200">{{ $p->category->name ?? '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-4 py-3 text-gray-400">Stok</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3 {{ $p->stock > 0 ? 'text-green-300' : 'text-red-300' }}">
                                {{ $p->stock > 0 ? $p->stock . ' adet' : 'Yok' }}
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-4 py-3 text-gray-400">Marka</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3 text-gray-200">{{ $p->brand ?: '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-4 py-3 text-gray-400">SKU</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3 text-gray-200">{{ $p->sku ?: '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-4 py-3 text-gray-400">Barkod</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3 text-gray-200">{{ $p->barcode ?: '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-4 py-3 text-gray-400">Desi</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3 text-gray-200">{{ $p->desi !== null ? number_format((float) $p->desi, 2, ',', '.') : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-4 py-3 text-gray-400">KDV</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3 text-gray-200">{{ $p->vat !== null ? ((int) $p->vat . '%') : '-' }}</td>
                        @endforeach
                    </tr>

                    @if($allSpecNames->isNotEmpty())
                        <tr class="bg-gray-900/60">
                            <td class="px-4 py-3 text-gray-200 font-semibold">Teknik Özellikler</td>
                            @foreach($products as $p)
                                <td class="px-4 py-3"></td>
                            @endforeach
                        </tr>
                        @foreach($allSpecNames as $specName)
                            <tr>
                                <td class="px-4 py-3 text-gray-400">{{ $specName }}</td>
                                @foreach($products as $p)
                                    @php
                                        $specValue = optional($p->specs->firstWhere('spec_name', $specName))->spec_value;
                                    @endphp
                                    <td class="px-4 py-3 text-gray-200">{{ $specValue ?: '-' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endif
                    <tr>
                        <td class="px-4 py-3 text-gray-400">İşlem</td>
                        @foreach($products as $p)
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('products.show', $p->slug) }}" class="px-3 py-1 rounded border border-blue-500 text-blue-300 text-xs">İncele</a>
                                    <form method="POST" action="{{ route('products.compare.remove', $p) }}">
                                        @csrf
                                        <button class="px-3 py-1 rounded border border-red-500 text-red-300 text-xs">Çıkar</button>
                                    </form>
                                </div>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

