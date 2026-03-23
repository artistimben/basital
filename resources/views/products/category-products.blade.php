@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-400 mb-6 flex items-center gap-2 flex-wrap">
        <a href="/" class="hover:text-gaming-400 transition">Ana Sayfa</a>
        <span>/</span>
        @foreach($category->breadcrumb_path as $cat)
            @if(!$loop->last)
                <a href="{{ route('products.category', $cat->slug) }}" class="hover:text-gaming-400 transition">{{ $cat->name }}</a>
                <span>/</span>
            @else
                <span class="text-gray-200">{{ $cat->name }}</span>
            @endif
        @endforeach
    </nav>

    <h1 class="text-3xl font-extrabold text-white mb-6 border-l-4 border-gaming-500 pl-4">{{ $category->name }}</h1>

    <div class="flex flex-col lg:flex-row gap-8">
        @include('products.partials.filter-sidebar', ['category' => $category, 'filterData' => $filterData ?? (object)['min_price'=>0,'max_price'=>0,'subcategories'=>collect()]])

        <div class="flex-1 min-w-0">
    @if($products->isEmpty())
        <p class="text-gray-500">Bu kategoride henüz ürün bulunmuyor.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($products as $product)
            <a href="{{ route('products.show', $product->slug) }}"
               class="bg-gray-800 border border-gray-700 hover:border-gaming-500 rounded-xl overflow-hidden transition group block">
                <div class="h-52 overflow-hidden bg-gray-900 relative">
                    @if($product->hasImage())
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                             onerror="this.onerror=null;this.style.display='none';var p=this.nextElementSibling;if(p){p.classList.remove('hidden');p.classList.add('flex');}">
                        @include('products.partials.product-image-placeholder', ['class' => 'w-full h-full min-h-52 absolute inset-0 hidden flex-col items-center justify-center bg-gray-900 border-0'])
                    @else
                        @include('products.partials.product-image-placeholder', ['class' => 'w-full h-full min-h-52'])
                    @endif
                </div>
                <div class="p-5">
                    <span class="text-xs text-gaming-400 font-semibold uppercase">{{ $product->category?->name ?? '-' }}</span>
                    <h3 class="text-white font-semibold text-base mt-1 mb-2 truncate">{{ $product->name }}</h3>
                    <p class="text-gray-400 text-sm mb-4 line-clamp-2">{{ Str::limit(strip_tags($product->description), 120) }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-green-400">₺{{ number_format($product->price, 2, ',', '.') }}</span>
                        <span class="text-xs {{ $product->stock > 0 ? 'text-green-400' : 'text-red-400' }}">
                            {{ $product->stock > 0 ? 'Stokta' : 'Tükendi' }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
        </div>
    </div>
</div>
@endsection
