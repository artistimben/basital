@extends('layouts.admin')

@section('header', 'Ürün Soru Cevap')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/40 text-green-300 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif

    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs text-gray-400 mb-1">Ara</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Soru / cevap / kullanıcı..."
                   class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white w-64">
        </div>
        <div>
            <label class="block text-xs text-gray-400 mb-1">Durum</label>
            <select name="status" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white">
                <option value="">Tümü</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Onaylı</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Bekleyen</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Reddedildi</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-500 px-4 py-2 rounded-lg text-sm">Filtrele</button>
        <a href="{{ route('admin.product-questions.index') }}" class="border border-gray-700 px-4 py-2 rounded-lg text-sm text-gray-300">Temizle</a>
    </form>

    <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-900 text-gray-400">
                <tr>
                    <th class="px-4 py-3 text-left">Ürün</th>
                    <th class="px-4 py-3 text-left">Soru</th>
                    <th class="px-4 py-3 text-left">Cevap</th>
                    <th class="px-4 py-3 text-left">Kullanıcı</th>
                    <th class="px-4 py-3 text-left">Durum</th>
                    <th class="px-4 py-3 text-left">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @forelse($questions as $question)
                    <tr>
                        <td class="px-4 py-3 text-gray-200">
                            @if($question->product)
                                <a href="{{ route('products.show', $question->product->slug) }}" target="_blank" class="hover:text-blue-400">
                                    {{ $question->product->name }}
                                </a>
                            @else
                                <span class="text-gray-500">Silinmiş ürün</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-300 max-w-sm">
                            <textarea form="qform-{{ $question->id }}" name="question" rows="3" class="w-full bg-gray-900 border border-gray-700 rounded px-2 py-1 text-xs">{{ $question->question }}</textarea>
                            @if($question->status === 'rejected' && $question->rejected_reason)
                                <p class="mt-1 text-xs text-red-300">Red nedeni: {{ $question->rejected_reason }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-300 max-w-sm">
                            <form id="qform-{{ $question->id }}" method="POST" action="{{ route('admin.product-questions.update', $question) }}" class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <textarea name="answer" rows="3" class="w-full bg-gray-900 border border-gray-700 rounded px-2 py-1 text-xs">{{ $question->answer }}</textarea>
                                <input type="text" name="rejected_reason" value="{{ $question->rejected_reason }}" placeholder="Red nedeni (opsiyonel)" class="w-full bg-gray-900 border border-gray-700 rounded px-2 py-1 text-xs">
                                <div class="flex gap-2">
                                    <button name="action" value="save" class="text-xs px-3 py-1 rounded border border-blue-500 text-blue-300">Kaydet</button>
                                    <button name="action" value="approve" class="text-xs px-3 py-1 rounded border border-green-500 text-green-300">Onayla</button>
                                    <button name="action" value="reject" class="text-xs px-3 py-1 rounded border border-yellow-500 text-yellow-300">Reddet</button>
                                </div>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-gray-400">
                            {{ $question->name ?: ($question->user->name ?? '-') }}<br>
                            <span class="text-xs">{{ $question->email ?: ($question->user->email ?? '-') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($question->status === 'approved')
                                <span class="text-xs px-2 py-1 rounded-full bg-green-700/40 text-green-300">Onaylı</span>
                            @elseif($question->status === 'rejected')
                                <span class="text-xs px-2 py-1 rounded-full bg-red-700/40 text-red-300">Reddedildi</span>
                            @else
                                <span class="text-xs px-2 py-1 rounded-full bg-yellow-700/40 text-yellow-300">Bekliyor</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 flex gap-2">
                            <form method="POST" action="{{ route('admin.product-questions.destroy', $question) }}" onsubmit="return confirm('Soru silinsin mi?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs px-3 py-1 rounded border border-red-500 text-red-300">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Henüz soru yok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $questions->links() }}</div>
</div>
@endsection

