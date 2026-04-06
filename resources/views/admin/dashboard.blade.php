<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- Penyewaan -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-600">Total Penyewaan</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalPenyewaan }}</p>
                            <p class="text-xs text-gray-500 mt-2">
                                <span class="text-orange-600 font-semibold">{{ $pendingPenyewaan }}</span> pending,
                                <span class="text-green-600 font-semibold">{{ $activePenyewaan }}</span> aktif
                            </p>
                        </div>
                        <a href="{{ route('admin.penyewaan.index') }}" class="text-blue-600 hover:text-blue-800 text-2xl">→</a>
                    </div>
                </div>

                <!-- Revenue -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-600">Total Pendapatan</p>
                            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalRevenueFromRentals, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-2">
                                Denda: Rp {{ number_format($totalFinesFromRentals, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('admin.penyewaan.laporan') }}" class="text-green-600 hover:text-green-800 text-2xl">→</a>
                    </div>
                </div>

                <!-- Peminjaman -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-600">Total Peminjaman</p>
                            <p class="text-3xl font-bold text-purple-600">{{ $totalPeminjaman }}</p>
                            <p class="text-xs text-gray-500 mt-2">
                                <span class="text-blue-600 font-semibold">{{ $dpinjamPeminjaman }}</span> dipinjam,
                                <span class="text-gray-600 font-semibold">{{ $dikembalikanPeminjaman }}</span> dikembalikan
                            </p>
                        </div>
                        <a href="{{ route('admin.peminjaman.index') }}" class="text-purple-600 hover:text-purple-800 text-2xl">→</a>
                    </div>
                </div>

                <!-- Inventory -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-600">Stok Inventory</p>
                            <p class="text-3xl font-bold text-yellow-600">{{ $totalTripods + $totalVideobooths }}</p>
                            <p class="text-xs text-gray-500 mt-2">
                                <span class="font-semibold">{{ $totalTripods }}</span> tripod,
                                <span class="font-semibold">{{ $totalVideobooths }}</span> videobooth
                            </p>
                        </div>
                        <span class="text-yellow-600 text-2xl">📦</span>
                    </div>
                </div>
            </div>

            <!-- This Month Overview & Users -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Penyewaan Bulan Ini</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Jumlah Sewa:</span>
                            <strong class="text-2xl text-blue-600">{{ $penyewaanThisMonth }}</strong>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Pendapatan:</span>
                            <strong class="text-xl text-green-600">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</strong>
                        </div>
                        <div class="pt-3 border-t border-gray-300">
                            <a href="{{ route('admin.penyewaan.laporan') }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                                Lihat Laporan →
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Total Users</h3>
                    <div class="text-4xl font-bold text-blue-600 mb-4">{{ $totalUsers }}</div>
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Kelola Users →</a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-2">
                        <a href="{{ route('admin.penyewaan.create') }}" class="block px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center text-sm">
                            + Tambah Penyewaan
                        </a>
                        <a href="{{ route('admin.tripod.create') }}" class="block px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-center text-sm">
                            + Tambah Tripod
                        </a>
                        <a href="{{ route('admin.videobooth.create') }}" class="block px-3 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-center text-sm">
                            + Tambah Video Booth
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Penyewaan & Status Breakdown -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Penyewaan Terbaru</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left">ID</th>
                                        <th class="px-4 py-2 text-left">Penyewa</th>
                                        <th class="px-4 py-2 text-left">Item</th>
                                        <th class="px-4 py-2 text-left">Total</th>
                                        <th class="px-4 py-2 text-left">Status</th>
                                        <th class="px-4 py-2 text-left">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($recentPenyewaan as $penyewaan)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2">#{{ $penyewaan->id }}</td>
                                            <td class="px-4 py-2">{{ $penyewaan->nama_penyewa }}</td>
                                            <td class="px-4 py-2 text-xs">
                                                @if($penyewaan->tripod)
                                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $penyewaan->tripod->nama }}</span>
                                                @elseif($penyewaan->videobooth)
                                                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $penyewaan->videobooth->nama }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2 font-semibold">Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</td>
                                            <td class="px-4 py-2">
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                                        'approved' => 'bg-blue-100 text-blue-800',
                                                        'active' => 'bg-green-100 text-green-800',
                                                        'returned' => 'bg-gray-100 text-gray-800',
                                                        'returned_rusak' => 'bg-orange-100 text-orange-800',
                                                        'returned_hilang' => 'bg-red-100 text-red-800',
                                                        'cancelled' => 'bg-gray-100 text-gray-800',
                                                        'rejected' => 'bg-red-100 text-red-800',
                                                    ];
                                                    $color = $statusColors[$penyewaan->status] ?? 'bg-gray-100 text-gray-800';
                                                @endphp
                                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $color }}">
                                                    {{ $penyewaan->getStatusLabelAttribute() }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">
                                                <a href="{{ route('admin.penyewaan.show', $penyewaan) }}" class="text-blue-600 hover:text-blue-900 text-xs font-semibold">Lihat</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">Tidak ada data penyewaan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Status Breakdown Chart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Breakdown Status</h3>
                    <div class="space-y-2 text-sm">
                        @php
                            $statusLabels = [
                                'pending' => 'Menunggu Approval',
                                'approved' => 'Disetujui',
                                'active' => 'Sedang Disewa',
                                'returned' => 'Dikembalikan (Baik)',
                                'returned_rusak' => 'Dikembalikan (Rusak)',
                                'returned_hilang' => 'Dikembalikan (Hilang)',
                                'cancelled' => 'Dibatalkan',
                                'rejected' => 'Ditolak',
                            ];
                        @endphp
                        @forelse($statusBreakdown as $item)
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">{{ $statusLabels[$item->status] ?? $item->status }}</span>
                                <span class="font-semibold text-gray-900">{{ $item->count }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Tidak ada data</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Top Items -->
            @if($topTripods->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Tripod Disewa</h3>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        @foreach($topTripods as $item)
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 mb-2">{{ $item->tripod->nama }}</h4>
                                <p class="text-2xl font-bold text-blue-600">{{ $item->rental_count }}</p>
                                <p class="text-xs text-gray-600">kali disewa</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
