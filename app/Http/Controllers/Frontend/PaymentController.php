<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function initiate($id)
    {
        $order = Order::find($id);
        $user = Auth::user();
        $response = Http::withHeaders([
            "Authorization" => "Key " . env('KHALTI_SECRET_KEY')
        ])->post(env('KHALTI_BASEURL') . "/epayment/initiate/", [
            "return_url" => route('order.confirmation'),
            "website_url" => env('APP_URL'),
            "amount" => round($order->total_amount * 100),
            "purchase_order_id" => $order->id,
            "purchase_order_name" => $user->name
        ]);
        // return $order->total_amount * 100;
        // return $response;
        return redirect($response["payment_url"]);
    }
}
