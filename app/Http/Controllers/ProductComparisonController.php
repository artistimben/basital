<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductComparisonController extends Controller
{
    public function index()
    {
        $enabled = (bool) Setting::get('product_comparison_enabled', true);
        if (! $enabled) {
            return redirect()->route('products.index')->with('error', 'Ürün karşılaştırma şu an kapalı.');
        }

        $ids = collect(session('product_compare_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $products = empty($ids)
            ? collect()
            : Product::with(['category', 'specs'])
                ->whereIn('id', $ids)
                ->where('is_active', true)
                ->get();

        return view('products.compare', compact('products'));
    }

    public function add(Request $request, Product $product)
    {
        $enabled = (bool) Setting::get('product_comparison_enabled', true);
        if (! $enabled) {
            return back()->with('error', 'Karşılaştırma sistemi kapalı.');
        }

        $ids = collect(session('product_compare_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        if (! $ids->contains($product->id)) {
            $ids->push($product->id);
        }

        // UI sade kalsın: en fazla 4 ürün
        $ids = $ids->take(4)->values();
        session(['product_compare_ids' => $ids->all()]);

        return back()->with('success', 'Ürün karşılaştırma listesine eklendi.');
    }

    public function remove(Request $request, Product $product)
    {
        $ids = collect(session('product_compare_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id !== (int) $product->id)
            ->values()
            ->all();

        session(['product_compare_ids' => $ids]);

        return back()->with('success', 'Ürün karşılaştırma listesinden kaldırıldı.');
    }

    public function clear()
    {
        session()->forget('product_compare_ids');
        return back()->with('success', 'Karşılaştırma listesi temizlendi.');
    }
}

