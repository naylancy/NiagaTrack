<?php

namespace App\Http\Controllers;

use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingMethodController extends Controller
{
    public function index(): View
    {
        $shippingMethods = ShippingMethod::withCount('transactions')->orderBy('id', 'asc')->get();

        return view('shipping_methods.index', compact('shippingMethods'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:shipping_methods,name'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        ShippingMethod::create($validated);

        return back()->with('success', 'Metode pengiriman berhasil ditambahkan!');
    }

    public function update(Request $request, ShippingMethod $shippingMethod): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:shipping_methods,name,'.$shippingMethod->id],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $shippingMethod->update($validated);

        return back()->with('success', 'Metode pengiriman berhasil diperbarui!');
    }

    public function destroy(ShippingMethod $shippingMethod): RedirectResponse
    {
        if ($shippingMethod->transactions()->exists()) {
            return back()->withErrors(['error' => 'Metode pengiriman tidak dapat dihapus karena sudah dipakai dalam transaksi.']);
        }

        $shippingMethod->delete();

        return back()->with('success', 'Metode pengiriman berhasil dihapus.');
    }
}
