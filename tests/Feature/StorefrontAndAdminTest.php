<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCost;
use App\Models\User;
use Database\Seeders\StoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StoreSeeder::class);
    }

    public function test_storefront_displays_products_without_warranty_or_admin_link(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Baki Meja Kuningan Solid');
        $response->assertDontSee('/adminajakayaknya');
        $response->assertDontSee('Garansi');
        $response->assertDontSee('garansi');
    }

    public function test_product_detail_displays_technical_specs(): void
    {
        $product = Product::query()->firstOrFail();

        $response = $this->get(route('storefront.show', $product->slug));

        $response->assertOk();
        $response->assertSee($product->name);
        $response->assertSee($product->sku);
    }

    public function test_checkout_requires_customer_login(): void
    {
        $product = Product::query()->where('sku', 'KRS-MK-01')->firstOrFail();

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect();

        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_customer_carts_are_isolated_per_account_and_checkout_only_processes_own_items(): void
    {
        $productA = Product::query()->where('sku', 'KRS-MK-01')->firstOrFail();
        $productB = Product::query()->where('sku', 'KRS-SD-02')->firstOrFail();

        $customerA = User::factory()->create(['is_admin' => false]);
        $customerB = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customerA)->post(route('cart.add'), [
            'product_id' => $productA->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->actingAs($customerB)->post(route('cart.add'), [
            'product_id' => $productB->id,
            'quantity' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('cart_items', ['user_id' => $customerA->id, 'product_id' => $productA->id, 'quantity' => 2]);
        $this->assertDatabaseHas('cart_items', ['user_id' => $customerB->id, 'product_id' => $productB->id, 'quantity' => 1]);

        $initialStockA = $productA->stock;
        $initialStockB = $productB->stock;

        $response = $this->actingAs($customerA)->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan A',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Dago No. 10, Bandung',
            'payment_method' => 'transfer',
        ]);

        $order = Order::query()->where('user_id', $customerA->id)->firstOrFail();
        $response->assertRedirect(route('order.success', $order->order_number));

        // Only Customer A's item was checked out; Customer B's cart and product B stock remain untouched
        $this->assertSame($initialStockA - 2, $productA->fresh()->stock);
        $this->assertSame($initialStockB, $productB->fresh()->stock);
        $this->assertSame(0, CartItem::query()->where('user_id', $customerA->id)->count());
        $this->assertSame(1, CartItem::query()->where('user_id', $customerB->id)->count());
    }

    public function test_preorder_product_can_be_ordered_even_with_zero_stock(): void
    {
        $poProduct = Product::query()->create([
            'sku' => 'KRS-PO-01',
            'name' => 'Jaket Kanvas Edisi PO',
            'slug' => 'jaket-kanvas-edisi-po',
            'tagline' => 'Pre-order batch Desember',
            'description' => 'Diproduksi sesuai pesanan.',
            'price' => 500000,
            'stock' => 0,
            'is_active' => true,
            'is_preorder' => true,
            'estimated_delivery' => '14 hari kerja',
        ]);

        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $poProduct->id,
            'quantity' => 1,
        ])->assertRedirect();

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Pemesan PO',
            'customer_phone' => '081999888777',
            'shipping_address' => 'Jl. Riau No. 5, Bandung',
            'payment_method' => 'qris',
        ])->assertRedirect();

        $order = Order::query()->where('user_id', $customer->id)->firstOrFail();
        $this->assertTrue((bool) $order->is_preorder);
        $this->assertSame('preorder', $order->status);
    }

    public function test_admin_panel_requires_authenticated_admin_user(): void
    {
        $this->get('/adminajakayaknya')->assertRedirect('/adminajakayaknya/login');

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)
            ->get('/adminajakayaknya')
            ->assertRedirect('/adminajakayaknya/login');
    }

    public function test_admin_can_login_create_product_update_order_and_use_profit_calculator(): void
    {
        $this->post('/adminajakayaknya/login', [
            'email' => 'admin@karsa.local',
            'password' => 'karsa-admin-2026',
        ])->assertRedirect('/adminajakayaknya');

        $this->get('/adminajakayaknya')->assertOk()->assertSee('Ringkasan Hari Ini');
        $this->get('/adminajakayaknya/pre-order')->assertOk()->assertSee('Manajemen Pre-Order (PO)');

        // Create PO product
        $this->post('/adminajakayaknya/produk', [
            'sku' => 'KRS-TEST-99',
            'name' => 'Kemeja Linen Bordir',
            'tagline' => 'PO Batch 1',
            'description' => 'Kemeja linen dengan bordir saku.',
            'price' => 250000,
            'stock' => 0,
            'is_active' => '1',
            'is_preorder' => '1',
            'estimated_delivery' => '14 hari kerja',
        ])->assertRedirect('/adminajakayaknya/produk');

        $this->assertDatabaseHas('products', [
            'sku' => 'KRS-TEST-99',
            'is_preorder' => 1,
        ]);

        // Profit calculator: supplier 60.000 + bordir 15.000 = 75.000, margin 25% -> 100.000
        $this->post('/adminajakayaknya/kalkulator', [
            'label' => 'Kemeja Linen + Bordir',
            'cost_item_names' => ['Harga Supplier', 'Bordir'],
            'cost_item_amounts' => [60000, 15000],
            'margin_percent' => 25,
        ])->assertRedirect('/adminajakayaknya/kalkulator');

        $calc = ProductCost::query()->where('label', 'Kemeja Linen + Bordir')->firstOrFail();
        $this->assertSame(75000, $calc->base_cost);
        $this->assertSame(100000, $calc->suggested_price);

        $order = Order::query()->firstOrFail();
        $this->patch("/adminajakayaknya/pesanan/{$order->id}/status", [
            'status' => 'shipped',
        ])->assertRedirect();

        $this->assertSame('shipped', $order->fresh()->status);
    }
}
