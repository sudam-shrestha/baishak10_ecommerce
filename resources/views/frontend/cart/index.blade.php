<x-frontend-layout>
    <!-- Page Header -->
    <section class="py-8 bg-gray-50 border-b">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Shopping Cart</h1>
                    <p class="text-gray-600 text-sm mt-1">{{ $cartItems->count() }} items in your cart</p>
                </div>
                @if ($cartItems->count() > 0)
                    <form action="{{ route('cart.clear') }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to clear your cart?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-red-600 hover:text-red-700 text-sm font-medium hover:underline">
                            Clear Cart
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="py-8">
        <div class="container-custom">
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            @if ($cartItems->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-6">
                        @foreach ($groupedItems as $dokanId => $items)
                            @php
                                $dokan = $items->first()->dokan;
                            @endphp
                            <div class="card p-6">
                                <!-- Dokan Header -->
                                <div class="flex items-center gap-3 pb-4 border-b">
                                    <div
                                        class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                        {{ $dokan ? substr($dokan->company_name, 0, 2) : 'DK' }}
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800">
                                            {{ $dokan ? $dokan->company_name : 'Unknown Dokan' }}</h3>
                                        <p class="text-xs text-gray-500">{{ $items->count() }} items</p>
                                    </div>
                                </div>

                                <!-- Items -->
                                <div class="divide-y">
                                    @foreach ($items as $item)
                                        @php
                                            $price = $item->varient ? $item->varient->price : 0;
                                            $discount = $item->varient ? $item->varient->discount : 0;
                                            $discountedPrice = $price - ($price * $discount) / 100;
                                            $itemTotal = $discountedPrice * $item->qty;
                                            $images = $item->varient ? $item->varient->images : [];
                                            $firstImage = isset($images[0]) ? $images[0] : null;
                                        @endphp
                                        <div class="py-4 first:pt-0 last:pb-0 flex gap-4"
                                            id="cart-item-{{ $item->id }}">
                                            <!-- Product Image -->
                                            <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden">
                                                @if ($firstImage)
                                                    <img src="{{ asset('storage/' . $firstImage) }}"
                                                        alt="{{ $item->product->title }}"
                                                        class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center">
                                                        <svg class="w-10 h-10 text-gray-400" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Product Details -->
                                            <div class="flex-1 min-w-0">
                                                <div class="flex justify-between">
                                                    <div>
                                                        <a href="{{ route('product', $item->product_id) }}"
                                                            class="font-semibold text-gray-800 hover:text-primary-600 transition line-clamp-1">
                                                            {{ $item->product->title }}
                                                        </a>
                                                        @if ($item->varient)
                                                            <p class="text-xs text-gray-500">Variant:
                                                                {{ $item->varient->title }}</p>
                                                        @endif
                                                    </div>
                                                    <form action="{{ route('cart.destroy', $item->id) }}"
                                                        method="POST" onsubmit="return confirm('Remove this item?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-gray-400 hover:text-red-600 transition">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>

                                                <div class="flex flex-wrap items-center gap-4 mt-2">
                                                    <!-- Quantity -->
                                                    <div class="flex items-center gap-2">
                                                        <button
                                                            onclick="updateQuantity({{ $item->id }}, 'decrease')"
                                                            class="w-8 h-8 border border-gray-300 rounded-lg hover:border-primary-600 hover:bg-primary-50 transition flex items-center justify-center">
                                                            <svg class="w-4 h-4 text-gray-600" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M20 12H4"></path>
                                                            </svg>
                                                        </button>
                                                        <span class="w-12 text-center font-semibold text-gray-800"
                                                            id="qty-{{ $item->id }}">
                                                            {{ $item->qty }}
                                                        </span>
                                                        <button
                                                            onclick="updateQuantity({{ $item->id }}, 'increase')"
                                                            class="w-8 h-8 border border-gray-300 rounded-lg hover:border-primary-600 hover:bg-primary-50 transition flex items-center justify-center">
                                                            <svg class="w-4 h-4 text-gray-600" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <!-- Price -->
                                                    <div class="ml-auto text-right">
                                                        @if ($discount > 0)
                                                            <p class="text-xs text-gray-400 line-through">Rs.
                                                                {{ number_format($price, 2) }}</p>
                                                            <p class="text-lg font-bold text-primary-600"
                                                                id="item-total-{{ $item->id }}">
                                                                Rs. {{ number_format($itemTotal, 2) }}
                                                            </p>
                                                        @else
                                                            <p class="text-lg font-bold text-primary-600"
                                                                id="item-total-{{ $item->id }}">
                                                                Rs. {{ number_format($itemTotal, 2) }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="card p-6 sticky top-24">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-4 border-b">Order Summary</h3>

                            <div class="space-y-3">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span id="subtotal">Rs. {{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Shipping</span>
                                    <span id="shipping">Rs. {{ number_format($shipping, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Tax (13%)</span>
                                    <span id="tax">Rs. {{ number_format($tax, 2) }}</span>
                                </div>
                                <div class="border-t pt-3 mt-3">
                                    <div class="flex justify-between text-lg font-bold text-gray-800">
                                        <span>Total</span>
                                        <span id="total">Rs. {{ number_format($total, 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Apply Coupon (Optional) -->
                            <div class="mt-4 pt-4 border-t">
                                <div class="flex gap-2">
                                    <input type="text" placeholder="Coupon code"
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                                    <button class="btn-primary text-sm py-2 px-4">Apply</button>
                                </div>
                            </div>

                            <!-- Checkout Button -->
                            <div class="mt-4">
                                <a href="{{ route('checkout.index') }}" class="btn-primary w-full text-center block">
                                    Proceed to Checkout
                                </a>
                                <a href="{{ route('home') }}"
                                    class="block text-center text-sm text-primary-600 hover:underline mt-3">
                                    Continue Shopping →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="text-center py-16">
                    <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">Your Cart is Empty</h3>
                    <p class="text-gray-500 mb-6">Looks like you haven't added any items to your cart yet.</p>
                    <a href="{{ route('home') }}" class="btn-primary inline-block">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-frontend-layout>

<script>
    function updateQuantity(cartId, action) {
        const qtyElement = document.getElementById(`qty-${cartId}`);
        let currentQty = parseInt(qtyElement.textContent);
        let newQty = action === 'increase' ? currentQty + 1 : currentQty - 1;

        if (newQty < 1) {
            if (confirm('Remove this item from cart?')) {
                // Delete the item
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ url('cart') }}/${cartId}`;
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';
                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
            return;
        }

        // Update via AJAX
        fetch(`{{ url('cart') }}/${cartId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    qty: newQty
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update quantity display
                    qtyElement.textContent = data.item_qty;

                    // Update item total
                    document.getElementById(`item-total-${cartId}`).textContent = `Rs. ${data.item_total}`;

                    // Update summary totals
                    document.getElementById('subtotal').textContent = `Rs. ${data.subtotal}`;
                    document.getElementById('shipping').textContent = `Rs. ${data.shipping}`;
                    document.getElementById('tax').textContent = `Rs. ${data.tax}`;
                    document.getElementById('total').textContent = `Rs. ${data.total}`;
                } else {
                    alert(data.message || 'Failed to update cart');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update cart. Please try again.');
            });
    }
</script>
