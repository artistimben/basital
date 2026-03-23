@extends('layouts.admin')

@section('header', 'Slide ve Banner Yönetimi')

@section('content')
<div class="space-y-8">
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif

    <!-- Ana sayfa slaytları -->
    <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-white">Ana Sayfa Slaytları</h2>
            <a href="{{ route('admin.home-slides.create') }}"
               class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition text-sm">
                + Yeni Slayt
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900 text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-left w-16">Sıra</th>
                        <th class="px-4 py-3 text-left w-20">Görsel</th>
                        <th class="px-4 py-3 text-left">Başlık / Alt başlık</th>
                        <th class="px-4 py-3 text-left">Rozet / Link</th>
                        <th class="px-4 py-3 text-left w-24">Durum</th>
                        <th class="px-4 py-3 text-left w-32">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($slides as $slide)
                        <tr class="text-gray-200">
                            <td class="px-4 py-3">{{ $slide->sort_order }}</td>
                            <td class="px-4 py-3">
                                @if($slide->image)
                                    <img src="{{ $slide->image_url }}" alt="" class="w-14 h-14 object-cover rounded">
                                @else
                                    <span class="text-gray-500 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-medium">{{ $slide->title ?: '—' }}</span>
                                @if($slide->subtitle)
                                    <br><span class="text-gray-500 text-xs">{{ $slide->subtitle }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-400">
                                @if($slide->badge_text)
                                    <span class="text-xs bg-gaming-600/50 px-1.5 py-0.5 rounded">{{ $slide->badge_text }}</span>
                                @endif
                                @if($slide->link_text)
                                    <br><span class="text-xs">{{ $slide->link_text }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($slide->is_active)
                                    <span class="text-green-400">Aktif</span>
                                @else
                                    <span class="text-gray-500">Pasif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 flex items-center gap-2">
                                <a href="{{ route('admin.home-slides.edit', $slide) }}" class="text-blue-400 hover:text-blue-300 transition">Düzenle</a>
                                <form action="{{ route('admin.home-slides.destroy', $slide) }}" method="POST" class="inline" onsubmit="return confirm('Bu slaytı silmek istediğinize emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Henüz slayt yok. "Yeni Slayt" ile ekleyin; ana sayfada soldaki büyük alanda görünür.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Ana sayfa bannerları (sağ panel) -->
    <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-white">Ana Sayfa Bannerları (Senin İçin Seçtiklerimiz)</h2>
            <a href="{{ route('admin.home-banners.create') }}"
               class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition text-sm">
                + Yeni Banner
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900 text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-left w-16">Sıra</th>
                        <th class="px-4 py-3 text-left w-20">Görsel</th>
                        <th class="px-4 py-3 text-left">Başlık / Ürün</th>
                        <th class="px-4 py-3 text-left w-24">Durum</th>
                        <th class="px-4 py-3 text-left w-32">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($banners as $banner)
                        <tr class="text-gray-200">
                            <td class="px-4 py-3">{{ $banner->sort_order }}</td>
                            <td class="px-4 py-3">
                                @if($banner->image_url)
                                    <img src="{{ $banner->image_url }}" alt="" class="w-14 h-14 object-cover rounded">
                                @else
                                    <span class="text-gray-500 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($banner->product_id)
                                    <span class="text-gaming-400 text-xs">Ürün:</span>
                                    <span class="line-clamp-2">{{ $banner->display_title }}</span>
                                @else
                                    {{ $banner->title ?: '—' }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($banner->is_active)
                                    <span class="text-green-400">Aktif</span>
                                @else
                                    <span class="text-gray-500">Pasif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 flex items-center gap-2">
                                <a href="{{ route('admin.home-banners.edit', $banner) }}" class="text-blue-400 hover:text-blue-300 transition">Düzenle</a>
                                <form action="{{ route('admin.home-banners.destroy', $banner) }}" method="POST" class="inline" onsubmit="return confirm('Bu bannerı silmek istediğinize emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                Henüz banner yok. "Yeni Banner" ile ekleyin; ana sayfada sağ panelde (Senin İçin Seçtiklerimiz) görünür. Ürün seçebilir veya özel başlık/link girebilirsiniz.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Alt bannerlar (ana sayfa slide altındaki 4'lü satır) -->
    <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-white">Alt Bannerlar (Ana Sayfa 4'lü Satır)</h2>
            <a href="{{ route('admin.home-bottom-banners.create') }}"
               class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg transition text-sm">
                + Yeni Alt Banner
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900 text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-left w-16">Sıra</th>
                        <th class="px-4 py-3 text-left w-20">Görsel</th>
                        <th class="px-4 py-3 text-left">Başlık</th>
                        <th class="px-4 py-3 text-left w-24">Durum</th>
                        <th class="px-4 py-3 text-left w-32">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($bottomBanners as $bb)
                        <tr class="text-gray-200">
                            <td class="px-4 py-3">{{ $bb->sort_order }}</td>
                            <td class="px-4 py-3">
                                @if($bb->image_url)
                                    <img src="{{ $bb->image_url }}" alt="" class="w-14 h-14 object-cover rounded">
                                @else
                                    <span class="text-gray-500 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $bb->title }}</td>
                            <td class="px-4 py-3">
                                @if($bb->is_active)
                                    <span class="text-green-400">Aktif</span>
                                @else
                                    <span class="text-gray-500">Pasif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 flex items-center gap-2">
                                <a href="{{ route('admin.home-bottom-banners.edit', $bb) }}" class="text-blue-400 hover:text-blue-300 transition">Düzenle</a>
                                <form action="{{ route('admin.home-bottom-banners.destroy', $bb) }}" method="POST" class="inline" onsubmit="return confirm('Bu alt bannerı silmek istediğinize emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                Henüz alt banner yok. "Yeni Alt Banner" ile ekleyin; ana sayfada slide'ın altındaki 4'lü satırda görünür.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
