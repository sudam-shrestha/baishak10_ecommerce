<x-frontend-layout>
    <!-- Order Detail -->
    <section class="py-8">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                <!-- Back Button -->
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-primary-600 transition mb-6">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Orders
                </a>

                <!-- Order Header -->
                <div class="card p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-sm text-gray-500">Placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'shipped' => 'bg-purple-100 text-purple-800',
                                    'delivered' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                            <span class="px-4 py-2 rounded-full text-sm font-semibold
                                {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Order Status Timeline -->
                <div class="card p-6 mb-6">
                    <h3 class="font-semibold text-gray-800 mb-6">Order Status</h3>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold text-gray-700 mt-2">Order Placed</p>
                            </div>
                            <div class="flex-1 h-1 {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-green-600' : 'bg-gray-200' }} mx-2"></div>
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-500' }} rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'text-gray-700' : 'text-gray-500' }} mt-2">Processing</p>
                            </div>
                            <div class="flex-1 h-1 {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-green-600' : 'bg-gray-200' }} mx-2"></div>
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-500' }} rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold {{ in_array($order->status, ['shipped', 'delivered']) ? 'text-gray-700' : 'text-gray-500' }} mt-2">Shipped</p>
                            </div>
                            <div class="flex-1 h-1 {{ $order->status == 'delivered' ? 'bg-green-600' : 'bg-gray-200' }} mx-2"></div>
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 {{ $order->status == 'delivered' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-500' }} rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold {{ $order->status == 'delivered' ? 'text-gray-700' : 'text-gray-500' }} mt-2">Delivered</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card p-6 mb-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Order Items</h3>
                    <div class="space-y-3">
                        @foreach($order->order_items as $item)
                            @php
                                $product = $item->product;
                                $variant = $item->varient;
                                $images = $variant ? $variant->images : [];
                                $firstImage = isset($images[0]) ? $images[0] : null;
                            @endphp
                            <div class="flex gap-4 pb-3 border-b last:border-0">
                                <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($firstImage)
                                        <img src="{{ asset('storage/' . $firstImage) }}"
                                             alt="{{ $product->title ?? 'Product' }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col sm:flex-row sm:justify-between">
                                        <div>
                                            <p class="font-semibold text-gray-800">{{ $product->title ?? 'Product' }}</p>
                                            @if($variant)
                                                <p class="text-sm text-gray-500">Variant: {{ $variant->title }}</p>
                                            @endif
                                            <p class="text-sm text-gray-500">Qty: {{ $item->qty }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-primary-600">Rs. {{ number_format($item->amount, 2) }}</p>
                                            <p class="text-xs text-gray-500">Subtotal: Rs. {{ number_format($item->amount * $item->qty, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Total -->
                    <div class="mt-4 pt-4 border-t">
                        <div class="flex justify-end">
                            <div class="w-full sm:w-64 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-semibold">Rs. {{ number_format($order->total_amount * 0.87, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-semibold">Rs. 50.00</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Tax (13%)</span>
                                    <span class="font-semibold">Rs. {{ number_format($order->total_amount * 0.13, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold border-t pt-2">
                                    <span>Total</span>
                                    <span>Rs. {{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card p-6 mb-6">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Shipping Address
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Contact Person</p>
                            <p class="font-semibold text-gray-800">{{ $order->user ? $order->user->name : 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Contact Number</p>
                            <p class="font-semibold text-gray-800">{{ $order->shipping_address ? $order->shipping_address->contact_no : 'N/A' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500">Delivery Address</p>
                            <p class="font-semibold text-gray-800">{{ $order->shipping_address ? $order->shipping_address->full_address : 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="card p-6">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        Payment Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Payment Method</p>
                            <p class="font-semibold text-gray-800 capitalize">{{ $order->payment_method }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Payment Status</p>
                            <p class="font-semibold text-gray-800 capitalize">{{ $order->payment_status }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total Amount</p>
                            <p class="font-semibold text-gray-800">Rs. {{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
