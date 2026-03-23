<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CatalogFilterRepository
{
    /**
     * Kategori slug ile kendisi + tüm alt kategorilerin id'lerini döner.
     * Boş slug için tüm aktif kategorilerin id'lerini döner (tüm ürünler).
     */
    public function getCategoryIds(string $slug): array
    {
        if ($slug === '') {
            return Category::pluck('id')->all();
        }
        $category = Category::where('slug', $slug)->first();
        if (!$category) {
            return [];
        }
        return $this->getSelfAndDescendantIds($category->id);
    }

    private function getSelfAndDescendantIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $childIds = Category::where('parent_id', $categoryId)->pluck('id')->all();
        foreach ($childIds as $id) {
            $ids = array_merge($ids, $this->getSelfAndDescendantIds($id));
        }
        return $ids;
    }

    /**
     * Kategori ve doğrudan alt kategorilerini (filtre için) döner.
     * Boş slug için null döner (tüm ürünler modunda alt kategoriler root kategoriler olacak).
     */
    public function getCategoryWithChildren(string $slug): ?Category
    {
        if ($slug === '') {
            return null;
        }
        return Category::where('slug', $slug)
            ->with(['children' => fn ($q) => $q->orderBy('sort_order')->orderBy('name')])
            ->first();
    }

    /**
     * Root (üst) kategorileri döner; her biri için ürün sayısı (filtreye göre) hesaplanır.
     */
    public function getRootCategoriesWithCounts(
        array $attributeValueIds,
        ?float $minPrice,
        ?float $maxPrice,
        bool $inStockOnly
    ): array {
        $roots = Category::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $result = [];
        foreach ($roots as $root) {
            $ids = $this->getSelfAndDescendantIds($root->id);
            $result[] = [
                'slug' => $root->slug,
                'name' => $root->name,
                'count' => $this->countFiltered($ids, $attributeValueIds, $minPrice, $maxPrice, $inStockOnly),
            ];
        }
        return $result;
    }

    /**
     * Verilen kategorilerdeki ürünleri filtreler; sayfalanmış döner.
     * attributeValueIds: AND mantığı. compatibleAttributeValueIds: ürün bu değerlerden en az birine sahip olmalı (bu katalogda kullanmıyoruz, boş geçeriz).
     */
    public function getFilteredProducts(
        array $categoryIds,
        array $attributeValueIds = [],
        ?float $minPrice = null,
        ?float $maxPrice = null,
        bool $inStockOnly = false,
        string $sort = '',
        int $perPage = 12,
        int $page = 1
    ): LengthAwarePaginator {
        if (empty($categoryIds)) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage, $page);
        }

        $query = Product::query()
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->with(['attributeValues.attribute', 'specs', 'category']);

        if ($minPrice !== null && $minPrice > 0) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice > 0) {
            $query->where('price', '<=', $maxPrice);
        }
        if ($inStockOnly) {
            $query->where('stock', '>', 0);
        }

        foreach ($attributeValueIds as $avId) {
            $avId = (int) $avId;
            if ($avId <= 0) {
                continue;
            }
            $query->whereHas('attributeValues', function ($q) use ($avId) {
                $q->where('attribute_values.id', $avId);
            });
        }

        match ($sort) {
            'fiyat_artan' => $query->orderBy('price', 'asc'),
            'fiyat_azalan' => $query->orderBy('price', 'desc'),
            'isim' => $query->orderBy('name', 'asc'),
            'yeni' => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('name', 'asc'),
        };

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Aynı filtrelerle (attribute, fiyat, stok) verilen kategorilerdeki toplam ürün sayısı.
     */
    public function countFiltered(
        array $categoryIds,
        array $attributeValueIds = [],
        ?float $minPrice = null,
        ?float $maxPrice = null,
        bool $inStockOnly = false
    ): int {
        if (empty($categoryIds)) {
            return 0;
        }

        $query = Product::query()
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true);

        if ($minPrice !== null && $minPrice > 0) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice > 0) {
            $query->where('price', '<=', $maxPrice);
        }
        if ($inStockOnly) {
            $query->where('stock', '>', 0);
        }

        foreach ($attributeValueIds as $avId) {
            $avId = (int) $avId;
            if ($avId <= 0) {
                continue;
            }
            $query->whereHas('attributeValues', function ($q) use ($avId) {
                $q->where('attribute_values.id', $avId);
            });
        }

        return $query->count();
    }

    /**
     * Ana kategorinin doğrudan çocukları için, mevcut filtrelerle her birindeki ürün sayısı.
     */
    public function getSubcategoryCounts(
        int $parentCategoryId,
        array $attributeValueIds,
        ?float $minPrice,
        ?float $maxPrice,
        bool $inStockOnly
    ): array {
        $children = Category::where('parent_id', $parentCategoryId)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $result = [];
        foreach ($children as $child) {
            $ids = $this->getSelfAndDescendantIds($child->id);
            $result[$child->slug] = [
                'name' => $child->name,
                'slug' => $child->slug,
                'count' => $this->countFiltered($ids, $attributeValueIds, $minPrice, $maxPrice, $inStockOnly),
            ];
        }
        return $result;
    }

    /**
     * Fiyat min/max (kategorideki tüm ürünlere göre).
     */
    public function getPriceRange(array $categoryIds): object
    {
        $row = Product::whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();
        return (object) [
            'min_price' => $row->min_price ?? 0,
            'max_price' => $row->max_price ?? 0,
        ];
    }

    /**
     * Filtrelenmiş ürün seti üzerinde attribute facet sayıları (attribute_name => [ { id, value, count } ]).
     */
    public function getFacetCounts(
        array $categoryIds,
        array $attributeValueIds = [],
        ?float $minPrice = null,
        ?float $maxPrice = null,
        bool $inStockOnly = false
    ): array {
        if (empty($categoryIds)) {
            return [];
        }

        $query = Product::query()
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true);

        if ($minPrice !== null && $minPrice > 0) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice > 0) {
            $query->where('price', '<=', $maxPrice);
        }
        if ($inStockOnly) {
            $query->where('stock', '>', 0);
        }

        foreach ($attributeValueIds as $avId) {
            $avId = (int) $avId;
            if ($avId <= 0) {
                continue;
            }
            $query->whereHas('attributeValues', function ($q) use ($avId) {
                $q->where('attribute_values.id', $avId);
            });
        }

        $productIds = $query->pluck('id')->all();
        if (empty($productIds)) {
            return [];
        }

        $rows = DB::table('product_attributes')
            ->join('attribute_values', 'attribute_values.id', '=', 'product_attributes.attribute_value_id')
            ->join('attributes', 'attributes.id', '=', 'attribute_values.attribute_id')
            ->whereIn('product_attributes.product_id', $productIds)
            ->where('attributes.name', '!=', 'Garanti')
            ->select('attributes.name as attr_name', 'attribute_values.id as av_id', 'attribute_values.value as av_value')
            ->selectRaw('COUNT(DISTINCT product_attributes.product_id) as cnt')
            ->groupBy('attributes.name', 'attributes.id', 'attribute_values.id', 'attribute_values.value')
            ->orderBy('attributes.name')
            ->orderBy('attribute_values.value')
            ->get();

        $facets = [];
        foreach ($rows as $row) {
            $name = $row->attr_name;
            if (!isset($facets[$name])) {
                $facets[$name] = [];
            }
            $facets[$name][] = [
                'id' => (int) $row->av_id,
                'value' => $row->av_value,
                'count' => (int) $row->cnt,
            ];
        }

        $attributeOrder = ['Marka' => 1, 'Model' => 2, 'Soket Yapısı' => 3, 'Soket' => 4, 'Chipset' => 5, 'RAM Tipi' => 6, 'Form Faktörü' => 7, 'TDP' => 8];
        uksort($facets, function ($a, $b) use ($attributeOrder) {
            $oa = $attributeOrder[$a] ?? 50;
            $ob = $attributeOrder[$b] ?? 50;
            return $oa <=> $ob;
        });

        return $facets;
    }
}
