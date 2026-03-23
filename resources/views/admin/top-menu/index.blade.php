@extends('layouts.admin')

@section('header', 'Üst Menü Yönetimi')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-400 text-sm">Üst bar (ince şerit) ve kategori barı (renkli şeridin altı) için öğe ekleyin. "Satır" ile nerede görüneceğini seçin; kategori barında mevcut kategorilerden seçebilir veya özel link girebilirsiniz.</p>
    <a href="{{ route('admin.top-menu.create') }}"
       class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition">
        + Yeni Menü Öğesi
    </a>
</div>

@if(session('success'))
    <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-900 text-gray-400">
            <tr>
                <th class="px-4 py-3 text-left w-16">Sıra</th>
                <th class="px-4 py-3 text-left w-28">Satır</th>
                <th class="px-4 py-3 text-left">Başlık</th>
                <th class="px-4 py-3 text-left">URL / Kaynak</th>
                <th class="px-4 py-3 text-left w-24">Durum</th>
                <th class="px-4 py-3 text-left w-32">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($items as $item)
                <tr class="text-gray-200">
                    <td class="px-4 py-3">{{ $item->sort_order }}</td>
                    <td class="px-4 py-3">
                        @if($item->row === 'top')
                            <span class="text-xs bg-gray-600 px-2 py-0.5 rounded">Üst bar</span>
                        @else
                            <span class="text-xs bg-gaming-600/50 px-2 py-0.5 rounded">Kategori barı</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $item->display_title }}</td>
                    <td class="px-4 py-3 text-gray-400 truncate max-w-xs" title="{{ $item->display_url }}">
                        @if($item->category_id)
                            <span class="text-gaming-400">Kategori: {{ $item->category->name }}</span>
                        @else
                            {{ $item->url }}
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($item->is_active)
                            <span class="text-green-400">Aktif</span>
                        @else
                            <span class="text-gray-500">Pasif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 flex items-center gap-2">
                        <a href="{{ route('admin.top-menu.edit', $item) }}"
                           class="text-blue-400 hover:text-blue-300 transition">Düzenle</a>
                        <form action="{{ route('admin.top-menu.destroy', $item) }}" method="POST" class="inline"
                              onsubmit="return confirm('Bu menü öğesini silmek istediğinize emin misiniz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300 transition">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                        Henüz menü öğesi yok. "Yeni Menü Öğesi" ile ekleyin; sitede üst menüde görünür.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
