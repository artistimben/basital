@extends('layouts.admin')

@section('header', 'Gelen Siparişler')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-4">
    <a href="{{ route('admin.accounting.index') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Muhasebe</a>
    <form method="GET" class="flex gap-2 items-center">
        <input type="date" name="from" value="{{ request('from') }}" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
        <input type="date" name="to" value="{{ request('to') }}" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
        <button type="submit" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-sm">Filtrele</button>
    </form>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden mb-4">
    <div class="p-4 border-b border-gray-700 flex justify-between items-center">
        <span class="text-gray-400">Toplam (filtrelenmiş):</span>
        <span class="text-xl font-bold text-green-400">₺{{ number_format($total, 2, ',', '.') }}</span>
    </div>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left">Sipariş No</th>
                <th class="px-4 py-3 text-left">Tarih</th>
                <th class="px-4 py-3 text-left">Müşteri</th>
                <th class="px-4 py-3 text-left">Durum</th>
                <th class="px-4 py-3 text-right">Tutar</th>
                <th class="px-4 py-3 text-right">İşlem</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-700/30">
                <td class="px-4 py-3 font-mono text-white">{{ $order->order_number }}</td>
                <td class="px-4 py-3 text-gray-300">{{ $order->created_at->format('d.m.Y') }}</td>
                <td class="px-4 py-3 text-gray-300">{{ $order->user->name ?? '-' }}</td>
                <td class="px-4 py-3">
                    @php
                        $statusLabels = ['pending' => 'Beklemede', 'processing' => 'İşlemde', 'shipped' => 'Kargoda', 'delivered' => 'Teslim'];
                    @endphp
                    <span class="text-gray-400">{{ $statusLabels[$order->status] ?? $order->status }}</span>
                </td>
                <td class="px-4 py-3 text-right font-semibold text-green-400">₺{{ number_format($order->total_amount, 2, ',', '.') }}</td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-400 hover:text-blue-300">Detay</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Sipariş bulunamadı.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->withQueryString()->links() }}</div>
@endsection
