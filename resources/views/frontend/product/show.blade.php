<x-frontend-layout>
    @php
        $firstVariant = $product->varients->first();
        $price = $firstVariant ? $firstVariant->price : 0;
        $discount = $firstVariant ? $firstVariant->discount : 0;
        $discountedPrice = $price - ($price * $discount) / 100;
        $qty = $firstVariant ? $firstVariant->qty : 0;
        $images = $firstVariant ? $firstVariant->images : [];
        $dokanName = $product->dokan ? $product->dokan->company_name : 'Unknown Dokan';
        $dokanContact = $product->dokan ? $product->dokan->contact_no : 'N/A';
        $dokanLogo = $product->dokan ? $product->dokan->logo : null;
    @endphp

    <!-- Breadcrumb -->
    <section class="py-4 bg-gray-50 border-b">
        <div class="container-custom">
            <nav class="flex text-sm" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="/" class="text-gray-600 hover:text-primary-600 transition">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <a href="#"
                                class="text-gray-600 hover:text-primary-600 transition ml-1 md:ml-2">Products</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-gray-500 ml-1 md:ml-2">{{ Str::limit($product->title, 30) }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Product Detail -->
    <section class="py-8 md:py-12">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
                <!-- Product Images -->
                <div class="space-y-4">
                    <!-- Main Image -->
                    <div class="relative bg-gray-100 rounded-xl overflow-hidden aspect-square" id="mainImageContainer">
                        @if (count($images) > 0)
                            <img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $product->title }}" id="mainImage"
                                class="w-full h-full object-cover transition-opacity duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center" id="mainImagePlaceholder">
                                <svg class="w-32 h-32 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif

                        @if ($discount > 0)
                            <div
                                class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                -{{ number_format($discount) }}%
                            </div>
                        @endif

                        <!-- Image Navigation Arrows -->
                        @if (count($images) > 1)
                            <button id="prevImage"
                                class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow-lg transition opacity-0 group-hover:opacity-100">
                                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button id="nextImage"
                                class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow-lg transition opacity-0 group-hover:opacity-100">
                                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            <!-- Image Counter -->
                            <div id="imageCounter"
                                class="absolute bottom-4 right-4 bg-black/60 text-white text-xs px-3 py-1 rounded-full">
                                1 / {{ count($images) }}
                            </div>
                        @endif
                    </div>

                    <!-- Thumbnail Gallery -->
                    @if (count($images) > 1)
                        <div class="grid grid-cols-5 gap-3" id="thumbnailGallery">
                            @foreach ($images as $index => $image)
                                <div class="bg-gray-100 rounded-lg overflow-hidden aspect-square cursor-pointer border-2 transition-all duration-200
                                    {{ $index == 0 ? 'border-primary-500 ring-2 ring-primary-200' : 'border-transparent hover:border-primary-300' }}"
                                    data-index="{{ $index }}" onclick="changeImage({{ $index }})">
                                    <img src="{{ asset('storage/' . $image) }}"
                                        alt="{{ $product->title }} - Image {{ $index + 1 }}"
                                        class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="space-y-6">
                    <!-- Title & Rating -->
                    <div>
                        <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 mb-3">
                            {{ $product->title }}
                        </h1>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-1">
                                <span class="text-yellow-400 text-lg">★★★★★</span>
                                <span class="text-sm text-gray-500">(4.8)</span>
                            </div>
                            <span class="text-sm text-gray-400">|</span>
                            <span class="text-sm text-gray-500">{{ rand(50, 500) }} reviews</span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="flex items-end gap-3">
                        @if ($discount > 0)
                            <span class="text-3xl font-bold text-primary-600">Rs.
                                {{ number_format($discountedPrice, 2) }}</span>
                            <span class="text-lg text-gray-400 line-through">Rs. {{ number_format($price, 2) }}</span>
                            <span class="text-sm text-green-600 font-semibold">Save
                                {{ number_format($price - $discountedPrice, 2) }}</span>
                        @else
                            <span class="text-3xl font-bold text-primary-600">Rs. {{ number_format($price, 2) }}</span>
                        @endif
                    </div>

                    <!-- Stock Status -->
                    <div class="flex items-center gap-2">
                        @if ($qty > 0)
                            <span
                                class="inline-flex items-center gap-1 text-green-600 bg-green-50 px-3 py-1 rounded-full text-sm font-semibold">
                                <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                In Stock
                            </span>
                            <span class="text-sm text-gray-500">({{ $qty }} units available)</span>
                        @else
                            <span
                                class="inline-flex items-center gap-1 text-red-600 bg-red-50 px-3 py-1 rounded-full text-sm font-semibold">
                                <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                                Out of Stock
                            </span>
                        @endif
                    </div>

                    <!-- Variants -->
                    @if ($product->varients->count() > 1)
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Available Variants</h3>
                            <div class="flex flex-wrap gap-3" id="variantContainer">
                                @foreach ($product->varients as $variant)
                                    <button
                                        class="variant-btn border-2 rounded-lg px-4 py-2 text-sm transition-all duration-200
                                        {{ $variant->id == $firstVariant->id ? 'border-primary-500 bg-primary-50 ring-2 ring-primary-200' : 'border-gray-300 hover:border-primary-400' }}"
                                        data-variant-id="{{ $variant->id }}" data-price="{{ $variant->price }}"
                                        data-discount="{{ $variant->discount }}" data-qty="{{ $variant->qty }}"
                                        data-images='@json($variant->images)' onclick="selectVariant(this)">
                                        <span class="font-medium">{{ $variant->title }}</span>
                                        <span class="text-xs text-gray-500 block">Rs.
                                            {{ number_format($variant->price, 2) }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Product Meta -->
                    <div class="border-t pt-4 space-y-2">
                        <div class="flex text-sm">
                            <span class="text-gray-500 w-32">Product ID:</span>
                            <span
                                class="text-gray-800 font-medium">#{{ str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex text-sm">
                            <span class="text-gray-500 w-32">Category:</span>
                            <span class="text-gray-800 font-medium">Electronics</span>
                        </div>
                        <div class="flex text-sm">
                            <span class="text-gray-500 w-32">Posted:</span>
                            <span
                                class="text-gray-800 font-medium">{{ $product->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <form action="{{ route('cart.store') }}" method="POST" id="addToCartForm">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}" id="product_id">
                            <input type="hidden" name="varient_id"
                                value="{{ $firstVariant ? $firstVariant->id : '' }}" id="varient_id">
                            <input type="hidden" name="qty" value="1" id="qty">
                            <button type="submit"
                                class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-6 rounded-lg transition text-center w-full">
                                Add to Cart
                            </button>
                        </form>
                        <button
                            class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-6 rounded-lg transition text-center">
                            Buy Now
                        </button>
                        <button class="p-3 border-2 border-gray-300 hover:border-primary-600 rounded-lg transition">
                            <svg class="w-6 h-6 text-gray-600 hover:text-primary-600 transition" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                </path>
                            </svg>
                        </button>
                    </div>

                    <!-- Secure Payment Badges -->
                    <div class="flex items-center gap-4 pt-2 text-xs text-gray-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            Secure Payment
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Quality Guaranteed
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Fast Delivery
                        </span>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="my-6">
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Description</h3>
                <div class="prose prose-sm max-w-none text-gray-600">
                    {!! $product->description !!}
                </div>
            </div>
        </div>
    </section>

    <!-- Dokan Information -->
    <section class="py-8 bg-gray-50">
        <div class="container-custom">
            <div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Seller Information
                </h2>

                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <!-- Dokan Logo -->
                    <div class="flex-shrink-0">
                        @if ($dokanLogo)
                            <img src="{{ asset('storage/' . $dokanLogo) }}" alt="{{ $dokanName }}"
                                class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">
                        @else
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center">
                                <span class="text-white text-2xl font-bold">{{ substr($dokanName, 0, 2) }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Dokan Details -->
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-800">{{ $dokanName }}</h3>
                        <div class="flex items-center gap-2 mt-1">
                            <span
                                class="inline-flex items-center gap-1 text-xs text-green-700 bg-green-100 px-2 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-600 rounded-full"></span>
                                Verified
                            </span>
                            <span class="text-xs text-gray-400">|</span>
                            <span class="text-xs text-gray-500">Member since
                                {{ $product->dokan ? $product->dokan->created_at->format('M Y') : 'N/A' }}</span>
                        </div>
                        <div class="flex items-center gap-4 mt-2 text-sm">
                            <span class="flex items-center gap-1 text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                {{ $dokanContact }}
                            </span>
                            <span class="flex items-center gap-1 text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ $product->dokan ? $product->dokan->email : 'N/A' }}
                            </span>
                        </div>
                    </div>

                    <!-- Visit Store Button -->
                    <a href="#" class="btn-outline whitespace-nowrap">
                        Visit Store →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="py-12">
        <div class="container-custom">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Related Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $relatedProducts = \App\Models\Product::with(['varients', 'dokan'])
                        ->where('id', '!=', $product->id)
                        ->inRandomOrder()
                        ->limit(4)
                        ->get();
                @endphp

                @forelse($relatedProducts as $related)
                    @php
                        $relatedVariant = $related->varients->first();
                        $relatedPrice = $relatedVariant ? $relatedVariant->price : 0;
                        $relatedDiscount = $relatedVariant ? $relatedVariant->discount : 0;
                        $relatedDiscountedPrice = $relatedPrice - ($relatedPrice * $relatedDiscount) / 100;
                        $relatedImages = $relatedVariant ? $relatedVariant->images : [];
                        $relatedFirstImage = isset($relatedImages[0]) ? $relatedImages[0] : null;
                    @endphp

                    <a href="{{ route('product.show', $related->id) }}" class="card group hover:no-underline">
                        <div class="relative overflow-hidden">
                            <div
                                class="h-48 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                @if ($relatedFirstImage)
                                    <img src="{{ asset('storage/' . $relatedFirstImage) }}"
                                        alt="{{ $related->title }}"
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
                            @if ($relatedDiscount > 0)
                                <div
                                    class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                    -{{ number_format($relatedDiscount) }}%</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3
                                class="font-semibold text-gray-800 group-hover:text-primary-600 transition line-clamp-1">
                                {{ $related->title }}
                            </h3>
                            <p class="text-xs text-gray-500">
                                {{ $related->dokan ? $related->dokan->company_name : 'Unknown' }}</p>
                            <div class="mt-2">
                                @if ($relatedDiscount > 0)
                                    <p class="text-xs text-gray-400 line-through">Rs.
                                        {{ number_format($relatedPrice, 2) }}</p>
                                    <p class="text-lg font-bold text-primary-600">Rs.
                                        {{ number_format($relatedDiscountedPrice, 2) }}</p>
                                @else
                                    <p class="text-lg font-bold text-primary-600">Rs.
                                        {{ number_format($relatedPrice, 2) }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-4 text-center py-8 text-gray-500">
                        No related products found.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Product Reviews Section -->
    <section class="py-12 bg-gray-50">
        <div class="container-custom">
            <div class="bg-white rounded-xl shadow-sm p-6 md:p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    Customer Reviews
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Rating Summary -->
                    <div class="text-center p-6 bg-gray-50 rounded-lg">
                        <div class="text-5xl font-bold text-gray-800">4.8</div>
                        <div class="flex justify-center gap-1 text-yellow-400 text-xl my-2">★★★★★</div>
                        <div class="text-sm text-gray-500">Based on {{ rand(50, 500) }} reviews</div>
                    </div>

                    <!-- Rating Breakdown -->
                    <div class="md:col-span-2 space-y-2">
                        @for ($i = 5; $i >= 1; $i--)
                            <div class="flex items-center gap-4">
                                <span class="text-sm text-gray-600 w-12">{{ $i }} ★</span>
                                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full"
                                        style="width: {{ rand(60, 95) }}%"></div>
                                </div>
                                <span class="text-sm text-gray-500 w-12">{{ rand(10, 200) }}</span>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Sample Reviews -->
                <div class="mt-8 space-y-6">
                    @for ($i = 1; $i <= 3; $i++)
                        <div class="border-b last:border-0 pb-6 last:pb-0">
                            <div class="flex items-center gap-3 mb-2">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-gray-400 to-gray-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ chr(64 + $i) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">User {{ $i }}</p>
                                    <div class="flex items-center gap-2">
                                        <span class="text-yellow-400 text-sm">★★★★★</span>
                                        <span
                                            class="text-xs text-gray-400">{{ now()->subDays(rand(1, 30))->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm ml-13">
                                {{ ['Great product! Highly recommended.', 'Excellent quality and fast shipping.', 'Good value for money. Would buy again.'][$i - 1] }}
                            </p>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>

<script>
    // Image Gallery JavaScript
    let currentImageIndex = 0;
    const images = @json($images);
    const totalImages = images.length;

    // DOM Elements
    const mainImage = document.getElementById('mainImage');
    const mainImagePlaceholder = document.getElementById('mainImagePlaceholder');
    const mainImageContainer = document.getElementById('mainImageContainer');
    const prevButton = document.getElementById('prevImage');
    const nextButton = document.getElementById('nextImage');
    const imageCounter = document.getElementById('imageCounter');
    const thumbnails = document.querySelectorAll('#thumbnailGallery > div');

    // Function to change image
    function changeImage(index) {
        if (!images.length || index < 0 || index >= totalImages) return;

        currentImageIndex = index;
        const imagePath = images[index];

        // Update main image
        if (mainImage) {
            mainImage.src = '{{ asset('storage') }}/' + imagePath;
            mainImage.classList.remove('opacity-0');
            mainImage.classList.add('opacity-100');
        }

        // Update image counter
        if (imageCounter) {
            imageCounter.textContent = `${index + 1} / ${totalImages}`;
        }

        // Update thumbnails
        thumbnails.forEach((thumb, i) => {
            if (i === index) {
                thumb.classList.remove('border-transparent', 'hover:border-primary-300');
                thumb.classList.add('border-primary-500', 'ring-2', 'ring-primary-200');
            } else {
                thumb.classList.remove('border-primary-500', 'ring-2', 'ring-primary-200');
                thumb.classList.add('border-transparent', 'hover:border-primary-300');
            }
        });
    }

    // Next image
    function nextImage() {
        if (totalImages === 0) return;
        const nextIndex = (currentImageIndex + 1) % totalImages;
        changeImage(nextIndex);
    }

    // Previous image
    function prevImage() {
        if (totalImages === 0) return;
        const prevIndex = (currentImageIndex - 1 + totalImages) % totalImages;
        changeImage(prevIndex);
    }

    // Event listeners for navigation buttons
    if (prevButton) {
        prevButton.addEventListener('click', prevImage);
    }
    if (nextButton) {
        nextButton.addEventListener('click', nextImage);
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            prevImage();
        } else if (e.key === 'ArrowRight') {
            nextImage();
        }
    });

    // Touch/swipe support for mobile
    let touchStartX = 0;
    let touchEndX = 0;

    if (mainImageContainer) {
        mainImageContainer.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        }, {
            passive: true
        });

        mainImageContainer.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, {
            passive: true
        });
    }

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                nextImage();
            } else {
                prevImage();
            }
        }
    }

    // Variant selection function
    function selectVariant(button) {
        // Remove active class from all variant buttons
        document.querySelectorAll('.variant-btn').forEach(btn => {
            btn.classList.remove('border-primary-500', 'bg-primary-50', 'ring-2', 'ring-primary-200');
            btn.classList.add('border-gray-300');
        });

        // Add active class to selected variant
        button.classList.remove('border-gray-300');
        button.classList.add('border-primary-500', 'bg-primary-50', 'ring-2', 'ring-primary-200');

        // Get variant data
        const variantImages = JSON.parse(button.dataset.images);
        const price = parseFloat(button.dataset.price);
        const discount = parseFloat(button.dataset.discount);
        const qty = parseInt(button.dataset.qty);

        // Update images if variant has images
        if (variantImages && variantImages.length > 0) {
            // Update global images array
            images.splice(0, images.length, ...variantImages);

            // Update thumbnail gallery
            const gallery = document.getElementById('thumbnailGallery');
            if (gallery) {
                gallery.innerHTML = '';
                variantImages.forEach((image, index) => {
                    const thumbDiv = document.createElement('div');
                    thumbDiv.className =
                        `bg-gray-100 rounded-lg overflow-hidden aspect-square cursor-pointer border-2 transition-all duration-200
                        ${index === 0 ? 'border-primary-500 ring-2 ring-primary-200' : 'border-transparent hover:border-primary-300'}`;
                    thumbDiv.setAttribute('data-index', index);
                    thumbDiv.setAttribute('onclick', `changeImage(${index})`);
                    thumbDiv.innerHTML = `
                        <img src="{{ asset('storage') }}/${image}"
                             alt="Variant image ${index + 1}"
                             class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    `;
                    gallery.appendChild(thumbDiv);
                });

                // Update thumbnails reference
                const newThumbnails = document.querySelectorAll('#thumbnailGallery > div');
                // Reset current image index and show first image
                changeImage(0);
            }

            // Update main image
            if (mainImage && variantImages.length > 0) {
                mainImage.src = '{{ asset('storage') }}/' + variantImages[0];
                mainImage.classList.remove('opacity-0');
                mainImage.classList.add('opacity-100');
            }
        }

        // Update price
        const priceElement = document.querySelector('.text-3xl.font-bold.text-primary-600');
        const discountedPrice = price - (price * discount / 100);

        if (priceElement) {
            if (discount > 0) {
                // Find the parent container and update all price elements
                const priceContainer = priceElement.closest('.flex.items-end.gap-3');
                if (priceContainer) {
                    priceContainer.innerHTML = `
                        <span class="text-3xl font-bold text-primary-600">Rs. ${discountedPrice.toFixed(2)}</span>
                        <span class="text-lg text-gray-400 line-through">Rs. ${price.toFixed(2)}</span>
                        <span class="text-sm text-green-600 font-semibold">Save ${(price - discountedPrice).toFixed(2)}</span>
                    `;
                }
            } else {
                priceElement.textContent = `Rs. ${price.toFixed(2)}`;
                // Remove any existing line-through or save text
                const priceContainer = priceElement.closest('.flex.items-end.gap-3');
                if (priceContainer) {
                    const extraElements = priceContainer.querySelectorAll('span:not(.text-3xl)');
                    extraElements.forEach(el => el.remove());
                }
            }
        }

        // Update stock status
        const stockContainer = document.querySelector('.flex.items-center.gap-2');
        if (stockContainer) {
            if (qty > 0) {
                stockContainer.innerHTML = `
                    <span class="inline-flex items-center gap-1 text-green-600 bg-green-50 px-3 py-1 rounded-full text-sm font-semibold">
                        <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                        In Stock
                    </span>
                    <span class="text-sm text-gray-500">(${qty} units available)</span>
                `;
            } else {
                stockContainer.innerHTML = `
                    <span class="inline-flex items-center gap-1 text-red-600 bg-red-50 px-3 py-1 rounded-full text-sm font-semibold">
                        <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                        Out of Stock
                    </span>
                `;
            }
        }
    }

    // Initialize - set first image as active if images exist
    if (images && images.length > 0) {
        changeImage(0);
    }
</script>
