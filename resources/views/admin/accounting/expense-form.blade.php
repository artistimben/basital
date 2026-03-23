@extends('layouts.admin')

@section('header', $expense ? 'Gideri Düzenle' : 'Yeni Gider')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.accounting.expenses') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Giderler</a>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 p-6 max-w-2xl">
    <form action="{{ $expense ? route('admin.accounting.expenses.update', $expense) : route('admin.accounting.expenses.store') }}" method="POST">
        @csrf
        @if($expense) @method('PUT') @endif
        <div class="space-y-4">
            <div>
                <label class="block text-gray-400 text-sm mb-1">Tarih *</label>
                <input type="date" name="date" value="{{ old('date', $expense?->date?->format('Y-m-d') ?? date('Y-m-d')) }}" required
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
                @error('date')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Açıklama *</label>
                <input type="text" name="description" value="{{ old('description', $expense?->description) }}" required
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
                @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $expense?->category) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2" placeholder="Örn: Kira, Elektrik">
                @error('category')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Tutar (₺) *</label>
                <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount', $expense?->amount) }}" required
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
                @error('amount')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Referans</label>
                <input type="text" name="reference" value="{{ old('reference', $expense?->reference) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Notlar</label>
                <textarea name="notes" rows="2" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">{{ old('notes', $expense?->notes) }}</textarea>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg">{{ $expense ? 'Güncelle' : 'Kaydet' }}</button>
            <a href="{{ route('admin.accounting.expenses') }}" class="bg-gray-600 hover:bg-gray-500 text-white font-semibold px-6 py-2 rounded-lg">İptal</a>
        </div>
    </form>
</div>
@endsection
