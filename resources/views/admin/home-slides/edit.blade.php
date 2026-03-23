@extends('layouts.admin')

@section('header', 'Slayt Düzenle')

@section('content')
<div class="max-w-2xl">
    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm">
            <ul class="list-disc list-inside">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.home-slides.update', $home_slide) }}" method="POST" enctype="multipart/form-data" class="bg-gray-800 border border-gray-700 rounded-xl p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-gray-400 mb-1">Görsel (isteğe bağlı)</label>
            <div class="bg-gray-900/80 border border-amber-500/40 rounded-lg p-3 mb-2 text-sm">
                <p class="text-amber-300 font-semibold mb-1">Slayt alanını tam doldurması için kullanılacak resim boyutu:</p>
                <p class="text-white font-mono text-base">Genişlik: <strong>1920 px</strong> · Yükseklik: <strong>823 px</strong></p>
                <p class="text-gray-400 text-xs mt-1">Oran: <strong>21:9</strong> (sinematik). Bu boyutta yüklerseniz slayt kutusunu tam doldurur, üstte veya altta boşluk kalmaz. Farklı oranda resim yüklerseniz görsel tam gösterilir ancak üst/altta veya yanlarda koyu boşluk oluşur.</p>
            </div>
            @if($home_slide->image)
                <p class="text-gray-500 text-xs mb-1">Mevcut:</p>
                <img src="{{ $home_slide->image_url }}" alt="" class="w-32 h-20 object-cover rounded mb-2">
            @endif
            <input type="file" name="image" accept="image/*"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Görsel hizalama (oran 21:9 değilse boşlukta görselin konumu)</label>
            <select name="image_position" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                <option value="center" {{ old('image_position', $home_slide->image_position ?? 'center') === 'center' ? 'selected' : '' }}>Orta</option>
                <option value="left" {{ old('image_position', $home_slide->image_position) === 'left' ? 'selected' : '' }}>Sol</option>
                <option value="right" {{ old('image_position', $home_slide->image_position) === 'right' ? 'selected' : '' }}>Sağ</option>
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Üst metin</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $home_slide->subtitle) }}" maxlength="255"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Ana başlık</label>
            <input type="text" name="title" value="{{ old('title', $home_slide->title) }}" maxlength="255"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Rozet metni</label>
            <input type="text" name="badge_text" value="{{ old('badge_text', $home_slide->badge_text) }}" maxlength="255"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Özellik listesi (kırmızı metin, her satır bir madde)</label>
            <textarea name="overlay_content" rows="6" maxlength="5000"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">{{ old('overlay_content', $home_slide->overlay_content) }}</textarea>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Link metni</label>
            <input type="text" name="link_text" value="{{ old('link_text', $home_slide->link_text) }}" maxlength="255"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Link URL</label>
            <input type="text" name="link_url" value="{{ old('link_url', $home_slide->link_url) }}" maxlength="500"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Sıra</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $home_slide->sort_order) }}" min="0"
                   class="w-32 bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $home_slide->is_active) ? 'checked' : '' }}
                       class="rounded border-gray-600 bg-gray-900 text-blue-500 focus:ring-blue-500">
                <span class="text-gray-300">Aktif</span>
            </label>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg transition">Güncelle</button>
            <a href="{{ route('admin.slide-banner.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg transition">İptal</a>
        </div>
    </form>
</div>
@endsection
