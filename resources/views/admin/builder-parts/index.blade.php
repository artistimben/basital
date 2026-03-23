@extends('layouts.admin')

@section('header', 'PC Toplama Yönetimi')

@section('content')
<div>
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-white">PC Toplama Parça Kategorileri</h2>
            <a href="{{ route('admin.builder-parts.create') }}"
               class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition text-sm">
                + Yeni Parça Tipi
            </a>
        </div>
        <p class="px-6 py-3 text-sm text-gray-400 border-b border-gray-700">
            Bu listedeki her satır, <a href="{{ url('/pc-topla') }}" class="text-gaming-400 hover:underline" target="_blank">PC Topla</a> sayfasında bir parça adımı oluşturur. Her parça tipine bir veya birden fazla ürün kategorisi atayabilirsiniz; seçili kategorilerdeki tüm aktif ürünler listelenir.
        </p>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900 text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-left w-16">Sıra</th>
                        <th class="px-4 py-3 text-left">Parça adı (etiket)</th>
                        <th class="px-4 py-3 text-left w-28">Slug</th>
                        <th class="px-4 py-3 text-left">Kategoriler</th>
                        <th class="px-4 py-3 text-left w-24">Zorunlu</th>
                        <th class="px-4 py-3 text-left w-32">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($parts as $part)
                        <tr class="text-gray-200">
                            <td class="px-4 py-3">{{ $part->sort_order }}</td>
                            <td class="px-4 py-3 font-medium">{{ $part->label }}</td>
                            <td class="px-4 py-3 text-gray-400 font-mono text-xs">{{ $part->slug }}</td>
                            <td class="px-4 py-3">
                                @if($part->categories->isNotEmpty())
                                    <span>{{ $part->categories->pluck('name')->join(', ') }}</span>
                                    @php
                                        $totalProducts = $part->categories->sum(fn($c) => $c->products()->where('is_active', true)->count());
                                    @endphp
                                    <span class="text-gray-500 text-xs">({{ $totalProducts }} ürün)</span>
                                @else
                                    <span class="text-amber-400">Kategori atanmadı</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($part->is_required)
                                    <span class="text-green-400">Evet</span>
                                @else
                                    <span class="text-gray-500">Hayır</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 flex items-center gap-2">
                                <a href="{{ route('admin.builder-parts.edit', $part) }}" class="text-blue-400 hover:text-blue-300 text-sm">Düzenle</a>
                                <form action="{{ route('admin.builder-parts.destroy', $part) }}" method="POST" class="inline" onsubmit="return confirm('Bu parça tipini silmek istediğinize emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Henüz parça tipi yok. "Yeni Parça Tipi" ile İşlemci, Anakart, RAM vb. ekleyip her birine kategori atayın.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
