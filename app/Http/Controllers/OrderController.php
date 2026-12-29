<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = $request->user()
            ->orders()
            ->with('items')
            ->latest();

        if ($status && array_key_exists($status, Order::orderStatuses())) {
            $query->where('order_status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();
        $statuses = Order::orderStatuses();

        return view('orders.index', compact('orders', 'statuses', 'status'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $cartItems = $request->user()
            ->carts()
            ->with(['product.category'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong. Tambahkan buah terlebih dahulu sebelum checkout.');
        }

        foreach ($cartItems as $item) {
            if (! $item->product || $item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok untuk "' . ($item->product?->name ?? 'produk') . '" tidak mencukupi. Sesuaikan jumlah di keranjang terlebih dahulu.');
            }
        }

        $totalAmount = $cartItems->sum(fn ($item) => $item->subtotal);
        $paymentMethods = Order::paymentMethods();
        $user = $request->user();

        return view('orders.checkout', compact('cartItems', 'totalAmount', 'paymentMethods', 'user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(array_keys(Order::paymentMethods()))],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'shipping_address.required' => 'Alamat pengantaran wajib diisi.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $user = $request->user();

        try {
            $order = DB::transaction(function () use ($user, $validated) {
                $cartItems = $user->carts()->with('product')->get();

                if ($cartItems->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang belanja masih kosong.',
                    ]);
                }

                $totalAmount = 0;
                $orderItemsPayload = [];

                foreach ($cartItems as $cartItem) {
                    $product = Product::whereKey($cartItem->product_id)->lockForUpdate()->first();

                    if (! $product) {
                        throw ValidationException::withMessages([
                            'cart' => 'Salah satu produk di keranjang sudah tidak tersedia.',
                        ]);
                    }

                    if ($product->stock < $cartItem->quantity) {
                        throw ValidationException::withMessages([
                            'cart' => 'Stok "' . $product->name . '" tidak mencukupi (tersisa ' . $product->stock . ' unit).',
                        ]);
                    }

                    $unitPrice = (float) $product->price;
                    $subtotal = $unitPrice * $cartItem->quantity;
                    $totalAmount += $subtotal;

                    $orderItemsPayload[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $unitPrice,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $subtotal,
                    ];

                    $product->decrement('stock', $cartItem->quantity);
                }

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => $user->id,
                    'total_amount' => $totalAmount,
                    'payment_status' => Order::PAYMENT_BELUM_DIBAYAR,
                    'order_status' => Order::STATUS_PENDING,
                    'payment_method' => $validated['payment_method'],
                    'recipient_name' => $validated['recipient_name'],
                    'recipient_phone' => $validated['recipient_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                $order->items()->createMany($orderItemsPayload);

                $user->carts()->delete();

                return $order;
            });
        } catch (ValidationException $e) {
            return redirect()->route('cart.index')
                ->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan ' . $order->order_number . ' berhasil dibuat! Silakan pantau status pesanan Anda di sini.');
    }

    public function show(Request $request, Order $order): View
    {
        if ($order->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat pesanan ini.');
        }

        $order->load(['items.product', 'user']);

        return view('orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan pesanan ini.');
        }

        $validated = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if (! $order->canBeCancelledByUser()) {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan karena statusnya sudah "' . $order->order_status_label . '".'
            );
        }

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)->with('items')->lockForUpdate()->firstOrFail();

            if (! $lockedOrder->canBeCancelledByUser()) {
                return;
            }

            foreach ($lockedOrder->items as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $lockedOrder->update([
                'order_status' => Order::STATUS_DIBATALKAN,
                'payment_status' => Order::PAYMENT_DIBATALKAN,
                'cancelled_at' => now(),
                'cancel_reason' => $validated['cancel_reason'] ?? 'Dibatalkan oleh mahasiswa.',
            ]);
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan ' . $order->order_number . ' berhasil dibatalkan dan stok produk telah dikembalikan.');
    }
}
