@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-gray-800 rounded-lg shadow-lg border border-amber-500/40 p-7">
        <div class="flex items-start gap-3 mb-4">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-500/20 text-amber-300 text-lg font-bold">!</span>
            <div>
                <h1 class="text-xl font-bold text-white">Kredi kartı ödemesi şu an kullanılamıyor</h1>
                <p class="text-gray-400 text-sm mt-1">Sanal POS entegrasyonu tamamlanana kadar bu yöntem bakımdadır.</p>
            </div>
        </div>

        <p class="text-gray-300 text-sm leading-relaxed mb-4">
            Siparişiniz oluşturulmadı; sepetiniz aynen duruyor. Lütfen <strong class="text-white">Banka havalesi / EFT</strong> seçeneği ile ödemenizi tamamlayın veya daha sonra tekrar deneyin.
        </p>

        @isset($grandTotal)
            <p class="text-sm text-gray-500 mb-6">
                Sepet tutarı (tahmini): <span class="text-green-400 font-semibold">₺{{ number_format((float) $grandTotal, 2, ',', '.') }}</span>
            </p>
        @endisset

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('cart.index') }}"
               class="text-center bg-gaming-600 hover:bg-gaming-500 text-white font-bold py-3 px-4 rounded transition">
                Sepete dön — Havale ile öde
            </a>
            <a href="{{ route('products.index') }}"
               class="text-center bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-4 rounded border border-gray-600 transition">
                Alışverişe devam
            </a>
        </div>
    </div>
</div>
@endsection
