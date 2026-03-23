<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $all = Category::withCount('products')->orderBy('sort_order')->orderBy('name')->get();
        $tree = $this->buildTree($all, null);
        return view('admin.categories.index', compact('tree'));
    }

    /**
     * Koleksiyondan parent_id'ye göre ağaç yapısı oluşturur (sort_order, name sırası korunur).
     */
    private function buildTree($categories, $parentId)
    {
        $filtered = $parentId === null
            ? $categories->whereNull('parent_id')
            : $categories->where('parent_id', $parentId);

        return $filtered->values()->map(function ($category) use ($categories) {
            $category->children_tree = $this->buildTree($categories, $category->id);
            return $category;
        });
    }

    public function create()
    {
        $parents = Category::whereNull('parent_id')->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories',
            'image_file' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['name', 'slug', 'parent_id', 'description']);
        $data['sort_order'] = (int) ($request->input('sort_order', 0));
        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('categories', 'public');
        }
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori başarıyla eklendi.');
    }

    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')->where('id', '!=', $category->id)->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'image_file' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['name', 'slug', 'parent_id', 'description']);
        $data['sort_order'] = (int) ($request->input('sort_order', 0));

        if ($request->boolean('remove_image') && $category->image) {
            if (Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = null;
        }

        if ($request->hasFile('image_file')) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $path = $request->file('image_file')->store('categories', 'public');
            $data['image'] = $path;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori güncellendi.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori silindi.');
    }

    /**
     * Tüm kategorileri (ve bunlara bağlı ürünleri) topluca sil.
     * Sadece deneme ortamı için kullanılması önerilir.
     */
    public function deleteAll()
    {
        Category::query()->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Tüm kategoriler silindi.');
    }
}
