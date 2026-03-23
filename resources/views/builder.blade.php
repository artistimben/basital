@extends('layouts.app')

@section('content')
<style>[x-cloak] { display: none !important; }</style>
@php
    $builderParts = $builderParts ?? collect();
    $slugs = $builderParts->pluck('slug')->all();
    $requiredSlugs = $builderParts->where('is_required', true)->pluck('slug')->all();
@endphp
@php
    $stepLabels = $builderParts->pluck('label', 'slug')->all();
@endphp
<div class="max-w-screen-2xl mx-auto py-12 px-4 sm:px-5 lg:px-6" x-data="builderFilter({{ Js::from($slugs) }}, {{ Js::from($requiredSlugs) }}, {{ Js::from($stepLabels) }})" x-init="init()">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-white border-l-4 border-gaming-500 pl-4">Kendi Sistemini Topla</h1>
        <p class="mt-2 text-gray-400">Hayalindeki bilgisayarı parçaları seçerek oluştur. Uyumsuz parçalar otomatik olarak gizlenir.</p>
    </div>

    @if($builderParts->isEmpty())
        <div class="bg-gray-800 border border-gray-700 rounded-lg p-8 text-center text-gray-400">
            <p>PC toplama parça tipleri henüz tanımlanmadı.</p>
            <p class="mt-2 text-sm">Yönetici panelinden <strong>Site Yönetimi → PC Toplama Yönetimi</strong> bölümüne girip İşlemci, Anakart, RAM vb. parça tiplerini ekleyip her birine ürün kategorisi atayabilirsiniz.</p>
        </div>
    @else
    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Sol: Filtreler (sadece adım seçiliyken) -->
        <div class="w-full lg:w-56 flex-shrink-0 order-2 lg:order-1" x-show="currentStep" x-cloak class="hidden lg:block">
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 sticky top-6">
                <h3 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-3">Filtreler</h3>
                <template x-if="Object.keys(filters).length === 0 && !loading">
                    <p class="text-gray-500 text-sm">Bu adım için filtre yok.</p>
                </template>
                <div class="space-y-4" x-show="Object.keys(filters).length > 0">
                    <template x-for="(values, attrName) in filters" :key="attrName">
                        <div class="border-b border-gray-700 pb-3 last:border-0">
                            <div class="text-xs font-medium text-gray-400 mb-2" x-text="attrName"></div>
                            <div class="space-y-1.5 max-h-40 overflow-y-auto">
                                <template x-for="opt in values" :key="opt.id">
                                    <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-300">
                                        <input type="checkbox"
                                            :checked="selectedFilters.includes(opt.id)"
                                            @change="toggleFilter(opt.id)"
                                            class="rounded border-gray-600 bg-gray-900 text-gaming-500 focus:ring-gaming-500">
                                        <span x-text="opt.value"></span>
                                        <span class="text-gray-500 text-xs" x-text="'(' + opt.count + ')'"></span>
                                    </label>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
                <button type="button" x-show="selectedFilters.length > 0" @click="clearFilters()"
                    class="mt-3 w-full text-xs text-gaming-400 hover:text-gaming-300 font-medium">
                    Filtreleri temizle
                </button>
            </div>
        </div>

        <!-- Parça Seçim Listesi -->
        <div class="flex-1 min-w-0 order-1 lg:order-2" id="builder-form">
            @foreach($builderParts as $index => $bp)
            <div class="bg-gray-800 border border-gray-700 rounded-lg mb-4 overflow-hidden">
                <div class="bg-gray-700 px-6 py-4 flex justify-between items-center cursor-pointer"
                    @click="openStep('{{ $bp->slug }}')"
                    :class="{ 'ring-2 ring-gaming-500': currentStep === '{{ $bp->slug }}' }">
                    <h3 class="text-lg font-semibold text-white">{{ $index + 1 }}. {{ $bp->label }}</h3>
                    <span class="text-gaming-400 font-bold" id="selected-name-{{ $bp->slug }}">Seçim Yapılmadı</span>
                </div>
                <div class="p-6" id="step-{{ $bp->slug }}" x-show="currentStep === '{{ $bp->slug }}' && !collapsedSteps.includes('{{ $bp->slug }}')" x-cloak x-transition
                    style="display: none;">
                    <div x-show="loading" class="text-gray-400 text-center py-8">Yükleniyor...</div>
                    <div x-show="!loading && requiresPrevious" class="bg-amber-500/10 border border-amber-500/50 rounded-lg p-6 text-center">
                        <p class="text-amber-400 font-semibold mb-1">Önce <span x-text="requiresPrevious ? requiresPrevious.label : ''"></span> seçin</p>
                        <p class="text-gray-400 text-sm" x-text="stepMessage || 'Anakartlar seçtiğiniz işlemciye uyumlu olacak şekilde listelenir.'"></p>
                    </div>
                    <div x-show="!loading && !requiresPrevious && products.length === 0" class="text-gray-400 text-center py-8">
                        Seçilen filtreye uygun ürün bulunamadı. Filtreleri temizleyebilir veya başka seçenekler deneyebilirsiniz.
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" x-show="!loading && !requiresPrevious && products.length > 0">
                        <template x-for="product in products" :key="product.id">
                            <div class="border border-gray-600 rounded-lg p-4 flex flex-col hover:border-gaming-500 transition cursor-pointer select-part part-{{ $bp->slug }}"
                                :data-id="product.id"
                                :data-price="product.price"
                                :data-name="product.name"
                                :data-specs="JSON.stringify(product.specs || {})"
                                :data-description="product.description_preview || ''"
                                data-type="{{ $bp->slug }}"
                                :data-image="product.image_url || ''"
                                :data-product-url="product.product_url"
                                @click="selectPart($event.currentTarget)">
                                <div class="flex flex-col h-full">
                                    <div class="aspect-square w-full rounded-lg bg-gray-900 overflow-hidden mb-3 flex-shrink-0">
                                        <img x-show="product.image_url" :src="product.image_url" alt="" class="w-full h-full object-contain">
                                        <span x-show="!product.image_url" class="w-full h-full flex items-center justify-center text-gray-500 text-2xl font-bold" x-text="(product.name || '').charAt(0)"></span>
                                    </div>
                                    <h4 class="text-white font-medium text-sm line-clamp-2 leading-tight flex-1" x-text="product.name"></h4>
                                    <p class="text-green-400 font-bold mt-2" x-text="'₺' + (product.price || 0).toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></p>
                                    <button type="button" @click.stop="openProductModal($event.currentTarget.closest('.select-part'))"
                                        class="mt-2 text-gaming-400 hover:text-gaming-300 text-xs font-semibold text-left w-fit">
                                        Özellikler / Detay →
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Sistem Özeti -->
        <div class="w-full lg:w-80 flex-shrink-0 order-3">
            <div class="bg-gray-800 border border-gray-700 p-6 rounded-lg sticky top-6">
                <h3 class="text-xl font-bold text-white mb-4 border-b border-gray-600 pb-2">Sistem Özeti</h3>
                <ul class="space-y-4 mb-6 text-sm text-gray-300">
                    @foreach($builderParts as $bp)
                    <li class="flex justify-between border-b border-gray-700 pb-2"><span class="text-gray-400">{{ $bp->label }}:</span> <span id="summary-{{ $bp->slug }}" class="text-right">Seçilmedi</span></li>
                    @endforeach
                </ul>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-lg font-semibold text-white">Toplam:</span>
                    <span class="text-2xl font-bold text-green-400" id="total-price">₺0,00</span>
                </div>
                <form id="add-to-cart-form" method="POST" action="{{ route('cart.addFromBuilder') }}" @submit.prevent="submitBuilderForm($event)">
                    @csrf
                    <input type="hidden" name="parts" id="hidden-parts" value="{}">
                    <button type="submit" id="add-cart-btn" class="w-full bg-gaming-600 hover:bg-gaming-500 text-white font-bold py-3 px-4 rounded transition opacity-50 cursor-not-allowed" disabled>
                        Tümünü Sepete Ekle
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-2" id="cart-warning">Devam etmek için zorunlu parçaları seçmelisiniz.</p>
                </form>
            </div>
        </div>
    </div>

    <!-- Ürün detay popup -->
    <div id="product-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-modal="true" role="dialog">
        <div class="fixed inset-0 bg-black/70 transition-opacity" onclick="closeProductModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-gray-800 border border-gray-600 rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-hidden flex flex-col" onclick="event.stopPropagation()">
                <button type="button" onclick="closeProductModal()" class="absolute top-3 right-3 z-10 w-10 h-10 rounded-full bg-gray-900/90 hover:bg-gray-700 flex items-center justify-center text-gray-400 hover:text-white transition" aria-label="Kapat">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <div class="flex-1 overflow-y-auto p-6">
                    <div id="modal-image-wrap" class="w-full aspect-square rounded-xl bg-gray-900 overflow-hidden mb-4">
                        <img id="modal-image" src="" alt="" class="w-full h-full object-contain hidden">
                        <span id="modal-image-placeholder" class="w-full h-full flex items-center justify-center text-gray-500 text-4xl font-bold"></span>
                    </div>
                    <h3 id="modal-title" class="text-xl font-bold text-white mb-2"></h3>
                    <p id="modal-price" class="text-green-400 font-bold text-lg mb-4"></p>
                    <div id="modal-specs" class="bg-gray-900/80 rounded-xl p-4 mb-4">
                        <h4 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-3">Teknik Özellikler / Açıklama</h4>
                        <ul id="modal-specs-list" class="space-y-2 text-sm"></ul>
                        <div id="modal-description" class="text-gray-300 text-sm leading-relaxed whitespace-pre-wrap hidden"></div>
                        <p id="modal-specs-empty" class="text-gray-500 text-sm hidden">Özellik bilgisi yok.</p>
                    </div>
                    <a id="modal-product-link" href="#" class="inline-flex items-center gap-2 bg-gaming-600 hover:bg-gaming-500 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                        Ürün sayfasına git
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('builderFilter', (stepSlugs, requiredSlugs, stepLabels) => ({
        stepSlugs: stepSlugs || [],
        requiredSlugs: requiredSlugs || [],
        stepLabels: stepLabels || {},
        currentStep: null,
        selectedFilters: [],
        products: [],
        filters: {},
        loading: false,
        selections: {},
        requiresPrevious: null,
        stepMessage: '',
        collapsedSteps: [],
        apiUrl: '{{ route("api.builder.filter") }}',

        init() {
            this.stepSlugs.forEach(s => { this.selections[s] = null; });
            if (this.stepSlugs.length) this.openStep(this.stepSlugs[0]);
        },

        toggleStepCollapsed(slug) {
            const i = this.collapsedSteps.indexOf(slug);
            if (i === -1) this.collapsedSteps.push(slug);
            else this.collapsedSteps.splice(i, 1);
        },

        openStep(slug) {
            if (this.currentStep === slug) {
                this.toggleStepCollapsed(slug);
                return;
            }
            this.currentStep = slug;
            const j = this.collapsedSteps.indexOf(slug);
            if (j !== -1) this.collapsedSteps.splice(j, 1);
            this.selectedFilters = [];
            this.requiresPrevious = null;
            this.stepMessage = '';
            this.fetchStep();
            this.closeAllStepPanels();
            document.getElementById('step-' + slug)?.classList.remove('hidden');
        },

        closeAllStepPanels() {
            this.stepSlugs.forEach(s => {
                const el = document.getElementById('step-' + s);
                if (el) el.classList.add('hidden');
            });
        },

        async fetchStep() {
            if (!this.currentStep) return;
            this.loading = true;
            this.requiresPrevious = null;
            this.stepMessage = '';
            const params = new URLSearchParams({ step: this.currentStep });
            this.selectedFilters.forEach(id => params.append('filters[]', id));
            if (this.currentStep === 'motherboard' && this.selections.cpu && this.selections.cpu.id) {
                params.set('compatible_product_id', this.selections.cpu.id);
            }
            try {
                const res = await fetch(this.apiUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await res.json();
                this.products = data.products || [];
                this.filters = data.filters || {};
                this.requiresPrevious = data.requires_previous || null;
                this.stepMessage = data.message || '';
            } catch (e) {
                this.products = [];
                this.filters = {};
            }
            this.loading = false;
        },

        toggleFilter(id) {
            const i = this.selectedFilters.indexOf(id);
            if (i === -1) this.selectedFilters.push(id);
            else this.selectedFilters.splice(i, 1);
            this.fetchStep();
        },

        clearFilters() {
            this.selectedFilters = [];
            this.fetchStep();
        },

        selectPart(el) {
            const type = el.getAttribute('data-type');
            if (type === 'motherboard' && !this.selections.cpu) {
                alert('Önce işlemci seçin. Anakartlar seçtiğiniz işlemciye uyumlu olacak şekilde listelenir.');
                return;
            }
            const id = parseInt(el.getAttribute('data-id'), 10);
            const price = parseFloat(el.getAttribute('data-price'));
            const name = el.getAttribute('data-name');
            let specs = {};
            try { specs = JSON.parse(el.getAttribute('data-specs') || '{}'); } catch(e) {}
            if (this.selections[type] && this.selections[type].id === id) {
                this.selections[type] = null;
                el.classList.remove('border-gaming-500', 'bg-gray-800');
                el.classList.add('border-gray-600');
                document.getElementById('selected-name-' + type).innerText = 'Seçim Yapılmadı';
                document.getElementById('summary-' + type).innerText = 'Seçilmedi';
            } else {
                document.querySelectorAll('.part-' + type).forEach(e => {
                    e.classList.remove('border-gaming-500', 'bg-gray-800');
                    e.classList.add('border-gray-600');
                });
                el.classList.remove('border-gray-600');
                el.classList.add('border-gaming-500', 'bg-gray-800');
                this.selections[type] = { id, price, name, specs };
                document.getElementById('selected-name-' + type).innerText = name;
                document.getElementById('summary-' + type).innerText = name;
                if (type === 'cpu') {
                    this.selections.motherboard = null;
                    const mbName = document.getElementById('selected-name-motherboard');
                    const mbSummary = document.getElementById('summary-motherboard');
                    if (mbName) mbName.innerText = 'Seçim Yapılmadı';
                    if (mbSummary) mbSummary.innerText = 'Seçilmedi';
                    document.querySelectorAll('.part-motherboard').forEach(e => {
                        e.classList.remove('border-gaming-500', 'bg-gray-800');
                        e.classList.add('border-gray-600');
                    });
                    if (this.currentStep === 'motherboard') this.fetchStep();
                }
                const idx = this.stepSlugs.indexOf(type);
                if (idx >= 0 && idx < this.stepSlugs.length - 1) this.openStep(this.stepSlugs[idx + 1]);
            }
            this.updateTotal();
            this.checkCompatibility();
        },

        updateTotal() {
            let total = 0;
            const selectedParts = {};
            this.stepSlugs.forEach(slug => {
                if (this.selections[slug]) {
                    total += this.selections[slug].price;
                    selectedParts[slug] = this.selections[slug].id;
                }
            });
            document.getElementById('hidden-parts').value = JSON.stringify(selectedParts);
            document.getElementById('total-price').innerText = '₺' + total.toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const allRequired = this.requiredSlugs.length === 0 || this.requiredSlugs.every(s => this.selections[s]);
            const btn = document.getElementById('add-cart-btn');
            const warn = document.getElementById('cart-warning');
            btn.disabled = false;
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
            if (allRequired) {
                warn.classList.add('hidden');
            } else {
                warn.classList.remove('hidden');
            }
        },

        checkCompatibility() {
            const cpuSpec = this.selections['cpu'] ? this.selections['cpu'].specs : null;
            document.querySelectorAll('.part-motherboard').forEach(el => {
                if (!cpuSpec || !cpuSpec['Soket']) return;
                try {
                    const mbSpecs = JSON.parse(el.getAttribute('data-specs') || '{}');
                    if (mbSpecs['Soket'] && mbSpecs['Soket'] !== cpuSpec['Soket']) {
                        el.classList.add('opacity-25', 'pointer-events-none');
                    } else {
                        el.classList.remove('opacity-25', 'pointer-events-none');
                    }
                } catch(e) {}
            });
        },

        submitBuilderForm(ev) {
            const missing = this.requiredSlugs.filter(s => !this.selections[s]);
            if (missing.length > 0) {
                const names = missing.map(s => this.stepLabels[s] || s).join(', ');
                alert('Sepete ekleyebilmek için şu zorunlu parçaları seçmelisiniz:\n\n' + names);
                return;
            }
            ev.target.submit();
        }
    }));
});

function openProductModal(cardEl) {
    if (!cardEl) return;
    const modal = document.getElementById('product-modal');
    const name = cardEl.getAttribute('data-name') || '';
    const priceVal = cardEl.getAttribute('data-price') || '0';
    const imageUrl = cardEl.getAttribute('data-image') || '';
    const productUrl = cardEl.getAttribute('data-product-url') || '#';
    const specsStr = cardEl.getAttribute('data-specs') || '{}';
    const descriptionText = cardEl.getAttribute('data-description') || '';
    document.getElementById('modal-title').textContent = name;
    document.getElementById('modal-price').textContent = '₺' + parseFloat(priceVal).toLocaleString('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('modal-product-link').href = productUrl;
    const img = document.getElementById('modal-image');
    const placeholder = document.getElementById('modal-image-placeholder');
    if (imageUrl) {
        img.src = imageUrl;
        img.classList.remove('hidden');
        placeholder.classList.add('hidden');
    } else {
        img.classList.add('hidden');
        placeholder.textContent = name ? name.charAt(0).toUpperCase() : '?';
        placeholder.classList.remove('hidden');
    }
    const listEl = document.getElementById('modal-specs-list');
    const descEl = document.getElementById('modal-description');
    const emptySpecs = document.getElementById('modal-specs-empty');
    listEl.innerHTML = '';
    descEl.classList.add('hidden');
    emptySpecs.classList.add('hidden');
    descEl.textContent = '';
    let hasSpecs = false;
    try {
        const specs = JSON.parse(specsStr);
        if (specs && typeof specs === 'object') {
            for (const key in specs) {
                if (specs[key] != null && specs[key] !== '') {
                    hasSpecs = true;
                    const li = document.createElement('li');
                    li.className = 'flex justify-between border-b border-gray-700 pb-2';
                    li.innerHTML = '<span class="text-gray-400">' + escapeHtml(key) + '</span><span class="text-white font-medium">' + escapeHtml(String(specs[key])) + '</span>';
                    listEl.appendChild(li);
                }
            }
        }
    } catch (e) {}
    if (hasSpecs) {
        listEl.classList.remove('hidden');
        descEl.classList.add('hidden');
    } else if (descriptionText.trim()) {
        descEl.textContent = descriptionText.trim();
        descEl.classList.remove('hidden');
        listEl.classList.add('hidden');
    } else {
        emptySpecs.classList.remove('hidden');
        listEl.classList.add('hidden');
    }
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeProductModal() {
    document.getElementById('product-modal').classList.add('hidden');
    document.body.style.overflow = '';
}
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeProductModal(); });
</script>
@endpush
@endsection
