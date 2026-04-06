<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Petugas - Manajemen Peminjaman') }}
            </h2>
            <div class="text-sm text-gray-500">
                📅 {{ now()->format('d M Y - H:i') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- ALERT SECTION - PRIORITY ALERTS -->
            @if($terlambatCount > 0 || $itemRusak > 0 || $itemHilang > 0)
                <div class="mb-6 space-y-3">
                    @if($terlambatCount > 0)
                        <div class="p-4 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-r-lg shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-bold text-red-800 text-lg">🚨 PERHATIAN: {{ $terlambatCount }} Peminjaman Terlambat</h3>
                                    <p class="text-red-700 text-sm mt-1">Segera hubungi peminjam untuk pengembalian!</p>
                                </div>
                                <a href="#terlambat" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-semibold transition">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($itemRusak > 0)
                        <div class="p-4 bg-gradient-to-r from-orange-50 to-orange-100 border-l-4 border-orange-500 rounded-r-lg shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-bold text-orange-800">⚠️ {{ $itemRusak }} Item Rusak</h3>
                                    <p class="text-orange-700 text-sm">Perlu ditindaklanjuti</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($itemHilang > 0)
                        <div class="p-4 bg-gradient-to-r from-purple-50 to-purple-100 border-l-4 border-purple-500 rounded-r-lg shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-bold text-purple-800">❌ {{ $itemHilang }} Item Hilang</h3>
                                    <p class="text-purple-700 text-sm">Laporan sudah dicatat</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- QUICK ACTIONS BAR -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
                <a href="{{ route('petugas.peminjaman.create') }}" class="group bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                    <span class="text-xl">➕</span>
                    <span class="text-sm">Tambah</span>
                </a>
                <a href="{{ route('petugas.peminjaman.index') }}" class="group bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                    <span class="text-xl">📋</span>
                    <span class="text-sm">Daftar</span>
                </a>
                <a href="{{ route('petugas.peminjaman.laporan') }}" class="group bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                    <span class="text-xl">📊</span>
                    <span class="text-sm">Laporan</span>
                </a>
                <a href="{{ route('petugas.profil') }}" class="group bg-gradient-to-br from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                    <span class="text-xl">👤</span>
                    <span class="text-sm">Profil</span>
                </a>
            </div>

            <!-- MAIN STATS GRID -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                
                <!-- Total Pinjaman -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-blue-600 font-semibold uppercase tracking-wide">Total Pinjaman</p>
                            <p class="text-4xl font-bold text-blue-900 mt-2">{{ $totalPinjam }}</p>
                            <p class="text-xs text-blue-600 mt-2">Semua waktu</p>
                        </div>
                        <span class="text-4xl">📦</span>
                    </div>
                </div>

                <!-- Sedang Dipinjam -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-yellow-600 font-semibold uppercase tracking-wide">Aktif</p>
                            <p class="text-4xl font-bold text-yellow-900 mt-2">{{ $sedangDipinjam }}</p>
                            <p class="text-xs text-yellow-600 mt-2">Sedang berlangsung</p>
                        </div>
                        <span class="text-4xl">⏱️</span>
                    </div>
                </div>

                <!-- Sudah Dikembalikan -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-green-600 font-semibold uppercase tracking-wide">Dikembalikan</p>
                            <p class="text-4xl font-bold text-green-900 mt-2">{{ $sudahDikembalikan }}</p>
                            <p class="text-xs text-green-600 mt-2">Selesai</p>
                        </div>
                        <span class="text-4xl">✅</span>
                    </div>
                </div>

                <!-- Total Denda -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-red-600 font-semibold uppercase tracking-wide">Total Denda</p>
                            <p class="text-4xl font-bold text-red-900 mt-2">Rp{{ number_format($totalDenda, 0, ',', '.') }}</p>
                            <p class="text-xs text-red-600 mt-2">Belum dibayar</p>
                        </div>
                        <span class="text-4xl">💰</span>
                    </div>
                </div>

            </div>

            <!-- STATUS BREAKDOWN ROW -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
                @php
                    $statusColors = [
                        'baru' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => '📝'],
                        'dikonfirmasi' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => '✅'],
                        'diambil' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'icon' => '👜'],
                        'dalam_pemeriksaan' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => '🔍'],
                        'dikembalikan' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => '🔄'],
                        'hilang' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => '❌'],
                        'rusak' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => '⚠️'],
                    ];
                @endphp

                @foreach($statusBreakdown as $status => $count)
                    <div class="{{$statusColors[$status]['bg']}} rounded-lg p-4 text-center hover:shadow-md transition cursor-pointer">
                        <div class="text-2xl mb-1">{{ $statusColors[$status]['icon'] }}</div>
                        <p class="{{$statusColors[$status]['text']}} font-semibold text-lg">{{ $count }}</p>
                        <p class="{{$statusColors[$status]['text']}} text-xs capitalize">{{ str_replace('_', ' ', $status) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                
                <!-- NEEDS ACTION PANEL -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white">⚡ Perlu Tindakan ({{ $needsAction->count() }})</h3>
                    </div>

                    <div class="p-6">
                        @if($needsAction->isEmpty())
                            <div class="text-center py-8">
                                <p class="text-2xl">✨</p>
                                <p class="text-gray-500">Semua peminjaman dalam status baik</p>
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach($needsAction as $pinjam)
                                    <div class="border-l-4 border-indigo-500 bg-indigo-50 p-4 rounded-r-lg hover:shadow-md transition">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <p class="font-bold text-gray-900">{{ $pinjam->user->name }}</p>
                                                <p class="text-sm text-gray-600">{{ $pinjam->tripod->nama_tripod ?? 'Item' }}</p>
                                            </div>
                                            <span class="bg-indigo-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                                {{ $pinjam->status_label }}
                                            </span>
                                        </div>
                                        <div class="flex gap-2 mt-2">
                                            <a href="{{ route('petugas.peminjaman.show', $pinjam->id) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm">
                                                Lihat →
                                            </a>
                                            <a href="{{ route('petugas.peminjaman.edit', $pinjam->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                                Ubah →
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- QUICK STATS SIDEBAR -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white">📊 Ringkasan</h3>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600 mb-1">Rata-rata Durasi Pinjam</p>
                            <p class="text-3xl font-bold text-purple-600">{{ (int)$avgBorrowDuration }}</p>
                            <p class="text-xs text-gray-500">hari</p>
                        </div>

                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600 mb-1">Total User Aktif</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalUser }}</p>
                            <p class="text-xs text-gray-500">peminjam terdaftar</p>
                        </div>

                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600 mb-1">% Tingkat Pengembalian</p>
                            <p class="text-3xl font-bold text-green-600">
                                {{ $totalPinjam > 0 ? round(($sudahDikembalikan / $totalPinjam) * 100, 1) : 0 }}%
                            </p>
                            <p class="text-xs text-gray-500">sudah dikembalikan</p>
                        </div>

                        <a href="{{ route('petugas.peminjaman.laporan') }}" class="block w-full text-center bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 rounded transition mt-2">
                            Laporan Lengkap →
                        </a>
                    </div>
                </div>

            </div>

            <!-- LATE BORROWINGS SECTION -->
            @if($peminjamanTerlambat->count() > 0)
                <div id="terlambat" class="bg-white rounded-lg shadow-md overflow-hidden mb-8 border-t-4 border-red-500">
                    <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white">🔴 Peminjaman Terlambat ({{ $peminjamanTerlambat->count() }})</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tgl. Pinjam</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tgl. Kembali Est.</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Terlambat</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($peminjamanTerlambat as $pinjam)
                                    <tr class="hover:bg-red-50 transition">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-gray-900">{{ $pinjam->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $pinjam->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $pinjam->tripod->nama_tripod ?? 'Item' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $pinjam->tanggal_pinjam->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="font-semibold text-red-700">
                                                {{ $pinjam->tanggal_kembali_estimasi?->format('d M Y') ?? 'Belum ditentukan' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-red-200 text-red-800 px-3 py-1 rounded-full font-bold text-sm">
                                                {{ $pinjam->days_late }} hari
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <div class="flex gap-2">
                                                <a href="{{ route('petugas.peminjaman.show', $pinjam->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                                    Detail
                                                </a>
                                                <a href="{{ route('petugas.peminjaman.edit', $pinjam->id) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold">
                                                    Ubah
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- RECENT TRANSACTIONS -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">📋 Transaksi Terbaru ({{ $recentBorrowings->count() }})</h3>
                </div>

                @if($recentBorrowings->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-3xl mb-2">📭</p>
                        <p class="text-gray-500 font-semibold">Belum ada transaksi</p>
                        <p class="text-sm text-gray-400 mt-1">Mulai dengan menambahkan peminjaman baru</p>
                        <a href="{{ route('petugas.peminjaman.create') }}" class="inline-block mt-4 bg-cyan-600 hover:bg-cyan-700 text-white px-6 py-2 rounded font-semibold transition">
                            ➕ Tambah Peminjaman
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tgl. Pinjam</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tgl. Kembali</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($recentBorrowings as $pinjam)
                                    @php
                                        $isLate = $pinjam->isLate();
                                        $rowClass = $isLate ? 'bg-red-50' : 'hover:bg-gray-50';
                                    @endphp
                                    <tr class="{{ $rowClass }} transition">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-gray-900">{{ $pinjam->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $pinjam->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $pinjam->tripod->nama_tripod ?? 'Item' }} 
                                            <span class="text-xs text-gray-500">(x{{ $pinjam->jumlah }})</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $pinjam->tanggal_pinjam->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            @if($pinjam->tanggal_kembali_estimasi)
                                                <div class="font-semibold {{ $isLate ? 'text-red-700' : 'text-gray-700' }}">
                                                    {{ $pinjam->tanggal_kembali_estimasi->format('d M Y') }}
                                                </div>
                                                @if($pinjam->status !== 'dikembalikan')
                                                    <div class="text-xs {{ $isLate ? 'text-red-600' : 'text-gray-500' }}">
                                                        {{ $isLate ? '❌ Terlambat ' . $pinjam->days_late . ' hari' : '✓ ' . $pinjam->days_remaining . ' hari lagi' }}
                                                    </div>
                                                @endif
                                            @else
                                                <span class="text-gray-400 italic">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ 
                                                $pinjam->status_detail === 'baru' ? 'bg-gray-200 text-gray-800' :
                                                ($pinjam->status_detail === 'dikonfirmasi' ? 'bg-blue-200 text-blue-800' :
                                                ($pinjam->status_detail === 'diambil' ? 'bg-yellow-200 text-yellow-800' :
                                                ($pinjam->status_detail === 'dikembalikan' ? 'bg-green-200 text-green-800' :
                                                ($pinjam->status_detail === 'hilang' ? 'bg-red-200 text-red-800' :
                                                ($pinjam->status_detail === 'rusak' ? 'bg-orange-200 text-orange-800' : 'bg-purple-200 text-purple-800')))))
                                            }}">
                                                {{ $pinjam->status_label }}
                                            </span>
                                            @if($isLate)
                                                <div class="text-xs text-red-600 font-bold mt-1">🔴 TERLAMBAT</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <div class="flex gap-2">
                                                <a href="{{ route('petugas.peminjaman.show', $pinjam->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                                    Detail
                                                </a>
                                                <a href="{{ route('petugas.peminjaman.edit', $pinjam->id) }}" class="text-yellow-600 hover:text-yellow-800 font-semibold">
                                                    Ubah
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- FOOTER INFO -->
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>📌 Dashboard ini di-refresh setiap 5 menit. Terakhir diperbarui: {{ now()->format('d M Y H:i:s') }}</p>
            </div>

        </div>
    </div>

    <style>
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</x-app-layout>
