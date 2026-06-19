<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVarient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the cart page
     */
    public function index()
    {
        $cartItems = Cart::with(['product', 'varient', 'dokan'])
            ->where('user_id', Auth::id())
            ->get();

        // Group items by dokan for better organization
        $groupedItems = $cartItems->groupBy('dokan_id');

        // Calculate totals
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = $item->varient ? $item->varient->price : 0;
            $discount = $item->varient ? $item->varient->discount : 0;
            $discountedPrice = $price - ($price * $discount / 100);
            $subtotal += $discountedPrice * $item->qty;
        }

        $shipping = $subtotal > 0 ? 50 : 0; // Fixed shipping or based on total
        $tax = $subtotal * 0.13; // 13% tax
        $total = $subtotal + $shipping + $tax;

        return view('frontend.cart.index', compact('cartItems', 'groupedItems', 'subtotal', 'shipping', 'tax', 'total'));
    }

    /**
     * Add product to cart
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'varient_id' => 'required|exists:product_varients,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $varient = ProductVarient::findOrFail($request->varient_id);

        // Check stock availability
        if ($varient->qty < $request->qty) {
            return redirect()->back()->with('error', 'Not enough stock available. Only ' . $varient->qty . ' units left.');
        }

        // Check if product already in cart
        $existingCart = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('varient_id', $request->varient_id)
            ->first();

        if ($existingCart) {
            // Update quantity
            $newQty = $existingCart->qty + $request->qty;
            if ($varient->qty < $newQty) {
                return redirect()->back()->with('error', 'Cannot add more. Only ' . $varient->qty . ' units available.');
            }
            $existingCart->update(['qty' => $newQty]);
            $message = 'Cart updated successfully!';
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'varient_id' => $request->varient_id,
                'dokan_id' => $product->dokan_id,
                'qty' => $request->qty,
            ]);
            $message = 'Product added to cart successfully!';
        }

        return redirect()->route('cart.index')->with('success', $message);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $varient = ProductVarient::findOrFail($cartItem->varient_id);

        if ($varient->qty < $request->qty) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available. Only ' . $varient->qty . ' units left.'
            ], 400);
        }

        $cartItem->update(['qty' => $request->qty]);

        // Recalculate totals
        $price = $varient->price;
        $discount = $varient->discount;
        $discountedPrice = $price - ($price * $discount / 100);
        $itemTotal = $discountedPrice * $cartItem->qty;

        // Calculate overall cart total
        $cartItems = Cart::where('user_id', Auth::id())->get();
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $itemPrice = $item->varient ? $item->varient->price : 0;
            $itemDiscount = $item->varient ? $item->varient->discount : 0;
            $itemDiscountedPrice = $itemPrice - ($itemPrice * $itemDiscount / 100);
            $subtotal += $itemDiscountedPrice * $item->qty;
        }
        $shipping = $subtotal > 0 ? 50 : 0;
        $tax = $subtotal * 0.13;
        $total = $subtotal + $shipping + $tax;

        return response()->json([
            'success' => true,
            'item_total' => number_format($itemTotal, 2),
            'subtotal' => number_format($subtotal, 2),
            'shipping' => number_format($shipping, 2),
            'tax' => number_format($tax, 2),
            'total' => number_format($total, 2),
            'item_qty' => $cartItem->qty,
        ]);
    }

    /**
     * Remove item from cart
     */
    public function destroy($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    /**
     * Clear all cart items
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully.');
    }
}
