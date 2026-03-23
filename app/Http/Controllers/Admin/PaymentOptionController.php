<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PaymentOptionController extends Controller
{
    private function parseInstallmentOptions(?string $text): array
    {
        $text = trim((string) $text);
        if ($text === '') {
            return [];
        }

        $rows = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $out = [];

        foreach ($rows as $row) {
            $row = trim($row);
            if ($row === '') {
                continue;
            }

            // Format: "3|Tek çekim fiyatına 3 taksit"
            $parts = explode('|', $row, 2);
            $months = isset($parts[0]) ? (int) trim($parts[0]) : 0;
            $label = isset($parts[1]) ? trim($parts[1]) : '';

            if ($months <= 0 || $months > 24) {
                continue;
            }

            if ($label === '') {
                $label = $months . ' taksit';
            }

            $out[] = [
                'months' => $months,
                'label' => $label,
            ];
        }

        return $out;
    }

    public function index()
    {
        $options = PaymentOption::query()
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('admin.payment-options.index', compact('options'));
    }

    public function create()
    {
        return view('admin.payment-options.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        PaymentOption::create($validated);

        return redirect()->route('admin.payment-options.index')->with('success', 'Ödeme yöntemi eklendi.');
    }

    public function edit(PaymentOption $payment_option)
    {
        return view('admin.payment-options.edit', ['option' => $payment_option]);
    }

    public function update(Request $request, PaymentOption $payment_option)
    {
        $validated = $this->validated($request, $payment_option);

        $payment_option->update($validated);

        return redirect()->route('admin.payment-options.index')->with('success', 'Ödeme yöntemi güncellendi.');
    }

    public function destroy(PaymentOption $payment_option)
    {
        $payment_option->delete();

        return redirect()->route('admin.payment-options.index')->with('success', 'Ödeme yöntemi silindi.');
    }

    private function validated(Request $request, ?PaymentOption $existing = null): array
    {
        $type = $request->input('type');

        $rules = [
            'type' => 'required|in:bank_transfer,virtual_pos',
            'title' => 'required|string|max:255',
            'customer_instructions' => 'nullable|string|max:5000',
            'internal_notes' => 'nullable|string|max:5000',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'bank_name' => 'nullable|string|max:255',
            'account_holder' => 'nullable|string|max:255',
            'iban' => 'nullable|string|max:64',
            'pos_provider' => 'nullable|string|max:255',
            'merchant_id' => 'nullable|string|max:255',
            'terminal_id' => 'nullable|string|max:255',
            'store_key' => 'nullable|string|max:2000',
            'api_key' => 'nullable|string|max:2000',
            'api_secret' => 'nullable|string|max:2000',
            'callback_url' => 'nullable|string|max:512',
            'installment_options_text' => 'nullable|string|max:5000',
        ];

        if ($type === 'bank_transfer') {
            $rules['bank_name'] = 'required|string|max:255';
            $rules['account_holder'] = 'required|string|max:255';
            $rules['iban'] = 'required|string|max:64';
        }

        if ($type === 'virtual_pos') {
            $rules['pos_provider'] = 'required|string|max:255';
        }

        $validated = $request->validate($rules);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');
        $supportsInstallments = Schema::hasColumn('payment_options', 'installment_options');

        if ($validated['type'] === 'bank_transfer') {
            $validated['pos_provider'] = null;
            $validated['merchant_id'] = null;
            $validated['terminal_id'] = null;
            $validated['store_key'] = null;
            $validated['api_key'] = null;
            $validated['api_secret'] = null;
            $validated['callback_url'] = null;
            if ($supportsInstallments) {
                $validated['installment_options'] = null;
            }
        }

        if ($validated['type'] === 'virtual_pos') {
            $validated['bank_name'] = null;
            $validated['account_holder'] = null;
            $validated['iban'] = null;
            if ($supportsInstallments) {
                $validated['installment_options'] = $this->parseInstallmentOptions($request->input('installment_options_text'));
            }
        }

        if (! $supportsInstallments) {
            unset($validated['installment_options']);
        }

        if ($existing && $validated['type'] === 'virtual_pos') {
            if (! $request->filled('api_key')) {
                $validated['api_key'] = $existing->api_key;
            }
            if (! $request->filled('api_secret')) {
                $validated['api_secret'] = $existing->api_secret;
            }
            if (! $request->filled('store_key')) {
                $validated['store_key'] = $existing->store_key;
            }
        }

        return $validated;
    }
}
