<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HeaderMenuCategory;
use Illuminate\Http\Request;

class HeaderMenuCategoryController extends Controller
{
    public function index()
    {
        $rootCategories = Category::with('children')->whereNull('parent_id')->orderBy('name')->get();
        $inMenu = HeaderMenuCategory::orderBy('sort_order')->get()->keyBy('category_id');

        return view('admin.header-menu-categories.index', compact('rootCategories', 'inMenu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'nullable|array',
            'items.*.sort_order' => 'nullable|integer|min:1',
        ]);

        HeaderMenuCategory::query()->delete();

        $items = $request->input('items', []);
        $toSave = [];

        $validIds = Category::whereNull('parent_id')->pluck('id')->flip()->all();

        foreach ($items as $categoryId => $data) {
            $categoryId = (int) $categoryId;
            if (! isset($validIds[$categoryId]) || empty($data['in_menu'])) {
                continue;
            }
            $sortOrder = isset($data['sort_order']) && is_numeric($data['sort_order']) && (int) $data['sort_order'] >= 1
                ? (int) $data['sort_order']
                : 999;
            $toSave[] = ['category_id' => $categoryId, 'sort_order' => $sortOrder];
        }

        usort($toSave, fn ($a, $b) => $a['sort_order'] <=> $b['sort_order']);

        foreach ($toSave as $row) {
            HeaderMenuCategory::create($row);
        }

        return redirect()
            ->route('admin.header-menu-categories.index')
            ->with('success', 'Kategori menüsü güncellendi.');
    }
}
