@extends('layouts.admin')

@section('header', 'Kategori Düzenle')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.categories.index') }}" class="text-blue-400 hover:text-blue-300 text-sm mb-4 inline-block">← Kategoriler</a>

    <div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg p-6 mt-2">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-400 text-sm mb-1">Kategori Resmi</label>
                @if($category->image)
                    <div class="flex items-center gap-4 mb-2">
                        <img src="{{ $category->image_url }}" alt="" class="w-20 h-20 rounded-lg object-cover border border-gray-600">
                        <label class="flex items-center gap-2 text-sm text-gray-400 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-500 bg-gray-700 text-red-500 focus:ring-red-500">
                            Resmi kaldır
                        </label>
                    </div>
                @endif
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif"
                       class="w-full text-sm text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-600 file:text-white hover:file:bg-gray-500">
                <p class="text-gray-500 text-xs mt-1">Yeni dosya seçerseniz mevcut resmin üzerine yazar. JPG, PNG, WebP, GIF.</p>
                @error('image_file')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm mb-1">Kategori Adı *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                       required>
                @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm mb-1">Slug *</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}"
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                       required>
                @error('slug')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm mb-1">Sıra</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0"
                       class="w-24 bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                <p class="text-gray-500 text-xs mt-1">Ana kategorilerde sıra numarası küçük olan önce görünür (menü ve liste).</p>
                @error('sort_order')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-6">
                <label class="block text-gray-400 text-sm mb-1">Üst Kategori</label>
                <select name="parent_id"
                        class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                    <option value="">-- Üst kategori yok --</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}"
                            {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                Güncelle
            </button>
        </form>
    </div>
</div>
@endsection
