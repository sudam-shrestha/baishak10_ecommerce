<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page
     */
    public function index()
    {
        // Get cart items with relationships
        $cartItems = Cart::with(['product', 'varient', 'dokan'])
            ->where('user_id', Auth::id())
            ->get();

        // Check if cart is empty
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Add items before checkout.');
        }

        // Get user's shipping addresses
        $addresses = ShippingAddress::where('user_id', Auth::id())
            ->orderBy('is_default', 'desc')
            ->get();

        // Calculate totals
        $subtotal = 0;
        $discount_total = 0;
        foreach ($cartItems as $item) {
            $price = $item->varient ? $item->varient->price : 0;
            $discount = $item->varient ? $item->varient->discount : 0;
            $discountedPrice = $price - ($price * $discount / 100);
            $subtotal += $discountedPrice * $item->qty;
            $discount_total += ($price - $discountedPrice) * $item->qty;
        }

        $shipping = $subtotal > 0 ? 50 : 0;
        $tax = $subtotal * 0.13;
        $total = $subtotal + $shipping + $tax;

        return view('frontend.checkout.index', compact(
            'cartItems',
            'addresses',
            'subtotal',
            'shipping',
            'tax',
            'total',
            'discount_total'
        ));
    }

    /**
     * Process the order
     */
    public function process(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'required|exists:shipping_addresses,id',
            'payment_method' => 'required|in:cod,khalti',
            'order_notes' => 'nullable|string|max:500',
        ]);


        $user = Auth::user();
        $cartItems = Cart::with(['product', 'varient', 'dokan'])
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }


        // Start transaction
        DB::beginTransaction();

        try {
            // Group items by dokan to create separate orders per dokan
            $groupedItems = $cartItems->groupBy('dokan_id');

            foreach ($groupedItems as $dokanId => $items) {
                // Calculate order totals
                $subtotal = 0;
                $orderItems = [];

                foreach ($items as $item) {
                    $price = $item->varient ? $item->varient->price : 0;
                    $discount = $item->varient ? $item->varient->discount : 0;
                    $discountedPrice = $price - ($price * $discount / 100);
                    $itemTotal = $discountedPrice * $item->qty;
                    $subtotal += $itemTotal;

                    // Prepare order item data
                    $orderItems[] = [
                        'product_id' => $item->product_id,
                        'varient_id' => $item->varient_id,
                        'qty' => $item->qty,
                        'amount' => $discountedPrice,
                    ];
                }

                $shipping = $subtotal > 0 ? 50 : 0;
                $tax = $subtotal * 0.13;
                $total = $subtotal + $shipping + $tax;

                // Create order
                $order = Order::create([
                    'user_id' => $user->id,
                    'shipping_address_id' => $request->shipping_address_id,
                    'dokan_id' => $dokanId,
                    'total_amount' => $total,
                    'status' => 'pending',
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'pending',
                ]);

                // Create order items
                foreach ($orderItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'varient_id' => $item['varient_id'],
                        'qty' => $item['qty'],
                        'amount' => $item['amount'],
                    ]);

                    // Update variant quantity
                    $variant = \App\Models\ProductVarient::find($item['varient_id']);
                    if ($variant) {
                        $variant->decrement('qty', $item['qty']);
                    }
                }
                $lastOrder = $order;
            }

            // Clear cart after successful order
            Cart::where('user_id', $user->id)->delete();

            DB::commit();

            // Redirect based on payment method
            if ($request->payment_method === 'khalti') {
                return redirect()->route('khalti.payment', $order->id);
            }
            session(['last_order_id' => $lastOrder->id]);
            return redirect()->route('order.confirmation')->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            // return $e;
            return redirect()->back()->with('error', 'Something went wrong. Please try again. ' . $e->getMessage());
        }
    }

    /**
     * Order confirmation page
     */
    public function confirmation()
    {
        $orderId = session('last_order_id');

        if (!$orderId) {
            return redirect()->route('home')->with('error', 'No order found.');
        }

        $order = Order::with(['order_items.product', 'order_items.varient', 'shipping_address', 'dokan'])
            ->where('user_id', Auth::id())
            ->find($orderId);

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        return view('frontend.checkout.confirmation', compact('order'));
    }
}
