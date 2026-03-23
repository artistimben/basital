<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('order.user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $payments = $query->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load([
            'order.items.product',
            'order.user',
            'order.shippingMethod',
        ]);

        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:completed,failed',
            'transaction_id' => 'nullable|string|max:255',
        ]);

        $oldStatus = $payment->status;

        DB::transaction(function () use ($request, $payment, $oldStatus) {
            $newStatus = (string) $request->input('status');

            $payment->update([
                'status' => $newStatus,
                'transaction_id' => $request->input('transaction_id'),
            ]);

            $payment->refresh();

            // Bank transfer pending payments can be completed/failed by admin.
            if ($payment->payment_method === 'bank_transfer') {
                $order = $payment->order()->with('items.product')->first();

                if ($order && $newStatus === 'completed') {
                    if ($order->status === 'pending') {
                        $order->update(['status' => 'processing']);
                    }
                }

                if ($order && $newStatus === 'failed') {
                    // Order iptal edilsin (stok iade işlemi sadece pending -> failed geçişinde yapılır).
                    if ($order->status !== 'cancelled') {
                        $order->update(['status' => 'cancelled']);
                    }

                    // Refund reserved stock back to inventory.
                    if ($oldStatus === 'pending') {
                        foreach ($order->items as $item) {
                            if (! $item->product) continue;

                            Product::where('id', $item->product->id)->increment('stock', (int) $item->quantity);
                            StockMovement::create([
                                'product_id' => $item->product->id,
                                'quantity' => (int) $item->quantity,
                                'type' => 'in',
                                'reason' => 'Payment failed for order ' . $order->order_number,
                            ]);
                        }
                    }
                }
            }
        });

        return redirect()->route('admin.payments.show', $payment)->with('success', 'Ödeme durumu güncellendi.');
    }
}

