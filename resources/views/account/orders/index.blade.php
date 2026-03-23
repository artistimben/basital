<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Siparişlerim
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                        <div class="text-sm text-gray-600 dark:text-gray-300">
                            Toplam {{ $orders->total() }} sipariş
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('account.index') }}"
                               class="inline-flex items-center px-3 py-2 bg-gray-100 dark:bg-gray-800 rounded-md text-sm hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                                Hesabım
                            </a>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="mt-2 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                    <thead>
                                        <tr class="text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                            <th class="py-2 pr-4">Sipariş</th>
                                            <th class="py-2 pr-4">Tutar</th>
                                            <th class="py-2 pr-4">Sipariş Durumu</th>
                                            <th class="py-2 pr-4">Ödeme Yöntemi</th>
                                            <th class="py-2">Ödeme Durumu</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @forelse($orders as $order)
                                            @php
                                                $payment = $order->payment;
                                                $paymentMethod = $payment?->payment_method === 'credit_card' ? 'Kredi Kartı' : 'Banka Havalesi';
                                                $paymentStatus = $payment?->status;
                                                $paymentLabel = $paymentStatus === 'completed' ? 'Tamamlandı' : ($paymentStatus === 'pending' ? 'Beklemede' : ($paymentStatus ?? '-'));
                                                $orderLabel = $order->status === 'pending' ? 'Beklemede' : ($order->status === 'processing' ? 'İşlemde' : ($order->status ?? '-'));
                                            @endphp
                                            <tr>
                                                <td class="py-3 pr-4">
                                                    <a href="{{ route('account.orders.show', $order) }}"
                                                       class="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                                                        #{{ $order->order_number }}
                                                    </a>
                                                </td>
                                                <td class="py-3 pr-4 text-gray-900 dark:text-gray-100 font-medium">
                                                    ₺{{ number_format((float) $order->total_amount, 2, ',', '.') }}
                                                </td>
                                                <td class="py-3 pr-4 text-gray-700 dark:text-gray-200">
                                                    {{ $orderLabel }}
                                                </td>
                                                <td class="py-3 pr-4 text-gray-700 dark:text-gray-200">
                                                    {{ $payment ? $paymentMethod : '-' }}
                                                </td>
                                                <td class="py-3 text-gray-700 dark:text-gray-200">
                                                    {{ $payment ? $paymentLabel : '-' }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="py-10 text-center text-gray-500 dark:text-gray-400">
                                                    Sipariş bulunamadı.
                                                </td>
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
                </div>

                <div class="lg:col-span-1">
                    @include('account.partials.quick-menu')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

