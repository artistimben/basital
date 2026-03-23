<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\TopMenuItem;
use Illuminate\Http\Request;

class TopMenuController extends Controller
{
    public function index()
    {
        $items = TopMenuItem::with('category')->ordered()->get();
        return view('admin.top-menu.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.top-menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'row' => 'required|in:top,category',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required_without:category_id|nullable|string|max:255',
            'url' => 'required_without:category_id|nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'open_in_new_tab' => 'boolean',
            'css_class' => 'nullable|string|max:255',
        ]);

        $title = $request->title;
        $url = $request->url;
        if ($request->filled('category_id')) {
            $cat = Category::findOrFail($request->category_id);
            $title = $cat->name;
            $url = route('products.category', $cat->slug);
        }

        TopMenuItem::create([
            'row' => $request->row,
            'category_id' => $request->category_id ?: null,
            'title' => $title,
            'url' => $url,
            'sort_order' => (int) ($request->sort_order ?? TopMenuItem::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active'),
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'css_class' => $request->css_class,
        ]);

        return redirect()
            ->route('admin.top-menu.index')
            ->with('success', 'Menü öğesi eklendi.');
    }

    public function edit(TopMenuItem $top_menu)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.top-menu.edit', ['item' => $top_menu, 'categories' => $categories]);
    }

    public function update(Request $request, TopMenuItem $top_menu)
    {
        $request->validate([
            'row' => 'required|in:top,category',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required_without:category_id|nullable|string|max:255',
            'url' => 'required_without:category_id|nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'open_in_new_tab' => 'boolean',
            'css_class' => 'nullable|string|max:255',
        ]);

        $title = $request->title;
        $url = $request->url;
        if ($request->filled('category_id')) {
            $cat = Category::findOrFail($request->category_id);
            $title = $cat->name;
            $url = route('products.category', $cat->slug);
        }

        $top_menu->update([
            'row' => $request->row,
            'category_id' => $request->category_id ?: null,
            'title' => $title,
            'url' => $url,
            'sort_order' => (int) ($request->sort_order ?? $top_menu->sort_order),
            'is_active' => $request->boolean('is_active'),
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'css_class' => $request->css_class,
        ]);

        return redirect()
            ->route('admin.top-menu.index')
            ->with('success', 'Menü öğesi güncellendi.');
    }

    public function destroy(TopMenuItem $top_menu)
    {
        $top_menu->delete();
        return redirect()
            ->route('admin.top-menu.index')
            ->with('success', 'Menü öğesi silindi.');
    }
}
