@props(['category', 'depth' => 0])
@php
    $hasChildren = !empty($category->children_tree) && count($category->children_tree) > 0;
    $parentId = $category->parent_id;
@endphp
<tr class="hover:bg-gray-750 transition {{ $depth > 0 ? 'bg-gray-800/50' : '' }}"
    x-show="{{ $depth === 0 ? 'true' : "openIds.includes({$parentId})" }}"
    x-transition:enter="transition ease-out duration-150"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100">
    <td class="px-4 py-2 text-gray-400 w-12">{{ $category->id }}</td>
    <td class="px-4 py-2 text-gray-400 w-16">{{ $category->sort_order ?? 0 }}</td>
    <td class="px-4 py-2">
        <div class="flex items-center gap-2">
            @if($hasChildren)
                <button type="button"
                        @click="openIds.includes({{ $category->id }}) ? openIds = openIds.filter(x => x !== {{ $category->id }}) : openIds.push({{ $category->id }})"
                        class="p-0.5 rounded hover:bg-gray-600 text-gray-400 hover:text-white transition flex-shrink-0"
                        title="{{ $category->name }} alt kategorilerini aç/kapat">
                    <svg class="w-4 h-4 transition-transform"
                         :class="openIds.includes({{ $category->id }}) ? 'rotate-90' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            @else
                <span class="w-5 inline-block"></span>
            @endif
            <span class="text-gray-500 text-xs font-mono" style="width: {{ $depth * 1.25 }}rem; min-width: {{ $depth * 1.25 }}rem;">
                @if($depth > 0)
                    └
                @endif
            </span>
            <span class="text-white font-medium">
                {{ $category->name }}
            </span>
            @if($depth > 0)
                <span class="text-gray-500 text-xs">(alt kategori)</span>
            @endif
        </div>
    </td>
    <td class="px-4 py-2 text-gray-400 text-xs">{{ $category->slug }}</td>
    <td class="px-4 py-2">
        <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded-full">{{ $category->products_count ?? 0 }}</span>
    </td>
    <td class="px-4 py-2 flex gap-2 flex-wrap">
        <a href="{{ route('admin.categories.edit', $category) }}"
           class="text-yellow-400 hover:text-yellow-300 text-xs border border-yellow-600 px-2 py-1 rounded transition">
            Düzenle
        </a>
        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
              onsubmit="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-400 hover:text-red-300 text-xs border border-red-600 px-2 py-1 rounded transition">
                Sil
            </button>
        </form>
    </td>
</tr>
@foreach($category->children_tree ?? [] as $child)
    @include('admin.categories.partials.tree-row', ['category' => $child, 'depth' => $depth + 1])
@endforeach
