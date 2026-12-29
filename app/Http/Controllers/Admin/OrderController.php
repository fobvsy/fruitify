<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($orderStatus = $request->query('order_status')) {
            if (array_key_exists($orderStatus, Order::orderStatuses())) {
                $query->where('order_status', $orderStatus);
            }
        }

        if ($paymentStatus = $request->query('payment_status')) {
            if (array_key_exists($paymentStatus, Order::paymentStatuses())) {
                $query->where('payment_status', $paymentStatus);
            }
        }

        $orders = $query->paginate(12)->withQueryString();

        $summary = [
            'all' => Order::count(),
            'pending' => Order::where('order_status', Order::STATUS_PENDING)->count(),
            'processing' => Order::whereIn('order_status', [Order::STATUS_DIPROSES, Order::STATUS_DIKIRIM])->count(),
            'completed' => Order::where('order_status', Order::STATUS_SELESAI)->count(),
            'cancelled' => Order::where('order_status', Order::STATUS_DIBATALKAN)->count(),
        ];

        $orderStatuses = Order::orderStatuses();
        $paymentStatuses = Order::paymentStatuses();

        return view('admin.orders.index', compact(
            'orders',
            'summary',
            'orderStatuses',
            'paymentStatuses'
        ));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        $orderStatuses = Order::orderStatuses();
        $paymentStatuses = Order::paymentStatuses();

        return view('admin.orders.show', compact('order', 'orderStatuses', 'paymentStatuses'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', Rule::in(array_keys(Order::orderStatuses()))],
            'payment_status' => ['required', Rule::in(array_keys(Order::paymentStatuses()))],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ], [
            'order_status.required' => 'Status pesanan wajib dipilih.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
        ]);

        if ($order->isCancelled() && $validated['order_status'] !== Order::STATUS_DIBATALKAN) {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diaktifkan kembali.');
        }

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)->with('items')->lockForUpdate()->firstOrFail();

            $transitioningToCancelled = ! $lockedOrder->isCancelled()
                && $validated['order_status'] === Order::STATUS_DIBATALKAN;

            if ($transitioningToCancelled) {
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
                    'cancel_reason' => $validated['cancel_reason'] ?: 'Dibatalkan oleh administrator.',
                ]);

                return;
            }

            $lockedOrder->update([
                'order_status' => $validated['order_status'],
                'payment_status' => $validated['payment_status'],
            ]);
        });

        $message = $validated['order_status'] === Order::STATUS_DIBATALKAN
            ? 'Pesanan ' . $order->order_number . ' dibatalkan dan stok produk telah dikembalikan.'
            : 'Status pesanan ' . $order->order_number . ' berhasil diperbarui.';

        return redirect()->route('admin.orders.show', $order)
            ->with('success', $message);
    }

    public function destroy(Order $order): RedirectResponse
    {
        if (! $order->isCancelled()) {
            return back()->with('error', 'Hanya pesanan yang sudah dibatalkan yang dapat dihapus dari riwayat.');
        }

        $orderNumber = $order->order_number;
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan ' . $orderNumber . ' berhasil dihapus.');
    }
}
