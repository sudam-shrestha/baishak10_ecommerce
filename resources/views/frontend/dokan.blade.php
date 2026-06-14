<x-frontend-layout>
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="container-custom relative">
            <div class="max-w-2xl">
                <h1 class="text-4xl md:text-5xl font-bold mb-4 animate-fade-in">
                    Become a Dokan
                </h1>
                <p class="text-lg md:text-xl opacity-90">
                    Join our marketplace and start selling to thousands of customers.
                    Submit your application today and our team will review it within 48 hours.
                </p>
            </div>
        </div>
    </section>

    <!-- Registration Form -->
    <section class="py-16">
        <div class="container-custom">
            <div class="max-w-3xl mx-auto">
                <!-- Status Info -->
                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-blue-800">
                            <p class="font-semibold">Application Process:</p>
                            <p>Submit your details → Our team reviews → Approval email with login credentials sent → Start selling!</p>
                        </div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="card p-6 md:p-8">
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex gap-3">
                                <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="text-sm text-green-800">
                                    {{ session('success') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('dokan_registration_submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="space-y-6">
                            <!-- Full Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                       placeholder="Enter your full name"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('email') border-red-500 @enderror"
                                       placeholder="your@email.com"
                                       value="{{ old('email') }}">
                                <p class="text-xs text-gray-500 mt-1">✓ Password will be sent to this email after approval</p>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Company Name -->
                            <div>
                                <label for="company_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Company Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="company_name"
                                       name="company_name"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('company_name') border-red-500 @enderror"
                                       placeholder="Your business/company name"
                                       value="{{ old('company_name') }}">
                                @error('company_name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Registration Number -->
                            <div>
                                <label for="reg_no" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Registration Number <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="reg_no"
                                       name="reg_no"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('reg_no') border-red-500 @enderror"
                                       placeholder="Business registration number"
                                       value="{{ old('reg_no') }}">
                                @error('reg_no')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Contact Number -->
                            <div>
                                <label for="contact_no" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Contact Number <span class="text-red-500">*</span>
                                </label>
                                <input type="tel"
                                       id="contact_no"
                                       name="contact_no"
                                       required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('contact_no') border-red-500 @enderror"
                                       placeholder="+1234567890"
                                       value="{{ old('contact_no') }}">
                                @error('contact_no')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Company Logo -->
                            <div>
                                <label for="logo" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Company Logo <span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary-500 transition cursor-pointer" id="logoUploadArea">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="logo" class="relative cursor-pointer bg-white rounded-md font-medium text-primary-600 hover:text-primary-500">
                                                <span>Upload a logo</span>
                                                <input id="logo" name="logo" type="file" class="sr-only" accept="image/*" required>
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">
                                            PNG, JPG, GIF up to 2MB
                                        </p>
                                        <div id="logoPreview" class="hidden mt-2">
                                            <img id="logoPreviewImage" class="mx-auto h-20 w-20 object-cover rounded-lg" alt="Logo preview">
                                        </div>
                                    </div>
                                </div>
                                @error('logo')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Terms & Conditions -->
                            <div class="pt-4">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="terms"
                                               name="terms"
                                               type="checkbox"
                                               required
                                               class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="terms" class="font-medium text-gray-700">
                                            I agree to the <a href="#" class="text-primary-600 hover:text-primary-500">Terms & Conditions</a> and <a href="#" class="text-primary-600 hover:text-primary-500">Privacy Policy</a>
                                        </label>
                                        <p class="text-gray-500 text-xs mt-1">
                                            By submitting this application, you confirm that all information provided is accurate and complete.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4 justify-end border-t pt-6">
                                <button type="reset" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                                    Clear Form
                                </button>
                                <button type="submit" class="btn-primary px-8 py-2">
                                    Submit Application
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- After Submission Info -->
                <div class="mt-8 bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-gray-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <div class="text-sm text-gray-600">
                            <p class="font-semibold text-gray-800 mb-1">What happens next?</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Our team will review your application within 48 hours</li>
                                <li>You'll receive an email notification about the approval status</li>
                                <li>If approved, login credentials will be sent to your registered email</li>
                                <li>Once approved, you can start listing your products immediately</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Logo preview functionality
        document.getElementById('logo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logoPreview');
                    const previewImage = document.getElementById('logoPreviewImage');
                    previewImage.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // Drag and drop functionality for logo
        const uploadArea = document.getElementById('logoUploadArea');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadArea.classList.add('border-primary-500', 'bg-primary-50');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('border-primary-500', 'bg-primary-50');
        }

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            const fileInput = document.getElementById('logo');
            fileInput.files = files;

            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }
    </script>
</x-frontend-layout>
