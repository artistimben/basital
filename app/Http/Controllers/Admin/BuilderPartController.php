<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuilderPart;
use App\Models\Category;
use Illuminate\Http\Request;

class BuilderPartController extends Controller
{
    public function index()
    {
        $parts = BuilderPart::with('categories')->orderBy('sort_order')->get();
        return view('admin.builder-parts.index', compact('parts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.builder-parts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'slug' => 'required|string|max:50|alpha_dash|unique:builder_parts,slug',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_required' => 'boolean',
        ]);

        $part = BuilderPart::create([
            'label' => $request->label,
            'slug' => $request->slug,
            'sort_order' => (int) ($request->sort_order ?? BuilderPart::max('sort_order') + 1),
            'is_required' => $request->boolean('is_required'),
        ]);

        $part->categories()->sync($request->input('category_ids', []));

        return redirect()
            ->route('admin.builder-parts.index')
            ->with('success', 'PC toplama parçası eklendi.');
    }

    public function edit(BuilderPart $builder_part)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.builder-parts.edit', compact('builder_part', 'categories'));
    }

    public function update(Request $request, BuilderPart $builder_part)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'slug' => 'required|string|max:50|alpha_dash|unique:builder_parts,slug,' . $builder_part->id,
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_required' => 'boolean',
        ]);

        $builder_part->update([
            'label' => $request->label,
            'slug' => $request->slug,
            'sort_order' => (int) ($request->sort_order ?? $builder_part->sort_order),
            'is_required' => $request->boolean('is_required'),
        ]);

        $builder_part->categories()->sync($request->input('category_ids', []));

        return redirect()
            ->route('admin.builder-parts.index')
            ->with('success', 'PC toplama parçası güncellendi.');
    }

    public function destroy(BuilderPart $builder_part)
    {
        $builder_part->delete();
        return redirect()
            ->route('admin.builder-parts.index')
            ->with('success', 'PC toplama parçası silindi.');
    }
}
