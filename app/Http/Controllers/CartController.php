<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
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

    public function store(Request $request): RedirectResponse|JsonResponse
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
            $message = 'Stok "' . $product->name . '" sedang habis.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $cart = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($cart ? $cart->quantity : 0) + $quantityToAdd;

        if ($newQuantity > $product->stock) {
            $message = 'Jumlah "' . $product->name . '" di keranjang melebihi stok tersedia (' . $product->stock . ' unit).';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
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

        if ($request->expectsJson()) {
            $cartItems = $request->user()->carts()->with('product:id,price')->get();
            $cartCount = (int) $cartItems->sum('quantity');
            $cartTotal = (int) round($cartItems->sum(
                fn (Cart $item) => $item->quantity * (float) ($item->product?->price ?? 0)
            ));

            return response()->json([
                'message' => '"' . $product->name . '" ditambahkan ke keranjang.',
                'product_name' => $product->name,
                'cart_count' => $cartCount,
                'cart_total' => $cartTotal,
                'cart_total_formatted' => 'Rp ' . number_format($cartTotal, 0, ',', '.'),
                'item_quantity' => $newQuantity,
            ]);
        }

        return back()->with('success', '"' . $product->name . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse|JsonResponse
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
            $message = 'Stok produk ini sedang habis.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message, 'max_stock' => 0], 422);
            }

            return back()->with('error', $message);
        }

        if ($validated['quantity'] > $product->stock) {
            $message = 'Stok "' . $product->name . '" hanya tersisa ' . $product->stock . ' unit.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message, 'max_stock' => $product->stock], 422);
            }

            return back()->with('error', $message);
        }

        $cart->update(['quantity' => $validated['quantity']]);

        if ($request->expectsJson()) {
            $itemSubtotal = (int) round($cart->quantity * (float) $product->price);

            return response()->json($this->cartSummaryPayload(
                $request,
                'Jumlah "' . $product->name . '" diperbarui.',
                [
                    'item' => [
                        'id' => $cart->id,
                        'quantity' => $cart->quantity,
                        'stock' => $product->stock,
                        'subtotal' => $itemSubtotal,
                        'subtotal_formatted' => 'Rp ' . number_format($itemSubtotal, 0, ',', '.'),
                        'insufficient_stock' => $product->stock < $cart->quantity,
                    ],
                ]
            ));
        }

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse|JsonResponse
    {
        if ($cart->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus item keranjang ini.');
        }

        $cartId = $cart->id;
        $productName = $cart->product?->name ?? 'Produk';
        $cart->delete();

        if ($request->expectsJson()) {
            return response()->json($this->cartSummaryPayload(
                $request,
                '"' . $productName . '" dihapus dari keranjang.',
                ['removed_id' => $cartId]
            ));
        }

        return redirect()->route('cart.index')
            ->with('success', '"' . $productName . '" dihapus dari keranjang.');
    }

    public function clear(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->carts()->delete();

        if ($request->expectsJson()) {
            return response()->json($this->cartSummaryPayload(
                $request,
                'Keranjang belanja dikosongkan.'
            ));
        }

        return redirect()->route('cart.index')
            ->with('success', 'Keranjang belanja berhasil dikosongkan.');
    }

    private function cartSummaryPayload(Request $request, string $message, array $extra = []): array
    {
        $cartItems = $request->user()
            ->carts()
            ->with(['product:id,price,stock'])
            ->get();

        $totalAmount = (int) round($cartItems->sum(fn (Cart $item) => $item->subtotal));
        $totalQuantity = (int) $cartItems->sum('quantity');
        $hasStockIssue = $cartItems->contains(
            fn (Cart $item) => ! $item->product || $item->product->stock < $item->quantity
        );

        return array_merge([
            'message' => $message,
            'cart_count' => $totalQuantity,
            'product_types' => $cartItems->count(),
            'total_quantity' => $totalQuantity,
            'total_amount' => $totalAmount,
            'total_amount_formatted' => 'Rp ' . number_format($totalAmount, 0, ',', '.'),
            'has_stock_issue' => $hasStockIssue,
            'is_empty' => $cartItems->isEmpty(),
        ], $extra);
    }
}
