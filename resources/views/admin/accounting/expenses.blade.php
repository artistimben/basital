@extends('layouts.admin')

@section('header', 'Giderler')

@section('content')
<div class="mb-4 flex flex-wrap items-center gap-4">
    <a href="{{ route('admin.accounting.index') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Muhasebe</a>
    <a href="{{ route('admin.accounting.expenses.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium px-4 py-2 rounded-lg">+ Yeni Gider</a>
    <form method="GET" class="flex gap-2 items-center">
        <input type="date" name="from" value="{{ request('from') }}" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
        <input type="date" name="to" value="{{ request('to') }}" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm">
        <button type="submit" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-sm">Filtrele</button>
    </form>
</div>

@if(session('success'))
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
@endif

<div class="bg-gray-800 rounded-lg border border-gray-700 p-4 mb-4">
    <span class="text-gray-400">Toplam gider:</span>
    <span class="text-xl font-bold text-red-400 ml-2">₺{{ number_format($total, 2, ',', '.') }}</span>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-700 text-gray-300">
            <tr>
                <th class="px-4 py-3 text-left">Tarih</th>
                <th class="px-4 py-3 text-left">Açıklama</th>
                <th class="px-4 py-3 text-left">Kategori</th>
                <th class="px-4 py-3 text-right">Tutar</th>
                <th class="px-4 py-3 text-right">İşlem</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($expenses as $e)
            <tr class="hover:bg-gray-700/30">
                <td class="px-4 py-3 text-gray-300">{{ $e->date->format('d.m.Y') }}</td>
                <td class="px-4 py-3 text-white">{{ $e->description }}</td>
                <td class="px-4 py-3 text-gray-400">{{ $e->category ?? '—' }}</td>
                <td class="px-4 py-3 text-right font-semibold text-red-400">₺{{ number_format($e->amount, 2, ',', '.') }}</td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.accounting.expenses.edit', $e) }}" class="text-blue-400 hover:text-blue-300 mr-2">Düzenle</a>
                    <form action="{{ route('admin.accounting.expenses.destroy', $e) }}" method="POST" class="inline" onsubmit="return confirm('Silinsin mi?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300">Sil</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">Henüz gider yok.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $expenses->withQueryString()->links() }}</div>
@endsection
