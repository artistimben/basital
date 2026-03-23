@extends('layouts.admin')

@section('header', 'Yeni Menü Öğesi')

@section('content')
<div class="max-w-2xl">
    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.top-menu.store') }}" method="POST" class="bg-gray-800 border border-gray-700 rounded-xl p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-gray-400 mb-1">Hangi satırda görünsün? <span class="text-red-400">*</span></label>
            <div class="flex flex-wrap gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="row" value="top" {{ old('row', 'top') === 'top' ? 'checked' : '' }}
                           class="border-gray-600 bg-gray-900 text-blue-500 focus:ring-blue-500">
                    <span class="text-gray-300">Üst bar</span> <span class="text-gray-500 text-xs">(ince şerit)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="row" value="category" {{ old('row') === 'category' ? 'checked' : '' }}
                           class="border-gray-600 bg-gray-900 text-blue-500 focus:ring-blue-500">
                    <span class="text-gray-300">Kategori barı</span> <span class="text-gray-500 text-xs">(renkli şeridin altı)</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Mevcut kategoriden seç (sadece kategori barı için; boş bırakırsanız aşağıda özel başlık/URL girin)</label>
            <select name="category_id" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                <option value="">— Özel başlık ve URL kullan —</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Başlık <span class="text-red-400">*</span> <span class="text-gray-500 font-normal">(kategori seçmediyseniz zorunlu)</span></label>
            <input type="text" name="title" value="{{ old('title') }}" maxlength="255"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                   placeholder="Örn: Kampanyalar">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">URL <span class="text-red-400">*</span> <span class="text-gray-500 font-normal">(kategori seçmediyseniz zorunlu)</span></label>
            <input type="text" name="url" value="{{ old('url') }}" maxlength="500"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                   placeholder="/kampanyalar veya https://...">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Sıra (küçük numara önce görünür)</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                   class="w-32 bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div class="flex flex-wrap gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                       class="rounded border-gray-600 bg-gray-900 text-blue-500 focus:ring-blue-500">
                <span class="text-gray-300">Aktif (menüde göster)</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="open_in_new_tab" value="0">
                <input type="checkbox" name="open_in_new_tab" value="1" {{ old('open_in_new_tab') ? 'checked' : '' }}
                       class="rounded border-gray-600 bg-gray-900 text-blue-500 focus:ring-blue-500">
                <span class="text-gray-300">Yeni sekmede aç</span>
            </label>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">CSS sınıfı (isteğe bağlı)</label>
            <input type="text" name="css_class" value="{{ old('css_class') }}" maxlength="255"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                   placeholder="font-bold text-orange-400">
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                Kaydet
            </button>
            <a href="{{ route('admin.top-menu.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg transition">
                İptal
            </a>
        </div>
    </form>
</div>
@endsection
