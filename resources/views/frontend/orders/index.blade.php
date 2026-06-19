<x-frontend-layout>
    <!-- Page Header -->
    <section class="py-8 bg-gray-50 border-b">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">My Orders</h1>
                    <p class="text-gray-600 text-sm mt-1">View and manage all your orders</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('home') }}" class="btn-outline text-sm">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Order List -->
    <section class="py-8">
        <div class="container-custom">
            <!-- Filter/Search -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-medium hover:bg-primary-700 transition"
                            onclick="filterOrders('all')">
                        All
                    </button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition"
                            onclick="filterOrders('pending')">
                        Pending
                    </button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition"
                            onclick="filterOrders('processing')">
                        Processing
                    </button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition"
                            onclick="filterOrders('shipped')">
                        Shipped
                    </button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition"
                            onclick="filterOrders('delivered')">
                        Delivered
                    </button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition"
                            onclick="filterOrders('cancelled')">
                        Cancelled
                    </button>
                </div>
                <div class="relative">
                    <input type="text"
                           placeholder="Search orders..."
                           id="orderSearch"
                           onkeyup="searchOrders()"
                           class="w-full sm:w-64 px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if($orders->count() > 0)
                <div class="space-y-4" id="orderContainer">
                    @foreach($orders as $order)
                        <div class="card p-6 order-item" data-status="{{ $order->status }}">
                            <!-- Order Header -->
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-4 border-b">
                                <div class="flex flex-wrap items-center gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500">Order #</p>
                                        <p class="font-bold text-gray-800">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Date</p>
                                        <p class="font-semibold text-gray-800">{{ $order->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Total</p>
                                        <p class="font-semibold text-gray-800">Rs. {{ number_format($order->total_amount, 2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Dokan</p>
                                        <p class="font-semibold text-gray-800">{{ $order->dokan ? $order->dokan->company_name : 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <!-- Status Badge -->
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'shipped' => 'bg-purple-100 text-purple-800',
                                            'delivered' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                        $statusIcons = [
                                            'pending' => '⏳',
                                            'processing' => '🔄',
                                            'shipped' => '📦',
                                            'delivered' => '✅',
                                            'cancelled' => '❌',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        <span>{{ $statusIcons[$order->status] ?? '📋' }}</span>
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    <button onclick="toggleOrderDetails({{ $order->id }})"
                                            class="text-gray-400 hover:text-primary-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Order Items (Collapsible) -->
                            <div id="orderDetails-{{ $order->id }}" class="hidden mt-4">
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

                                <!-- Order Footer -->
                                <div class="mt-4 pt-4 border-t flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500">Payment Method</p>
                                        <p class="font-semibold text-gray-800 capitalize">{{ $order->payment_method }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Payment Status</p>
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold
                                            {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </div>
                                    <div class="flex gap-2">
                                        @if($order->status != 'cancelled' && $order->status != 'delivered')
                                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium hover:underline">
                                                    Cancel Order
                                                </button>
                                            </form>
                                        @endif
                                        @if($order->status == 'delivered')
                                            <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium hover:underline">
                                                Write a Review
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @else
                <!-- No Orders -->
                <div class="text-center py-16">
                    <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">No Orders Yet</h3>
                    <p class="text-gray-500 mb-6">You haven't placed any orders yet. Start shopping now!</p>
                    <a href="{{ route('home') }}" class="btn-primary inline-block">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </section>

    <script>
        // Toggle order details
        function toggleOrderDetails(orderId) {
            const details = document.getElementById(`orderDetails-${orderId}`);
            const button = details.previousElementSibling.querySelector('button');

            if (details.classList.contains('hidden')) {
                details.classList.remove('hidden');
                button.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                    </svg>
                `;
            } else {
                details.classList.add('hidden');
                button.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                `;
            }
        }

        // Filter orders by status
        function filterOrders(status) {
            const items = document.querySelectorAll('.order-item');
            const buttons = document.querySelectorAll('.flex.flex-wrap.gap-2 button');

            // Update active button
            buttons.forEach(btn => {
                btn.classList.remove('bg-primary-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });

            if (status === 'all') {
                const allBtn = document.querySelector('.flex.flex-wrap.gap-2 button:first-child');
                allBtn.classList.remove('bg-gray-200', 'text-gray-700');
                allBtn.classList.add('bg-primary-600', 'text-white');
            } else {
                const targetBtn = Array.from(buttons).find(btn => btn.textContent.toLowerCase() === status);
                if (targetBtn) {
                    targetBtn.classList.remove('bg-gray-200', 'text-gray-700');
                    targetBtn.classList.add('bg-primary-600', 'text-white');
                }
            }

            // Filter items
            items.forEach(item => {
                if (status === 'all' || item.dataset.status === status) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Search orders
        function searchOrders() {
            const searchTerm = document.getElementById('orderSearch').value.toLowerCase();
            const items = document.querySelectorAll('.order-item');

            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>
</x-frontend-layout>
