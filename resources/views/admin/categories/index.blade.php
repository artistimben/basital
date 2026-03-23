@extends('layouts.admin')

@section('header', 'Kategoriler')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-200">Kategori Listesi</h2>
    <div class="flex items-center gap-3">
        <form action="{{ route('admin.categories.deleteAll') }}" method="POST"
              onsubmit="return confirm('Tüm kategorileri ve bağlı ürünleri silmek istediğinize emin misiniz? Bu işlem geri alınamaz.');">
            @csrf @method('DELETE')
            <button type="submit"
                    class="bg-red-700 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">
                Tüm Kategorileri Sil
            </button>
        </form>
        <a href="{{ route('admin.categories.create') }}"
           class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition">
            + Yeni Kategori
        </a>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden" x-data="{ openIds: [] }">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left w-12">#</th>
                <th class="px-4 py-3 text-left w-16">Sıra</th>
                <th class="px-4 py-3 text-left">Kategori Adı (ağaç)</th>
                <th class="px-4 py-3 text-left">Slug</th>
                <th class="px-4 py-3 text-left">Ürün Sayısı</th>
                <th class="px-4 py-3 text-left">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($tree as $category)
                @include('admin.categories.partials.tree-row', ['category' => $category, 'depth' => 0])
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Henüz kategori bulunmuyor.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script defer src="https://unpkg.com/alpinejs"></script>
@endpush
