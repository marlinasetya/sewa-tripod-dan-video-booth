<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            🎬 Dashboard Petugas
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-br from-pink-50 via-white to-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- HEADER -->
            <div class="mb-10">
                <h1 class="text-4xl font-bold text-gray-800">✨ Dashboard Petugas</h1>
                <p class="text-gray-500 mt-2">Kelola penyewaan dengan lebih mudah & cepat</p>
            </div>

            <!-- NOTIFIKASI -->
            @php
                $peminjamanTerlambat = \App\Models\Peminjaman::where('status', 'dipinjam')
                    ->where('tanggal_pinjam', '<', now()->subDays(7))
                    ->get();
            @endphp

            @if($peminjamanTerlambat->count() > 0)
                <div class="mb-8 p-5 bg-gradient-to-r from-red-100 to-red-200 border-l-4 border-red-500 text-red-700 rounded-xl shadow">
                    <h3 class="font-bold text-lg">
                        🚨 {{ $peminjamanTerlambat->count() }} Peminjaman Terlambat
                    </h3>
                    <ul class="text-sm mt-2 list-disc list-inside">
                        @foreach($peminjamanTerlambat->take(3) as $p)
                            <li>
                                {{ $p->user->name }} - 
                                ({{ \Carbon\Carbon::parse($p->tanggal_pinjam)->diffForHumans() }})
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- QUICK ACTION -->
            <div class="grid md:grid-cols-3 gap-6 mb-10">
                <a href="{{ route('petugas.peminjaman.create') }}" 
                   class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white py-4 rounded-xl shadow hover:scale-105 transition text-center">
                    ➕ Tambah
                </a>

                <a href="{{ route('petugas.peminjaman.index') }}" 
                   class="bg-gradient-to-r from-green-500 to-emerald-500 text-white py-4 rounded-xl shadow hover:scale-105 transition text-center">
                    📋 Data
                </a>

                <a href="{{ route('petugas.peminjaman.laporan') }}" 
                   class="bg-gradient-to-r from-purple-500 to-pink-500 text-white py-4 rounded-xl shadow hover:scale-105 transition text-center">
                    📊 Laporan
                </a>
            </div>

            <!-- STATS -->
            @php
                $totalPinjam = \App\Models\Peminjaman::count();
                $sedangDipinjam = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
                $sudahDikembalikan = \App\Models\Peminjaman::where('status', 'dikembalikan')->count();
                $totalUser = \App\Models\User::count();
            @endphp

            <div class="grid md:grid-cols-4 gap-6 mb-10">

                <div class="bg-gradient-to-br from-blue-400 to-blue-600 text-white p-6 rounded-2xl shadow">
                    <p>Total Pinjaman</p>
                    <h1 class="text-3xl font-bold">{{ $totalPinjam }}</h1>
                </div>

                <div class="bg-gradient-to-br from-yellow-400 to-orange-500 text-white p-6 rounded-2xl shadow">
                    <p>Sedang Dipinjam</p>
                    <h1 class="text-3xl font-bold">{{ $sedangDipinjam }}</h1>
                </div>

                <div class="bg-gradient-to-br from-green-400 to-green-600 text-white p-6 rounded-2xl shadow">
                    <p>Dikembalikan</p>
                    <h1 class="text-3xl font-bold">{{ $sudahDikembalikan }}</h1>
                </div>

                <div class="bg-gradient-to-br from-purple-400 to-pink-500 text-white p-6 rounded-2xl shadow">
                    <p>Total User</p>
                    <h1 class="text-3xl font-bold">{{ $totalUser }}</h1>
                </div>

            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-semibold mb-4">📋 Penyewaan Terbaru</h3>

                @php
                    $recentBorrowings = \App\Models\Peminjaman::latest()->take(5)->get();
                @endphp

                @if($recentBorrowings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-3 text-left">User</th>
                                    <th class="p-3 text-left">Item</th>
                                    <th class="p-3 text-left">Tanggal</th>
                                    <th class="p-3 text-left">Status</th>
                                    <th class="p-3 text-left">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($recentBorrowings as $peminjaman)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3">{{ $peminjaman->user->name }}</td>
                                    <td class="p-3">
                                        @if($peminjaman->item_type === \App\Models\Tripod::class)
                                            @php $tripod = \App\Models\Tripod::find($peminjaman->item_id); @endphp
                                            {{ $tripod->nama_tripod ?? 'N/A' }}
                                        @else
                                            Booth
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
                                    </td>
                                    <td class="p-3">
                                        @if($peminjaman->status === 'dipinjam')
                                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                                Dipinjam
                                            </span>
                                        @else
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        <a href="{{ route('petugas.peminjaman.show', $peminjaman->id) }}" 
                                           class="text-blue-500 hover:underline">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-400 text-center">Belum ada data</p>
                @endif
            </div>

            <!-- FOOTER BUTTON -->
            <div class="mt-10 grid md:grid-cols-2 gap-6">
                <a href="{{ route('petugas.profil') }}" 
                   class="bg-indigo-500 text-white py-3 rounded-xl text-center shadow hover:scale-105 transition">
                    👤 Profil
                </a>

                <a href="{{ route('profile.edit') }}" 
                   class="bg-gray-600 text-white py-3 rounded-xl text-center shadow hover:scale-105 transition">
                    ⚙️ Pengaturan
                </a>
            </div>

        </div>
    </div>
</x-app-layout>