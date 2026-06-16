<header class="bg-white shadow-md sticky top-0 z-50">
    <!-- Top Bar -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-2">
        <div class="container-custom text-center text-sm">
            🏪 Welcome to DokanHub | Join as a Dokan and start selling today!
            <a href="#" class="underline hover:text-primary-200 font-semibold">Apply Now →</a>
        </div>
    </div>

    <!-- Main Header -->
    <div class="container-custom py-4">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <div
                    class="w-10 h-10 bg-gradient-to-br from-primary-600 to-primary-800 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
                <a href="/"
                    class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-primary-800 bg-clip-text text-transparent">
                    DokanHub
                </a>
            </div>

            <!-- Search Bar -->
            <div class="flex-1 max-w-2xl">
                <div class="relative">
                    <input type="text" placeholder="Search products, dokans, or categories..."
                        class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <button
                        class="absolute right-1 top-1 bg-primary-600 text-white px-4 py-1 rounded-md hover:bg-primary-700 transition">
                        Search
                    </button>
                </div>
            </div>

            <!-- User Actions -->
            <div class="flex items-center gap-4">
                <!-- Cart -->
                <a href="#" class="relative text-gray-600 hover:text-primary-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 18v3"></path>
                    </svg>
                    <span
                        class="absolute -top-2 -right-2 bg-primary-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                </a>

                <!-- User Menu -->
                <div class="relative group">
                    <button class="flex items-center gap-2 text-gray-600 hover:text-primary-600">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-semibold">GU</span>
                        </div>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div
                        class="absolute right-0 w-48 bg-white rounded-lg shadow-xl py-2 mt-2 hidden group-hover:block transition z-50">
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Account</a>
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Orders</a>
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Carts</a>
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Shipping Addresses</a>
                        <hr class="my-1">
                        <a href="#" class="block px-4 py-2 text-red-600 hover:bg-gray-100">Logout</a>
                    </div>
                </div>

                <!-- Become a Dokan Button -->
                <a href="{{route('dokan_registration')}}" class="hidden md:block btn-outline text-sm">
                    Become a Dokan
                </a>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="mt-4 hidden md:block border-t pt-4">
            <ul class="flex gap-6 text-gray-600">
                <li><a href="{{route('products')}}" class="hover:text-primary-600 transition font-medium">All Products</a></li>
                <li><a href="#" class="hover:text-primary-600 transition font-medium">Top Dokans</a></li>
                <li><a href="#" class="hover:text-primary-600 transition font-medium">Best Sellers</a></li>
                <li><a href="#" class="hover:text-primary-600 transition font-medium">New Arrivals</a></li>
                <li><a href="#" class="hover:text-primary-600 transition font-medium">On Sale</a></li>
            </ul>
        </nav>
    </div>
</header>
