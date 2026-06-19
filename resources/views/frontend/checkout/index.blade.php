<x-frontend-layout>
    <!-- Page Header -->
    <section class="py-8 bg-gray-50 border-b">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Checkout</h1>
                    <p class="text-gray-600 text-sm mt-1">Review your order and complete payment</p>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-gray-500">Step</span>
                    <span class="flex items-center gap-2">
                        <span class="w-8 h-8 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold text-xs">1</span>
                        <span class="text-gray-400">|</span>
                        <span class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center font-bold text-xs">2</span>
                        <span class="text-gray-400">|</span>
                        <span class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center font-bold text-xs">3</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Checkout Content -->
    <section class="py-8">
        <div class="container-custom">
            <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column - Shipping & Payment -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Shipping Address Section -->
                        <div class="card p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Shipping Address
                            </h2>

                            @if($addresses->count() > 0)
                                <div class="space-y-3">
                                    @foreach($addresses as $address)
                                        <div class="border rounded-lg p-4 hover:border-primary-500 transition cursor-pointer
                                            {{ $loop->first ? 'border-primary-500 bg-primary-50' : 'border-gray-200' }}"
                                            onclick="selectAddress(this, {{ $address->id }})">
                                            <div class="flex items-start gap-3">
                                                <input type="radio"
                                                       name="shipping_address_id"
                                                       value="{{ $address->id }}"
                                                       {{ $loop->first ? 'checked' : '' }}
                                                       class="mt-1 w-4 h-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                                <div class="flex-1">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-semibold text-gray-800">{{ $address->title }}</span>
                                                        @if($address->is_default)
                                                            <span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-0.5 rounded-full">Default</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-sm text-gray-600 mt-1">{{ $address->full_address }}</p>
                                                    <p class="text-sm text-gray-600">Contact: {{ $address->contact_no }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Add New Address Button -->
                                <div class="mt-4">
                                    <a href="{{ route('shipping-address.index') }}"
                                       class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Add New Address
                                    </a>
                                </div>
                            @else
                                <!-- No Addresses -->
                                <div class="text-center py-8">
                                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <p class="text-gray-600 mb-4">No shipping address found. Please add one.</p>
                                    <a href="{{ route('shipping-address.index') }}" class="btn-primary inline-block">
                                        Add Shipping Address
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Payment Method Section -->
                        <div class="card p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                                Payment Method
                            </h2>

                            <div class="space-y-3">
                                <!-- Cash on Delivery -->
                                <div class="border rounded-lg p-4 hover:border-primary-500 transition cursor-pointer border-primary-500 bg-primary-50"
                                     onclick="selectPayment(this, 'cod')">
                                    <div class="flex items-start gap-3">
                                        <input type="radio"
                                               name="payment_method"
                                               value="cod"
                                               checked
                                               class="mt-1 w-4 h-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold text-gray-800">Cash on Delivery</span>
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-0.5 rounded-full">Available</span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">Pay when you receive your order. No additional charges.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Khalti Payment -->
                                <div class="border rounded-lg p-4 hover:border-primary-500 transition cursor-pointer"
                                     onclick="selectPayment(this, 'khalti')">
                                    <div class="flex items-start gap-3">
                                        <input type="radio"
                                               name="payment_method"
                                               value="khalti"
                                               class="mt-1 w-4 h-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3">
                                                <span class="font-semibold text-gray-800">Pay with Khalti</span>
                                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded-full">Secure</span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">Pay instantly using Khalti wallet. Fast and secure.</p>
                                            <div class="flex items-center gap-2 mt-2">
                                                <img src="{{ asset('images/khalti-logo.png') }}" alt="Khalti" class="h-8">
                                                <span class="text-xs text-gray-500">Supported by Khalti Wallet</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Notes -->
                        <div class="card p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Order Notes (Optional)
                            </h2>
                            <textarea name="order_notes"
                                      rows="3"
                                      placeholder="Any special instructions for delivery or order..."
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
                        </div>
                    </div>

                    <!-- Right Column - Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="card p-6 sticky top-24">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-4 border-b">Order Summary</h3>

                            <!-- Cart Items Preview -->
                            <div class="space-y-3 max-h-60 overflow-y-auto">
                                @foreach($cartItems as $item)
                                    @php
                                        $price = $item->varient ? $item->varient->price : 0;
                                        $discount = $item->varient ? $item->varient->discount : 0;
                                        $discountedPrice = $price - ($price * $discount / 100);
                                        $itemTotal = $discountedPrice * $item->qty;
                                    @endphp
                                    <div class="flex gap-3 pb-3 border-b last:border-0">
                                        <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                            @php
                                                $images = $item->varient ? $item->varient->images : [];
                                                $firstImage = isset($images[0]) ? $images[0] : null;
                                            @endphp
                                            @if($firstImage)
                                                <img src="{{ asset('storage/' . $firstImage) }}"
                                                     alt="{{ $item->product->title }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $item->product->title }}</p>
                                            @if($item->varient)
                                                <p class="text-xs text-gray-500">Variant: {{ $item->varient->title }}</p>
                                            @endif
                                            <div class="flex justify-between mt-1">
                                                <span class="text-xs text-gray-500">Qty: {{ $item->qty }}</span>
                                                <span class="text-sm font-semibold text-primary-600">Rs. {{ number_format($itemTotal, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Price Summary -->
                            <div class="space-y-2 pt-4 border-t mt-4">
                                <div class="flex justify-between text-gray-600 text-sm">
                                    <span>Subtotal</span>
                                    <span>Rs. {{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600 text-sm">
                                    <span>Shipping</span>
                                    <span>Rs. {{ number_format($shipping, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600 text-sm">
                                    <span>Tax (13%)</span>
                                    <span>Rs. {{ number_format($tax, 2) }}</span>
                                </div>
                                @if($discount_total > 0)
                                    <div class="flex justify-between text-green-600 text-sm">
                                        <span>Discount</span>
                                        <span>- Rs. {{ number_format($discount_total, 2) }}</span>
                                    </div>
                                @endif
                                <div class="border-t pt-3 mt-3">
                                    <div class="flex justify-between text-lg font-bold text-gray-800">
                                        <span>Total</span>
                                        <span id="checkout-total">Rs. {{ number_format($total, 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Method Indicator -->
                            <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                                <p class="text-xs text-gray-600 flex items-center gap-1">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    <span id="payment-indicator">You will pay via Cash on Delivery</span>
                                </p>
                            </div>

                            <!-- Place Order Button -->
                            <button type="submit" class="btn-primary w-full mt-4 py-3 text-center">
                                Place Order
                            </button>

                            <p class="text-xs text-gray-500 text-center mt-3">
                                By placing this order, you agree to our
                                <a href="#" class="text-primary-600 hover:underline">Terms & Conditions</a>
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</x-frontend-layout>

<script>
    // Select Address
    function selectAddress(element, addressId) {
        // Remove selection from all addresses
        document.querySelectorAll('.border.rounded-lg.p-4').forEach(el => {
            el.classList.remove('border-primary-500', 'bg-primary-50');
            el.classList.add('border-gray-200');
        });

        // Add selection to clicked address
        element.classList.remove('border-gray-200');
        element.classList.add('border-primary-500', 'bg-primary-50');

        // Check the radio button
        const radio = element.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
        }
    }

    // Select Payment Method
    function selectPayment(element, method) {
        // Remove selection from all payment methods
        document.querySelectorAll('.border.rounded-lg.p-4').forEach(el => {
            if (el.querySelector('input[name="payment_method"]')) {
                el.classList.remove('border-primary-500', 'bg-primary-50');
                el.classList.add('border-gray-200');
            }
        });

        // Add selection to clicked payment method
        element.classList.remove('border-gray-200');
        element.classList.add('border-primary-500', 'bg-primary-50');

        // Check the radio button
        const radio = element.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
        }

        // Update payment indicator
        const indicator = document.getElementById('payment-indicator');
        const paymentLabels = {
            'cod': 'You will pay via Cash on Delivery',
            'khalti': 'You will pay via Khalti Wallet'
        };
        if (indicator && paymentLabels[method]) {
            indicator.textContent = paymentLabels[method];
        }
    }

    // Form validation
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const addressSelected = document.querySelector('input[name="shipping_address_id"]:checked');
        const paymentSelected = document.querySelector('input[name="payment_method"]:checked');

        if (!addressSelected) {
            e.preventDefault();
            alert('Please select a shipping address.');
            return false;
        }

        if (!paymentSelected) {
            e.preventDefault();
            alert('Please select a payment method.');
            return false;
        }

        // If Khalti is selected, you can add Khalti integration here
        if (paymentSelected.value === 'khalti') {
            // e.preventDefault(); // Uncomment if you want to handle Khalti payment
            // Add Khalti payment integration here
            // Example: Initiate Khalti payment
            // khaltiInitiate(totalAmount);
        }
    });
</script>
