<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $methods = ShippingMethod::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.shipping.index', compact('methods'));
    }

    public function create()
    {
        return view('admin.shipping.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:fixed,free_over,weight_based',
            'cost' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        ShippingMethod::create([
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
            'cost' => $request->cost,
            'min_order_amount' => $request->type === 'free_over' ? $request->min_order_amount : null,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.shipping.index')->with('success', 'Kargo yöntemi eklendi.');
    }

    public function edit(ShippingMethod $shipping)
    {
        return view('admin.shipping.edit', compact('shipping'));
    }

    public function update(Request $request, ShippingMethod $shipping)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:fixed,free_over,weight_based',
            'cost' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $shipping->update([
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
            'cost' => $request->cost,
            'min_order_amount' => $request->type === 'free_over' ? $request->min_order_amount : null,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.shipping.index')->with('success', 'Kargo yöntemi güncellendi.');
    }

    public function destroy(ShippingMethod $shipping)
    {
        $shipping->orders()->update(['shipping_method_id' => null]);
        $shipping->delete();
        return redirect()->route('admin.shipping.index')->with('success', 'Kargo yöntemi silindi.');
    }
}
