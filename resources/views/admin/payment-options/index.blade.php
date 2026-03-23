@extends('layouts.admin')

@section('header', 'Ödeme yöntemleri')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-semibold text-gray-200">Tanımlı ödeme yöntemleri</h2>
        <p class="text-gray-500 text-sm mt-1">Banka hesapları ve sanal POS bilgilerini burada yönetirsiniz. Ödeme kayıtları için <a href="{{ route('admin.payments.index') }}" class="text-blue-400 hover:text-blue-300">Ödemeler</a> sayfasını kullanın.</p>
    </div>
    <a href="{{ route('admin.payment-options.create') }}"
       class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition shrink-0">
        + Yeni ekle
    </a>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left w-12">#</th>
                <th class="px-4 py-3 text-left">Tür</th>
                <th class="px-4 py-3 text-left">Başlık</th>
                <th class="px-4 py-3 text-left">Özet</th>
                <th class="px-4 py-3 text-left">Sıra</th>
                <th class="px-4 py-3 text-left">Durum</th>
                <th class="px-4 py-3 text-right">İşlemler</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($options as $opt)
            <tr class="hover:bg-gray-700/30">
                <td class="px-4 py-3 text-gray-400">{{ $opt->id }}</td>
                <td class="px-4 py-3 text-gray-300">{{ $opt->type_label }}</td>
                <td class="px-4 py-3 text-white font-medium">{{ $opt->title }}</td>
                <td class="px-4 py-3 text-gray-400 max-w-xs truncate" title="{{ $opt->summaryForAdmin() }}">{{ $opt->summaryForAdmin() }}</td>
                <td class="px-4 py-3 text-gray-400">{{ $opt->sort_order }}</td>
                <td class="px-4 py-3">
                    @if($opt->is_active)
                        <span class="text-green-400">Aktif</span>
                    @else
                        <span class="text-gray-500">Pasif</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                    <a href="{{ route('admin.payment-options.edit', $opt) }}" class="text-blue-400 hover:text-blue-300 mr-3">Düzenle</a>
                    <form action="{{ route('admin.payment-options.destroy', $opt) }}" method="POST" class="inline" onsubmit="return confirm('Bu kaydı silmek istediğinize emin misiniz?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Sil</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-500">Henüz tanım yok. Banka hesabı veya sanal POS eklemek için &quot;Yeni ekle&quot;ye tıklayın.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
