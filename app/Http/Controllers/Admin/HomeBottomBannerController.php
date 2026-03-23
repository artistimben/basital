<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeBottomBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeBottomBannerController extends Controller
{
    public function create()
    {
        return view('admin.home-bottom-banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('home_bottom_banners', 'public');
        }

        HomeBottomBanner::create([
            'title' => $request->title,
            'link_url' => $request->link_url,
            'image' => $path,
            'sort_order' => (int) ($request->sort_order ?? HomeBottomBanner::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Alt banner eklendi.');
    }

    public function edit(HomeBottomBanner $home_bottom_banner)
    {
        return view('admin.home-bottom-banners.edit', compact('home_bottom_banner'));
    }

    public function update(Request $request, HomeBottomBanner $home_bottom_banner)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $path = $home_bottom_banner->image;
        if ($request->hasFile('image')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('image')->store('home_bottom_banners', 'public');
        }

        $home_bottom_banner->update([
            'title' => $request->title,
            'link_url' => $request->link_url,
            'image' => $path,
            'sort_order' => (int) ($request->sort_order ?? $home_bottom_banner->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Alt banner güncellendi.');
    }

    public function destroy(HomeBottomBanner $home_bottom_banner)
    {
        if ($home_bottom_banner->image) {
            Storage::disk('public')->delete($home_bottom_banner->image);
        }
        $home_bottom_banner->delete();
        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Alt banner silindi.');
    }
}
