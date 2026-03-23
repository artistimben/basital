<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountAddressController extends Controller
{
    private function userAddresses()
    {
        return Address::where('user_id', auth()->id());
    }

    public function index()
    {
        $addresses = $this->userAddresses()
            ->orderByDesc('is_default')
            ->latest()
            ->paginate(20);

        return view('account.addresses.index', compact('addresses'));
    }

    public function create(Request $request)
    {
        $then = $request->query('then');
        if ($then !== null && $then !== 'cart') {
            $then = null;
        }

        return view('account.addresses.create', compact('then'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'nullable|string|max:255',
            'shipping_address' => 'required|string|max:2000',
            'phone' => 'required|string|max:50',
            'is_default' => 'nullable|in:1,0,true,false',
            'then' => 'nullable|in:cart',
        ]);

        $isDefault = (bool) $request->boolean('is_default');

        DB::transaction(function () use ($request, $isDefault) {
            if ($isDefault) {
                $this->userAddresses()->update(['is_default' => false]);
            }

            Address::create([
                'user_id' => auth()->id(),
                'label' => $request->input('label'),
                'shipping_address' => (string) $request->input('shipping_address'),
                'phone' => (string) $request->input('phone'),
                'is_default' => $isDefault,
            ]);
        });

        if ($request->input('then') === 'cart') {
            return redirect()->route('cart.index')->with('success', 'Adres kaydedildi. Siparişinizi tamamlayabilirsiniz.');
        }

        return redirect()->route('account.addresses.index')->with('success', 'Adres eklendi.');
    }

    public function edit(Address $address)
    {
        $this->authorizeAddress($address);
        return view('account.addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeAddress($address);

        $request->validate([
            'label' => 'nullable|string|max:255',
            'shipping_address' => 'required|string|max:2000',
            'phone' => 'required|string|max:50',
            'is_default' => 'nullable|in:1,0,true,false',
        ]);

        $isDefault = (bool) $request->boolean('is_default');

        DB::transaction(function () use ($request, $address, $isDefault) {
            if ($isDefault) {
                $this->userAddresses()->update(['is_default' => false]);
            }

            $address->update([
                'label' => $request->input('label'),
                'shipping_address' => (string) $request->input('shipping_address'),
                'phone' => (string) $request->input('phone'),
                'is_default' => $isDefault,
            ]);
        });

        return redirect()->route('account.addresses.index')->with('success', 'Adres güncellendi.');
    }

    public function destroy(Address $address)
    {
        $this->authorizeAddress($address);
        $wasDefault = (bool) $address->is_default;

        DB::transaction(function () use ($address, $wasDefault) {
            $address->delete();

            if ($wasDefault) {
                $first = $this->userAddresses()->latest()->first();
                if ($first) {
                    $first->update(['is_default' => true]);
                }
            }
        });

        return redirect()->route('account.addresses.index')->with('success', 'Adres silindi.');
    }

    private function authorizeAddress(Address $address): void
    {
        if ((int) $address->user_id !== (int) auth()->id()) {
            abort(403);
        }
    }
}

