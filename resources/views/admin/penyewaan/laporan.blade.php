<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Laporan Penyewaan') }}
            </h2>
            <div class="space-x-2">
                <form method="GET" action="{{ route('admin.penyewaan.export') }}" class="inline">
                    <input type="hidden" name="start_date" value="{{ $startDate }}">
                    <input type="hidden" name="end_date" value="{{ $endDate }}">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                        📥 Export CSV
                    </button>
                </form>
                <a href="{{ route('admin.penyewaan.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-sm">
                    ← Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <form method="GET" action="{{ route('admin.penyewaan.laporan') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Filter</button>
                        <a href="{{ route('admin.penyewaan.laporan') }}" class="flex-1 px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 text-center">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Penyewaan</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $totalPenyewaan }}</div>
                    <p class="text-xs text-gray-400 mt-2">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Pendapatan</div>
                    <div class="text-3xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <p class="text-xs text-gray-400 mt-2">Dari penyewaan</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Denda</div>
                    <div class="text-3xl font-bold text-red-600">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
                    <p class="text-xs text-gray-400 mt-2">Keterlambatan & kerusakan</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Pendapatan</div>
                    <div class="text-3xl font-bold text-purple-600">Rp {{ number_format($totalRevenue + $totalDenda, 0, ',', '.') }}</div>
                    <p class="text-xs text-gray-400 mt-2">Pendapatan + Denda</p>
                </div>
            </div>

            <!-- Status Breakdown & Item Type -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Breakdown Status</h3>
                    <div class="space-y-3">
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
                                <span class="font-semibold text-gray-900">{{ $item->total }} penyewaan</span>
                            </div>
                        @empty
                            <p class="text-gray-500">Tidak ada data</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Breakdown Tipe Item</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">🎥 Tripod</span>
                            <span class="font-semibold text-gray-900">{{ $tripodRentals }} sewa</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">📹 Video Booth</span>
                            <span class="font-semibold text-gray-900">{{ $videoboothRentals }} sewa</span>
                        </div>
                        <div class="pt-3 border-t border-gray-300 flex justify-between items-center">
                            <span class="text-gray-600">Total Item</span>
                            <span class="font-semibold text-gray-900">{{ $tripodRentals + $videoboothRentals }} sewa</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Items -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Tripod Disewa</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Nama</th>
                                    <th class="px-4 py-2 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($topTripods as $item)
                                    <tr>
                                        <td class="px-4 py-2">{{ $item->tripod ? $item->tripod->nama : 'N/A' }}</td>
                                        <td class="px-4 py-2 text-right font-semibold">{{ $item->rental_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-2 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Video Booth Disewa</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Nama</th>
                                    <th class="px-4 py-2 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($topVideobooths as $item)
                                    <tr>
                                        <td class="px-4 py-2">{{ $item->videobooth ? $item->videobooth->nama : 'N/A' }}</td>
                                        <td class="px-4 py-2 text-right font-semibold">{{ $item->rental_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-2 text-center text-gray-500">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Monthly Statistics -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik Bulanan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Bulan</th>
                                <th class="px-4 py-2 text-right">Jumlah Sewa</th>
                                <th class="px-4 py-2 text-right">Pendapatan</th>
                                <th class="px-4 py-2 text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($monthlyStats as $stat)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">
                                        @php
                                            $monthName = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                                             'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
                                            echo $monthName[$stat->month - 1] . ' ' . $stat->year;
                                        @endphp
                                    </td>
                                    <td class="px-4 py-2 text-right">{{ $stat->total }}</td>
                                    <td class="px-4 py-2 text-right font-semibold">Rp {{ number_format($stat->revenue, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-right">Rp {{ number_format($stat->revenue / ($stat->total ?: 1), 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-2 text-center text-gray-500">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Daily Statistics (Last 30 days) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik Harian</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-right">Jumlah Sewa</th>
                                <th class="px-4 py-2 text-right">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($dailyRentals as $daily)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($daily->rental_date)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 text-right">{{ $daily->count }}</td>
                                    <td class="px-4 py-2 text-right font-semibold">Rp {{ number_format($daily->revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-center text-gray-500">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
