<?php

namespace App\Repositories;

use App\Models\BuilderPart;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BuilderFilterRepository
{
    /**
     * Builder adımı (step) için kategori ID'lerini döner.
     */
    public function getCategoryIdsForStep(string $stepSlug): array
    {
        $part = BuilderPart::where('slug', $stepSlug)->with('categories')->first();
        if (!$part) {
            return [];
        }
        return $part->categories()->pluck('categories.id')->all();
    }

    /**
     * Seçilen filtreler (attribute_value_id listesi) ile daraltılmış ürünleri döner.
     * AND mantığı: ürün seçilen her attribute_value_id'ye sahip olmalı.
     * compatibleAttributeValueIds verilirse ürün bu değerlerden en az birine sahip olmalı (örn. soket uyumu).
     */
    public function getFilteredProducts(
        string $stepSlug,
        array $attributeValueIds = [],
        array $compatibleAttributeValueIds = []
    ): Collection {
        $categoryIds = $this->getCategoryIdsForStep($stepSlug);
        if (empty($categoryIds)) {
            return collect();
        }

        $query = Product::query()
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->with(['attributeValues.attribute', 'specs']);

        if (!empty($compatibleAttributeValueIds)) {
            $compatibleAttributeValueIds = array_map('intval', array_filter($compatibleAttributeValueIds));
            $query->whereHas('attributeValues', function ($q) use ($compatibleAttributeValueIds) {
                $q->whereIn('attribute_values.id', $compatibleAttributeValueIds);
            });
        }

        if (!empty($attributeValueIds)) {
            $attributeValueIds = array_map('intval', array_filter($attributeValueIds));
            foreach ($attributeValueIds as $avId) {
                $query->whereHas('attributeValues', function ($q) use ($avId) {
                    $q->where('attribute_values.id', $avId);
                });
            }
        }

        return $query->orderBy('name')->get();
    }
}
