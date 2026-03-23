@extends('layouts.admin')

@section('header', 'Kargo Yöntemleri')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-200">Kargo Yöntemleri</h2>
    <a href="{{ route('admin.shipping.create') }}"
       class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition">
        + Yeni Kargo Yöntemi
    </a>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left w-12">#</th>
                <th class="px-4 py-3 text-left">Ad</th>
                <th class="px-4 py-3 text-left">Tür</th>
                <th class="px-4 py-3 text-left">Ücret (₺)</th>
                <th class="px-4 py-3 text-left">Min. tutar (ücretsiz)</th>
                <th class="px-4 py-3 text-left">Sıra</th>
                <th class="px-4 py-3 text-left">Durum</th>
                <th class="px-4 py-3 text-right">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($methods as $method)
            <tr class="hover:bg-gray-700/30">
                <td class="px-4 py-3 text-gray-400">{{ $method->id }}</td>
                <td class="px-4 py-3 text-white font-medium">{{ $method->name }}</td>
                <td class="px-4 py-3 text-gray-300">{{ $method->type_label }}</td>
                <td class="px-4 py-3 text-gray-300">₺{{ number_format($method->cost, 2, ',', '.') }}</td>
                <td class="px-4 py-3 text-gray-300">
                    @if($method->min_order_amount)
                        ₺{{ number_format($method->min_order_amount, 2, ',', '.') }} üzeri
                    @else
                        —
                    @endif
                </td>
                <td class="px-4 py-3 text-gray-400">{{ $method->sort_order }}</td>
                <td class="px-4 py-3">
                    @if($method->is_active)
                        <span class="text-green-400">Aktif</span>
                    @else
                        <span class="text-gray-500">Pasif</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.shipping.edit', $method) }}" class="text-blue-400 hover:text-blue-300 mr-3">Düzenle</a>
                    <form action="{{ route('admin.shipping.destroy', $method) }}" method="POST" class="inline" onsubmit="return confirm('Bu kargo yöntemini silmek istediğinize emin misiniz?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Sil</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-8 text-center text-gray-500">Henüz kargo yöntemi yok. "Yeni Kargo Yöntemi" ile ekleyin.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
