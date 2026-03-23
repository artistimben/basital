@extends('layouts.admin')

@section('header', 'Banner Düzenle')

@section('content')
<div class="max-w-2xl">
    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm">
            <ul class="list-disc list-inside">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.home-banners.update', $home_banner) }}" method="POST" enctype="multipart/form-data" class="bg-gray-800 border border-gray-700 rounded-xl p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-gray-400 mb-1">Ürün seç (boş = özel banner)</label>
            <select name="product_id" id="banner_product_id" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                <option value="">— Özel banner —</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ old('product_id', $home_banner->product_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div id="custom_fields">
            <div>
                <label class="block text-sm text-gray-400 mb-1">Özel başlık</label>
                <input type="text" name="title" value="{{ old('title', $home_banner->title) }}" maxlength="255"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Link URL</label>
                <input type="text" name="link_url" value="{{ old('link_url', $home_banner->link_url) }}" maxlength="500"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Özel görsel</label>
                @if($home_banner->image_url && !$home_banner->product_id)
                    <img src="{{ $home_banner->image_url }}" alt="" class="w-24 h-24 object-cover rounded mb-2">
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Sıra</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $home_banner->sort_order) }}" min="0"
                   class="w-32 bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $home_banner->is_active) ? 'checked' : '' }}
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
