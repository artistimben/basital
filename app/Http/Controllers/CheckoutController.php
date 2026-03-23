<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentOption;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function getCart(): Cart
    {
        $sessionId = Session::getId();
        $userId = auth()->id();

        if ($userId) {
            return Cart::firstOrCreate(['user_id' => $userId]);
        }

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function store(Request $request)
    {
        $cart = $this->getCart();
        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz şu anda boş.');
        }

        $request->validate([
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'payment_method' => 'required|in:credit_card,bank_transfer',
        ]);

        $userId = auth()->id();
        $shippingAddressText = null;
        $phoneText = null;

        if ($userId && Address::where('user_id', $userId)->exists()) {
            $request->validate([
                'address_id' => 'required|integer|exists:addresses,id',
            ]);
            $address = Address::query()
                ->where('user_id', $userId)
                ->whereKey((int) $request->input('address_id'))
                ->firstOrFail();
            $shippingAddressText = $address->shipping_address;
            $phoneText = $address->phone;
        } else {
            $request->validate([
                'shipping_address' => 'required|string|max:2000',
                'phone' => 'required|string|max:50',
            ]);
            $shippingAddressText = (string) $request->input('shipping_address');
            $phoneText = (string) $request->input('phone');
        }

        $shippingMethod = ShippingMethod::findOrFail($request->input('shipping_method_id'));

        $subtotal = (float) $items->sum(fn ($item) => (float) $item->quantity * (float) $item->price);
        $shippingCost = (float) $shippingMethod->getCostForSubtotal($subtotal);
        $total = $subtotal + $shippingCost;

        foreach ($items as $item) {
            $product = $item->product;
            if (! $product) {
                return back()->withInput()->with('error', 'Sepette geçersiz ürün var.');
            }

            if ((int) $product->stock < (int) $item->quantity) {
                return back()
                    ->withInput()
                    ->with('error', '"' . $product->name . '" için en fazla ' . (int) $product->stock . ' adet seçebilirsiniz.');
            }
        }

        if ($request->input('payment_method') === 'credit_card' && ! config('payments.credit_card_enabled')) {
            return view('checkout-credit-card-unavailable', [
                'grandTotal' => $total,
            ]);
        }

        $orderNumber = $this->generateOrderNumber();

        $order = null;
        $payment = null;

        DB::transaction(function () use ($request, $items, $cart, $shippingMethod, $shippingCost, $total, $orderNumber, $shippingAddressText, $phoneText, &$order, &$payment) {
            $paymentMethod = (string) $request->input('payment_method');
            $userId = auth()->id();
            $orderStatus = 'pending';

            $order = Order::create([
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'status' => $orderStatus,
                'shipping_address' => $shippingAddressText,
                'phone' => $phoneText,
                'shipping_method_id' => $shippingMethod->id,
                'shipping_cost' => $shippingCost,
            ]);

            foreach ($items as $item) {
                /** @var Product|null $product */
                $product = $item->product;
                if (! $product) continue;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => (int) $item->quantity,
                    'price' => (float) $item->price,
                    'purchase_price' => $product->purchase_price !== null ? (float) $product->purchase_price : null,
                ]);

                // Reserve stock for the order
                $updated = Product::where('id', $product->id)
                    ->where('stock', '>=', (int) $item->quantity)
                    ->decrement('stock', (int) $item->quantity);

                if ($updated === 0) {
                    throw new \RuntimeException('Stok güncellenemedi (stok azalmış olabilir).');
                }

                StockMovement::create([
                    'product_id' => $product->id,
                    'quantity' => (int) $item->quantity,
                    'type' => 'out',
                    'reason' => 'Order ' . $orderNumber,
                ]);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $total,
                'payment_method' => $paymentMethod,
                'status' => 'pending',
                'transaction_id' => null,
            ]);

            // Clear cart after order/payment is created
            $cart->items()->delete();
            Session::forget('cart_shipping_method_id');
            Session::forget('cart_shipping_cost');
        });

        if ($request->input('payment_method') === 'credit_card' && config('payments.credit_card_enabled')) {
            return redirect()->route('checkout.card.show', $order);
        }

        $bankTransferOptions = $this->activeBankTransferOptions();

        return view('order-confirmation', compact('order', 'payment', 'orderNumber', 'bankTransferOptions'));
    }

    /**
     * Kredi kartı ödeme adımı (sanal POS formu bu sayfaya entegre edilir).
     */
    public function cardPaymentShow(Order $order)
    {
        if (! config('payments.credit_card_enabled')) {
            abort(404);
        }

        if ((int) $order->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $order->load('payment');
        $payment = $order->payment;

        if (! $payment || $payment->payment_method !== 'credit_card') {
            abort(404);
        }

        if ($payment->status === 'completed') {
            return view('order-confirmation', [
                'order' => $order,
                'payment' => $payment,
                'orderNumber' => $order->order_number,
                'bankTransferOptions' => collect(),
            ]);
        }

        $posOption = PaymentOption::query()
            ->where('type', 'virtual_pos')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('title')
            ->first();

        return view('checkout-card-payment', compact('order', 'payment', 'posOption'));
    }

    private function activeBankTransferOptions()
    {
        return PaymentOption::query()
            ->where('type', 'bank_transfer')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();
    }

    private function generateOrderNumber(): string
    {
        do {
            $candidate = 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}

