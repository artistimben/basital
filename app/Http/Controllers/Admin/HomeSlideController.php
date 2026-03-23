<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeSlideController extends Controller
{
    public function create()
    {
        return view('admin.home-slides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'overlay_content' => 'nullable|string|max:5000',
            'link_text' => 'nullable|string|max:255',
            'link_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:2048',
            'image_position' => 'nullable|string|in:left,center,right',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('home_slides', 'public');
        }

        HomeSlide::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'badge_text' => $request->badge_text,
            'overlay_content' => $request->overlay_content,
            'link_text' => $request->link_text,
            'link_url' => $request->link_url,
            'image' => $path,
            'image_position' => $request->input('image_position', 'center'),
            'sort_order' => (int) ($request->sort_order ?? HomeSlide::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Slayt eklendi.');
    }

    public function edit(HomeSlide $home_slide)
    {
        return view('admin.home-slides.edit', compact('home_slide'));
    }

    public function update(Request $request, HomeSlide $home_slide)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'overlay_content' => 'nullable|string|max:5000',
            'link_text' => 'nullable|string|max:255',
            'link_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:2048',
            'image_position' => 'nullable|string|in:left,center,right',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $path = $home_slide->image;
        if ($request->hasFile('image')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('image')->store('home_slides', 'public');
        }

        $home_slide->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'badge_text' => $request->badge_text,
            'overlay_content' => $request->overlay_content,
            'link_text' => $request->link_text,
            'link_url' => $request->link_url,
            'image' => $path,
            'image_position' => $request->input('image_position', 'center'),
            'sort_order' => (int) ($request->sort_order ?? $home_slide->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Slayt güncellendi.');
    }

    public function destroy(HomeSlide $home_slide)
    {
        if ($home_slide->image) {
            Storage::disk('public')->delete($home_slide->image);
        }
        $home_slide->delete();
        return redirect()
            ->route('admin.slide-banner.index')
            ->with('success', 'Slayt silindi.');
    }
}
