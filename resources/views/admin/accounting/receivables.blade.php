@extends('layouts.admin')

@section('header', 'Alacaklar')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-4">
    <a href="{{ route('admin.accounting.index') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Muhasebe</a>
    <a href="{{ route('admin.accounting.receivables.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium px-4 py-2 rounded-lg">+ Yeni Alacak</a>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-lg border border-gray-700 p-4 mb-4">
    <span class="text-gray-400">Toplam alacak (ödenmemiş):</span>
    <span class="text-xl font-bold text-blue-400 ml-2">₺{{ number_format($totalOpen, 2, ',', '.') }}</span>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left">Başlık</th>
                <th class="px-4 py-3 text-left">Taraf</th>
                <th class="px-4 py-3 text-right">Tutar</th>
                <th class="px-4 py-3 text-right">Ödenen</th>
                <th class="px-4 py-3 text-right">Kalan</th>
                <th class="px-4 py-3 text-left">Vade</th>
                <th class="px-4 py-3 text-left">Durum</th>
                <th class="px-4 py-3 text-right">İşlem</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($items as $r)
            <tr class="hover:bg-gray-700/30">
                <td class="px-4 py-3 text-white">{{ $r->title }}</td>
                <td class="px-4 py-3 text-gray-300">{{ $r->party ?? '—' }}</td>
                <td class="px-4 py-3 text-right text-white">₺{{ number_format($r->amount, 2, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-gray-400">₺{{ number_format($r->paid_amount, 2, ',', '.') }}</td>
                <td class="px-4 py-3 text-right font-semibold text-blue-400">₺{{ number_format($r->remaining, 2, ',', '.') }}</td>
                <td class="px-4 py-3 text-gray-400">{{ $r->due_date?->format('d.m.Y') ?? '—' }}</td>
                <td class="px-4 py-3">
                    @if($r->status === 'paid') <span class="text-green-400">Ödendi</span>
                    @elseif($r->status === 'partial') <span class="text-amber-400">Kısmi</span>
                    @else <span class="text-gray-400">Açık</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.accounting.receivables.edit', $r) }}" class="text-blue-400 hover:text-blue-300">Düzenle</a>
                    <form action="{{ route('admin.accounting.receivables.destroy', $r) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Silinsin mi?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Sil</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-8 text-center text-gray-500">Alacak kaydı yok.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
