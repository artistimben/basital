@extends('layouts.admin')

@section('header', 'Siparişler')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-200">Sipariş Listesi</h2>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

{{-- Filtreler --}}
<form method="GET" class="flex gap-3 mb-4">
    <select name="status"
            class="bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500">
        <option value="">Tüm Durumlar</option>
        <option value="pending"    {{ request('status') == 'pending'    ? 'selected' : '' }}>Beklemede</option>
        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>İşlemde</option>
        <option value="shipped"    {{ request('status') == 'shipped'    ? 'selected' : '' }}>Kargoda</option>
        <option value="delivered"  {{ request('status') == 'delivered'  ? 'selected' : '' }}>Teslim Edildi</option>
        <option value="cancelled"  {{ request('status') == 'cancelled'  ? 'selected' : '' }}>İptal</option>
    </select>
    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm transition">
        Filtrele
    </button>
    <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg text-sm border border-gray-600 transition">
        Temizle
    </a>
</form>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left">Sipariş No</th>
                <th class="px-4 py-3 text-left">Müşteri</th>
                <th class="px-4 py-3 text-left">Tutar</th>
                <th class="px-4 py-3 text-left">Durum</th>
                <th class="px-4 py-3 text-left">Tarih</th>
                <th class="px-4 py-3 text-left">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-750 transition">
                <td class="px-4 py-3 text-white font-mono">#{{ $order->order_number }}</td>
                <td class="px-4 py-3 text-gray-300">{{ $order->user->name ?? '-' }}</td>
                <td class="px-4 py-3 text-green-400">₺{{ number_format($order->total_amount, 2, ',', '.') }}</td>
                <td class="px-4 py-3">
                    @php
                        $statusMap = [
                            'pending'    => ['label' => 'Beklemede', 'class' => 'bg-yellow-700 text-yellow-200'],
                            'processing' => ['label' => 'İşlemde',   'class' => 'bg-blue-700 text-blue-200'],
                            'shipped'    => ['label' => 'Kargoda',   'class' => 'bg-purple-700 text-purple-200'],
                            'delivered'  => ['label' => 'Teslim',    'class' => 'bg-green-700 text-green-200'],
                            'cancelled'  => ['label' => 'İptal',     'class' => 'bg-red-700 text-red-200'],
                        ];
                        $s = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-gray-600 text-gray-300'];
                    @endphp
                    <span class="{{ $s['class'] }} text-xs px-2 py-1 rounded-full">{{ $s['label'] }}</span>
                </td>
                <td class="px-4 py-3 text-gray-400">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="text-blue-400 hover:text-blue-300 text-xs border border-blue-600 px-2 py-1 rounded transition">
                        Detay
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Henüz sipariş bulunmuyor.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
