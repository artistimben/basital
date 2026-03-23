@php
    $option = $option ?? null;
@endphp
<div class="space-y-4">
    <div>
        <label class="block text-gray-400 text-sm mb-1">Tür *</label>
        <select name="type" id="payment-option-type"
                class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            <option value="bank_transfer" {{ old('type', $option?->type ?? 'bank_transfer') === 'bank_transfer' ? 'selected' : '' }}>Banka hesabı (havale / EFT)</option>
            <option value="virtual_pos" {{ old('type', $option?->type) === 'virtual_pos' ? 'selected' : '' }}>Sanal POS</option>
        </select>
        @error('type')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-gray-400 text-sm mb-1">Başlık (yönetim listesi) *</label>
        <input type="text" name="title" value="{{ old('title', $option?->title) }}" required
               class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
               placeholder="Örn: Ziraat TL hesabı veya İyzico üretim">
        @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div id="po-bank-fields" class="space-y-4 border border-gray-700 rounded-lg p-4">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Banka bilgileri</p>
        <div>
            <label class="block text-gray-400 text-sm mb-1">Banka adı *</label>
            <input type="text" name="bank_name" value="{{ old('bank_name', $option?->bank_name) }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            @error('bank_name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-gray-400 text-sm mb-1">Hesap sahibi *</label>
            <input type="text" name="account_holder" value="{{ old('account_holder', $option?->account_holder) }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            @error('account_holder')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-gray-400 text-sm mb-1">IBAN *</label>
            <input type="text" name="iban" value="{{ old('iban', $option?->iban) }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 font-mono text-sm"
                   placeholder="TR00 0000 0000 0000 0000 0000 00">
            @error('iban')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div id="po-pos-fields" class="space-y-4 border border-gray-700 rounded-lg p-4 hidden">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Sanal POS ayarları</p>
        <div>
            <label class="block text-gray-400 text-sm mb-1">Sağlayıcı *</label>
            <input type="text" name="pos_provider" value="{{ old('pos_provider', $option?->pos_provider) }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                   placeholder="İyzico, PayTR, Nestpay, banka sanal POS vb.">
            @error('pos_provider')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-400 text-sm mb-1">Mağaza / üye no</label>
                <input type="text" name="merchant_id" value="{{ old('merchant_id', $option?->merchant_id) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                @error('merchant_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Terminal / mağaza anahtarı</label>
                <input type="text" name="terminal_id" value="{{ old('terminal_id', $option?->terminal_id) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                @error('terminal_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-gray-400 text-sm mb-1">API anahtarı</label>
            <input type="password" name="api_key" autocomplete="new-password"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 font-mono text-sm"
                   placeholder="{{ $option?->api_key ? '•••••••• (değiştirmek için yazın)' : 'API key' }}">
            @error('api_key')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-gray-400 text-sm mb-1">API gizli anahtarı</label>
            <input type="password" name="api_secret" autocomplete="new-password"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 font-mono text-sm"
                   placeholder="{{ $option?->api_secret ? '•••••••• (değiştirmek için yazın)' : 'Secret key' }}">
            @error('api_secret')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-gray-400 text-sm mb-1">Store key (PayTR vb.)</label>
            <input type="password" name="store_key" autocomplete="new-password"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 font-mono text-sm"
                   placeholder="{{ $option?->store_key ? '•••••••• (değiştirmek için yazın)' : 'İsteğe bağlı' }}">
            @error('store_key')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-gray-400 text-sm mb-1">Bildirim (callback) URL</label>
            <input type="url" name="callback_url" value="{{ old('callback_url', $option?->callback_url) }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 text-sm"
                   placeholder="https://...">
            @error('callback_url')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-gray-400 text-sm mb-1">Taksit Seçenekleri</label>
            <textarea name="installment_options_text" rows="4"
                      class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 text-sm"
                      placeholder="Her satır: taksit|açıklama&#10;3|Tek çekim fiyatına 3 taksit&#10;6|+%3 vade farkı">
{{ old('installment_options_text', collect($option?->installment_options ?? [])->map(function($row){ return (($row['months'] ?? '') . '|' . ($row['label'] ?? '')); })->implode("\n")) }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Ürün sayfasındaki "Kredi Kartı Taksitleri" sekmesinde gösterilir.</p>
            @error('installment_options_text')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="block text-gray-400 text-sm mb-1">Müşteriye gösterilecek not</label>
        <textarea name="customer_instructions" rows="3"
                  class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                  placeholder="Örn: Havale açıklamasına sipariş numaranızı yazın.">{{ old('customer_instructions', $option?->customer_instructions) }}</textarea>
        @error('customer_instructions')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-gray-400 text-sm mb-1">Yönetici notu (iç kullanım)</label>
        <textarea name="internal_notes" rows="2"
                  class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                  placeholder="Sadece panelde görülür.">{{ old('internal_notes', $option?->internal_notes) }}</textarea>
        @error('internal_notes')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-gray-400 text-sm mb-1">Sıra</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $option?->sort_order ?? 0) }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            @error('sort_order')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $option?->is_active ?? true) ? 'checked' : '' }}
                       class="rounded border-gray-700 bg-gray-900 text-blue-600 focus:ring-blue-500">
                <span class="text-gray-400 text-sm">Aktif</span>
            </label>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var typeSelect = document.getElementById('payment-option-type');
    var bankFields = document.getElementById('po-bank-fields');
    var posFields = document.getElementById('po-pos-fields');
    if (!typeSelect || !bankFields || !posFields) return;
    function toggle() {
        var isBank = typeSelect.value === 'bank_transfer';
        bankFields.classList.toggle('hidden', !isBank);
        posFields.classList.toggle('hidden', isBank);
    }
    toggle();
    typeSelect.addEventListener('change', toggle);
});
</script>
@endpush
