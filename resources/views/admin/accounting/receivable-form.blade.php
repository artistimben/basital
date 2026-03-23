@extends('layouts.admin')

@section('header', $item ? 'Alacak Düzenle' : 'Yeni Alacak')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.accounting.receivables') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Alacaklar</a>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 p-6 max-w-2xl">
    <form action="{{ $item ? route('admin.accounting.receivables.update', $item) : route('admin.accounting.receivables.store') }}" method="POST">
        @csrf
        @if($item) @method('PUT') @endif
        <div class="space-y-4">
            <div>
                <label class="block text-gray-400 text-sm mb-1">Başlık *</label>
                <input type="text" name="title" value="{{ old('title', $item?->title) }}" required
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
                @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Taraf (Müşteri / Alacaklı)</label>
                <input type="text" name="party" value="{{ old('party', $item?->party) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Tutar (₺) *</label>
                <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount', $item?->amount) }}" required
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
                @error('amount')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            @if($item)
            <div>
                <label class="block text-gray-400 text-sm mb-1">Ödenen Tutar (₺)</label>
                <input type="number" name="paid_amount" step="0.01" min="0" value="{{ old('paid_amount', $item?->paid_amount) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Durum</label>
                <select name="status" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
                    <option value="open" {{ old('status', $item?->status) == 'open' ? 'selected' : '' }}>Açık</option>
                    <option value="partial" {{ old('status', $item?->status) == 'partial' ? 'selected' : '' }}>Kısmi Ödendi</option>
                    <option value="paid" {{ old('status', $item?->status) == 'paid' ? 'selected' : '' }}>Ödendi</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Ödeme Tarihi</label>
                <input type="date" name="paid_at" value="{{ old('paid_at', $item?->paid_at?->format('Y-m-d')) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
            </div>
            @endif
            <div>
                <label class="block text-gray-400 text-sm mb-1">Vade Tarihi</label>
                <input type="date" name="due_date" value="{{ old('due_date', $item?->due_date?->format('Y-m-d')) }}"
                       class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-1">Notlar</label>
                <textarea name="notes" rows="2" class="w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2">{{ old('notes', $item?->notes) }}</textarea>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg">{{ $item ? 'Güncelle' : 'Kaydet' }}</button>
            <a href="{{ route('admin.accounting.receivables') }}" class="bg-gray-600 hover:bg-gray-500 text-white font-semibold px-6 py-2 rounded-lg">İptal</a>
        </div>
    </form>
</div>
@endsection
