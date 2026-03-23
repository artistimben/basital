@extends('layouts.admin')

@section('header', 'Yönetim Özeti')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 shadow-lg">
        <h3 class="text-gray-400 text-sm font-semibold mb-2">Toplam Sipariş</h3>
        <p class="text-3xl font-bold text-white">{{ $totalOrders }}</p>
    </div>
    
    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 shadow-lg">
        <h3 class="text-gray-400 text-sm font-semibold mb-2">Toplam Gelir</h3>
        <p class="text-3xl font-bold text-green-400">₺{{ number_format($totalRevenue, 2, ',', '.') }}</p>
    </div>
    
    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 shadow-lg">
        <h3 class="text-gray-400 text-sm font-semibold mb-2">Aktif Ürünler</h3>
        <p class="text-3xl font-bold text-blue-400">{{ $totalProducts }}</p>
    </div>
    
    <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 shadow-lg">
        <h3 class="text-gray-400 text-sm font-semibold mb-2">Müşteri Sayısı</h3>
        <p class="text-3xl font-bold text-purple-400">{{ $totalUsers }}</p>
    </div>
</div>

<!-- Example Chart Area -->
<div class="bg-gray-800 rounded-lg p-6 border border-gray-700 shadow-lg mb-8">
    <h3 class="text-gray-200 text-lg font-semibold mb-4">Satış İstatistikleri</h3>
    <div class="h-64 flex items-center justify-center border-2 border-dashed border-gray-600 rounded">
        <span class="text-gray-500">Grafik alanı (Chart.js entegre edilebilir)</span>
    </div>
</div>
@endsection
