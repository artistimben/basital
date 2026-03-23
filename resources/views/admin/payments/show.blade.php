@extends('layouts.admin')

@section('header', 'Ödeme Detayı')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.payments.index') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Ödemeler</a>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-gray-800 rounded-lg border border-gray-700 shadow-lg p-6">
        <h3 class="text-gray-200 font-semibold text-lg mb-4">
            Ödeme #{{ $payment->id }} (Sipariş #{{ $payment->order->order_number ?? '-' }})
        </h3>

        <div class="overflow-hidden rounded-lg border border-gray-700">
            <table class="w-full text-sm">
                <thead class="bg-gray-700 text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Ürün</th>
                        <th class="px-4 py-3 text-left">Adet</th>
                        <th class="px-4 py-3 text-left">Birim Fiyat</th>
                        <th class="px-4 py-3 text-left">Toplam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach($payment->order->items as $item)
                        <tr>
                            <td class="px-4 py-3 text-white">{{ $item->product->name ?? 'Ürün silinmiş' }}</td>
                            <td class="px-4 py-3 text-gray-300">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-gray-300">₺{{ number_format((float) $item->price, 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-green-400">₺{{ number_format((float) $item->price * (int) $item->quantity, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-700">
                    @if(($payment->order->shipping_cost ?? 0) > 0 || $payment->order->shippingMethod)
                        <tr>
                            <td colspan="3" class="px-4 py-2 text-right text-gray-400">
                                Kargo ({{ $payment->order->shippingMethod?->name ?? '—' }}):
                            </td>
                            <td class="px-4 py-2 text-gray-300">
                                ₺{{ number_format((float) ($payment->order->shipping_cost ?? 0), 2, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-300">Genel Toplam:</td>
                        <td class="px-4 py-3 font-bold text-green-400">
                            ₺{{ number_format((float) $payment->order->total_amount, 2, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-gray-800 rounded-lg border border-gray-700 p-5">
            <h4 class="text-gray-400 text-xs font-semibold uppercase mb-3">Ödeme Bilgileri</h4>
            <p class="text-white font-medium mb-1">
                Yöntem:
                <span class="text-gray-300">
                    @if($payment->payment_method === 'credit_card')
                        Kredi Kartı (Demo)
                    @else
                        Banka Havalesi
                    @endif
                </span>
            </p>
            <p class="text-white font-medium mb-1">
                Durum:
                <span class="text-gray-300">{{ $payment->status }}</span>
            </p>
            <p class="text-white font-medium">
                Transaction:
                <span class="text-gray-300">{{ $payment->transaction_id ?: '-' }}</span>
            </p>
            <p class="text-white font-medium mt-3">
                Tutar:
                <span class="text-green-400 font-bold">
                    ₺{{ number_format((float) $payment->amount, 2, ',', '.') }}
                </span>
            </p>
        </div>

        <div class="bg-gray-800 rounded-lg border border-gray-700 p-5">
            <h4 class="text-gray-400 text-xs font-semibold uppercase mb-3">Müşteri</h4>
            <p class="text-white font-medium">{{ $payment->order->user->name ?? '-' }}</p>
            <p class="text-gray-400 text-sm mt-1">{{ $payment->order->user->email ?? '-' }}</p>
            @if($payment->order->phone)
                <p class="text-gray-400 text-sm mt-1">📞 {{ $payment->order->phone }}</p>
            @endif
            @if($payment->order->shipping_address)
                <p class="text-gray-400 text-sm mt-2">📍 {{ $payment->order->shipping_address }}</p>
            @endif
        </div>

        @if($payment->payment_method === 'bank_transfer' && $payment->status === 'pending')
            <div class="bg-gray-800 rounded-lg border border-gray-700 p-5">
                <h4 class="text-gray-400 text-xs font-semibold uppercase mb-3">Admin Onayı</h4>

                <form action="{{ route('admin.payments.status', $payment) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <label class="block text-gray-400 text-sm mb-1">Yeni Durum</label>
                    <select name="status"
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        <option value="completed">Tamamlandı</option>
                        <option value="failed">Başarısız</option>
                    </select>

                    <label class="block text-gray-400 text-sm mb-1">Transaction ID (opsiyonel)</label>
                    <input type="text"
                           name="transaction_id"
                           class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500"
                           placeholder="örn: HAV-123456"
                           value="{{ old('transaction_id') }}">

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2 rounded-lg transition text-sm">
                        Kaydet
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection

