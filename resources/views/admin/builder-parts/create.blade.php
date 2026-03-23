@extends('layouts.admin')

@section('header', 'Yeni PC Toplama Parçası')

@section('content')
<div class="max-w-2xl">
    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm">
            <ul class="list-disc list-inside">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.builder-parts.store') }}" method="POST" class="bg-gray-800 border border-gray-700 rounded-xl p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-gray-400 mb-1">Parça adı (PC Topla sayfasında görünecek)</label>
            <input type="text" name="label" value="{{ old('label') }}" required maxlength="255"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                   placeholder="Örn: İşlemci (CPU)">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Slug (İngilizce, boşluksuz; örn: cpu, motherboard)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" required maxlength="50"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 font-mono"
                   placeholder="cpu">
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Ürün kategorileri (bu parça için hangi kategorilerdeki ürünler listelensin — birden fazla seçebilirsiniz, Ctrl/Cmd ile çoklu seçim)</label>
            <select name="category_ids[]" multiple size="12"
                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ in_array($cat->id, old('category_ids', [])) ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-400 mb-1">Sıra</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                   class="w-32 bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_required" value="0">
                <input type="checkbox" name="is_required" value="1" {{ old('is_required') ? 'checked' : '' }}
                       class="rounded border-gray-600 bg-gray-900 text-blue-500 focus:ring-blue-500">
                <span class="text-gray-300">Zorunlu parça (sepete eklemek için en az bu parçalardan biri seçilmeli)</span>
            </label>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg transition">Kaydet</button>
            <a href="{{ route('admin.builder-parts.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg transition">İptal</a>
        </div>
    </form>
</div>
@endsection
