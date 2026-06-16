<x-frontend-layout>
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
                                    <a href="{{ route('product', $product->id) }}"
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
</x-frontend-layout>
