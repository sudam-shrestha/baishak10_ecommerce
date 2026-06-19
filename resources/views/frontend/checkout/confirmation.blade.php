<x-frontend-layout>
    <!-- Confirmation Section -->
    <section class="py-12">
        <div class="container-custom">
            <div class="max-w-3xl mx-auto">
                <!-- Success Icon & Message -->
                <div class="text-center mb-8">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Order Placed Successfully!</h1>
                    <p class="text-gray-600">Thank you for your order. We'll notify you when it's ready.</p>
                </div>

                <!-- Order Details Card -->
                <div class="card p-6 md:p-8 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-4 border-b">
                        <div>
                            <p class="text-sm text-gray-500">Order Number</p>
                            <p class="text-xl font-bold text-gray-800">
                                #{{ str_pad($order->id ?? rand(100000, 999999), 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="flex gap-6">
                            <div>
                                <p class="text-sm text-gray-500">Order Date</p>
                                <p class="font-semibold text-gray-800">{{ now()->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Payment Method</p>
                                <p class="font-semibold text-gray-800 capitalize">{{ $order->payment_method ?? 'COD' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Payment Status</p>
                                <span
                                    class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    <span class="w-2 h-2 bg-yellow-600 rounded-full"></span>
                                    Pending
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Order Status Timeline -->
                    <div class="py-6">
                        <div class="flex items-center justify-between">
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold text-gray-700 mt-2">Order Placed</p>
                                <p class="text-xs text-gray-400">{{ now()->format('g:i A') }}</p>
                            </div>
                            <div class="flex-1 h-1 bg-green-600 mx-2"></div>
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold text-gray-500 mt-2">Processing</p>
                            </div>
                            <div class="flex-1 h-1 bg-gray-200 mx-2"></div>
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold text-gray-500 mt-2">Shipping</p>
                            </div>
                            <div class="flex-1 h-1 bg-gray-200 mx-2"></div>
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <p class="text-xs font-semibold text-gray-500 mt-2">Delivered</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="border-t pt-4">
                        <h3 class="font-semibold text-gray-800 mb-3">Order Summary</h3>
                        <div class="space-y-3">
                            @php
                                $orderItems = $order->order_items ?? collect([]);
                            @endphp
                            @foreach ($orderItems as $item)
                                @php
                                    $product = $item->product;
                                    $variant = $item->varient;
                                    $images = $variant ? $variant->images : [];
                                    $firstImage = isset($images[0]) ? $images[0] : null;
                                @endphp
                                <div class="flex gap-3 pb-3 border-b last:border-0">
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                        @if ($firstImage)
                                            <img src="{{ asset('storage/' . $firstImage) }}"
                                                alt="{{ $product->title ?? 'Product' }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 line-clamp-1">
                                            {{ $product->title ?? 'Product' }}</p>
                                        @if ($variant)
                                            <p class="text-xs text-gray-500">Variant: {{ $variant->title }}</p>
                                        @endif
                                        <div class="flex justify-between mt-1">
                                            <span class="text-xs text-gray-500">Qty: {{ $item->qty }}</span>
                                            <span class="text-sm font-semibold text-primary-600">Rs.
                                                {{ number_format($item->amount * $item->qty, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Price Summary -->
                        <div class="mt-4 pt-4 border-t space-y-2">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>Rs. {{ number_format($order->total_amount ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Shipping</span>
                                <span>Rs. 50.00</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Tax (13%)</span>
                                <span>Rs. {{ number_format(($order->total_amount ?? 0) * 0.13, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold text-gray-800 pt-2 border-t">
                                <span>Total</span>
                                <span>Rs. {{ number_format($order->total_amount ?? 0, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                @if ($order->shippingAddress)
                    <div class="card p-6 md:p-8 mb-6">
                        <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Shipping Address
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Contact Person</p>
                                <p class="font-semibold text-gray-800">{{ Auth::user()->name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Contact Number</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $order->shippingAddress->contact_no ?? 'N/A' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500">Delivery Address</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $order->shippingAddress->full_address ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('home') }}" class="btn-primary inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        Continue Shopping
                    </a>
                    <a href="#" class="btn-secondary inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        View Orders
                    </a>
                </div>

                <!-- Help Section -->
                <div class="mt-8 bg-gray-50 rounded-lg p-6 text-center">
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold">Need help with your order?</span>
                        Contact our support team at
                        <a href="mailto:support@dokanhub.com"
                            class="text-primary-600 hover:underline">support@dokanhub.com</a>
                        or call
                        <a href="tel:+1234567890" class="text-primary-600 hover:underline">+1 (555) 123-4567</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
