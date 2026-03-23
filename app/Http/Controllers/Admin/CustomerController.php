<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->where('role', 'user');

        if ($request->filled('q')) {
            $q = (string) $request->input('q');
            $query->where(function ($qq) use ($q) {
                $qq->where('name', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%')
                    ->orWhere('phone', 'like', '%' . $q . '%');
            });
        }

        $customers = $query
            ->orderByDesc('id')
            ->paginate(20);

        // Dashboard benzeri özet (sayfa üstünde gösterim)
        $totalCustomers = User::where('role', 'user')->count();
        $totalOrders = Order::whereIn('status', ['pending', 'processing', 'shipped', 'delivered'])->count();
        $totalCompletedPayment = Payment::where('status', 'completed')->sum('amount');

        return view('admin.customers.index', compact('customers', 'totalCustomers', 'totalOrders', 'totalCompletedPayment'));
    }

    public function show(User $customer)
    {
        if ($customer->role !== 'user') {
            abort(404);
        }

        $orders = Order::where('user_id', $customer->id)
            ->with(['items.product', 'payment'])
            ->latest()
            ->paginate(20);

        return view('admin.customers.show', compact('customer', 'orders'));
    }
}

