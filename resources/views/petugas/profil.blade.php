<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Profil Petugas') }}
            </h2>
            <a href="{{ route('petugas.dashboard') }}" class="text-blue-600 hover:text-blue-900">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- DATA PRIBADI -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">
                        Data Pribadi
                    </h3>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap
                            </label>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $user->name }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Email
                            </label>
                            <p class="text-lg text-gray-700">
                                {{ $user->email }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Role
                            </label>
                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-sm font-semibold">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Terdaftar Sejak
                            </label>
                            <p class="text-lg text-gray-700">
                                {{ $user->created_at->format('d F Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('profile.edit') }}" 
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                            ✏️ Edit Profil
                        </a>
                    </div>
                </div>
            </div>

            <!-- STATISTIK PETUGAS -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">
                        Statistik Pekerjaan
                    </h3>

                    @php
                        // Load stats
                        $totalPeminjaman = \App\Models\Peminjaman::count();
                        $totalDipinjam = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
                        $totalDikembalikan = \App\Models\Peminjaman::where('status', 'dikembalikan')->count();
                        $totalTrip = \App\Models\Tripod::count();
                        $bulanIni = \App\Models\Peminjaman::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();
                    @endphp

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <p class="text-gray-600 text-sm">Total Peminjaman</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalPeminjaman }}</p>
                        </div>

                        <div class="p-4 bg-yellow-50 rounded-lg">
                            <p class="text-gray-600 text-sm">Sedang Dipinjam</p>
                            <p class="text-3xl font-bold text-yellow-600">{{ $totalDipinjam }}</p>
                        </div>

                        <div class="p-4 bg-green-50 rounded-lg">
                            <p class="text-gray-600 text-sm">Sudah Dikembalikan</p>
                            <p class="text-3xl font-bold text-green-600">{{ $totalDikembalikan }}</p>
                        </div>

                        <div class="p-4 bg-purple-50 rounded-lg">
                            <p class="text-gray-600 text-sm">Total Tripod</p>
                            <p class="text-3xl font-bold text-purple-600">{{ $totalTrip }}</p>
                        </div>

                        <div class="p-4 bg-pink-50 rounded-lg">
                            <p class="text-gray-600 text-sm">Bulan Ini</p>
                            <p class="text-3xl font-bold text-pink-600">{{ $bulanIni }}</p>
                        </div>

                        <div class="p-4 bg-indigo-50 rounded-lg">
                            <p class="text-gray-600 text-sm">Tingkat Penyelesaian</p>
                            <p class="text-3xl font-bold text-indigo-600">
                                @if($totalPeminjaman > 0)
                                    {{ round(($totalDikembalikan / $totalPeminjaman) * 100) }}%
                                @else
                                    0%
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AKTIVITAS TERBARU -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">
                        Aktivitas Terbaru
                    </h3>

                    @php
                        $recentActivities = \App\Models\Peminjaman::latest()->take(10)->get();
                    @endphp

                    @if($recentActivities->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentActivities as $peminjaman)
                                <div class="p-4 border-l-4 {{ $peminjaman->status === 'dipinjam' ? 'border-yellow-400 bg-yellow-50' : 'border-green-400 bg-green-50' }}">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $peminjaman->user->name }}
                                                {{ $peminjaman->status === 'dipinjam' ? '📤 Meminjam' : '📥 Mengembalikan' }}
                                                @php $tripod = \App\Models\Tripod::find($peminjaman->item_id); @endphp
                                                {{ $tripod->nama_tripod ?? 'Item' }}
                                            </p>
                                            <p class="text-sm text-gray-600 mt-1">
                                                {{ $peminjaman->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                        <a href="{{ route('petugas.peminjaman.show', $peminjaman->id) }}" 
                                           class="text-blue-600 hover:text-blue-900 font-semibold text-sm">
                                            Detail →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Belum ada aktivitas</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
