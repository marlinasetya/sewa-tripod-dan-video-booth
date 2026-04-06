<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Detail Peminjaman') }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    ID: #{{ $peminjaman->id }} • {{ $peminjaman->user->name }}
                </p>
            </div>
            <a href="{{ route('petugas.peminjaman.index') }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <!-- ALERT - STATUS TERLAMBAT -->
            @if($peminjaman->isLate())
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 rounded-r-lg">
                    <div class="flex items-center">
                        <span class="text-3xl mr-3">🚨</span>
                        <div>
                            <h3 class="font-bold text-red-800 text-lg">PEMINJAMAN TERLAMBAT</h3>
                            <p class="text-red-700">Sudah {{ $peminjaman->days_late }} hari lebih dari tanggal kembali estimasi ({{ $peminjaman->tanggal_kembali_estimasi?->format('d M Y') }})</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- MAIN GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- LEFT COLUMN - MAIN INFO -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- STATUS OVERVIEW -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📊 Status Peminjaman</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Status Utama</p>
                                    <p class="text-xl font-bold text-blue-900">{{ $peminjaman->status }}</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-lg">
                                    <p class="text-xs text-purple-600 font-semibold uppercase mb-1">Status Detail</p>
                                    <p class="text-xl font-bold text-purple-900">{{ $peminjaman->status_label }}</p>
                                </div>
                                @if($peminjaman->tanggal_kembali_estimasi)
                                    <div class=" {{ $peminjaman->isLate() ? 'bg-red-50' : 'bg-green-50' }} p-4 rounded-lg">
                                        <p class="text-xs {{ $peminjaman->isLate() ? 'text-red-600' : 'text-green-600' }} font-semibold uppercase mb-1">Tgl. Kembali Est.</p>
                                        <p class="text-xl font-bold {{ $peminjaman->isLate() ? 'text-red-900' : 'text-green-900' }}">
                                            {{ $peminjaman->tanggal_kembali_estimasi->format('d M Y') }}
                                        </p>
                                    </div>
                                @endif
                                <div class="bg-yellow-50 p-4 rounded-lg">
                                    <p class="text-xs text-yellow-600 font-semibold uppercase mb-1">Durasi</p>
                                    <p class="text-xl font-bold text-yellow-900">{{ $peminjaman->borrow_duration }} hari</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BORROWER INFO -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">👤 Informasi Peminjam</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Nama</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $peminjaman->user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Email</p>
                                    <p class="text-sm text-gray-700">{{ $peminjaman->user->email }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Role</p>
                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-bold">
                                        {{ ucfirst($peminjaman->user->role) }}
                                    </span>
                                </div>
                                @if($peminjaman->user->phone)
                                    <div>
                                        <p class="text-xs text-gray-600 font-semibold uppercase mb-2">No. HP</p>
                                        <p class="text-sm text-gray-700">{{ $peminjaman->user->phone }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- ITEM INFO -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📦 Item yang Dipinjam</h3>
                        </div>
                        <div class="p-6">
                            @php
                                $item = null;
                                if($peminjaman->item_type === \App\Models\Tripod::class) {
                                    $item = \App\Models\Tripod::find($peminjaman->item_id);
                                }
                            @endphp

                            @if($item)
                                <div class="grid grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Nama Item</p>
                                        <p class="text-lg font-bold text-gray-900">{{ $item->nama_tripod }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Merk</p>
                                        <p class="text-gray-700">{{ $item->merk ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Jumlah</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $peminjaman->jumlah }} unit</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Harga Sewa/Hari</p>
                                        <p class="text-lg font-bold text-pink-600">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                @if($item->deskripsi)
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Deskripsi</p>
                                        <p class="text-gray-700">{{ $item->deskripsi }}</p>
                                    </div>
                                @endif
                            @else
                                <p class="text-gray-500">Item tidak ditemukan</p>
                            @endif
                        </div>
                    </div>

                    <!-- TIMELINE -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📅 Timeline Peminjaman</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-6">
                                <!-- Tanggal Pinjam -->
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-500 text-white font-bold">
                                            1️⃣
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-base font-bold text-gray-900">Tanggal Peminjaman</h4>
                                        <p class="text-gray-600">{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</p>
                                        <p class="text-xs text-gray-500 mt-1">Hari: {{ $peminjaman->tanggal_pinjam->translatedFormat('l') }}</p>
                                    </div>
                                </div>

                                <!-- Tanggal Kembali Estimasi (WAJIB ADA) -->
                                @if($peminjaman->tanggal_kembali_estimasi)
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <div class="flex items-center justify-center h-12 w-12 rounded-full {{ $peminjaman->isLate() ? 'bg-red-500' : 'bg-yellow-500' }} text-white font-bold">
                                                2️⃣
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="text-base font-bold text-gray-900">
                                                Tanggal Kembali Estimasi 
                                                {{ $peminjaman->isLate() ? '🔴 (TERLAMBAT)' : '⏰' }}
                                            </h4>
                                            <p class="text-lg font-bold {{ $peminjaman->isLate() ? 'text-red-600' : 'text-gray-600' }}">
                                                {{ $peminjaman->tanggal_kembali_estimasi->format('d F Y') }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                @if($peminjaman->status === 'dikembalikan')
                                                    ✓ Sudah dikembalikan
                                                @elseif($peminjaman->isLate())
                                                    🔴 Terlambat {{ $peminjaman->days_late }} hari
                                                @else
                                                    ✓ {{ $peminjaman->days_remaining }} hari lagi
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                <!-- Tanggal Kembali Aktual -->
                                @if($peminjaman->tanggal_kembali)
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <div class="flex items-center justify-center h-12 w-12 rounded-full bg-green-500 text-white font-bold">
                                                3️⃣
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="text-base font-bold text-gray-900">Tanggal Pengembalian</h4>
                                            <p class="text-gray-600">{{ $peminjaman->tanggal_kembali->format('d F Y H:i') }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Durasi: {{ $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali) }} hari
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- CATATAN & DENDA -->
                    @if($peminjaman->catatan || $peminjaman->denda > 0)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                                <h3 class="text-lg font-bold text-white">📝 Catatan & Biaya</h3>
                            </div>
                            <div class="p-6 space-y-4">
                                @if($peminjaman->catatan)
                                    <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                                        <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Catatan</p>
                                        <p class="text-gray-800">{{ $peminjaman->catatan }}</p>
                                    </div>
                                @endif
                                @if($peminjaman->denda > 0)
                                    <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                                        <p class="text-xs text-red-600 font-semibold uppercase mb-1">💰 Denda</p>
                                        <p class="text-2xl font-bold text-red-700">Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                <!-- RIGHT COLUMN - ACTIONS & ACTIVITY -->
                <div class="space-y-6">

                    <!-- QUICK ACTIONS -->
                    <x-quick-actions :peminjaman="$peminjaman" />

                    <!-- ACTIVITY LOG -->
                    @php
                        $activities = $peminjaman->activities ?? collect();
                    @endphp
                    <x-activity-log :activities="$activities" />

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
