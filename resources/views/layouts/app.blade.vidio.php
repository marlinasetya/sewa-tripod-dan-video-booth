<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Studio')</title>

    <!-- Tailwind CSS (via CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optional: custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar / Header Global -->
    <nav class="bg-white shadow-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <!-- Logo / Nama Admin -->
                <span class="text-xl font-bold text-pink-600 tracking-wide">
                    🎬 Admin Studio
                </span>

                <!-- Menu -->
                <a href="{{ route('admin.dashboard') }}" class="font-medium text-gray-700 hover:text-pink-500">Dashboard</a>
                <a href="{{ route('videobooth.index') }}" class="font-medium text-gray-700 hover:text-pink-500">Video Booth</a>
                <a href="{{ route('logout') }}" class="font-medium text-gray-700 hover:text-pink-500">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Konten Halaman -->
    <main class="flex-1 max-w-7xl mx-auto px-6 py-6 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-inner border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-6 py-4 text-gray-500 text-sm text-center">
            &copy; {{ date('Y') }} Admin Studio. All rights reserved.
        </div>
    </footer>

</body>
</html>