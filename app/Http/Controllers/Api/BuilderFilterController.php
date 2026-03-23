<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BuilderFilterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BuilderFilterController extends Controller
{
    public function __construct(
        protected BuilderFilterService $filterService
    ) {}

    /**
     * Builder adımına göre filtrelenmiş ürünler ve dinamik filtre seçeneklerini döner.
     * Query: step (slug), filters[] (attribute_value_id listesi).
     */
    public function __invoke(Request $request): JsonResponse
    {
        $stepSlug = $request->input('step', '');
        $filters = $request->input('filters', []);
        $compatibleProductId = $request->input('compatible_product_id');

        if (!is_array($filters)) {
            $filters = [];
        }
        $attributeValueIds = array_filter(array_map('intval', $filters));
        $compatibleProductId = $compatibleProductId !== null && $compatibleProductId !== ''
            ? (int) $compatibleProductId
            : null;

        $result = $this->filterService->getProductsAndFacets(
            $stepSlug,
            $attributeValueIds,
            $compatibleProductId ?: null
        );

        return response()->json($result);
    }
}
