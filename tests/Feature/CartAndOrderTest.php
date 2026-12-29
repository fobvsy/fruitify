<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndOrderTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(['name' => 'Buah Tropis']);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Apel Malang',
            'price' => 25000,
            'stock' => 10,
            'description' => 'Segar dan renyah.',
        ], $overrides));
    }

    public function test_mahasiswa_can_add_update_and_remove_cart_items(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $product = $this->createProduct(['stock' => 5]);

        // Add 2 units
        $this->actingAs($student)
            ->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertSessionHas('success');

        // Add 1 more unit -> increments existing row to 3
        $this->actingAs($student)
            ->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertSessionHas('success');

        $cart = Cart::where('user_id', $student->id)->where('product_id', $product->id)->firstOrFail();
        $this->assertSame(3, $cart->quantity);

        // Exceed stock fails
        $this->actingAs($student)
            ->patch(route('cart.update', $cart), ['quantity' => 10])
            ->assertSessionHas('error');
        $this->assertSame(3, $cart->fresh()->quantity);

        // Valid update
        $this->actingAs($student)
            ->patch(route('cart.update', $cart), ['quantity' => 4])
            ->assertRedirect(route('cart.index'));
        $this->assertSame(4, $cart->fresh()->quantity);

        // Another user cannot update or delete this cart item
        $other = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $this->actingAs($other)
            ->patch(route('cart.update', $cart), ['quantity' => 1])
            ->assertForbidden();
        $this->actingAs($other)
            ->delete(route('cart.destroy', $cart))
            ->assertForbidden();

        // Owner deletes item
        $this->actingAs($student)
            ->delete(route('cart.destroy', $cart))
            ->assertRedirect(route('cart.index'));
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    public function test_checkout_creates_order_snapshots_decrements_stock_and_clears_cart(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $apple = $this->createProduct(['name' => 'Apel Malang', 'price' => 20000, 'stock' => 10]);
        $banana = $this->createProduct(['name' => 'Pisang Cavendish', 'price' => 15000, 'stock' => 5]);

        Cart::create(['user_id' => $student->id, 'product_id' => $apple->id, 'quantity' => 2]);
        Cart::create(['user_id' => $student->id, 'product_id' => $banana->id, 'quantity' => 3]);

        $response = $this->actingAs($student)->post(route('orders.store'), [
            'recipient_name' => 'Budi Santoso',
            'recipient_phone' => '081234567890',
            'shipping_address' => 'Kos Melati No. 5',
            'payment_method' => Order::METHOD_QRIS,
            'notes' => 'Antar sore ya',
        ]);

        $order = Order::with('items')->firstOrFail();
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame('85000.00', $order->total_amount);
        $this->assertSame(Order::STATUS_PENDING, $order->order_status);
        $this->assertSame(Order::PAYMENT_BELUM_DIBAYAR, $order->payment_status);
        $this->assertCount(2, $order->items);
        $this->assertSame(8, $apple->fresh()->stock);
        $this->assertSame(2, $banana->fresh()->stock);
        $this->assertDatabaseCount('carts', 0);

        // Changing product price later does not alter snapshot
        $apple->update(['price' => 99000]);
        $this->assertSame('20000.00', $order->items->firstWhere('product_id', $apple->id)->unit_price);
    }

    public function test_mahasiswa_can_cancel_pending_order_and_restore_stock(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $other = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $product = $this->createProduct(['stock' => 6]);

        Cart::create(['user_id' => $student->id, 'product_id' => $product->id, 'quantity' => 4]);

        $this->actingAs($student)->post(route('orders.store'), [
            'recipient_name' => 'Budi',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Kampus A',
            'payment_method' => Order::METHOD_COD,
        ]);

        $order = Order::firstOrFail();
        $this->assertSame(2, $product->fresh()->stock);

        // Another mahasiswa cannot view or cancel
        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($other)->patch(route('orders.cancel', $order))->assertForbidden();

        // Owner cancels pending order
        $this->actingAs($student)
            ->patch(route('orders.cancel', $order), ['cancel_reason' => 'Salah pilih buah'])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame(Order::STATUS_DIBATALKAN, $order->order_status);
        $this->assertSame(Order::PAYMENT_DIBATALKAN, $order->payment_status);
        $this->assertSame(6, $product->fresh()->stock);
    }

    public function test_admin_can_update_order_status_cancel_and_delete_cancelled_order(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $product = $this->createProduct(['stock' => 10]);

        Cart::create(['user_id' => $student->id, 'product_id' => $product->id, 'quantity' => 3]);

        $this->actingAs($student)->post(route('orders.store'), [
            'recipient_name' => 'Siti',
            'recipient_phone' => '081299998888',
            'shipping_address' => 'Asrama Putri',
            'payment_method' => Order::METHOD_TRANSFER_BANK,
        ]);

        $order = Order::firstOrFail();
        $this->assertSame(7, $product->fresh()->stock);

        // Admin moves to diproses + lunas
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'order_status' => Order::STATUS_DIPROSES,
                'payment_status' => Order::PAYMENT_LUNAS,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::STATUS_DIPROSES, $order->fresh()->order_status);
        $this->assertSame(Order::PAYMENT_LUNAS, $order->fresh()->payment_status);

        // Mahasiswa can no longer cancel once diproses
        $this->actingAs($student)
            ->patch(route('orders.cancel', $order))
            ->assertSessionHas('error');

        // Admin cannot delete non-cancelled order
        $this->actingAs($admin)
            ->delete(route('admin.orders.destroy', $order))
            ->assertSessionHas('error');

        // Admin cancels order -> restores stock
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'order_status' => Order::STATUS_DIBATALKAN,
                'payment_status' => Order::PAYMENT_DIBATALKAN,
                'cancel_reason' => 'Stok tidak memenuhi standar kesegaran',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(10, $product->fresh()->stock);

        // Admin cannot re-open cancelled order
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), [
                'order_status' => Order::STATUS_DIPROSES,
                'payment_status' => Order::PAYMENT_LUNAS,
            ])
            ->assertSessionHas('error');

        // Admin can delete cancelled order
        $this->actingAs($admin)
            ->delete(route('admin.orders.destroy', $order))
            ->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_cart_checkout_order_and_admin_views_render_successfully(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $product = $this->createProduct(['stock' => 10]);

        Cart::create(['user_id' => $student->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($student)->get(route('products.index'))->assertOk();
        $this->actingAs($student)->get(route('cart.index'))->assertOk();
        $this->actingAs($student)->get(route('orders.create'))->assertOk();

        $this->actingAs($student)->post(route('orders.store'), [
            'recipient_name' => 'Rani',
            'recipient_phone' => '081234567891',
            'shipping_address' => 'Kos Mawar No. 3',
            'payment_method' => Order::METHOD_TRANSFER_BANK,
        ]);

        $order = Order::firstOrFail();

        $this->actingAs($student)->get(route('orders.index'))->assertOk();
        $this->actingAs($student)->get(route('orders.show', $order))->assertOk();

        $this->actingAs($admin)->get(route('products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertOk();
    }
}
