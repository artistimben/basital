@php
    $shipping = $shipping ?? null;
@endphp
<div class="space-y-4">
    <div>
        <label class="block text-gray-400 text-sm mb-1">Ad *</label>
        <input type="text" name="name" value="{{ old('name', $shipping?->name) }}" required
               class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-gray-400 text-sm mb-1">Açıklama</label>
        <textarea name="description" rows="2" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">{{ old('description', $shipping?->description) }}</textarea>
        @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-gray-400 text-sm mb-1">Tür *</label>
        <select name="type" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" id="shipping-type">
            <option value="fixed" {{ old('type', $shipping?->type ?? 'fixed') == 'fixed' ? 'selected' : '' }}>Sabit ücret</option>
            <option value="free_over" {{ old('type', $shipping?->type) == 'free_over' ? 'selected' : '' }}>Belirli tutar üzeri ücretsiz</option>
            <option value="weight_based" {{ old('type', $shipping?->type) == 'weight_based' ? 'selected' : '' }}>Ağırlığa göre</option>
        </select>
        @error('type')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-gray-400 text-sm mb-1">Kargo ücreti (₺) *</label>
        <input type="number" name="cost" step="0.01" min="0" value="{{ old('cost', $shipping?->cost ?? 0) }}" required
               class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        @error('cost')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div id="min-order-wrap">
        <label class="block text-gray-400 text-sm mb-1">Ücretsiz kargo için min. sipariş tutarı (₺)</label>
        <input type="number" name="min_order_amount" step="0.01" min="0" value="{{ old('min_order_amount', $shipping?->min_order_amount) }}"
               class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="Örn: 500">
        @error('min_order_amount')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-gray-400 text-sm mb-1">Sıra</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $shipping?->sort_order ?? 0) }}"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            @error('sort_order')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $shipping?->is_active ?? true) ? 'checked' : '' }}
                       class="rounded border-gray-700 bg-gray-900 text-blue-600 focus:ring-blue-500">
                <span class="text-gray-400 text-sm">Aktif</span>
            </label>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var typeSelect = document.getElementById('shipping-type');
    var minWrap = document.getElementById('min-order-wrap');
    function toggleMinOrder() {
        minWrap.style.display = typeSelect.value === 'free_over' ? 'block' : 'none';
    }
    toggleMinOrder();
    typeSelect.addEventListener('change', toggleMinOrder);
});
</script>
@endpush
