<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Address;
use App\Models\ShippingMethod;

class CartController extends Controller
{
    private function getCart()
    {
        $sessionId = Session::getId();
        $userId = auth()->id();

        if ($userId) {
            return Cart::firstOrCreate(['user_id' => $userId]);
        }

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function index()
    {
        $cart = $this->getCart();
        $items = $cart->items()->with('product')->get();
        $subtotal = $items->sum(fn ($item) => $item->quantity * $item->price);

        $shippingMethods = ShippingMethod::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $selectedId = Session::get('cart_shipping_method_id');
        $selectedMethod = $shippingMethods->firstWhere('id', (int) $selectedId) ?? $shippingMethods->first();
        $shippingCost = $selectedMethod ? $selectedMethod->getCostForSubtotal($subtotal) : 0.0;
        $total = $subtotal + $shippingCost;

        $savedAddresses = collect();
        if (auth()->check()) {
            $savedAddresses = Address::query()
                ->where('user_id', auth()->id())
                ->orderByDesc('is_default')
                ->latest()
                ->get();
        }

        return view('cart', compact('items', 'subtotal', 'shippingMethods', 'selectedMethod', 'shippingCost', 'total', 'savedAddresses'));
    }

    public function updateShipping(Request $request)
    {
        $request->validate(['shipping_method_id' => 'required|exists:shipping_methods,id']);
        $cart = $this->getCart();
        $subtotal = $cart->items()->with('product')->get()->sum(fn ($item) => $item->quantity * $item->price);
        $method = ShippingMethod::findOrFail($request->shipping_method_id);
        $cost = $method->getCostForSubtotal($subtotal);

        Session::put('cart_shipping_method_id', $method->id);
        Session::put('cart_shipping_cost', $cost);

        return redirect()->route('cart.index')->with('success', 'Kargo seçimi güncellendi.');
    }

    public function addFromBuilder(Request $request)
    {
        $parts = json_decode($request->input('parts'), true);
        if (!$parts) return redirect()->back()->with('error', 'Geçersiz Seçim.');

        $cart = $this->getCart();

        foreach ($parts as $type => $productId) {
            $product = Product::find($productId);
            if ($product) {
                // Check if already in cart
                $cartItem = $cart->items()->where('product_id', $product->id)->first();
                if ($cartItem) {
                    $cartItem->increment('quantity');
                } else {
                    $cart->items()->create([
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'price' => $product->price
                    ]);
                }
            }
        }

        return redirect()->route('cart.index')->with('success', 'Özel sisteminiz sepete eklendi!');
    }

    public function updateQuantity(Request $request, int $item)
    {
        $cart = $this->getCart();
        $cartItem = $cart->items()->where('id', $item)->with('product')->firstOrFail();
        $request->validate(['quantity' => 'required|integer|min:1|max:' . max(1, (int) $cartItem->product->stock)]);
        $qty = (int) $request->input('quantity');
        if ($qty > (int) $cartItem->product->stock) {
            return redirect()->route('cart.index')->with('error', '"' . $cartItem->product->name . '" için en fazla ' . $cartItem->product->stock . ' adet seçebilirsiniz (stok).');
        }
        $cartItem->update(['quantity' => $qty]);
        return redirect()->route('cart.index')->with('success', 'Adet güncellendi.');
    }

    public function emptyCart()
    {
        $cart = $this->getCart();
        $cart->items()->delete();
        return redirect()->route('cart.index')->with('success', 'Sepet boşaltıldı.');
    }

    public function removeItem(int $item)
    {
        $cart = $this->getCart();
        $cartItem = $cart->items()->where('id', $item)->firstOrFail();
        $cartItem->delete();
        return redirect()->route('cart.index')->with('success', 'Ürün sepetten kaldırıldı.');
    }
}
