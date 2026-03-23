@extends('layouts.admin')

@section('header', 'XML Ürün İthalatı')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white">XML Kaynakları</h2>
            <p class="text-gray-400">Tüm bayi ve tedarikçi XML entegrasyonlarını buradan yönetebilirsiniz.</p>
        </div>
        <a href="{{ route('admin.xml-import.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Yeni Kaynak Ekle
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-500/10 border border-green-500/50 text-green-400 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Son 5 XML işlemi (log) - her zaman görünsün --}}
    <div class="mb-8 bg-gray-800 border border-gray-700 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700">
            <h3 class="text-lg font-semibold text-white">Son 5 İşlem</h3>
            <p class="text-sm text-gray-500">XML indirme, aktarım ve zamanlayıcı işlemleri (en yeni üstte)</p>
        </div>
        @if(isset($recentLogs) && $recentLogs->isNotEmpty())
        <ul class="divide-y divide-gray-700">
            @foreach($recentLogs as $log)
            <li class="px-6 py-3 flex flex-wrap items-start gap-2">
                <span class="text-xs text-gray-500 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                <span class="px-2 py-0.5 text-xs font-medium rounded
                    @if($log->type === 'success') bg-green-500/20 text-green-400
                    @elseif($log->type === 'error') bg-red-500/20 text-red-400
                    @else bg-blue-500/20 text-blue-400
                    @endif">{{ $log->xmlFeed->name ?? '?' }}</span>
                <span class="text-gray-300 text-sm">{{ $log->message }}</span>
                @if(!empty($log->details))
                    <span class="text-gray-500 text-xs">
                        @if(isset($log->details['inserted']) || isset($log->details['updated']))
                            (Yeni: {{ $log->details['inserted'] ?? 0 }}, Güncellenen: {{ $log->details['updated'] ?? 0 }}
                            @if(isset($log->details['closed']) && $log->details['closed'] > 0)
                                , Satışa kapatılan: {{ $log->details['closed'] }}
                            @endif
                            )
                        @endif
                    </span>
                @endif
            </li>
            @endforeach
        </ul>
        @else
        <div class="px-6 py-8 text-center text-gray-500 text-sm">
            Henüz işlem kaydı yok. Bir kaynakta <strong>URL'den İndir</strong> veya <strong>İçe Aktar</strong> yaptığınızda burada görünecek.
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($feeds as $feed)
            <div class="bg-gray-800 border border-gray-700 rounded-xl overflow-hidden hover:border-blue-500/50 transition group">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-blue-500/10 rounded-lg">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium {{ $feed->is_active ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' }} rounded-full">
                            {{ $feed->is_active ? 'Aktif' : 'Pasif' }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">{{ $feed->name }}</h3>
                    <p class="text-gray-400 text-sm mb-4 truncate">{{ $feed->url ?: 'Yerel Dosya' }}</p>
                    
                    <div class="flex items-center text-xs text-gray-500 gap-4 mb-6">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $feed->last_import_at ? $feed->last_import_at->diffForHumans() : 'Henüz aktarılmadı' }}
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('admin.xml-import.edit', $feed->id) }}" class="flex items-center justify-center px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white text-sm font-medium rounded-lg transition">
                            Düzenle
                        </a>
                        <form action="{{ route('admin.xml-import.destroy', $feed->id) }}" method="POST" onsubmit="return confirm('Bu kaynağı silmek istediğinize emin misiniz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white text-sm font-medium rounded-lg transition">
                                Sil
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-gray-800 border-2 border-dashed border-gray-700 rounded-xl">
                <svg class="w-12 h-12 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path></svg>
                <p class="text-gray-400">Henüz bir XML kaynağı eklenmemiş.</p>
                <a href="{{ route('admin.xml-import.create') }}" class="mt-4 inline-block text-blue-500 hover:text-blue-400 font-medium">İlk Kaynağını Ekle →</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
