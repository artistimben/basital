<?php

namespace App\Services;

use App\Repositories\CatalogFilterRepository;
use Illuminate\Support\Collection;

class CatalogFilterService
{
    public function __construct(
        protected CatalogFilterRepository $repository
    ) {}

    /**
     * Kategori slug ile filtrelenmiş ürünler, facet'ler (Ürün Özellikleri) ve alt kategoriler (sayılarla) döner.
     *
     * @param string $categorySlug
     * @param string|null $subcategorySlug alt_kategori (doğrudan çocuk slug)
     * @param array $attributeValueIds seçili attribute_value id'leri (filters[])
     * @param float|null $minPrice
     * @param float|null $maxPrice
     * @param bool $inStockOnly
     * @param string $sort sira: fiyat_artan, fiyat_azalan, isim, yeni
     * @param int $page
     * @param int $perPage
     */
    public function getProductsAndFacets(
        string $categorySlug,
        ?string $subcategorySlug = null,
        array $attributeValueIds = [],
        ?float $minPrice = null,
        ?float $maxPrice = null,
        bool $inStockOnly = false,
        string $sort = '',
        int $page = 1,
        int $perPage = 12
    ): array {
        $attributeValueIds = array_filter(array_map('intval', $attributeValueIds));

        $category = $this->repository->getCategoryWithChildren($categorySlug);
        $categoryIds = $this->repository->getCategoryIds($categorySlug);

        if ($categoryIds === []) {
            return [
                'products' => [],
                'pagination' => $this->emptyPagination($page, $perPage),
                'filters' => [],
                'subcategories' => [],
                'price_range' => (object) ['min_price' => 0, 'max_price' => 0],
                'category' => null,
            ];
        }

        if ($category && $subcategorySlug) {
            $child = $category->children->firstWhere('slug', $subcategorySlug);
            if ($child) {
                $categoryIds = $this->getSelfAndDescendantIds($child->id);
            }
        }

        $paginator = $this->repository->getFilteredProducts(
            $categoryIds,
            $attributeValueIds,
            $minPrice,
            $maxPrice,
            $inStockOnly,
            $sort,
            $perPage,
            $page
        );

        $facets = $this->repository->getFacetCounts(
            $categoryIds,
            $attributeValueIds,
            $minPrice,
            $maxPrice,
            $inStockOnly
        );

        $subcategories = [];
        if ($category && $category->children->isNotEmpty()) {
            $allIds = $this->repository->getCategoryIds($categorySlug);
            $subcategories[] = [
                'slug' => '',
                'name' => 'Tümü',
                'count' => $this->repository->countFiltered($allIds, $attributeValueIds, $minPrice, $maxPrice, $inStockOnly),
            ];
            foreach ($category->children as $child) {
                $childIds = $this->getSelfAndDescendantIds($child->id);
                $subcategories[] = [
                    'slug' => $child->slug,
                    'name' => $child->name,
                    'count' => $this->repository->countFiltered($childIds, $attributeValueIds, $minPrice, $maxPrice, $inStockOnly),
                ];
            }
        } elseif (!$category) {
            $roots = $this->repository->getRootCategoriesWithCounts($attributeValueIds, $minPrice, $maxPrice, $inStockOnly);
            $total = array_sum(array_column($roots, 'count'));
            $subcategories[] = ['slug' => '', 'name' => 'Tümü', 'count' => $total];
            foreach ($roots as $root) {
                $subcategories[] = ['slug' => $root['slug'], 'name' => $root['name'], 'count' => $root['count']];
            }
        }

        $priceRange = $this->repository->getPriceRange($this->repository->getCategoryIds($categorySlug));

        return [
            'products' => $this->formatProducts($paginator->getCollection()),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'filters' => $facets,
            'subcategories' => $subcategories,
            'price_range' => $priceRange,
            'category' => $category ? [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ] : null,
        ];
    }

    private function getSelfAndDescendantIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $childIds = \App\Models\Category::where('parent_id', $categoryId)->pluck('id')->all();
        foreach ($childIds as $id) {
            $ids = array_merge($ids, $this->getSelfAndDescendantIds($id));
        }
        return $ids;
    }

    private function formatProducts(Collection $products): array
    {
        return $products->map(function ($product) {
            $specs = $product->specs->pluck('spec_value', 'spec_name')->all();
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'stock' => (int) $product->stock,
                'image_url' => $product->hasImage() ? $product->image_url : null,
                'product_url' => route('products.show', $product->slug),
                'category_name' => $product->category?->name ?? '',
                'description_preview' => \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 160),
            ];
        })->values()->all();
    }

    private function emptyPagination(int $page, int $perPage): array
    {
        return [
            'current_page' => $page,
            'last_page' => 1,
            'per_page' => $perPage,
            'total' => 0,
            'from' => null,
            'to' => null,
        ];
    }
}
