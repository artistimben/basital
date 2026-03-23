@extends('layouts.admin')

@section('header', 'Footer Yönetimi')

@section('content')
<div class="max-w-4xl">
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <p class="text-gray-400 text-sm mb-4">
        Footer içeriği tüm sayfalarda aynı gösterilir. Listeden bölümü seçip tıklayarak ayarları düzenleyin. Boş alanlar footer'da görünmez.
    </p>

    <form action="{{ route('admin.footer.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-2">
            {{-- 1. Site adı & Copyright --}}
            <details class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden">
                <summary class="flex items-center justify-between px-4 py-3 cursor-pointer list-none text-white font-medium hover:bg-gray-700/50 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400 group-open:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Site adı ve Copyright
                    </span>
                    <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </summary>
                <div class="px-4 pb-4 pt-0 border-t border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Site adı / Footer başlığı</label>
                            <input type="text" name="footer_title" value="{{ old('footer_title', $footer_title ?? 'Basital.com') }}"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="Basital.com">
                            @error('footer_title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Copyright metni</label>
                            <textarea name="footer_copyright" rows="2" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">{{ old('footer_copyright', $footer_copyright ?? '') }}</textarea>
                            @error('footer_copyright')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </details>

            {{-- 2. İletişim --}}
            <details class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden">
                <summary class="flex items-center justify-between px-4 py-3 cursor-pointer list-none text-white font-medium hover:bg-gray-700/50 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400 group-open:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        İletişim bilgileri
                    </span>
                    <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </summary>
                <div class="px-4 pb-4 pt-0 border-t border-gray-700">
                    <div class="space-y-4 pt-4">
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Adres</label>
                            <input type="text" name="footer_address" value="{{ old('footer_address', $footer_address ?? '') }}"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="Örn: Örnek Mah. Site Cad. No:1 İstanbul">
                            @error('footer_address')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-gray-400 mb-1">Telefon</label>
                                <input type="text" name="footer_phone" value="{{ old('footer_phone', $footer_phone ?? '') }}"
                                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="0 (850) 000 00 00">
                                @error('footer_phone')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm text-gray-400 mb-1">E-posta</label>
                                <input type="email" name="footer_email" value="{{ old('footer_email', $footer_email ?? '') }}"
                                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="info@basital.com">
                                @error('footer_email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </details>

            {{-- 3. Kurumsal linkler (ekle / çıkar) --}}
            <details class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden">
                <summary class="flex items-center justify-between px-4 py-3 cursor-pointer list-none text-white font-medium hover:bg-gray-700/50 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400 group-open:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Kurumsal linkler
                    </span>
                    <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </summary>
                <div class="px-4 pb-4 pt-0 border-t border-gray-700 pt-4">
                    <p class="text-gray-500 text-xs mb-3">Listeden link ekleyin veya çıkarın. Sadece URL dolu olanlar footer'da görünür.</p>
                    <div id="footer-kurumsal-rows" class="space-y-3">
                        @foreach($footer_links_kurumsal ?? [] as $i => $link)
                        <div class="footer-dyn-row flex flex-wrap gap-2 items-end">
                            <input type="text" name="footer_links_kurumsal[{{ $i }}][label]" value="{{ old('footer_links_kurumsal.'.$i.'.label', $link['label'] ?? '') }}" placeholder="Başlık (örn: Hakkımızda)" class="flex-1 min-w-[120px] bg-gray-900 border border-gray-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                            <input type="text" name="footer_links_kurumsal[{{ $i }}][url]" value="{{ old('footer_links_kurumsal.'.$i.'.url', $link['url'] ?? '') }}" placeholder="/sayfa veya https://..." class="flex-1 min-w-[180px] bg-gray-900 border border-gray-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                            <button type="button" class="footer-remove-btn px-3 py-2 rounded-lg bg-red-900/50 text-red-400 hover:bg-red-800/50 text-sm border border-red-700/50">Sil</button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-kurumsal" class="mt-3 px-4 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm border border-gray-600">+ Yeni link ekle</button>
                </div>
            </details>

            {{-- 4. Yardım linkleri (ekle / çıkar) --}}
            <details class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden">
                <summary class="flex items-center justify-between px-4 py-3 cursor-pointer list-none text-white font-medium hover:bg-gray-700/50 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400 group-open:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Yardım / Destek linkleri
                    </span>
                    <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </summary>
                <div class="px-4 pb-4 pt-0 border-t border-gray-700 pt-4">
                    <p class="text-gray-500 text-xs mb-3">Listeden link ekleyin veya çıkarın.</p>
                    <div id="footer-yardim-rows" class="space-y-3">
                        @foreach($footer_links_yardim ?? [] as $i => $link)
                        <div class="footer-dyn-row flex flex-wrap gap-2 items-end">
                            <input type="text" name="footer_links_yardim[{{ $i }}][label]" value="{{ old('footer_links_yardim.'.$i.'.label', $link['label'] ?? '') }}" placeholder="Başlık (örn: SSS)" class="flex-1 min-w-[120px] bg-gray-900 border border-gray-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                            <input type="text" name="footer_links_yardim[{{ $i }}][url]" value="{{ old('footer_links_yardim.'.$i.'.url', $link['url'] ?? '') }}" placeholder="/sss veya https://..." class="flex-1 min-w-[180px] bg-gray-900 border border-gray-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                            <button type="button" class="footer-remove-btn px-3 py-2 rounded-lg bg-red-900/50 text-red-400 hover:bg-red-800/50 text-sm border border-red-700/50">Sil</button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-yardim" class="mt-3 px-4 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm border border-gray-600">+ Yeni link ekle</button>
                </div>
            </details>

            {{-- 5. Sosyal medya --}}
            <details class="group bg-gray-800 border border-gray-700 rounded-lg overflow-hidden">
                <summary class="flex items-center justify-between px-4 py-3 cursor-pointer list-none text-white font-medium hover:bg-gray-700/50 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400 group-open:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-3.414 1.994 1.994 0 013.414-1.414L13 18h4v-4h2V8z"></path></svg>
                        Sosyal medya
                    </span>
                    <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </summary>
                <div class="px-4 pb-4 pt-0 border-t border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-4">
                        <div><label class="block text-sm text-gray-400 mb-1">Facebook</label><input type="url" name="footer_social_facebook" value="{{ old('footer_social_facebook', $footer_social_facebook ?? '') }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="https://facebook.com/..."></div>
                        <div><label class="block text-sm text-gray-400 mb-1">Instagram</label><input type="url" name="footer_social_instagram" value="{{ old('footer_social_instagram', $footer_social_instagram ?? '') }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="https://instagram.com/..."></div>
                        <div><label class="block text-sm text-gray-400 mb-1">X (Twitter)</label><input type="url" name="footer_social_twitter" value="{{ old('footer_social_twitter', $footer_social_twitter ?? '') }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="https://x.com/..."></div>
                        <div><label class="block text-sm text-gray-400 mb-1">YouTube</label><input type="url" name="footer_social_youtube" value="{{ old('footer_social_youtube', $footer_social_youtube ?? '') }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="https://youtube.com/..."></div>
                        <div><label class="block text-sm text-gray-400 mb-1">LinkedIn</label><input type="url" name="footer_social_linkedin" value="{{ old('footer_social_linkedin', $footer_social_linkedin ?? '') }}" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500" placeholder="https://linkedin.com/..."></div>
                    </div>
                </div>
            </details>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-8 py-3 rounded-lg transition">
                Tümünü Kaydet
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function() {
    function addRow(containerId, namePrefix) {
        var container = document.getElementById(containerId);
        if (!container) return;
        var rows = container.querySelectorAll('.footer-dyn-row');
        var idx = rows.length;
        var div = document.createElement('div');
        div.className = 'footer-dyn-row flex flex-wrap gap-2 items-end';
        div.innerHTML =
            '<input type="text" name="' + namePrefix + '[' + idx + '][label]" placeholder="Başlık" class="flex-1 min-w-[120px] bg-gray-900 border border-gray-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500">' +
            '<input type="text" name="' + namePrefix + '[' + idx + '][url]" placeholder="/sayfa veya https://..." class="flex-1 min-w-[180px] bg-gray-900 border border-gray-700 text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500">' +
            '<button type="button" class="footer-remove-btn px-3 py-2 rounded-lg bg-red-900/50 text-red-400 hover:bg-red-800/50 text-sm border border-red-700/50">Sil</button>';
        container.appendChild(div);
    }

    document.getElementById('add-kurumsal')?.addEventListener('click', function() {
        addRow('footer-kurumsal-rows', 'footer_links_kurumsal');
    });
    document.getElementById('add-yardim')?.addEventListener('click', function() {
        addRow('footer-yardim-rows', 'footer_links_yardim');
    });

    document.querySelectorAll('#footer-kurumsal-rows, #footer-yardim-rows').forEach(function(container) {
        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('footer-remove-btn')) {
                var row = e.target.closest('.footer-dyn-row');
                if (row) row.remove();
            }
        });
    });
})();
</script>
@endpush
@endsection
