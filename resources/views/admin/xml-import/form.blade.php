@extends('layouts.admin')

@section('header', ($feed ?? null) ? $feed->name . ' - Düzenle' : 'Yeni XML Kaynağı')

@section('content')
<div class="max-w-7xl mx-auto" x-data="xmlImportHelper()">
    <!-- Tab Navigation -->
    <div class="flex items-center space-x-1 bg-gray-800 p-1 rounded-xl mb-6 border border-gray-700">
        <button @click="tab = 'settings'" 
                :class="tab === 'settings' ? 'bg-blue-600 text-white shadow' : 'text-gray-400 hover:text-white'"
                class="flex-1 py-3 px-4 text-sm font-medium rounded-lg transition-all focus:outline-none">
            <svg class="w-4 h-4 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            Kaynak Ayarları
        </button>
        <button @click="openTagsTab()" 
                :disabled="!{{ ($feed ?? null) ? 'true' : 'false' }}"
                :class="tab === 'tags' ? 'bg-blue-600 text-white shadow' : 'text-gray-400 hover:text-white disabled:opacity-30'"
                class="flex-1 py-3 px-4 text-sm font-medium rounded-lg transition-all focus:outline-none">
            <svg class="w-4 h-4 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
            Etiket Ayarları
        </button>
        <button @click="tab = 'import'" 
                :disabled="!{{ ($feed ?? null) ? 'true' : 'false' }}"
                :class="tab === 'import' ? 'bg-blue-600 text-white shadow' : 'text-gray-400 hover:text-white disabled:opacity-30'"
                class="flex-1 py-3 px-4 text-sm font-medium rounded-lg transition-all focus:outline-none">
            <svg class="w-4 h-4 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            İçe Aktar / Güncelle
        </button>
    </div>

    <!-- Error/Success Messages -->
    <template x-if="errorMessage">
        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/50 text-red-400 rounded-lg">
            <p x-text="errorMessage"></p>
            <template x-if="errorMessage && errorMessage.includes('Stok Kodu')">
                <a href="#" @click.prevent="tab = 'tags'; openTagsTab(); errorMessage = null" class="mt-3 inline-block text-sm font-medium text-blue-400 hover:text-blue-300 underline">
                    → Etiket Ayarları sekmesine git ve SKU eşleştirmesini yap
                </a>
            </template>
        </div>
    </template>
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-500/10 border border-green-500/50 text-green-400 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Content Sections -->
    <div class="bg-gray-800 border border-gray-700 rounded-2xl overflow-hidden shadow-xl shadow-black/20 relative">
        
        <!-- Loading Overlay -->
        <div x-show="loading" class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center">
            <div class="flex flex-col items-center">
                <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-500 mb-4"></div>
                <span class="text-white font-medium">Analiz ediliyor...</span>
            </div>
        </div>

        <!-- Tab: Settings -->
        <div x-show="tab === 'settings'" class="p-8 space-y-8">
            <form action="{{ (optional($feed)->id) ? route('admin.xml-import.update', $feed) : route('admin.xml-import.store') }}" method="POST" enctype="multipart/form-data">
                @csrf @if($feed->id ?? null) @method('PUT') @endif
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-white border-b border-gray-700 pb-2">Temel Ayarlar</h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Kaynak Adı (Örn: Güneş Bilgisayar)</label>
                            <input type="text" name="name" value="{{ $feed->name ?? '' }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg p-3 outline-none focus:border-blue-500 transition" placeholder="Tedarikçi Adı" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">XML URL / Dosya Yolu</label>
                            <input type="text" name="url" value="{{ $feed->url ?? '' }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg p-3 outline-none focus:border-blue-500 transition mb-3" placeholder="https://site.com/feed.xml">
                            <div class="flex items-center text-xs text-gray-500">
                                <span class="mr-2">Veya Dosya Yükle:</span>
                                <input type="file" name="xml_file" class="text-gray-400 cursor-pointer">
                            </div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ ($feed->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-700 bg-gray-900 text-blue-600 focus:ring-blue-500 h-5 w-5 mr-3">
                            <label class="text-sm text-gray-400">Bu kaynağı aktif et (Zamanlayıcı / Otomatik aktarım için)</label>
                        </div>

                        @if((optional($feed)->id) && (optional($feed)->url))
                        <div class="pt-4 border-t border-gray-700">
                            <p class="text-sm text-gray-400 mb-2">URL kaynağı: XML her seferinde dosyaya indirilip işlenir (API limiti için). Son indirme sonrası 1 yedek tutulur.</p>
                            <a href="#" onclick="event.preventDefault(); fetch('{{ route('admin.xml-import.download', $feed) }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } }).then(r=>r.json()).then(d=>{ if(d.success){ alert(d.message || 'XML indirildi.'); location.reload(); } else { alert('Hata: ' + (d.error || 'İndirilemedi.')); } }).catch(e=> alert('Bağlantı hatası: ' + e.message));" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white text-sm font-medium rounded-lg transition">
                                URL'den İndir
                            </a>
                        </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Stok eşiği (altında satışa kapat)</label>
                            <input type="number" name="stock_threshold" value="{{ $feed->stock_threshold ?? 0 }}" min="0" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg p-3 outline-none focus:border-blue-500 transition" placeholder="0">
                            <p class="text-xs text-gray-500 mt-1">Stok bu sayının altına düşen ürünler otomatik olarak "Stok kalmadı" sayılır ve satışa kapatılır.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Zamanlayıcı aralığı (dakika)</label>
                            <input type="number" name="sync_interval_minutes" value="{{ $feed->sync_interval_minutes ?? 30 }}" min="15" max="1440" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg p-3 outline-none focus:border-blue-500 transition" placeholder="30">
                            <p class="text-xs text-gray-500 mt-1">Bu feed ne kadar sık senkronize edilsin (min 15, max 1440 dk). Sunucuda cPanel <strong>Cron</strong> ile her dakika <code class="bg-gray-800 px-1 rounded">php /home/KULLANICI/app/artisan schedule:run</code> çalışmalı; aralık bu alana göre uygulanır.</p>
                        </div>

                    </div>

                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-white border-b border-gray-700 pb-2">XML Yapılandırması</h3>
                        
                        <div class="flex items-end gap-3">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-400 mb-2">Ürün Etiketi (Kapsayıcı)</label>
                                <input type="text" name="product_tag" x-model="analysis.tag" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg p-3 outline-none focus:border-blue-500 transition" placeholder="Örn: XMLUrunView">
                            </div>
                            <button type="button" @click="fetchAnalysis()" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-3 rounded-lg transition text-sm font-bold flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Tara
                            </button>
                        </div>
                        <label class="mt-2 flex items-center gap-2 text-xs text-gray-500 cursor-pointer select-none">
                            <input type="checkbox" x-model="analyzeFromLiveUrl" class="rounded border-gray-600 bg-gray-900 text-blue-600">
                            Taramayı doğrudan URL’den yap
                        </label>
                        <p x-show="analyzeMeta" class="mt-1 text-xs text-gray-600 font-mono" x-text="analyzeMeta ? ('Kaynak: ' + analyzeMeta.source + ' · ' + analyzeMeta.content_bytes + ' bayt') : ''"></p>
                        <template x-if="analysis.candidates && Object.keys(analysis.candidates).length > 0">
                            <div class="mt-4 p-4 bg-gray-900/50 border border-gray-800 rounded-xl">
                                <p class="text-xs text-gray-500 mb-3 uppercase tracking-wider font-bold">XML'de Tespit Edilen Tekrar Eden Etiketler:</p>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="(count, ctag) in analysis.candidates" :key="ctag">
                                        <button type="button" @click="analysis.tag = ctag; fetchAnalysis()" 
                                                class="px-3 py-1.5 rounded-lg text-xs font-mono transition border border-gray-700"
                                                :class="analysis.tag == ctag ? 'bg-blue-600 text-white border-blue-500' : 'bg-gray-800 text-gray-400 hover:border-gray-500'">
                                            <span x-text="ctag"></span>
                                            <span class="ml-1 opacity-50" x-text="'(' + count + ')'"></span>
                                        </button>
                                    </template>
                                </div>
                                <p class="mt-3 text-[10px] text-gray-600 italic">* Ürünlerinizin olduğu ana etiketi yukarıdan seçin. (Güneş XML için genellikle XMLUrunView)</p>
                            </div>
                        </template>

                        <template x-if="analysis.category_path_preview">
                            <div class="mt-4 p-4 bg-green-900/20 border border-green-700/50 rounded-xl">
                                <p class="text-xs text-green-400 font-semibold mb-1">Tespit edilen kategori ağacı (ilk ürün):</p>
                                <p class="text-white font-mono text-sm" x-text="analysis.category_path_preview"></p>
                                <p class="mt-2 text-[10px] text-gray-500">Aktarımda bu yol üst → alt şeklinde site kategorilerine eklenecek.</p>
                            </div>
                        </template>
                        <template x-if="analysis.sample && Object.keys(analysis.sample).length > 0 && !analysis.category_path_preview">
                            <div class="mt-4 p-4 bg-amber-900/20 border border-amber-700/50 rounded-xl">
                                <p class="text-xs text-amber-400">Kategori yolu tespit edilemedi. XML'de <code class="bg-gray-800 px-1">AnaKategoriAd</code>, <code class="bg-gray-800 px-1">AltKategoriAd</code>, <code class="bg-gray-800 px-1">Kategori</code> veya tam yol içeren bir alan olmalı.</p>
                            </div>
                        </template>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Kategori Ayırıcı</label>
                            <input type="text" name="category_separator" value="{{ $feed->category_separator ?? ' > ' }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg p-3 outline-none focus:border-blue-500 transition" placeholder="Örn: > veya |">
                        </div>

                        <div class="flex items-start gap-3">
                            <input type="checkbox" name="update_categories_from_xml" value="1" id="update_categories_from_xml" {{ ($feed->update_categories_from_xml ?? true) ? 'checked' : '' }} class="rounded border-gray-700 bg-gray-900 text-blue-600 focus:ring-blue-500 h-5 w-5 mt-0.5">
                            <label for="update_categories_from_xml" class="text-sm text-gray-400">
                                <span class="font-medium text-gray-300">XML güncellemesinde kategorileri güncelle</span><br>
                                <span class="text-xs text-gray-500">İşaretli değilse: Yeni kategori oluşturulmaz, mevcut ürünlerin kategori ataması değiştirilmez; sadece XML’deki yol mevcut bir kategoriyle eşleşirse yeni ürünler o kategoride listelenir. Kendi yaptığınız kategori sıralaması korunur.</span>
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Benzersiz Anahtar (Primary Key)</label>
                            <select name="primary_key" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg p-3 outline-none focus:border-blue-500 transition">
                                <option value="sku" {{ ($feed->primary_key ?? '') == 'sku' ? 'selected' : '' }}>Stok Kodu (SKU)</option>
                                <option value="barcode" {{ ($feed->primary_key ?? '') == 'barcode' ? 'selected' : '' }}>Barkod</option>
                                <option value="id" {{ ($feed->primary_key ?? '') == 'id' ? 'selected' : '' }}>XML ID</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-700 flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-bold transition">
                        Ayarları Kaydet ve Devam Et
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab: Tag Settings -->
        <div x-show="tab === 'tags'" class="p-8 space-y-6">
            <div class="bg-blue-500/10 border border-blue-500/20 rounded-2xl p-6 mb-8 flex items-start gap-4 animate-fade-in">
                <div class="p-3 bg-blue-500 rounded-xl text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-1">Eksik Alan mı Görüyorsunuz?</h4>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Eğer "Fiyat", "Ad" gibi alanlar listede yoksa muhtemelen yanlış <strong>Ürün Etiketi</strong> seçilmiştir. 
                        Aşağıdaki butonları kullanarak XML içindeki diğer ana bölümleri tarayabilirsiniz. 
                        <span class="text-blue-400">Güneş XML için genellikle <strong>XMLUrunView</strong> seçilmelidir.</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-8 p-6 bg-gray-900/30 border border-gray-800 rounded-2xl">
                <div class="flex-1 w-full">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2 tracking-widest">Aktif Ürün Kapsayıcı Etiketi</label>
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="analysis.tag" class="flex-1 bg-gray-900 border border-gray-700 text-white rounded-lg p-3 font-mono text-sm outline-none focus:border-blue-500 transition" placeholder="Etiket adı...">
                        <button type="button" @click="fetchAnalysis()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition font-bold text-sm">
                            Yenile / Tara
                        </button>
                    </div>
                    <label class="mt-3 flex items-center gap-2 text-xs text-gray-400 cursor-pointer select-none">
                        <input type="checkbox" x-model="analyzeFromLiveUrl" class="rounded border-gray-600 bg-gray-900 text-blue-600">
                        Taramayı doğrudan URL’den yap (diskteki dosyayı yok say — indirme şüphesinde işaretleyin)
                    </label>
                    <p x-show="analyzeMeta" class="mt-2 text-xs text-gray-500 font-mono" x-text="analyzeMeta ? ('Okunan kaynak: ' + analyzeMeta.source + ' · ' + analyzeMeta.content_bytes + ' bayt') : ''"></p>
                </div>
                <div class="w-px h-12 bg-gray-800 hidden md:block"></div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Tespit Edilen</span>
                        <span class="text-2xl font-bold text-white font-mono" x-text="analysis.count">0</span>
                        <span class="text-gray-500 text-sm italic">Adet Ürün</span>
                    </div>
                </div>
            </div>

            <template x-if="analysis.candidates && Object.keys(analysis.candidates).length > 0">
                <div class="p-4 bg-gray-900/50 border border-gray-800 rounded-xl mb-6">
                    <p class="text-xs text-gray-500 mb-3 uppercase tracking-wider font-bold">Alternatif Etiketler (Buradan Değiştirebilirsiniz):</p>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(count, ctag) in analysis.candidates" :key="ctag">
                            <button type="button" @click="analysis.tag = ctag; fetchAnalysis()" 
                                    class="px-4 py-2 rounded-xl text-xs font-mono transition border shadow-sm"
                                    :class="analysis.tag == ctag ? 'bg-blue-600 text-white border-blue-500 scale-105 shadow-blue-900/20' : 'bg-gray-800 text-gray-400 border-gray-700 hover:border-gray-500'">
                                <span x-text="ctag"></span>
                                <span class="ml-1 opacity-50" x-text="'(' + count + ')'"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            <form action="{{ (optional($feed)->id) ? route('admin.xml-import.update', $feed) : '#' }}" method="POST">
                @csrf @method('PUT') <input type="hidden" name="product_tag" :value="analysis.tag">
                <div class="overflow-x-auto rounded-xl border border-gray-700 shadow-lg">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-900/50 border-b border-gray-700">
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">XML Etiketi</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Örnek Veri</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-64">Eşleşecek Alan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <template x-for="(value, tag) in analysis.sample" :key="tag">
                                <tr class="hover:bg-gray-700/30 transition border-gray-800">
                                    <td class="px-6 py-4 font-mono text-xs text-blue-400" x-text="tag"></td>
                                    <td class="px-6 py-4 text-sm text-gray-300 truncate max-w-xs" x-text="value" :title="value"></td>
                                    <td class="px-6 py-4">
                                        <select :name="'field_mapping[' + tag + ']'" class="w-full bg-gray-900 border border-gray-800 text-white rounded-lg p-2 text-sm outline-none focus:border-blue-500 transition">
                                            <option value="skip">-- Atla --</option>
                                            @foreach($productFields as $key => $label)
                                                <option value="{{ $key }}" :selected="mapping[tag] == '{{ $key }}'">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-bold transition shadow-lg shadow-blue-900/40">
                        Eşleştirmeleri Kaydet
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab: Import Progress -->
        <div x-show="tab === 'import'" class="p-8 text-center space-y-6">
            <div class="border-2 border-dashed border-gray-700 rounded-3xl p-12 overflow-hidden relative">
                <template x-if="!importing">
                    <div class="space-y-6">
                        <div class="bg-blue-600/10 border border-blue-600/20 rounded-2xl p-8 mb-4 max-w-2xl mx-auto text-left">
                            <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Dikkat Edilmesi Gerekenler
                            </h3>
                            <div class="text-sm text-gray-400 space-y-4">
                                <p>Sistemin ürünleri kaydedebilmesi için <strong>Etiket Ayarları</strong> sekmesinde aşağıdaki eşleştirmeyi mutlaka yapmalısınız:</p>
                                <div class="bg-gray-900/50 p-4 rounded-xl border border-gray-800 font-mono text-xs">
                                    <span class="text-blue-400">Ürün Kodu (veya ID)</span> XML Etiketi <span class="text-white">---></span> <span class="text-green-400">Stok Kodu (SKU)</span>
                                </div>
                                <p class="text-xs italic text-gray-500">* Eğer bu eşleştirme yapılmazsa, sistem hangi ürünün hangisi olduğunu anlayamaz ve 0 ürün eklenmiş gibi görünür.</p>
                            </div>
                        </div>
                        <button @click="startProcess()" class="bg-blue-600 hover:bg-blue-700 text-white px-12 py-4 rounded-full font-bold text-lg shadow-xl shadow-blue-900/40 transition transform hover:scale-105 active:scale-95 flex items-center mx-auto">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                            Şimdi Aktarımı Başlat
                        </button>
                    </div>
                </template>

                <template x-if="importing">
                    <div class="space-y-8 animate-fade-in">
                        <div class="flex justify-between items-end mb-2">
                            <span class="text-white font-bold text-xl" x-text="importWarning ? 'Aktarım bitti — kontrol gerekli' : (finished ? 'Aktarım Tamamlandı!' : 'Aktarım Devam Ediyor...')"></span>
                            <span class="text-blue-400 font-mono text-3xl font-bold" x-text="progress + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-900 rounded-full h-6 overflow-hidden border-2 border-gray-700 shadow-inner">
                            <div class="bg-gradient-to-r from-blue-600 via-indigo-500 to-green-500 h-full transition-all duration-300 shadow-lg shadow-blue-500/30" :style="'width: ' + progress + '%'"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                            <div class="bg-gray-900/80 p-6 rounded-2xl border border-gray-700 shadow-lg">
                                <span class="block text-gray-500 text-xs uppercase font-bold mb-2 tracking-widest">İşlenen</span>
                                <span class="text-white text-4xl font-mono font-bold" x-text="importStats.current">0</span>
                                <span class="text-gray-600 text-sm block mt-1" x-text="'/ ' + importStats.total"></span>
                            </div>
                            <div class="bg-gray-900/80 p-6 rounded-2xl border border-gray-700 shadow-lg">
                                <span class="block text-green-500 text-xs uppercase font-bold mb-2 tracking-widest">Yeni Eklenen</span>
                                <span class="text-green-400 text-4xl font-mono font-bold" x-text="importStats.inserted">0</span>
                            </div>
                            <div class="bg-gray-900/80 p-6 rounded-2xl border border-gray-700 shadow-lg">
                                <span class="block text-blue-500 text-xs uppercase font-bold mb-2 tracking-widest">Güncellenen</span>
                                <span class="text-blue-400 text-4xl font-mono font-bold" x-text="importStats.updated">0</span>
                            </div>
                            <div class="bg-gray-900/80 p-6 rounded-2xl border border-amber-900/40 shadow-lg md:col-span-3">
                                <span class="block text-amber-500 text-xs uppercase font-bold mb-2 tracking-widest">Atlanan (SKU / anahtar yok)</span>
                                <span class="text-amber-200 text-4xl font-mono font-bold" x-text="importStats.skipped">0</span>
                                <span class="text-gray-500 text-xs block mt-1">XML satırında eşleşen benzersiz anahtar bulunamadı</span>
                            </div>
                        </div>

                        <template x-if="importWarning">
                            <div class="mt-4 p-4 rounded-xl border border-amber-500/50 bg-amber-500/10 text-amber-100 text-sm text-left max-w-2xl mx-auto" x-text="importWarning"></div>
                        </template>
                        
                        <template x-if="finished">
                            <div class="mt-8">
                                <a href="{{ route('admin.xml-import.index') }}" class="inline-flex items-center text-blue-400 hover:text-blue-300 font-bold transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                    Listeye Geri Dön
                                </a>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>
<script>
function xmlImportHelper() {
    return {
        tab: 'settings',
        loading: false,
        errorMessage: null,
        feedId: {{ ($feed->id ?? 'null') }},
        analysis: { tag: '{{ $feed->product_tag ?? "" }}', candidates: {}, sample: {}, count: 0 },
        mapping: @json($feed->field_mapping ?? []),
        analyzeFromLiveUrl: false,
        analyzeMeta: null,

        // Import Stats
        importing: false,
        finished: false,
        progress: 0,
        importWarning: null,
        importStats: { total: 0, current: 0, inserted: 0, updated: 0, skipped: 0 },

        async openTagsTab() {
            this.tab = 'tags';
            if (this.analysis.count === 0 && this.feedId) {
                await this.fetchAnalysis();
            }
        },

        async fetchAnalysis() {
            this.loading = true;
            this.errorMessage = null;
            this.analyzeMeta = null;
            try {
                const params = new URLSearchParams();
                if (this.analysis.tag) params.set('tag', this.analysis.tag);
                if (this.analyzeFromLiveUrl) params.set('from_url', '1');
                const qs = params.toString();
                const url = `/admin/xml-ithalat/${this.feedId}/analiz` + (qs ? `?${qs}` : '');

                const response = await fetch(url);
                const data = await response.json();
                if (data.meta) this.analyzeMeta = data.meta;
                if (data.error) this.errorMessage = data.error;
                else {
                    this.analysis = { tag: data.tag, candidates: data.candidates || {}, sample: data.sample || {}, count: data.count || 0, category_path_preview: data.category_path_preview || null };
                    if (data.suggested_sku_tag && !Object.values(this.mapping).includes('sku')) {
                        this.mapping = { ...this.mapping, [data.suggested_sku_tag]: 'sku' };
                    }
                }
            } catch (e) { this.errorMessage = 'Sistem hatası oluştu.'; }
            this.loading = false;
        },

        async startProcess() {
            this.importing = true;
            this.finished = false;
            this.progress = 0;
            this.errorMessage = null;
            this.importWarning = null;
            this.importStats = { total: 0, current: 0, inserted: 0, updated: 0, skipped: 0 };
            
            try {
                const startRes = await fetch(`/admin/xml-ithalat/${this.feedId}/aktar`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                const startData = await startRes.json();
                
                if (startData.error) {
                    this.errorMessage = startData.error;
                    this.importing = false;
                    return;
                }

                this.importStats.total = startData.total || 0;
                if (startData.warning) {
                    this.importWarning = startData.warning;
                }

                if (this.importStats.total === 0) {
                    this.finished = true;
                    this.progress = 100;
                    this.importStats.current = 0;
                    return;
                }

                await this.processNextChunk(0);
            } catch (e) {
                this.errorMessage = 'Aktarım başlatılamadı. Sunucu bağlantısını kontrol edin.';
                this.importing = false;
            }
        },

        async processNextChunk(offset) {
            if (!this.importing) return;
            
            try {
                const res = await fetch(`/admin/xml-ithalat/${this.feedId}/aktar/parca`, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                    },
                    body: JSON.stringify({ offset: offset })
                });
                const data = await res.json();

                if (data.error) {
                    this.errorMessage = data.error;
                    this.importing = false;
                    return;
                }
                
                this.importStats.current = data.current;
                this.importStats.inserted += data.inserted;
                this.importStats.updated += data.updated;
                this.importStats.skipped += (data.skipped_no_pk || 0);
                
                if (this.importStats.total > 0) {
                    this.progress = Math.round((data.current / this.importStats.total) * 100);
                }

                if (!data.finished) {
                    await this.processNextChunk(data.current);
                } else {
                    this.finished = true;
                    if (!this.importWarning && this.importStats.total > 0
                        && this.importStats.inserted === 0 && this.importStats.updated === 0
                        && this.importStats.skipped > 0) {
                        this.importWarning = 'Hiç ürün eklenmedi veya güncellenmedi. ' + this.importStats.skipped + ' kayıtta benzersiz anahtar (Stok Kodu / SKU) bulunamadı. Etiket Ayarlarında doğru alanın "Stok Kodu (SKU)" ile eşlendiğinden ve XML\'de bu alanın dolu olduğundan emin olun.';
                    }
                    fetch(`/admin/xml-ithalat/${this.feedId}/aktar/tamamlandi`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ inserted: this.importStats.inserted, updated: this.importStats.updated })
                    }).catch(() => {});
                }
            } catch (e) {
                this.errorMessage = 'Aktarım sırasında teknik bir hata oluştu.';
                this.importing = false;
            }
        }
    }
}
</script>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.5s ease-out forwards;
}
</style>
@endsection
