<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CatalogFilterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogFilterController extends Controller
{
    public function __construct(
        protected CatalogFilterService $catalogFilter
    ) {}

    /**
     * Kategori listesi filtreleme: ürünler, facet'ler (Ürün Özellikleri), alt kategoriler (sayılarla).
     * Query: category (slug), alt_kategori (slug), filters[] (attribute_value_id), min_fiyat, max_fiyat, stokta, sira, page.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $categorySlug = $request->filled('category') ? (string) $request->input('category') : '';
        $subcategorySlug = $request->filled('alt_kategori') ? (string) $request->input('alt_kategori') : null;
        $filters = $request->input('filters', []);
        if (!is_array($filters)) {
            $filters = [];
        }
        $attributeValueIds = array_filter(array_map('intval', $filters));

        $minPrice = $request->filled('min_fiyat') && is_numeric($request->min_fiyat)
            ? (float) $request->min_fiyat
            : null;
        $maxPrice = $request->filled('max_fiyat') && is_numeric($request->max_fiyat)
            ? (float) $request->max_fiyat
            : null;
        $inStockOnly = $request->boolean('stokta');
        $sort = (string) $request->input('sira', '');
        $page = max(1, (int) $request->input('page', 1));
        $perPage = max(1, min(24, (int) $request->input('per_page', 12)));

        $result = $this->catalogFilter->getProductsAndFacets(
            $categorySlug,
            $subcategorySlug,
            $attributeValueIds,
            $minPrice,
            $maxPrice,
            $inStockOnly,
            $sort,
            $page,
            $perPage
        );

        return response()->json($result);
    }
}
