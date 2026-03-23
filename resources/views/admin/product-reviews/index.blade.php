@extends('layouts.admin')

@section('header', 'Ürün Yorumları')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/40 text-green-300 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif

    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs text-gray-400 mb-1">Ara</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="İsim, email, yorum..."
                   class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white w-64">
        </div>
        <div>
            <label class="block text-xs text-gray-400 mb-1">Durum</label>
            <select name="status" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white">
                <option value="">Tümü</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Onaylı</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Bekleyen</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-500 px-4 py-2 rounded-lg text-sm">Filtrele</button>
        <a href="{{ route('admin.product-reviews.index') }}" class="border border-gray-700 px-4 py-2 rounded-lg text-sm text-gray-300">Temizle</a>
    </form>

    <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-900 text-gray-400">
                <tr>
                    <th class="px-4 py-3 text-left">Ürün</th>
                    <th class="px-4 py-3 text-left">Yıldız</th>
                    <th class="px-4 py-3 text-left">Yorum</th>
                    <th class="px-4 py-3 text-left">Kullanıcı</th>
                    <th class="px-4 py-3 text-left">Durum</th>
                    <th class="px-4 py-3 text-left">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @forelse($reviews as $review)
                    <tr>
                        <td class="px-4 py-3 text-gray-200">
                            @if($review->product)
                                <a href="{{ route('products.show', $review->product->slug) }}" class="hover:text-blue-400" target="_blank">
                                    {{ $review->product->name }}
                                </a>
                            @else
                                <span class="text-gray-500">Silinmiş ürün</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-amber-400">{{ str_repeat('★', (int) $review->rating) }}</td>
                        <td class="px-4 py-3 text-gray-300 max-w-lg">
                            <div class="line-clamp-2">{{ $review->comment }}</div>
                        </td>
                        <td class="px-4 py-3 text-gray-400">
                            {{ $review->name ?: ($review->user->name ?? '-') }}<br>
                            <span class="text-xs">{{ $review->email ?: ($review->user->email ?? '-') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($review->is_approved)
                                <span class="text-xs px-2 py-1 rounded-full bg-green-700/40 text-green-300">Onaylı</span>
                            @else
                                <span class="text-xs px-2 py-1 rounded-full bg-yellow-700/40 text-yellow-300">Bekliyor</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 flex gap-2">
                            <form method="POST" action="{{ route('admin.product-reviews.update', $review) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_approved" value="{{ $review->is_approved ? 0 : 1 }}">
                                <button class="text-xs px-3 py-1 rounded border border-blue-500 text-blue-300">
                                    {{ $review->is_approved ? 'Onayı Kaldır' : 'Onayla' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.product-reviews.destroy', $review) }}" onsubmit="return confirm('Yorum silinsin mi?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs px-3 py-1 rounded border border-red-500 text-red-300">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Henüz yorum yok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $reviews->links() }}</div>
</div>
@endsection

