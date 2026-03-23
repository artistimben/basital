<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $ordersQuery = Order::where('user_id', $userId);

        $recentOrders = (clone $ordersQuery)
            ->with('payment')
            ->latest()
            ->take(5)
            ->get();

        $ordersCount = (clone $ordersQuery)->count();
        $completedPaymentsCount = Payment::whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->where('status', 'completed')
            ->count();
        $pendingPaymentsCount = Payment::whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->where('status', 'pending')
            ->count();

        return view('dashboard', compact(
            'recentOrders',
            'ordersCount',
            'completedPaymentsCount',
            'pendingPaymentsCount'
        ));
    }

    public function orders()
    {
        $userId = auth()->id();

        $orders = Order::where('user_id', $userId)
            ->with('payment')
            ->latest()
            ->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    public function orderShow(Order $order)
    {
        $userId = auth()->id();

        if ((int) $order->user_id !== (int) $userId) {
            abort(403);
        }

        $order->load(['items.product', 'payment', 'shippingMethod']);

        return view('account.orders.show', compact('order'));
    }

    public function payments()
    {
        $userId = auth()->id();

        $payments = Payment::whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->with(['order.user', 'order.items.product', 'order.shippingMethod'])
            ->latest()
            ->paginate(10);

        return view('account.payments.index', compact('payments'));
    }

    public function addresses()
    {
        $addresses = Address::where('user_id', auth()->id())
            ->orderByDesc('is_default')
            ->latest()
            ->paginate(20);

        return view('account.addresses.index', compact('addresses'));
    }
}

