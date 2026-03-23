@extends('layouts.admin')

@section('header', 'Kategori Menüsü')

@section('content')
<div class="max-w-4xl">
    <p class="text-gray-400 text-sm mb-6">
        Sitede "Kategoriler" dropdown menüsünde hangi ana kategorilerin görüneceğini ve sırasını buradan yönetin. İşaretlediğiniz kategoriler solda listelenir; sıra numarası küçük olan önce görünür. Hiç seçili kategori yoksa tüm ana kategoriler varsayılan sırayla gösterilir.
    </p>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.header-menu-categories.store') }}" method="POST" class="bg-gray-800 border border-gray-700 rounded-xl p-6">
        @csrf

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900 text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-left w-12">Menüde</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-left w-24">Sıra</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach($rootCategories as $cat)
                        @php
                            $entry = $inMenu->get($cat->id);
                            $inMenuChecked = $entry !== null;
                            $currentOrder = $entry ? $entry->sort_order : $loop->iteration;
                        @endphp
                        <tr class="text-gray-200">
                            <td class="px-4 py-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="items[{{ $cat->id }}][in_menu]" value="1"
                                           {{ $inMenuChecked ? 'checked' : '' }}
                                           class="rounded border-gray-600 bg-gray-900 text-blue-500 focus:ring-blue-500">
                                </label>
                            </td>
                            <td class="px-4 py-3">
                                {{ $cat->name }}
                                @if($cat->children->count() > 0)
                                    <span class="text-gray-500 text-xs">({{ $cat->children->count() }} alt kategori)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="items[{{ $cat->id }}][sort_order]" value="{{ old('items.'.$cat->id.'.sort_order', $currentOrder) }}" min="1"
                                       class="w-20 bg-gray-900 border border-gray-700 text-white rounded-lg px-2 py-1 text-right focus:outline-none focus:border-blue-500">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                Kaydet
            </button>
        </div>
    </form>
</div>
@endsection
