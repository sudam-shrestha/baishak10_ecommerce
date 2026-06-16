<x-frontend-layout>
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-primary-600 to-primary-800 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="container-custom relative py-20 md:py-32">
            <div class="max-w-2xl animate-fade-in">
                <h1 class="text-4xl md:text-6xl font-bold mb-4">
                    Welcome to DokanHub
                </h1>
                <p class="text-lg md:text-xl mb-8 opacity-90">
                    Connect with trusted dokans and discover thousands of amazing products.
                    Shop unique items, support local businesses, and enjoy seamless delivery.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#" class="btn-secondary text-center inline-block">
                        Start Shopping →
                    </a>
                    <a href="{{ route('dokan_registration') }}"
                        class="bg-white text-primary-600 hover:bg-gray-100 font-semibold py-2 px-6 rounded-lg transition text-center">
                        Become a Dokan →
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 right-0 opacity-10">
            <svg class="w-96 h-96" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                </path>
            </svg>
        </div>
    </section>

    <!-- Dokan Request Status Info -->
    <section class="py-8 bg-amber-50 border-b border-amber-200">
        <div class="container-custom">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-amber-800">Want to join as a Dokan?</p>
                        <p class="font-semibold text-amber-900">Submit your application today! Our team will review and
                            approve within 48 hours.</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <span class="badge-pending">Pending Review</span>
                    <span class="badge-approved">Approved</span>
                    <span class="badge-rejected">Rejected</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Dokans Section -->
    <section class="py-16">
        <div class="container-custom">
            <h2 class="section-title">Top Rated Dokans</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach (range(1, 4) as $dokan)
                    <div class="card p-6 text-center group">
                        <div
                            class="w-24 h-24 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                            <span class="text-white text-2xl font-bold">D{{ $dokan }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-1">Dokan {{ $dokan }}</h3>
                        <p class="text-gray-500 text-sm mb-2">Electronics Store</p>
                        <div class="flex items-center justify-center gap-1 mb-3">
                            <span class="text-yellow-400">★★★★★</span>
                            <span class="text-sm text-gray-600">(4.8)</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">Reg: REG{{ $dokan }}2345</p>
                        <span class="badge-approved text-xs">Verified</span>
                        <div class="mt-4">
                            <a href="#"
                                class="text-primary-600 hover:text-primary-700 font-semibold text-sm">Visit Store →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container-custom">
            <h2 class="section-title">Featured Products</h2>

            @if ($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        @php
                            // Get the first variant with lowest price (or first variant)
                            $firstVariant = $product->varients->first();
                            $price = $firstVariant ? $firstVariant->price : 0;
                            $discount = $firstVariant ? $firstVariant->discount : 0;
                            $discountedPrice = $price - ($price * $discount) / 100;
                            $qty = $firstVariant ? $firstVariant->qty : 0;
                            $images = $firstVariant ? $firstVariant->images : [];
                            $firstImage = isset($images[0]) ? $images[0] : null;
                            $dokanName = $product->dokan ? $product->dokan->company_name : 'Unknown Dokan';
                        @endphp

                        <div class="card group">
                            <div class="relative overflow-hidden">
                                <!-- Product Image -->
                                <div
                                    class="h-48 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                    @if ($firstImage)
                                        <img src="{{ asset('storage/' . $firstImage) }}" alt="{{ $product->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    @endif
                                </div>

                                <!-- Discount Badge -->
                                @if ($discount > 0)
                                    <div
                                        class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                                        -{{ number_format($discount) }}%
                                    </div>
                                @endif

                                <!-- Quick View Overlay -->
                                <div
                                    class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                    <a href="{{route('product', $product->id)}}"
                                        class="bg-white block text-gray-800 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-primary-600 hover:text-white transition">
                                        Quick View
                                    </a>
                                </div>
                            </div>

                            <div class="p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h3
                                            class="font-semibold text-gray-800 hover:text-primary-600 transition line-clamp-1">
                                            {{ $product->title }}
                                        </h3>
                                        <p class="text-xs text-gray-500">by {{ $dokanName }}</p>
                                    </div>
                                    <div class="flex text-yellow-400 text-sm">
                                        ★★★★☆
                                    </div>
                                </div>

                                <div class="mb-2">
                                    @if ($discount > 0)
                                        <p class="text-xs text-gray-400 line-through">Rs. {{ number_format($price, 2) }}
                                        </p>
                                        <p class="text-xl font-bold text-primary-600">Rs.
                                            {{ number_format($discountedPrice, 2) }}</p>
                                    @else
                                        <p class="text-xl font-bold text-primary-600">Rs.
                                            {{ number_format($price, 2) }}</p>
                                    @endif
                                </div>

                                <!-- Variant Count -->
                                @if ($product->varients->count() > 1)
                                    <div class="text-xs text-gray-500 mb-2">
                                        {{ $product->varients->count() }} variants available
                                    </div>
                                @endif

                                <div class="gap-2 mt-3">
                                    <a href="{{ route('product', $product->id) }}"
                                        class="block w-full text-center bg-primary-600 hover:bg-primary-700 text-white py-2 rounded-lg transition text-sm font-semibold">
                                        view details
                                    </a>
                                </div>

                                <div class="mt-2 text-xs text-gray-500">
                                    @if ($qty > 0)
                                        <span class="text-green-600">✓ In Stock</span>
                                        <span class="text-gray-400">({{ $qty }} units)</span>
                                    @else
                                        <span class="text-red-600">✗ Out of Stock</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-10">
                    <a href="{{ route('products') }}" class="btn-outline">View All Products →</a>
                </div>
            @else
                <!-- No Products Found -->
                <div class="text-center py-12">
                    <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                        </path>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">No Products Found</h3>
                    <p class="text-gray-500">Check back later for new products from our dokans.</p>
                    <a href="#" class="btn-primary mt-4 inline-block">Browse Categories</a>
                </div>
            @endif
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-16">
        <div class="container-custom">
            <h2 class="section-title">How DokanHub Works</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-600">1</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Apply as Dokan</h3>
                    <p class="text-gray-600">Submit your business details and get verified by our team</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-600">2</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">List Products</h3>
                    <p class="text-gray-600">Add your products with variants, prices, and quantities</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-600">3</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Start Selling</h3>
                    <p class="text-gray-600">Receive orders, manage shipping, and grow your business</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits/Features -->
    <section class="py-16 bg-primary-50">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Verified Dokans</h3>
                    <p class="text-gray-600 text-sm">All dokans are verified with registration numbers</p>
                </div>
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Fast Delivery</h3>
                    <p class="text-gray-600 text-sm">Quick shipping with order tracking</p>
                </div>
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Secure Payments</h3>
                    <p class="text-gray-600 text-sm">COD & Khalti payment options available</p>
                </div>
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">24/7 Support</h3>
                    <p class="text-gray-600 text-sm">Dedicated customer support team</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-16 bg-gradient-to-r from-primary-700 to-primary-900 text-white">
        <div class="container-custom text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Start Your Journey?</h2>
            <p class="text-lg mb-8 opacity-90">Join DokanHub today and reach thousands of customers!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('dokan_registration') }}"
                    class="bg-white text-primary-700 hover:bg-gray-100 font-semibold py-3 px-8 rounded-lg transition inline-block">
                    Become a Dokan
                </a>
                <a href="#"
                    class="border-2 border-white text-white hover:bg-white hover:text-primary-700 font-semibold py-3 px-8 rounded-lg transition inline-block">
                    Browse Products
                </a>
            </div>
        </div>
    </section>
</x-frontend-layout>
