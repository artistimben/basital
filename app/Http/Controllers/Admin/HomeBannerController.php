<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeBanner;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeBannerController extends Controller
{
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('admin.home-banners.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'title' => 'required_without:product_id|nullable|string|max:255',
            'link_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('home_banners', 'public');
        }

        HomeBanner::create([
            'product_id' => $request->product_id ?: null,
            'title' => $request->title,
            'link_url' => $request->link_url,
            'image' => $path,
            'sort_order' => (int) ($request->sort_order ?? HomeBanner::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Banner eklendi.');
    }

    public function edit(HomeBanner $home_banner)
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('admin.home-banners.edit', compact('home_banner', 'products'));
    }

    public function update(Request $request, HomeBanner $home_banner)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'title' => 'required_without:product_id|nullable|string|max:255',
            'link_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $path = $home_banner->image;
        if ($request->hasFile('image')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('image')->store('home_banners', 'public');
        }

        $home_banner->update([
            'product_id' => $request->product_id ?: null,
            'title' => $request->title,
            'link_url' => $request->link_url,
            'image' => $path,
            'sort_order' => (int) ($request->sort_order ?? $home_banner->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Banner güncellendi.');
    }

    public function destroy(HomeBanner $home_banner)
    {
        if ($home_banner->image) {
            Storage::disk('public')->delete($home_banner->image);
        }
        $home_banner->delete();
        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Banner silindi.');
    }
}
