@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-extrabold text-white mb-8 border-l-4 border-gaming-500 pl-4">Sepetim</h1>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 text-white p-4 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if($items->count() > 0)
    <div class="flex flex-col lg:flex-row gap-8">
        <div class="w-full lg:w-2/3">
            <form action="{{ route('cart.empty') }}" method="POST" class="mb-4" onsubmit="return confirm('Sepeti tamamen boşaltmak istediğinize emin misiniz?');">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg border border-red-500/60 text-red-400 hover:bg-red-500/20 transition text-sm font-medium">
                    Sepeti Boşalt
                </button>
            </form>
            <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
                <table class="w-full text-left text-gray-300">
                    <thead class="bg-gray-700 border-b border-gray-600">
                        <tr>
                            <th class="p-4">Ürün</th>
                            <th class="p-4">Fiyat</th>
                            <th class="p-4">Adet</th>
                            <th class="p-4">Toplam</th>
                            <th class="p-4 w-20 text-center">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        @php
                            $product = $item->product;
                            $maxQty = max(1, (int) $product->stock);
                        @endphp
                        <tr class="border-b border-gray-700 hover:bg-gray-700/50 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('products.show', $product->slug) }}" class="flex-shrink-0 w-16 h-16 rounded-lg bg-gray-900 overflow-hidden border border-gray-600">
                                        @if($product->hasImage())
                                            <img src="{{ $product->image_url }}" alt="" class="w-full h-full object-contain">
                                        @else
                                            <span class="w-full h-full flex items-center justify-center text-gray-500 text-xl font-bold">{{ mb_substr($product->name, 0, 1) }}</span>
                                        @endif
                                    </a>
                                    <a href="{{ route('products.show', $product->slug) }}" class="font-medium text-white hover:text-gaming-400 transition line-clamp-2">{{ $product->name }}</a>
                                </div>
                            </td>
                            <td class="p-4">₺{{ number_format($item->price, 2, ',', '.') }}</td>
                            <td class="p-4">
                                <form action="{{ route('cart.update-quantity', $item->id) }}" method="POST" class="inline-flex items-center gap-1 cart-qty-form">
                                    @csrf
                                    <input type="hidden" name="quantity" value="{{ $item->quantity }}" class="cart-qty-input">
                                    <button type="button" class="cart-qty-minus w-8 h-8 rounded-lg bg-gray-700 hover:bg-gray-600 border border-gray-600 text-white font-bold flex items-center justify-center transition" aria-label="Azalt">−</button>
                                    <span class="cart-qty-display min-w-[2rem] text-center font-medium text-white">{{ $item->quantity }}</span>
                                    <button type="button" class="cart-qty-plus w-8 h-8 rounded-lg bg-gray-700 hover:bg-gray-600 border border-gray-600 text-white font-bold flex items-center justify-center transition disabled:opacity-50 disabled:cursor-not-allowed" aria-label="Artır" data-max="{{ $maxQty }}" @if($item->quantity >= $maxQty) disabled @endif>+</button>
                                </form>
                                @if($maxQty > 0 && $maxQty < 100)
                                    <p class="text-xs text-gray-500 mt-1">Stok: {{ $maxQty }}</p>
                                @endif
                            </td>
                            <td class="p-4 text-green-400 font-bold">₺{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Bu ürünü sepetten kaldırmak istediğinize emin misiniz?');">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg text-red-400 hover:bg-red-500/20 border border-red-500/40 hover:border-red-500 transition" title="Sepetten kaldır" aria-label="Sepetten kaldır">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sipariş Özeti -->
        <div class="w-full lg:w-1/3">
            <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 p-6">
                <h3 class="text-xl font-bold text-white mb-4 border-b border-gray-600 pb-2">Sipariş Özeti</h3>
                <div class="flex justify-between mb-3">
                    <span class="text-gray-400">Ara Toplam:</span>
                    <span class="text-white font-medium">₺{{ number_format($subtotal, 2, ',', '.') }}</span>
                </div>

                @if($shippingMethods->isNotEmpty())
                <form action="{{ route('cart.update-shipping') }}" method="POST" id="cart-shipping-form" class="mb-4 border-b border-gray-700 pb-4"
                      data-subtotal="{{ $subtotal }}">
                    @csrf
                    <p class="text-gray-400 text-sm mb-2">Kargo seçin:</p>
                    <div class="space-y-2">
                        @foreach($shippingMethods as $method)
                            @php
                                $methodCost = $method->getCostForSubtotal($subtotal);
                            @endphp
                            <label class="flex items-center justify-between gap-3 p-3 rounded-lg border border-gray-600 hover:border-gaming-500/50 cursor-pointer transition shipping-option {{ ($selectedMethod && $selectedMethod->id === $method->id) ? 'border-gaming-500 bg-gaming-500/10' : '' }}">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="shipping_method_id" value="{{ $method->id }}"
                                           data-cost="{{ $methodCost }}"
                                           data-name="{{ e($method->name) }}"
                                           {{ ($selectedMethod && $selectedMethod->id === $method->id) ? 'checked' : '' }}
                                           class="shipping-radio text-gaming-500 focus:ring-gaming-500">
                                    <span class="text-white font-medium">{{ $method->name }}</span>
                                </span>
                                <span class="text-green-400 font-semibold shipping-cost-label">
                                    @if($methodCost == 0)
                                        Ücretsiz
                                    @else
                                        ₺{{ number_format($methodCost, 2, ',', '.') }}
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                </form>
                @endif

                <div class="flex justify-between mb-4 {{ $shippingMethods->isEmpty() ? 'border-b border-gray-700 pb-4' : '' }}">
                    <span class="text-gray-400">Kargo:</span>
                    <span id="cart-shipping-line" class="text-green-400 font-medium">
                        @if($selectedMethod && $shippingCost == 0)
                            Ücretsiz{{ $selectedMethod ? ' (' . $selectedMethod->name . ')' : '' }}
                        @elseif($selectedMethod)
                            ₺{{ number_format($shippingCost, 2, ',', '.') }} ({{ $selectedMethod->name }})
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div class="flex justify-between mb-6">
                    <span class="text-lg font-bold text-white">Genel Toplam:</span>
                    <span id="cart-grand-total" class="text-2xl font-bold text-green-400">₺{{ number_format($total, 2, ',', '.') }}</span>
                </div>

                @if($shippingMethods->isNotEmpty() && $selectedMethod)
                    <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="shipping_method_id" value="{{ $selectedMethod->id }}">

                        @auth
                            @if($savedAddresses->isNotEmpty())
                                @php
                                    $defaultAddressId = old('address_id', $savedAddresses->firstWhere('is_default')?->id ?? $savedAddresses->first()->id);
                                @endphp
                                <div class="border-b border-gray-700 pb-4">
                                    <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                                        <span class="text-gray-400 text-sm">Teslimat adresi</span>
                                        <div class="flex flex-wrap items-center gap-2 justify-end shrink-0">
                                            <a href="{{ route('account.addresses.create', ['then' => 'cart']) }}"
                                               class="inline-flex items-center px-2.5 py-1 rounded-md border border-gaming-500/50 bg-gaming-500/10 text-gaming-200 hover:bg-gaming-500/20 text-xs font-semibold transition">
                                                Yeni adres ekle
                                            </a>
                                            <a href="{{ route('account.addresses.index') }}"
                                               class="text-xs text-gray-400 hover:text-gaming-400 transition underline decoration-gray-600 hover:decoration-gaming-400 underline-offset-2">
                                                Adreslerim
                                            </a>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 mb-3">
                                        Kayıtlı adresinizden birini seçin.
                                        @if($savedAddresses->count() > 1)
                                            <span class="text-gray-400">Birden fazla kaydınız varsa listeden farklı bir adres seçebilirsiniz.</span>
                                        @else
                                            <span class="text-gray-400">Farklı bir adresle teslim almak için yeni adres ekleyin veya adreslerinizi yönetin.</span>
                                        @endif
                                    </p>
                                    <div class="space-y-2">
                                        @foreach($savedAddresses as $addr)
                                            @php $addrInputId = 'checkout-address-' . $addr->id; @endphp
                                            <div class="flex items-start gap-2 p-3 rounded-lg border transition {{ (int) $defaultAddressId === (int) $addr->id ? 'border-gaming-500 bg-gaming-500/10' : 'border-gray-600 hover:border-gaming-500/50' }}">
                                                <label for="{{ $addrInputId }}" class="flex items-start gap-3 flex-1 min-w-0 cursor-pointer">
                                                    <input id="{{ $addrInputId }}" type="radio" name="address_id" value="{{ $addr->id }}"
                                                           class="mt-1 text-gaming-500 focus:ring-gaming-500 shrink-0"
                                                           {{ (int) $defaultAddressId === (int) $addr->id ? 'checked' : '' }}>
                                                    <span class="min-w-0">
                                                        <span class="text-white font-medium block">
                                                            {{ $addr->label ?: 'Adres' }}
                                                            @if($addr->is_default)
                                                                <span class="text-xs text-gaming-400 font-normal">(varsayılan)</span>
                                                            @endif
                                                        </span>
                                                        <span class="text-sm text-gray-400 block mt-1 whitespace-pre-wrap">{{ $addr->shipping_address }}</span>
                                                        <span class="text-xs text-gray-500 block mt-1">{{ $addr->phone }}</span>
                                                    </span>
                                                </label>
                                                <a href="{{ route('account.addresses.create', ['then' => 'cart']) }}"
                                                   data-checkout-alt-address-for="{{ $addr->id }}"
                                                   class="checkout-alt-address-btn shrink-0 mt-0.5 inline-flex items-center px-2 py-1 rounded-md border border-gray-600 text-gray-300 hover:border-gaming-500/50 hover:text-gaming-300 text-[11px] font-medium transition {{ (int) $defaultAddressId === (int) $addr->id ? '' : 'hidden' }}"
                                                   title="Yeni adres ekleyip bu siparişte kullanın">
                                                    Farklı adres
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('address_id')
                                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            @else
                                <div class="rounded-xl border border-amber-500/40 bg-amber-500/10 p-4 mb-4">
                                    <p class="text-amber-100 text-sm font-semibold mb-1">Kayıtlı teslimat adresiniz yok</p>
                                    <p class="text-amber-100/80 text-xs mb-3">Hızlı tamamlamak için yeni adres ekleyebilir veya aşağıya adresinizi yazabilirsiniz.</p>
                                    <a href="{{ route('account.addresses.create', ['then' => 'cart']) }}" class="inline-flex items-center px-3 py-2 rounded-lg bg-gaming-600 hover:bg-gaming-500 text-white text-sm font-semibold transition">Yeni adres ekle</a>
                                </div>
                                <div class="border-b border-gray-700 pb-4">
                                    <label class="block text-gray-400 text-sm mb-2">Teslimat adresi</label>
                                    <textarea name="shipping_address"
                                              rows="3"
                                              class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 focus:outline-none focus:border-gaming-500 transition"
                                              placeholder="Örn: Ad Soyad, Mahalle, Cadde, No, İl/İlçe">{{ old('shipping_address') }}</textarea>
                                    @error('shipping_address')
                                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-gray-400 text-sm mb-2">Telefon</label>
                                    <input type="text"
                                           name="phone"
                                           class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 focus:outline-none focus:border-gaming-500 transition"
                                           placeholder="0 (850) 000 00 00"
                                           value="{{ old('phone') }}">
                                    @error('phone')
                                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif
                        @else
                            <div class="border-b border-gray-700 pb-4">
                                <label class="block text-gray-400 text-sm mb-2">Teslimat Adresi</label>
                                <textarea name="shipping_address"
                                          rows="3"
                                          class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 focus:outline-none focus:border-gaming-500 transition"
                                          placeholder="Örn: Ad Soyad, Mahalle, Cadde, No, İl/İlçe">{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-400 text-sm mb-2">Telefon</label>
                                <input type="text"
                                       name="phone"
                                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-2 focus:outline-none focus:border-gaming-500 transition"
                                       placeholder="0 (850) 000 00 00"
                                       value="{{ old('phone') }}">
                                @error('phone')
                                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @endauth

                        @php
                            $ccEnabled = config('payments.credit_card_enabled');
                            $defaultPaymentMethod = old('payment_method', $ccEnabled ? 'credit_card' : 'bank_transfer');
                        @endphp
                        <div class="border-t border-gray-700 pt-4">
                            <label class="block text-gray-400 text-sm mb-2">Ödeme Yöntemi</label>
                            <div class="space-y-2">
                                <label class="flex items-start justify-between gap-3 p-3 rounded-lg border border-gray-600 hover:border-gaming-500/50 cursor-pointer transition">
                                    <span class="flex items-start gap-3">
                                        <input type="radio" name="payment_method" value="credit_card"
                                               class="mt-1 payment-radio text-gaming-500 focus:ring-gaming-500"
                                               {{ $defaultPaymentMethod === 'credit_card' ? 'checked' : '' }}>
                                        <span>
                                            <span class="text-white font-medium block">Kredi Kartı</span>
                                            @if($ccEnabled)
                                                <span class="text-xs text-gray-500 block mt-0.5">Ödeme sayfasına yönlendirilirsiniz.</span>
                                            @else
                                                <span class="text-xs text-amber-400/90 block mt-0.5">Şu an bakımda — Havale/EFT kullanın.</span>
                                            @endif
                                        </span>
                                    </span>
                                </label>

                                <label class="flex items-start justify-between gap-3 p-3 rounded-lg border border-gray-600 hover:border-gaming-500/50 cursor-pointer transition">
                                    <span class="flex items-start gap-3">
                                        <input type="radio" name="payment_method" value="bank_transfer"
                                               class="mt-1 payment-radio text-gaming-500 focus:ring-gaming-500"
                                               {{ $defaultPaymentMethod === 'bank_transfer' ? 'checked' : '' }}>
                                        <span>
                                            <span class="text-white font-medium block">Banka Havalesi</span>
                                            <span class="text-xs text-gray-500 block mt-0.5">Admin onayı gerektirir.</span>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            @error('payment_method')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="block w-full text-center bg-gaming-600 hover:bg-gaming-500 text-white font-bold py-3 px-4 rounded transition">
                            Alışverişi Tamamla
                        </button>
                    </form>
                @else
                    <div class="text-gray-400 text-sm border border-gray-700 rounded-lg p-3">
                        Ödeme yapmak için kargo seçimi gerekmektedir.
                    </div>
                @endif
            </div>
        </div>
    </div>
    @else
    <div class="bg-gray-800 border border-gray-700 p-8 text-center rounded-lg">
        <svg class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        <p class="text-gray-300 text-lg">Sepetiniz şu anda boş.</p>
        <a href="/" class="mt-4 inline-block text-gaming-400 hover:text-gaming-300 transition">Alışverişe Başla &rarr;</a>
    </div>
    @endif
</div>

@if($items->count() > 0 && $shippingMethods->isNotEmpty())
@push('scripts')
<script>
(function() {
    var form = document.getElementById('cart-shipping-form');
    if (!form) return;
    var subtotal = parseFloat(form.dataset.subtotal || 0);
    var shippingLine = document.getElementById('cart-shipping-line');
    var grandTotalEl = document.getElementById('cart-grand-total');
    var radios = form.querySelectorAll('.shipping-radio');
    var options = form.querySelectorAll('.shipping-option');

    function formatMoney(n) {
        return '₺' + n.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function updateTotals() {
        var checked = form.querySelector('.shipping-radio:checked');
        if (!checked) return;
        var cost = parseFloat(checked.dataset.cost || 0);
        var name = checked.dataset.name || '';
        var total = subtotal + cost;
        shippingLine.textContent = cost === 0 ? 'Ücretsiz' + (name ? ' (' + name + ')' : '') : formatMoney(cost) + (name ? ' (' + name + ')' : '');
        grandTotalEl.textContent = formatMoney(total);
        options.forEach(function(lab) {
            var r = lab.querySelector('.shipping-radio');
            if (r && r.checked) {
                lab.classList.add('border-gaming-500', 'bg-gaming-500/10');
                lab.classList.remove('border-gray-600');
            } else {
                lab.classList.remove('border-gaming-500', 'bg-gaming-500/10');
                lab.classList.add('border-gray-600');
            }
        });
    }

    radios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            updateTotals();
            fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } }).catch(function() {});
        });
    });
})();
</script>
@endpush
@endif

@if($items->count() > 0)
@push('scripts')
<script>
(function() {
    document.querySelectorAll('.cart-qty-form').forEach(function(form) {
        var input = form.querySelector('.cart-qty-input');
        var display = form.querySelector('.cart-qty-display');
        var minusBtn = form.querySelector('.cart-qty-minus');
        var plusBtn = form.querySelector('.cart-qty-plus');
        var maxQty = plusBtn ? parseInt(plusBtn.getAttribute('data-max') || '999', 10) : 999;

        function updateQty(newVal) {
            newVal = Math.max(1, Math.min(maxQty, parseInt(newVal, 10) || 1));
            input.value = newVal;
            display.textContent = newVal;
            plusBtn.disabled = newVal >= maxQty;
        }

        minusBtn.addEventListener('click', function() {
            var v = parseInt(input.value, 10) || 1;
            updateQty(v - 1);
            form.submit();
        });
        plusBtn.addEventListener('click', function() {
            if (plusBtn.disabled) return;
            var v = parseInt(input.value, 10) || 1;
            updateQty(v + 1);
            form.submit();
        });
    });
})();
</script>
@endpush
@endif

@if($items->count() > 0 && auth()->check() && $savedAddresses->isNotEmpty())
@push('scripts')
<script>
(function() {
    var addressRadios = document.querySelectorAll('input[name="address_id"]');
    var altBtns = document.querySelectorAll('.checkout-alt-address-btn');
    if (!addressRadios.length || !altBtns.length) return;

    function syncAltAddressButtons() {
        var checked = document.querySelector('input[name="address_id"]:checked');
        var id = checked ? String(checked.value) : '';
        altBtns.forEach(function(btn) {
            var forId = String(btn.getAttribute('data-checkout-alt-address-for') || '');
            if (forId === id) btn.classList.remove('hidden');
            else btn.classList.add('hidden');
        });
    }

    addressRadios.forEach(function(r) {
        r.addEventListener('change', syncAltAddressButtons);
    });
    syncAltAddressButtons();
})();
</script>
@endpush
@endif
@endsection
