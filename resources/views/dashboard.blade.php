<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Hesabım
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-semibold">Genel Bakış</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Sipariş ve ödeme durumlarını burada takip edin.</p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('account.orders.index') }}"
                                       class="inline-flex items-center px-3 py-2 bg-gray-900 text-white rounded-md text-sm hover:bg-gray-800 dark:bg-gray-700 dark:hover:bg-gray-600 transition">
                                        Siparişlerim
                                    </a>
                                    <a href="{{ route('account.payments.index') }}"
                                       class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-900 rounded-md text-sm hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 transition">
                                        Ödemelerim
                                    </a>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                                <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-100 dark:border-gray-700">
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Sipariş Sayısı</div>
                                    <div class="text-2xl font-bold mt-1">{{ $ordersCount }}</div>
                                </div>
                                <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-100 dark:border-gray-700">
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Tamamlanan Ödemeler</div>
                                    <div class="text-2xl font-bold mt-1">{{ $completedPaymentsCount }}</div>
                                </div>
                                <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-100 dark:border-gray-700">
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Bekleyen Ödemeler</div>
                                    <div class="text-2xl font-bold mt-1">{{ $pendingPaymentsCount }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Son Siparişler</h3>

                            <div class="mt-4 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead>
                                        <tr class="text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                            <th class="py-2 pr-4">Sipariş</th>
                                            <th class="py-2 pr-4">Tutar</th>
                                            <th class="py-2 pr-4">Sipariş Durumu</th>
                                            <th class="py-2">Ödeme Durumu</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @forelse($recentOrders as $order)
                                            @php
                                                $paymentStatus = $order->payment?->status;
                                                $orderStatus = $order->status ?? '';
                                                $payLabel = $paymentStatus === 'completed' ? 'Tamamlandı' : ($paymentStatus === 'pending' ? 'Beklemede' : ($paymentStatus ?? '-'));
                                                $orderLabel = $orderStatus === 'pending' ? 'Beklemede' : ($orderStatus === 'processing' ? 'İşlemde' : ($orderStatus ?? '-'));
                                            @endphp
                                            <tr>
                                                <td class="py-3 pr-4">
                                                    <a href="{{ route('account.orders.show', $order) }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                                        #{{ $order->order_number }}
                                                    </a>
                                                </td>
                                                <td class="py-3 pr-4 text-gray-900 dark:text-gray-100 font-medium">
                                                    ₺{{ number_format((float) $order->total_amount, 2, ',', '.') }}
                                                </td>
                                                <td class="py-3 pr-4 text-gray-700 dark:text-gray-200">
                                                    {{ $orderLabel }}
                                                </td>
                                                <td class="py-3 text-gray-700 dark:text-gray-200">
                                                    {{ $payLabel }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-6 text-center text-gray-500 dark:text-gray-400">
                                                    Sipariş bulunamadı.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Hızlı Menü</h3>
                            <div class="mt-4 space-y-2">
                                <a href="{{ route('account.orders.index') }}" class="block px-4 py-3 rounded-md bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800 transition">
                                    Siparişlerim
                                </a>
                                <a href="{{ route('account.payments.index') }}" class="block px-4 py-3 rounded-md bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800 transition">
                                    Ödemelerim
                                </a>
                                <a href="{{ route('account.addresses.index') }}" class="block px-4 py-3 rounded-md bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800 transition">
                                    Adreslerim
                                </a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-3 rounded-md bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800 transition">
                                    Profilim
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">İpucu</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">
                                Banka havalesi ile ödeme yaptığınızda ödeme “Beklemede” olarak görünür. Admin ödeme durumunu güncellediğinde “Tamamlandı” olur.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
