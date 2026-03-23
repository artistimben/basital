@extends('layouts.admin')

@section('header', 'Döviz Kurları Ayarları')

@section('content')
<div class="max-w-2xl">
    <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-gray-700 flex justify-between items-center">
            <div>
                <h3 class="text-white font-semibold flex items-center gap-2">
                    💵 Güncel Kurlar (1 Birim = TL)
                </h3>
                <p class="text-gray-400 text-xs mt-1">Sistemdeki tüm dövizli ürünler bu kurlar üzerinden TL'ye çevrilir.</p>
            </div>
            
            <a href="{{ route('admin.exchange-rates.sync') }}" 
               class="bg-blue-600 hover:bg-blue-500 text-white text-xs px-4 py-2 rounded-lg transition flex items-center gap-2">
               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
               TCMB'den Güncelle
            </a>
        </div>

        <form action="{{ route('admin.exchange-rates.update') }}" method="POST" class="p-6">
            @csrf @method('PUT')
            
            <div class="space-y-4">
                @foreach($rates as $rate)
                <div class="flex items-center gap-4 bg-gray-900/50 p-4 rounded-xl border border-gray-700/50">
                    <div class="w-16 font-bold text-gaming-500 text-lg">{{ $rate->currency_code }}</div>
                    <div class="flex-1">
                        <input type="number" step="0.0001" name="rates[{{ $rate->currency_code }}]" 
                               value="{{ $rate->rate }}"
                               class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-gaming-500 focus:outline-none transition">
                    </div>
                    <div class="text-gray-500 text-sm">TRY</div>
                </div>
                @endforeach
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" 
                        class="bg-gaming-600 hover:bg-gaming-500 text-white font-bold px-8 py-3 rounded-xl shadow-lg transition transform hover:-translate-y-0.5">
                    Kurları Kaydet
                </button>
            </div>
        </form>
    </div>
    
    @if(session('success'))
    <div class="mt-4 bg-green-900/40 border border-green-800 text-green-300 p-4 rounded-xl text-sm animate-fadeIn">
        ✓ {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mt-4 bg-red-900/40 border border-red-800 text-red-300 p-4 rounded-xl text-sm animate-fadeIn">
        ⚠ {{ session('error') }}
    </div>
    @endif
</div>
@endsection
