<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $request->user()
            ->carts()
            ->with(['product.category'])
            ->latest()
            ->get();

        $totalAmount = $cartItems->sum(fn (Cart $item) => $item->subtotal);
        $totalQuantity = $cartItems->sum('quantity');
        $hasStockIssue = $cartItems->contains(
            fn (Cart $item) => ! $item->product || $item->product->stock < $item->quantity
        );

        return view('cart.index', compact(
            'cartItems',
            'totalAmount',
            'totalQuantity',
            'hasStockIssue'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ], [
            'product_id.required' => 'Produk tidak ditemukan.',
            'product_id.exists' => 'Produk tidak tersedia di katalog.',
            'quantity.integer' => 'Jumlah harus berupa angka bulat.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantityToAdd = (int) ($validated['quantity'] ?? 1);

        if ($product->stock <= 0) {
            return back()->with('error', 'Maaf, stok "' . $product->name . '" sedang habis.');
        }

        $cart = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($cart ? $cart->quantity : 0) + $quantityToAdd;

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                'Jumlah "' . $product->name . '" di keranjang melebihi stok tersedia (' . $product->stock . ' unit).'
            );
        }

        if ($cart) {
            $cart->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'quantity' => $newQuantity,
            ]);
        }

        return back()->with('success', '"' . $product->name . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah item keranjang ini.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa angka bulat.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        $product = $cart->product;

        if (! $product || $product->stock <= 0) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        if ($validated['quantity'] > $product->stock) {
            return back()->with(
                'error',
                'Stok "' . $product->name . '" hanya tersisa ' . $product->stock . ' unit.'
            );
        }

        $cart->update(['quantity' => $validated['quantity']]);

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus item keranjang ini.');
        }

        $productName = $cart->product?->name ?? 'Produk';
        $cart->delete();

        return redirect()->route('cart.index')
            ->with('success', '"' . $productName . '" dihapus dari keranjang.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->user()->carts()->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Keranjang belanja berhasil dikosongkan.');
    }
}
