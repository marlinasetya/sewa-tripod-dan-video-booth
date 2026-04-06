<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Detail Penyewaan VideoBooth') }}
            </h2>
            <a href="{{ route('user.videobooth.my-rentals') }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- LEFT COLUMN -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- STATUS -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📊 Status Penyewaan</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Status</p>
                                    <span class="px-3 py-1 rounded-full text-sm font-bold
                                        {{ $penyewaan->status_color === 'yellow' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $penyewaan->status_color === 'blue' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $penyewaan->status_color === 'green' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $penyewaan->status_color === 'orange' ? 'bg-orange-100 text-orange-800' : '' }}
                                        {{ $penyewaan->status_color === 'red' ? 'bg-red-100 text-red-800' : '' }}
                                    ">
                                        {{ $penyewaan->status_label }}
                                    </span>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <p class="text-xs text-green-600 font-semibold uppercase mb-1">Total Biaya</p>
                                    <p class="text-2xl font-bold text-green-900">
                                        Rp {{ number_format($penyewaan->total_amount, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM INFO -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📹 Item yang Disewa</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Nama</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $penyewaan->videobooth->nama }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Merk</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $penyewaan->videobooth->merk ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Jumlah</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $penyewaan->jumlah }} unit</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Harga/Hari</p>
                                    <p class="text-lg font-bold text-blue-600">Rp {{ number_format($penyewaan->videobooth->harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TIMELINE -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📅 Timeline Penyewaan</h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-500 text-white font-bold">
                                        1️⃣
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-base font-bold text-gray-900">Tanggal Sewa</h4>
                                    <p class="text-gray-600">{{ $penyewaan->tanggal_sewa->format('d F Y') }}</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center h-12 w-12 rounded-full bg-yellow-500 text-white font-bold">
                                        2️⃣
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-base font-bold text-gray-900">
                                        Tanggal Kembali
                                        @if($penyewaan->isOverdue())
                                            🔴 (TERLAMBAT)
                                        @endif
                                    </h4>
                                    <p class="text-lg font-bold {{ $penyewaan->isOverdue() ? 'text-red-600' : 'text-gray-600' }}">
                                        {{ $penyewaan->tanggal_kembali->format('d F Y') }}
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Durasi: {{ $penyewaan->durasi_hari }} hari
                                    </p>
                                </div>
                            </div>

                            @if($penyewaan->tanggal_kembali_aktual)
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="flex items-center justify-center h-12 w-12 rounded-full bg-green-500 text-white font-bold">
                                            3️⃣
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-base font-bold text-gray-900">Kembali Aktual</h4>
                                        <p class="text-gray-600">{{ $penyewaan->tanggal_kembali_aktual->format('d F Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- NOTES -->
                    @if($penyewaan->notes || $penyewaan->catatan_kembali)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                                <h3 class="text-lg font-bold text-white">📝 Catatan</h3>
                            </div>
                            <div class="p-6 space-y-4">
                                @if($penyewaan->notes)
                                    <div class="bg-blue-50 p-4 rounded-lg">
                                        <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Catatan Permintaan</p>
                                        <p class="text-gray-800">{{ $penyewaan->notes }}</p>
                                    </div>
                                @endif
                                @if($penyewaan->catatan_kembali)
                                    <div class="bg-green-50 p-4 rounded-lg">
                                        <p class="text-xs text-green-600 font-semibold uppercase mb-1">Catatan Pengembalian</p>
                                        <p class="text-gray-800">{{ $penyewaan->catatan_kembali }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                <!-- RIGHT COLUMN - ACTIONS -->
                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden sticky top-4">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">⚡ Aksi</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            @if($penyewaan->isPending())
                                <div class="bg-yellow-50 p-3 rounded-lg">
                                    <p class="text-sm text-yellow-800">Menunggu persetujuan dari admin...</p>
                                </div>
                                <form action="{{ route('user.videobooth.cancel', $penyewaan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan?');">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                        Batalkan Permintaan
                                    </button>
                                </form>
                            @elseif($penyewaan->isApproved())
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-blue-800">✓ Permintaan diapprove. Tunggu untuk diambil.</p>
                                </div>
                            @elseif($penyewaan->isActive())
                                <div class="bg-green-50 p-3 rounded-lg">
                                    <p class="text-sm text-green-800">✓ VideoBooth sedang Anda sewa</p>
                                </div>
                            @elseif($penyewaan->isReturned())
                                <div class="bg-green-50 p-3 rounded-lg">
                                    <p class="text-sm text-green-800">✓ Sudah dikembalikan</p>
                                </div>
                            @elseif($penyewaan->isCancelled())
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <p class="text-sm text-gray-800">Dibatalkan</p>
                                </div>
                            @endif

                            <a href="{{ route('user.videobooth.my-rentals') }}" class="w-full text-center bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
