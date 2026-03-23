@extends('layouts.admin')

@section('header', 'Muhasebe')

@section('content')
@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('admin.accounting.orders') }}" class="bg-gray-800 rounded-xl border border-gray-700 p-6 hover:border-green-500/50 transition">
        <p class="text-gray-400 text-sm font-medium mb-1">Gelen Siparişler</p>
        <p class="text-2xl font-bold text-green-400">₺{{ number_format($ordersTotal, 2, ',', '.') }}</p>
        <p class="text-gray-500 text-xs mt-1">{{ $ordersCount }} sipariş</p>
    </a>
    <a href="{{ route('admin.accounting.expenses') }}" class="bg-gray-800 rounded-xl border border-gray-700 p-6 hover:border-red-500/50 transition">
        <p class="text-gray-400 text-sm font-medium mb-1">Giderler</p>
        <p class="text-2xl font-bold text-red-400">₺{{ number_format($expensesTotal, 2, ',', '.') }}</p>
    </a>
    <a href="{{ route('admin.accounting.receivables') }}" class="bg-gray-800 rounded-xl border border-gray-700 p-6 hover:border-blue-500/50 transition">
        <p class="text-gray-400 text-sm font-medium mb-1">Alacaklar</p>
        <p class="text-2xl font-bold text-blue-400">₺{{ number_format($receivablesTotal, 2, ',', '.') }}</p>
    </a>
    <a href="{{ route('admin.accounting.payables') }}" class="bg-gray-800 rounded-xl border border-gray-700 p-6 hover:border-amber-500/50 transition">
        <p class="text-gray-400 text-sm font-medium mb-1">Borçlar</p>
        <p class="text-2xl font-bold text-amber-400">₺{{ number_format($payablesTotal, 2, ',', '.') }}</p>
    </a>
</div>

<div class="bg-gray-800 rounded-xl border border-gray-700 p-6 mb-8">
    <h3 class="text-lg font-semibold text-white mb-4 border-b border-gray-700 pb-2">Kar / Zarar Özeti</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <p class="text-gray-400 text-sm">Satış Geliri</p>
            <p class="text-xl font-bold text-white">₺{{ number_format($ordersTotal, 2, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-400 text-sm">Mal Maliyeti (COGS)</p>
            <p class="text-xl font-bold text-red-400">- ₺{{ number_format($cogs, 2, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-400 text-sm">Brüt Kar</p>
            <p class="text-xl font-bold {{ $grossProfit >= 0 ? 'text-green-400' : 'text-red-400' }}">₺{{ number_format($grossProfit, 2, ',', '.') }}</p>
        </div>
    </div>
    <div class="mt-4 pt-4 border-t border-gray-700 flex flex-wrap items-center gap-6">
        <div>
            <p class="text-gray-400 text-sm">Toplam Gider</p>
            <p class="text-lg font-bold text-red-400">- ₺{{ number_format($expensesTotal, 2, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-400 text-sm">Net Kar / Zarar</p>
            <p class="text-2xl font-bold {{ $netProfit >= 0 ? 'text-green-400' : 'text-red-400' }}">₺{{ number_format($netProfit, 2, ',', '.') }}</p>
        </div>
        <a href="{{ route('admin.accounting.profit-loss') }}" class="ml-auto bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition">Dönem Kar/Zarar</a>
    </div>
</div>

<div class="flex flex-wrap gap-3">
    <a href="{{ route('admin.accounting.orders') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">Gelen Siparişler</a>
    <a href="{{ route('admin.accounting.expenses') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">Giderler</a>
    <a href="{{ route('admin.accounting.receivables') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">Alacaklar</a>
    <a href="{{ route('admin.accounting.payables') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">Borçlar</a>
    <a href="{{ route('admin.accounting.profit-loss') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm">Kar / Zarar</a>
</div>
@endsection
