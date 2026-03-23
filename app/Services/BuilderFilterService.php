<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\BuilderFilterRepository;
use Illuminate\Support\Collection;

class BuilderFilterService
{
    /** Adım bağımlılıkları: hangi adım hangi adıma bağlı ve hangi attribute ile (örn. soket). */
    private const STEP_DEPENDENCIES = [
        'motherboard' => ['depends_step' => 'cpu', 'attribute_names' => ['Soket', 'Soket Yapısı']],
    ];

    public function __construct(
        protected BuilderFilterRepository $repository
    ) {}

    /**
     * Seçilen filtrelerle daraltılmış ürünleri ve dinamik filtre seçeneklerini (facet'leri) döner.
     * Filtre seçenekleri sadece mevcut ürünlerde bulunan attribute değerlerinden oluşur.
     * Anakart adımında compatible_product_id (seçili işlemci) verilmezse ürün dönülmez ve uyarı mesajı eklenir.
     *
     * @param string $stepSlug Örn: cpu, motherboard, ram
     * @param array $attributeValueIds Seçili attribute_value id'leri
     * @param int|null $compatibleProductId Örn. anakart adımında seçili işlemci ürün id'si
     * @return array{ products: array, filters: array, requires_previous?: array, message?: string }
     */
    public function getProductsAndFacets(
        string $stepSlug,
        array $attributeValueIds = [],
        ?int $compatibleProductId = null
    ): array {
        $compatibleAttributeValueIds = [];
        $dependency = self::STEP_DEPENDENCIES[$stepSlug] ?? null;

        if ($dependency && $dependency['depends_step'] === 'cpu') {
            if (!$compatibleProductId) {
                return [
                    'products' => [],
                    'filters' => [],
                    'requires_previous' => ['step' => 'cpu', 'label' => 'İşlemci'],
                    'message' => 'Önce işlemci seçin. Anakartlar seçtiğiniz işlemciye uyumlu olacak şekilde listelenir.',
                ];
            }
            $cpu = Product::with('attributeValues.attribute')->find($compatibleProductId);
            if ($cpu) {
                $compatibleAttributeValueIds = $cpu->attributeValues
                    ->filter(fn ($av) => in_array($av->attribute->name ?? '', $dependency['attribute_names'], true))
                    ->pluck('id')
                    ->all();
            }
        }

        $products = $this->repository->getFilteredProducts(
            $stepSlug,
            $attributeValueIds,
            $compatibleAttributeValueIds
        );
        $filters = $this->buildFacetsFromProducts($products);

        return [
            'products' => $this->formatProducts($products),
            'filters' => $filters,
        ];
    }

    /**
     * Ürün listesinden facet'leri hesaplar: her attribute için mevcut ürünlerdeki değerler + sayı.
     */
    protected function buildFacetsFromProducts(Collection $products): array
    {
        $facets = [];
        $excludeAttributes = ['Garanti'];
        foreach ($products as $product) {
            foreach ($product->attributeValues as $av) {
                $attrName = $av->attribute->name ?? 'Diğer';
                if (in_array($attrName, $excludeAttributes, true)) {
                    continue;
                }
                if (!isset($facets[$attrName])) {
                    $facets[$attrName] = [];
                }
                $id = $av->id;
                $value = $av->value;
                if (!isset($facets[$attrName][$id])) {
                    $facets[$attrName][$id] = ['id' => $id, 'value' => $value, 'count' => 0];
                }
                $facets[$attrName][$id]['count']++;
            }
        }
        foreach ($facets as $name => $values) {
            $facets[$name] = array_values($values);
            usort($facets[$name], fn ($a, $b) => strcmp($a['value'], $b['value']));
        }
        $attributeOrder = ['Marka' => 1, 'Model' => 2, 'Soket Yapısı' => 3, 'Soket' => 4, 'Chipset' => 5, 'RAM Tipi' => 6, 'Form Faktörü' => 7, 'TDP' => 8];
        uksort($facets, function ($a, $b) use ($attributeOrder) {
            $oa = $attributeOrder[$a] ?? 50;
            $ob = $attributeOrder[$b] ?? 50;
            return $oa <=> $ob;
        });
        return $facets;
    }

    protected function formatProducts(Collection $products): array
    {
        return $products->map(function ($product) {
            $specs = $product->specs->pluck('spec_value', 'spec_name')->all();
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'image_url' => $product->hasImage() ? $product->image_url : null,
                'product_url' => route('products.show', $product->slug),
                'specs' => $specs,
                'description_preview' => \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 2000),
            ];
        })->values()->all();
    }
}
