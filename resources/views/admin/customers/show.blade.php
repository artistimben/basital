@extends('layouts.admin')

@section('header', 'Müşteri Detayı')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.customers.index') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Müşteriler</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 bg-gray-800 rounded-lg border border-gray-700 p-5">
        <h3 class="text-gray-200 font-semibold text-lg mb-3">{{ $customer->name }}</h3>
        <div class="text-gray-400 text-sm">{{ $customer->email }}</div>
        @if($customer->phone)
            <div class="text-gray-400 text-sm mt-2">Telefon: {{ $customer->phone }}</div>
        @endif

        <div class="mt-5 bg-gray-900 border border-gray-700 rounded-lg p-4">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Son Siparişler</div>
            <div class="text-2xl font-bold text-gray-200 mt-1">{{ $orders->total() }}</div>
        </div>
    </div>

    <div class="lg:col-span-2 bg-gray-800 rounded-lg border border-gray-700 p-5">
        <h4 class="text-gray-200 font-semibold text-lg mb-4">Siparişler</h4>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-700 text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Sipariş No</th>
                        <th class="px-4 py-3 text-left">Tutar</th>
                        <th class="px-4 py-3 text-left">Durum</th>
                        <th class="px-4 py-3 text-left">Ödeme</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($orders as $order)
                        @php
                            $paymentStatus = $order->payment?->status;
                            $payLabel = $paymentStatus === 'completed' ? 'Tamamlandı' : ($paymentStatus === 'pending' ? 'Beklemede' : ($paymentStatus ?? '-'));
                            $orderLabel = $order->status ?? '-';
                        @endphp
                        <tr class="hover:bg-gray-750 transition">
                            <td class="px-4 py-3 text-white font-mono">#{{ $order->order_number }}</td>
                            <td class="px-4 py-3 text-green-400">₺{{ number_format((float) $order->total_amount, 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-gray-300">{{ $orderLabel }}</td>
                            <td class="px-4 py-3 text-gray-300">{{ $payLabel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">Sipariş yok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection

