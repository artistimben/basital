@extends('layouts.admin')

@section('header', 'Site Ayarları')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1 bg-gray-800 border border-gray-700 rounded-xl p-6 space-y-4">
                <h3 class="text-lg font-semibold text-white">Genel Ürün Kâr Marjı</h3>
                <p class="text-sm text-gray-400">
                    Tüm ürünler için varsayılan kâr oranı. Kategoriye özel oran girilmezse bu değer kullanılır.
                </p>
                <div class="mt-4">
                    <label class="block text-sm text-gray-400 mb-1">Site genel kâr marjı (%)</label>
                    <input type="number" step="0.01" min="0" max="1000"
                           name="site_margin"
                           value="{{ old('site_margin', $siteMargin) }}"
                           class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                    @error('site_margin')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-gray-700 space-y-3">
                    <h4 class="text-sm font-semibold text-white">Ürün Sayfası Modülleri</h4>
                    <label class="flex items-center gap-2 text-sm text-gray-300">
                        <input type="hidden" name="product_reviews_enabled" value="0">
                        <input type="checkbox" name="product_reviews_enabled" value="1"
                               {{ old('product_reviews_enabled', \App\Models\Setting::get('product_reviews_enabled', '1')) == '1' ? 'checked' : '' }}
                               class="rounded border-gray-600 bg-gray-900 text-blue-600">
                        Değerlendirme sistemi aktif
                    </label>
                    <label class="flex items-center gap-2 text-sm text-gray-300">
                        <input type="hidden" name="product_review_auto_approve" value="0">
                        <input type="checkbox" name="product_review_auto_approve" value="1"
                               {{ old('product_review_auto_approve', \App\Models\Setting::get('product_review_auto_approve', '0')) == '1' ? 'checked' : '' }}
                               class="rounded border-gray-600 bg-gray-900 text-blue-600">
                        Yorumları otomatik onayla
                    </label>
                    <label class="flex items-center gap-2 text-sm text-gray-300">
                        <input type="hidden" name="product_comparison_enabled" value="0">
                        <input type="checkbox" name="product_comparison_enabled" value="1"
                               {{ old('product_comparison_enabled', \App\Models\Setting::get('product_comparison_enabled', '1')) == '1' ? 'checked' : '' }}
                               class="rounded border-gray-600 bg-gray-900 text-blue-600">
                        Karşılaştırma sistemi aktif
                    </label>
                </div>
            </div>

            <div class="lg:col-span-2 bg-gray-800 border border-gray-700 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-3">Kategori Bazlı Kâr Marjı</h3>
                <p class="text-xs text-gray-500 mb-4">
                    Her kategori için isteğe bağlı kâr marjı tanımlayabilirsiniz. Boş bırakılan kategoriler site genel ayarını kullanır.
                </p>
                <div class="max-h-96 overflow-y-auto border border-gray-700 rounded-lg">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-900 text-gray-400">
                            <tr>
                                <th class="px-4 py-2 text-left">Kategori</th>
                                <th class="px-4 py-2 text-left w-40">Kâr Marjı (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach($categories as $category)
                                <tr>
                                    <td class="px-4 py-2 text-gray-200">
                                        {{ $category->name }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" step="0.01" min="0" max="1000"
                                               name="category_margins[{{ $category->id }}]"
                                               value="{{ old('category_margins.' . $category->id, $category->margin_percent) }}"
                                               class="w-32 bg-gray-900 border border-gray-700 text-white rounded-lg px-2 py-1 focus:outline-none focus:border-blue-500 text-right">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-8 py-3 rounded-lg transition">
                Kaydet
            </button>
        </div>
    </form>
</div>
@endsection

