<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Payable;
use App\Models\Receivable;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function index()
    {
        $ordersTotal = Order::whereIn('status', ['pending', 'processing', 'shipped', 'delivered'])->sum('total_amount');
        $ordersCount = Order::whereIn('status', ['pending', 'processing', 'shipped', 'delivered'])->count();
        $expensesTotal = Expense::sum('amount');
        $receivablesTotal = Receivable::sum('amount') - Receivable::sum('paid_amount');
        $payablesTotal = Payable::sum('amount') - Payable::sum('paid_amount');

        $cogs = Order::whereIn('status', ['pending', 'processing', 'shipped', 'delivered'])
            ->with('items')
            ->get()
            ->sum(function ($order) {
                return $order->items->sum(function ($item) {
                    $cost = $item->purchase_price !== null
                        ? (float) $item->purchase_price * $item->quantity
                        : 0;
                    if ($cost == 0 && $item->product) {
                        $cost = (float) ($item->product->purchase_price ?? 0) * $item->quantity;
                    }
                    return $cost;
                });
            });
        $grossProfit = $ordersTotal - $cogs;
        $netProfit = $grossProfit - $expensesTotal;

        return view('admin.accounting.index', compact(
            'ordersTotal', 'ordersCount', 'expensesTotal', 'receivablesTotal', 'payablesTotal',
            'cogs', 'grossProfit', 'netProfit'
        ));
    }

    public function orders(Request $request)
    {
        $query = Order::with('user', 'items')->whereIn('status', ['pending', 'processing', 'shipped', 'delivered']);
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        $total = (clone $query)->sum('total_amount');
        $orders = $query->latest()->paginate(20);
        return view('admin.accounting.orders', compact('orders', 'total'));
    }

    public function expenses(Request $request)
    {
        $query = Expense::query();
        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->to);
        }
        $total = (clone $query)->sum('amount');
        $expenses = $query->orderByDesc('date')->paginate(20);
        return view('admin.accounting.expenses', compact('expenses', 'total'));
    }

    public function createExpense()
    {
        return view('admin.accounting.expense-form', ['expense' => null]);
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);
        Expense::create($request->only(['date', 'description', 'category', 'amount', 'reference', 'notes']));
        return redirect()->route('admin.accounting.expenses')->with('success', 'Gider eklendi.');
    }

    public function editExpense(Expense $expense)
    {
        return view('admin.accounting.expense-form', ['expense' => $expense]);
    }

    public function updateExpense(Request $request, Expense $expense)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);
        $expense->update($request->only(['date', 'description', 'category', 'amount', 'reference', 'notes']));
        return redirect()->route('admin.accounting.expenses')->with('success', 'Gider güncellendi.');
    }

    public function destroyExpense(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('admin.accounting.expenses')->with('success', 'Gider silindi.');
    }

    public function receivables()
    {
        $items = Receivable::orderByDesc('created_at')->paginate(20);
        $totalOpen = Receivable::selectRaw('SUM(amount - paid_amount) as total')->value('total') ?? 0;
        return view('admin.accounting.receivables', compact('items', 'totalOpen'));
    }

    public function createReceivable()
    {
        return view('admin.accounting.receivable-form', ['item' => null]);
    }

    public function storeReceivable(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'party' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        Receivable::create([
            'title' => $request->title,
            'party' => $request->party,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);
        return redirect()->route('admin.accounting.receivables')->with('success', 'Alacak eklendi.');
    }

    public function editReceivable(Receivable $receivable)
    {
        return view('admin.accounting.receivable-form', ['item' => $receivable]);
    }

    public function updateReceivable(Request $request, Receivable $receivable)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'party' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'paid_at' => 'nullable|date',
            'status' => 'nullable|in:open,partial,paid',
            'notes' => 'nullable|string',
        ]);
        $receivable->update($request->only(['title', 'party', 'amount', 'paid_amount', 'due_date', 'paid_at', 'status', 'notes']));
        return redirect()->route('admin.accounting.receivables')->with('success', 'Alacak güncellendi.');
    }

    public function destroyReceivable(Receivable $receivable)
    {
        $receivable->delete();
        return redirect()->route('admin.accounting.receivables')->with('success', 'Alacak silindi.');
    }

    public function payables()
    {
        $items = Payable::orderByDesc('created_at')->paginate(20);
        $totalOpen = Payable::selectRaw('SUM(amount - paid_amount) as total')->value('total') ?? 0;
        return view('admin.accounting.payables', compact('items', 'totalOpen'));
    }

    public function createPayable()
    {
        return view('admin.accounting.payable-form', ['item' => null]);
    }

    public function storePayable(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'party' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        Payable::create([
            'title' => $request->title,
            'party' => $request->party,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);
        return redirect()->route('admin.accounting.payables')->with('success', 'Borç eklendi.');
    }

    public function editPayable(Payable $payable)
    {
        return view('admin.accounting.payable-form', ['item' => $payable]);
    }

    public function updatePayable(Request $request, Payable $payable)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'party' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'paid_at' => 'nullable|date',
            'status' => 'nullable|in:open,partial,paid',
            'notes' => 'nullable|string',
        ]);
        $payable->update($request->only(['title', 'party', 'amount', 'paid_amount', 'due_date', 'paid_at', 'status', 'notes']));
        return redirect()->route('admin.accounting.payables')->with('success', 'Borç güncellendi.');
    }

    public function destroyPayable(Payable $payable)
    {
        $payable->delete();
        return redirect()->route('admin.accounting.payables')->with('success', 'Borç silindi.');
    }

    public function profitLoss(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));

        $revenue = Order::whereIn('status', ['pending', 'processing', 'shipped', 'delivered'])
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->sum('total_amount');

        $cogs = 0;
        foreach (Order::whereIn('status', ['pending', 'processing', 'shipped', 'delivered'])
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->with('items.product')
            ->get() as $order) {
            foreach ($order->items as $item) {
                $cost = $item->purchase_price !== null
                    ? (float) $item->purchase_price * $item->quantity
                    : (float) ($item->product->purchase_price ?? 0) * $item->quantity;
                $cogs += $cost;
            }
        }

        $expenses = Expense::whereDate('date', '>=', $from)->whereDate('date', '<=', $to)->sum('amount');
        $grossProfit = $revenue - $cogs;
        $netProfit = $grossProfit - $expenses;

        return view('admin.accounting.profit-loss', compact('from', 'to', 'revenue', 'cogs', 'expenses', 'grossProfit', 'netProfit'));
    }
}
