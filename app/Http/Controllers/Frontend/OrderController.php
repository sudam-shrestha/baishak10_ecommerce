<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of user orders
     */
    public function index()
    {
        $orders = Order::with(['dokan', 'order_items.product', 'order_items.varient', 'shipping_address'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('frontend.orders.index', compact('orders'));
    }

    /**
     * Display a single order detail
     */
    public function show($id)
    {
        $order = Order::with(['dokan', 'order_items.product', 'order_items.varient', 'shipping_address', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('frontend.orders.show', compact('order'));
    }

    /**
     * Cancel an order
     */
    public function cancel($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'processing'])
            ->findOrFail($id);

        $order->update([
            'status' => 'cancelled',
        ]);

        // Restore product quantities
        foreach ($order->order_items as $item) {
            $variant = $item->varient;
            if ($variant) {
                $variant->increment('qty', $item->qty);
            }
        }

        return redirect()->route('orders.index')->with('success', 'Order cancelled successfully.');
    }

    /**
     * Track order status
     */
    public function track($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        return view('frontend.orders.track', compact('order'));
    }
}
