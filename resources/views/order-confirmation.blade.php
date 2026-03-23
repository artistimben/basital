@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-7">
        <h1 class="text-2xl font-extrabold text-white mb-2">Siparişiniz Alındı</h1>
        <p class="text-gray-300 mb-6">
            Sipariş No: <span class="font-mono text-white">#{{ $order->order_number }}</span>
        </p>

        <div class="space-y-4">
            <div class="flex justify-between">
                <span class="text-gray-400">Ödeme Yöntemi</span>
                <span class="text-white font-medium">
                    @if(($payment->payment_method ?? '') === 'credit_card')
                        Kredi kartı
                    @else
                        Banka Havalesi
                    @endif
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-400">Ödeme Durumu</span>
                <span class="text-white font-medium">
                    @if(($payment->status ?? '') === 'completed')
                        Tamamlandı
                    @elseif(($payment->status ?? '') === 'failed')
                        Başarısız
                    @else
                        Beklemede
                    @endif
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-400">Tutar</span>
                <span class="text-green-400 font-bold">₺{{ number_format((float) $order->total_amount, 2, ',', '.') }}</span>
            </div>
        </div>

        @if(($payment->payment_method ?? '') === 'bank_transfer' && ($payment->status ?? '') === 'pending')
            <div class="mt-6 space-y-4">
                @if(isset($bankTransferOptions) && $bankTransferOptions->isNotEmpty())
                    <div class="rounded-lg border border-gaming-500/40 bg-gaming-500/5 p-4">
                        <h2 class="text-sm font-semibold text-gaming-300 uppercase tracking-wide mb-3">Havale / EFT bilgileri</h2>
                        <p class="text-gray-400 text-xs mb-4">
                            Lütfen ödemenizi aşağıdaki hesaplardan birine yapın. Açıklama kısmına <span class="text-white font-mono">#{{ $order->order_number }}</span> sipariş numaranızı yazmayı unutmayın.
                        </p>
                        <div class="space-y-3">
                            @foreach($bankTransferOptions as $bank)
                                <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 text-sm">
                                    <p class="text-white font-semibold mb-2">{{ $bank->title }}</p>
                                    <dl class="space-y-1.5 text-gray-300">
                                        @if($bank->bank_name)
                                            <div class="flex flex-col sm:flex-row sm:gap-2">
                                                <dt class="text-gray-500 shrink-0 sm:w-32">Banka</dt>
                                                <dd class="text-white">{{ $bank->bank_name }}</dd>
                                            </div>
                                        @endif
                                        @if($bank->account_holder)
                                            <div class="flex flex-col sm:flex-row sm:gap-2">
                                                <dt class="text-gray-500 shrink-0 sm:w-32">Hesap sahibi</dt>
                                                <dd class="text-white">{{ $bank->account_holder }}</dd>
                                            </div>
                                        @endif
                                        @if($bank->iban)
                                            <div class="flex flex-col sm:flex-row sm:gap-2">
                                                <dt class="text-gray-500 shrink-0 sm:w-32">IBAN</dt>
                                                <dd class="font-mono text-gaming-200 break-all">{{ $bank->iban }}</dd>
                                            </div>
                                        @endif
                                    </dl>
                                    @if($bank->customer_instructions)
                                        <p class="mt-3 pt-3 border-t border-gray-700 text-gray-400 text-xs whitespace-pre-wrap">{{ $bank->customer_instructions }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="bg-gray-900 border border-gray-700 rounded-lg p-4">
                    <p class="text-gray-300 text-sm">
                        Banka havalesi beklemede. Ödemeniz hesabımıza geçtiğinde siparişiniz işleme alınır; durum güncellemeleri hesabınızdan takip edilebilir.
                    </p>
                </div>
            </div>
        @endif

        <div class="mt-6 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('products.index') }}"
               class="text-center bg-gaming-600 hover:bg-gaming-500 text-white font-bold py-3 px-4 rounded transition">
                Alışverişe Devam
            </a>
            <a href="{{ route('cart.index') }}"
               class="text-center bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-4 rounded transition border border-gray-600">
                Sepete Geri Dön
            </a>
        </div>
    </div>
</div>
@endsection

