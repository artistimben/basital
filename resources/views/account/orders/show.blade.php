<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Sipariş #{{ $order->order_number }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <a href="{{ route('account.orders.index') }}"
                   class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                    ← Siparişlerim
                </a>
                <div class="flex gap-2">
                    <a href="{{ route('account.payments.index') }}"
                       class="inline-flex items-center px-3 py-2 bg-gray-100 dark:bg-gray-800 rounded-md text-sm hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                        Ödemelerim
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Sipariş Kalemleri</h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                        <th class="py-2 pr-4">Ürün</th>
                                        <th class="py-2 pr-4">Adet</th>
                                        <th class="py-2 pr-4">Birim Fiyat</th>
                                        <th class="py-2 pr-4">Toplam</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="py-3 pr-4 text-gray-900 dark:text-gray-100">
                                                {{ $item->product->name ?? 'Ürün silinmiş' }}
                                            </td>
                                            <td class="py-3 pr-4 text-gray-700 dark:text-gray-200">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="py-3 pr-4 text-gray-700 dark:text-gray-200">
                                                ₺{{ number_format((float) $item->price, 2, ',', '.') }}
                                            </td>
                                            <td class="py-3 pr-4 text-green-700 dark:text-green-300 font-medium">
                                                ₺{{ number_format((float) $item->price * (int) $item->quantity, 2, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-300">Kargo</span>
                                <span class="text-gray-900 dark:text-gray-100 font-medium">
                                    @if(($order->shipping_cost ?? 0) > 0)
                                        ₺{{ number_format((float) $order->shipping_cost, 2, ',', '.') }}
                                    @else
                                        Ücretsiz
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between text-base mt-2">
                                <span class="text-gray-700 dark:text-gray-200 font-semibold">Genel Toplam</span>
                                <span class="text-green-700 dark:text-green-300 font-bold">
                                    ₺{{ number_format((float) $order->total_amount, 2, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Teslimat & Ödeme</h3>

                        <div class="space-y-3 text-sm">
                            <div>
                                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Sipariş Durumu</div>
                                <div class="text-gray-900 dark:text-gray-100 font-medium">
                                    {{ $order->status }}
                                </div>
                            </div>
                            <div>
                                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Teslimat Adresi</div>
                                <div class="text-gray-900 dark:text-gray-100">
                                    {{ $order->shipping_address }}
                                </div>
                            </div>
                            @if($order->phone)
                                <div>
                                    <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Telefon</div>
                                    <div class="text-gray-900 dark:text-gray-100">
                                        {{ $order->phone }}
                                    </div>
                                </div>
                            @endif
                            <div>
                                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Kargo Yöntemi</div>
                                <div class="text-gray-900 dark:text-gray-100">
                                    {{ $order->shippingMethod->name ?? '-' }}
                                </div>
                            </div>

                            <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                                @php $payment = $order->payment; @endphp
                                @if($payment)
                                    <div class="flex justify-between gap-4">
                                        <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Ödeme Yöntemi</div>
                                        <div class="text-gray-900 dark:text-gray-100 font-medium">
                                            {{ $payment->payment_method === 'credit_card' ? 'Kredi Kartı (Demo)' : 'Banka Havalesi' }}
                                        </div>
                                    </div>
                                    <div class="flex justify-between gap-4 mt-2">
                                        <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Ödeme Durumu</div>
                                        <div class="text-gray-900 dark:text-gray-100 font-medium">
                                            {{ $payment->status }}
                                        </div>
                                    </div>
                                    <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                        Transaction: {{ $payment->transaction_id ?: '-' }}
                                    </div>
                                @else
                                    <div class="text-gray-600 dark:text-gray-300 text-sm">Ödeme kaydı bulunamadı.</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

