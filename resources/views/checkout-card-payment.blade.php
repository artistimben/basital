@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-7">
        <h1 class="text-2xl font-extrabold text-white mb-1">Kredi kartı ile ödeme</h1>
        <p class="text-gray-400 text-sm mb-6">
            Sipariş <span class="font-mono text-gaming-300">#{{ $order->order_number }}</span>
            — Ödeme henüz tamamlanmadı.
        </p>

        <div class="flex justify-between items-center py-3 border-y border-gray-700 mb-6">
            <span class="text-gray-400">Ödenecek tutar</span>
            <span class="text-2xl font-bold text-green-400">₺{{ number_format((float) $order->total_amount, 2, ',', '.') }}</span>
        </div>

        @if($posOption)
            <p class="text-gray-400 text-xs mb-2">Tanımlı sanal POS kaydı: <span class="text-gray-200">{{ $posOption->title }}</span> ({{ $posOption->pos_provider }})</p>
        @else
            <p class="text-amber-200/90 text-sm mb-4 rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-2">
                Yönetim panelinde <strong class="text-white">Ödeme yöntemleri</strong> bölümünden aktif bir <strong class="text-white">Sanal POS</strong> kaydı ekleyin; API anahtarları burada kullanılacaktır.
            </p>
        @endif

        {{-- Sanal POS sağlayıcısı (İyzico, PayTR vb.) iframe / form çıktısı bu div içine yerleştirilir. --}}
        <div id="virtual-pos-container" class="min-h-[120px] rounded-xl border border-dashed border-gray-600 bg-gray-900/50 p-6 mb-6">
            <p class="text-gray-500 text-sm text-center">
                Ödeme formu burada görünecek.<br>
                <span class="text-xs text-gray-600 mt-2 block">Entegrasyon: <code class="text-gray-400">resources/views/checkout-card-payment.blade.php</code> içinde sağlayıcı SDK veya yönlendirme URL’si bağlanır. Ödeme başarılı olduğunda ödeme kaydı <code class="text-gray-400">completed</code> yapılıp müşteri sipariş onay sayfasına yönlendirilir.</span>
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 text-sm">
            <a href="{{ route('account.orders.show', $order) }}"
               class="text-center text-gaming-400 hover:text-gaming-300 py-2 border border-gray-600 rounded-lg transition">
                Sipariş detayına git
            </a>
            <a href="{{ route('cart.index') }}"
               class="text-center text-gray-400 hover:text-gray-300 py-2 transition">
                Sepete dön
            </a>
        </div>
    </div>
</div>
@endsection
