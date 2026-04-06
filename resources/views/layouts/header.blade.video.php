{{-- resources/views/admin/videobooth/header.blade.php --}}

<div class="flex items-center justify-between mb-6">
    <!-- Judul Halaman -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">🎬 Video Booth</h1>
        <nav class="text-sm text-gray-500 mt-1">
            <!-- Breadcrumb -->
            <a href="{{ route('admin.dashboard') }}" class="hover:text-pink-500">Dashboard</a>
            <span class="mx-1">/</span>
            <span class="font-medium text-gray-700">Video Booth</span>
        </nav>
    </div>

    <!-- Tombol Tambah Video Booth -->
    <div>
        <a href="{{ route('videobooth.create') }}"
           class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded shadow">
           + Tambah Video Booth
        </a>
    </div>
</div>

<!-- Flash Messages -->
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif