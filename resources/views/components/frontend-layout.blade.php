<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DokanHub - Multi-Vendor Marketplace</title>
    <meta name="description" content="Connect with trusted dokans and discover amazing products">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-inter text-gray-800 bg-gray-50">

    <x-frontend-header />

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <x-frontend-footer />

    @stack('scripts')
</body>

</html>
