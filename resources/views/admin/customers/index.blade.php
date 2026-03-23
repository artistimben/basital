@extends('layouts.admin')

@section('header', 'Müşteriler')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-200">Müşteriler</h2>
    <div class="text-sm text-gray-400">
        Toplam müşteri: <span class="text-gray-200 font-medium">{{ $totalCustomers }}</span>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden mb-6">
    <form method="GET" class="p-4 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[240px]">
            <label class="block text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Ara</label>
            <input name="q"
                   value="{{ request('q') }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500"
                   placeholder="Ad, e-posta veya telefon">
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm transition">
            Ara
        </button>
        <a href="{{ route('admin.customers.index') }}"
           class="text-gray-400 hover:text-white px-4 py-2 rounded-lg text-sm border border-gray-600 transition">
            Temizle
        </a>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
        <div class="text-xs text-gray-400">Aktif Siparişler</div>
        <div class="text-2xl font-bold text-gray-200 mt-1">{{ $totalOrders }}</div>
    </div>
    <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
        <div class="text-xs text-gray-400">Tamamlanan Ödeme Tutarı</div>
        <div class="text-2xl font-bold text-gray-200 mt-1">₺{{ number_format((float) $totalCompletedPayment, 2, ',', '.') }}</div>
    </div>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left">Müşteri</th>
                <th class="px-4 py-3 text-left">E-posta</th>
                <th class="px-4 py-3 text-left">Telefon</th>
                <th class="px-4 py-3 text-left">İşlem</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($customers as $customer)
                <tr class="hover:bg-gray-750 transition">
                    <td class="px-4 py-3">
                        <div class="text-gray-200 font-medium">{{ $customer->name }}</div>
                        <div class="text-gray-500 text-xs">#{{ $customer->id }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-300">{{ $customer->email }}</td>
                    <td class="px-4 py-3 text-gray-300">{{ $customer->phone ?: '-' }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.customers.show', $customer) }}"
                           class="text-blue-400 hover:text-blue-300 text-xs border border-blue-600 px-2 py-1 rounded transition">
                            Detay
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-500">Müşteri bulunamadı.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">
        {{ $customers->links() }}
    </div>
</div>
@endsection

