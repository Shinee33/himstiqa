<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    // ═══════════════════════════════════════════════════════════════════════
    // Helpers: resolve cart from DB (logged-in) or session (guest)
    // ═══════════════════════════════════════════════════════════════════════

    private function resolveCart(): array
    {
        if (Auth::check()) {
            $items = CartItem::query()
                ->with('product')
                ->where('user_id', Auth::id())
                ->get();

            $cart = [];
            foreach ($items as $ci) {
                if (! $ci->product || ! $ci->product->is_active) {
                    continue;
                }
                $cart[$ci->product_id] = [
                    'product_id' => $ci->product_id,
                    'name'       => $ci->product->name,
                    'slug'       => $ci->product->slug,
                    'sku'        => $ci->product->sku,
                    'price'      => $ci->product->price,
                    'image_url'  => $ci->product->image_url,
                    'quantity'   => $ci->quantity,
                    'is_preorder'=> $ci->product->is_preorder,
                ];
            }

            return $cart;
        }

        return session('cart', []);
    }

    private function saveCartItem(int $productId, int $quantity): void
    {
        if (Auth::check()) {
            if ($quantity <= 0) {
                CartItem::query()
                    ->where('user_id', Auth::id())
                    ->where('product_id', $productId)
                    ->delete();
            } else {
                CartItem::query()->updateOrCreate(
                    ['user_id' => Auth::id(), 'product_id' => $productId],
                    ['quantity' => $quantity]
                );
            }
        } else {
            $cart = session('cart', []);
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                // Keep meta for session cart
                $product = Product::query()->find($productId);
                if ($product) {
                    $cart[$productId] = array_merge($cart[$productId] ?? [], [
                        'product_id' => $productId,
                        'name'       => $product->name,
                        'slug'       => $product->slug,
                        'sku'        => $product->sku,
                        'price'      => $product->price,
                        'image_url'  => $product->image_url,
                        'quantity'   => $quantity,
                        'is_preorder'=> $product->is_preorder,
                    ]);
                }
            }
            session(['cart' => $cart]);
        }
    }

    // ═══════════════════════════════════════════════════════════════════════
    // Add to cart
    // ═══════════════════════════════════════════════════════════════════════

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::query()->active()->findOrFail($validated['product_id']);
        $qty     = (int) ($validated['quantity'] ?? 1);

        // PO products ignore stock check
        if (! $product->is_preorder && $product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $cart        = $this->resolveCart();
        $currentQty  = $cart[$product->id]['quantity'] ?? 0;
        $maxQty      = $product->is_preorder ? 99 : max($product->stock, 1);
        $newQty      = min($currentQty + $qty, $maxQty);

        $this->saveCartItem($product->id, $newQty);

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    // ═══════════════════════════════════════════════════════════════════════
    // Update qty
    // ═══════════════════════════════════════════════════════════════════════

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity'   => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $productId = (int) $validated['product_id'];
        $product   = Product::query()->find($productId);

        if (! $product) {
            return back();
        }

        $qty = $product->is_preorder
            ? $validated['quantity']
            : min($validated['quantity'], max($product->stock, 0));

        $this->saveCartItem($productId, $qty);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // Remove item
    // ═══════════════════════════════════════════════════════════════════════

    public function remove(int $productId): RedirectResponse
    {
        $this->saveCartItem($productId, 0);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    // ═══════════════════════════════════════════════════════════════════════
    // Checkout page (requires login)
    // ═══════════════════════════════════════════════════════════════════════

    public function checkout(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk atau daftar terlebih dahulu untuk melanjutkan checkout.');
        }

        $cart = $this->resolveCart();

        if (empty($cart)) {
            return redirect()->route('storefront.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        $settings     = StoreSetting::allAsMap();
        $subtotal     = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $flatRate     = (int) ($settings['shipping_flat_rate'] ?? 25000);
        $shippingCost = $subtotal >= 750000 ? 0 : $flatRate;
        $total        = $subtotal + $shippingCost;
        $hasPreorder  = collect($cart)->contains('is_preorder', true);

        return view('storefront.checkout', [
            'settings'     => $settings,
            'cart'         => $cart,
            'subtotal'     => $subtotal,
            'shippingCost' => $shippingCost,
            'total'        => $total,
            'hasPreorder'  => $hasPreorder,
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // Place order
    // ═══════════════════════════════════════════════════════════════════════

    public function placeOrder(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $cart = $this->resolveCart();

        if (empty($cart)) {
            return redirect()->route('storefront.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        $validated = $request->validate([
            'customer_name'    => ['required', 'string', 'max:120'],
            'customer_phone'   => ['required', 'string', 'max:30'],
            'customer_email'   => ['nullable', 'email', 'max:120'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method'   => ['required', 'in:transfer,qris,cod'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ]);

        $settings    = StoreSetting::allAsMap();
        $flatRate    = (int) ($settings['shipping_flat_rate'] ?? 25000);
        $hasPreorder = collect($cart)->contains('is_preorder', true);

        $order = DB::transaction(function () use ($cart, $validated, $flatRate, $hasPreorder) {
            $subtotal  = 0;
            $lineItems = [];

            foreach ($cart as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item['product_id']);
                $qty     = (int) $item['quantity'];

                // Stock check only for non-PO items
                if (! $product->is_preorder) {
                    $qty = min($qty, $product->stock);
                    if ($qty < 1) {
                        abort(422, "Stok untuk {$product->name} tidak mencukupi.");
                    }
                    $product->decrement('stock', $qty);
                }

                $lineTotal  = $product->price * $qty;
                $subtotal  += $lineTotal;
                $lineItems[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'product_sku'  => $product->sku,
                    'unit_price'   => $product->price,
                    'quantity'     => $qty,
                    'line_total'   => $lineTotal,
                ];
            }

            $shippingCost = $subtotal >= 750000 ? 0 : $flatRate;
            $total        = $subtotal + $shippingCost;
            $orderNumber  = 'KRS-'.now()->format('Ymd').'-'.strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

            $order = Order::query()->create([
                'user_id'          => Auth::id(),
                'order_number'     => $orderNumber,
                'customer_name'    => $validated['customer_name'],
                'customer_phone'   => $validated['customer_phone'],
                'customer_email'   => $validated['customer_email'] ?? null,
                'shipping_address' => $validated['shipping_address'],
                'notes'            => $validated['notes'] ?? null,
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shippingCost,
                'total'            => $total,
                'status'           => $hasPreorder ? 'preorder' : 'pending',
                'payment_method'   => $validated['payment_method'],
                'is_preorder'      => $hasPreorder,
            ]);

            foreach ($lineItems as $li) {
                OrderItem::query()->create(array_merge($li, ['order_id' => $order->id]));
            }

            // Clear DB cart
            CartItem::query()->where('user_id', Auth::id())->delete();

            return $order;
        });

        return redirect()->route('order.success', $order->order_number);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // My Orders
    // ═══════════════════════════════════════════════════════════════════════

    public function myOrders(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk untuk melihat riwayat pesanan Anda.');
        }

        $settings = StoreSetting::allAsMap();
        $orders = Order::query()
            ->where('user_id', Auth::id())
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('storefront.my-orders', [
            'settings' => $settings,
            'orders'   => $orders,
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════
    // Order success
    // ═══════════════════════════════════════════════════════════════════════

    public function orderSuccess(Order $order): View|RedirectResponse
    {
        // Only the owner or admin can see this page
        if (Auth::check() && ! Auth::user()->is_admin && $order->user_id !== Auth::id()) {
            abort(403);
        }

        $settings = StoreSetting::allAsMap();

        return view('storefront.order-success', [
            'settings' => $settings,
            'order'    => $order->load('items'),
        ]);
    }
}
