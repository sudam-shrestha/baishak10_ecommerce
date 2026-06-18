<x-frontend-layout>
    <!-- Page Header -->
    <section class="py-8 bg-gray-50 border-b">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Shipping Addresses</h1>
                    <p class="text-gray-600 text-sm mt-1">Manage your shipping addresses for faster checkout</p>
                </div>
                <button onclick="openAddAddressModal()" class="btn-primary flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Address
                </button>
            </div>
        </div>
    </section>

    <!-- Address List -->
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

            @if ($addresses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($addresses as $address)
                        <div class="card p-6 relative group">
                            <!-- Default Badge -->
                            @if ($address->is_default)
                                <div class="absolute top-4 right-4">
                                    <span
                                        class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-3 py-1 rounded-full flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        Default
                                    </span>
                                </div>
                            @endif

                            <!-- Address Content -->
                            <div class="space-y-3">
                                <div class="flex items-start justify-between">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $address->title }}</h3>
                                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition">
                                        <button onclick="editAddress({{ $address->id }})"
                                            class="p-1.5 text-gray-500 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button onclick="deleteAddress({{ $address->id }})"
                                            class="p-1.5 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="space-y-1.5 text-sm">
                                    <div class="flex items-start gap-2 text-gray-600">
                                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span>{{ $address->full_address }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                        <span>{{ $address->contact_no }}</span>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="pt-3 border-t flex items-center justify-between">
                                    @if (!$address->is_default)
                                        <form action="{{ route('shipping-address.set-default', $address->id) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit"
                                                class="text-xs text-primary-600 hover:text-primary-700 font-medium hover:underline">
                                                Set as Default
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Default shipping address</span>
                                    @endif

                                    <span class="text-xs text-gray-400">
                                        Added {{ $address->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- No Addresses -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">No Shipping Addresses</h3>
                    <p class="text-gray-500 mb-6">Add your first shipping address to make checkout faster</p>
                    <button onclick="openAddAddressModal()" class="btn-primary">
                        Add Your First Address
                    </button>
                </div>
            @endif
        </div>
    </section>

    <!-- Add/Edit Address Modal -->
    <div id="addressModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="modalOverlay"></div>

        <!-- Modal panel - centered -->
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full mx-auto transform transition-all">
                <form id="addressForm" method="POST">
                    @csrf
                    <input type="hidden" id="addressId" name="address_id">
                    <input type="hidden" id="formMethod" name="_method" value="POST">

                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-primary-600 to-primary-800 px-6 py-4 rounded-t-2xl">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white" id="modalTitle">Add New Address</h3>
                            <button type="button" onclick="closeAddressModal()"
                                class="text-white/80 hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="px-6 py-4 space-y-4 max-h-[70vh] overflow-y-auto">
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Address Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="title" name="title" required
                                placeholder="e.g., Home, Office, Parents House"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Give this address a name for easy reference</p>
                        </div>

                        <!-- Contact Number -->
                        <div>
                            <label for="contact_no" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Contact Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" id="contact_no" name="contact_no" required
                                placeholder="+1234567890"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>

                        <!-- Full Address -->
                        <div>
                            <label for="full_address" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Full Address <span class="text-red-500">*</span>
                            </label>
                            <textarea id="full_address" name="full_address" required rows="3"
                                placeholder="Street address, city, state, postal code, country"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none"></textarea>
                            <p class="text-xs text-gray-500 mt-1">Include complete address with street, city, state,
                                and postal code</p>
                        </div>

                        <!-- Set as Default -->
                        <div class="flex items-center gap-3 pt-2">
                            <input type="checkbox" id="is_default" name="is_default" value="1"
                                class="w-4 h-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <label for="is_default" class="text-sm text-gray-700 font-medium">
                                Set as default shipping address
                            </label>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row gap-3 justify-end border-t rounded-b-2xl">
                        <button type="button" onclick="closeAddressModal()"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button type="submit" class="btn-primary px-6 py-2">
                            Save Address
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-frontend-layout>

<script>
    // Open Add Address Modal
    function openAddAddressModal() {
        const modal = document.getElementById('addressModal');
        const form = document.getElementById('addressForm');
        const title = document.getElementById('modalTitle');
        const addressId = document.getElementById('addressId');
        const formMethod = document.getElementById('formMethod');

        // Reset form
        form.reset();
        addressId.value = '';
        formMethod.value = 'POST';
        form.action = '{{ route('shipping-address.store') }}';
        title.textContent = 'Add New Address';

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Close Address Modal
    function closeAddressModal() {
        const modal = document.getElementById('addressModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Edit Address
    function editAddress(id) {
        // Fetch address data via AJAX
        fetch(`/shipping-address/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                const modal = document.getElementById('addressModal');
                const form = document.getElementById('addressForm');
                const title = document.getElementById('modalTitle');
                const addressId = document.getElementById('addressId');
                const formMethod = document.getElementById('formMethod');

                // Fill form with data
                document.getElementById('title').value = data.title;
                document.getElementById('contact_no').value = data.contact_no;
                document.getElementById('full_address').value = data.full_address;
                document.getElementById('is_default').checked = data.is_default == 1;

                addressId.value = data.id;
                formMethod.value = 'PUT';
                form.action = `/shipping-address/${id}`;
                title.textContent = 'Edit Address';

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load address data. Please try again.');
            });
    }

    // Delete Address
    function deleteAddress(id) {
        if (confirm('Are you sure you want to delete this shipping address?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/shipping-address/${id}`;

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
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddressModal();
        }
    });

    // Close modal on outside click
    document.getElementById('modalOverlay').addEventListener('click', function(e) {
        closeAddressModal();
    });
</script>
