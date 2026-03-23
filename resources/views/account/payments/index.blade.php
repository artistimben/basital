<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Ödemelerim
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                        <div class="text-sm text-gray-600 dark:text-gray-300">
                            Toplam {{ $payments->total() }} ödeme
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
                                            <th class="py-2 pr-4">Ödeme</th>
                                            <th class="py-2 pr-4">Sipariş</th>
                                            <th class="py-2 pr-4">Yöntem</th>
                                            <th class="py-2 pr-4">Durum</th>
                                            <th class="py-2 pr-4">Tutar</th>
                                            <th class="py-2">Tarih</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @forelse($payments as $payment)
                                            @php
                                                $methodLabel = $payment->payment_method === 'credit_card' ? 'Kredi Kartı (Demo)' : 'Banka Havalesi';
                                                $statusLabel = $payment->status === 'completed' ? 'Tamamlandı' : ($payment->status === 'pending' ? 'Beklemede' : ($payment->status ?? '-'));
                                            @endphp
                                            <tr>
                                                <td class="py-3 pr-4 text-gray-900 dark:text-gray-100 font-medium">
                                                    #{{ $payment->id }}
                                                </td>
                                                <td class="py-3 pr-4">
                                                    @if($payment->order)
                                                        <a href="{{ route('account.orders.show', $payment->order) }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                                                            #{{ $payment->order->order_number }}
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="py-3 pr-4 text-gray-700 dark:text-gray-200">
                                                    {{ $methodLabel }}
                                                </td>
                                                <td class="py-3 pr-4 text-gray-700 dark:text-gray-200">
                                                    {{ $statusLabel }}
                                                </td>
                                                <td class="py-3 pr-4 font-medium text-gray-900 dark:text-gray-100">
                                                    ₺{{ number_format((float) $payment->amount, 2, ',', '.') }}
                                                </td>
                                                <td class="py-3 text-gray-500 dark:text-gray-400">
                                                    {{ $payment->created_at?->format('d.m.Y H:i') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="py-10 text-center text-gray-500 dark:text-gray-400">
                                                    Ödeme bulunamadı.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $payments->links() }}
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

