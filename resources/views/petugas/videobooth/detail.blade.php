<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Detail Penyewaan VideoBooth #' . $penyewaan->id) }}
            </h2>
            <a href="{{ route('petugas.videobooth.index') }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- LEFT COLUMN -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- STATUS & INFO -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📊 Status & Info Dasar</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4 mb-4">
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
                                    <p class="text-xs text-green-600 font-semibold uppercase mb-1">Total Harga</p>
                                    <p class="text-2xl font-bold text-green-900">Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PENYEWA INFO -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">👤 Info Penyewa</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Nama</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $penyewaan->user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Email</p>
                                    <p class="text-sm text-gray-700">{{ $penyewaan->user->email }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ITEM INFO -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📹 VideoBooth</h3>
                        </div>
                        <div class="p-6">
                            @if($penyewaan->videobooth && $penyewaan->videobooth->gambar)
                                <div class="mb-6">
                                    <img src="{{ asset('storage/' . $penyewaan->videobooth->gambar) }}" 
                                         alt="{{ $penyewaan->videobooth->nama }}" 
                                         class="w-full h-64 object-cover rounded-lg shadow-md">
                                </div>
                            @endif
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Nama</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $penyewaan->videobooth->nama }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Merk</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $penyewaan->videobooth->merk }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Jumlah Disewa</p>
                                    <p class="text-2xl font-bold text-blue-600">{{ $penyewaan->jumlah }} unit</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-2">Harga/Hari</p>
                                    <p class="text-lg font-bold text-gray-900">Rp {{ number_format($penyewaan->videobooth->harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            @if($penyewaan->videobooth->deskripsi)
                                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Deskripsi</p>
                                    <p class="text-gray-700">{{ $penyewaan->videobooth->deskripsi }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- TIMELINE -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white">📅 Timeline</h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-500 text-white font-bold">1️⃣</div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-base font-bold text-gray-900">Tanggal Sewa</h4>
                                    <p class="text-gray-600">{{ $penyewaan->tanggal_sewa->format('d F Y') }}</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center h-12 w-12 rounded-full bg-yellow-500 text-white font-bold">2️⃣</div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-base font-bold text-gray-900">Tanggal Kembali (Estimasi)</h4>
                                    <p class="text-lg font-bold text-gray-600">{{ $penyewaan->tanggal_kembali->format('d F Y') }}</p>
                                    <p class="text-sm text-gray-500 mt-1">Durasi: {{ $penyewaan->durasi_hari }} hari</p>
                                </div>
                            </div>

                            @if($penyewaan->tanggal_sewa_aktual)
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-500 text-white font-bold">✓</div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-base font-bold text-gray-900">Diambil Tanggal</h4>
                                        <p class="text-gray-600">{{ $penyewaan->tanggal_sewa_aktual->format('d F Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($penyewaan->tanggal_kembali_aktual)
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="flex items-center justify-center h-12 w-12 rounded-full bg-green-500 text-white font-bold">✓</div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-base font-bold text-gray-900">Dikembalikan Tanggal</h4>
                                        <p class="text-gray-600">{{ $penyewaan->tanggal_kembali_aktual->format('d F Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- NOTES -->
                    @if($penyewaan->notes || $penyewaan->catatan_kembali || $penyewaan->denda > 0)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                                <h3 class="text-lg font-bold text-white">📝 Catatan & Denda</h3>
                            </div>
                            <div class="p-6 space-y-4">
                                @if($penyewaan->notes)
                                    <div class="bg-blue-50 p-4 rounded-lg">
                                        <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Catatan dari Penyewa</p>
                                        <p class="text-gray-800">{{ $penyewaan->notes }}</p>
                                    </div>
                                @endif
                                @if($penyewaan->catatan_kembali)
                                    <div class="bg-green-50 p-4 rounded-lg">
                                        <p class="text-xs text-green-600 font-semibold uppercase mb-1">Catatan Pengembalian</p>
                                        <p class="text-gray-800">{{ $penyewaan->catatan_kembali }}</p>
                                    </div>
                                @endif
                                @if($penyewaan->denda > 0)
                                    <div class="bg-red-50 p-4 rounded-lg">
                                        <p class="text-xs text-red-600 font-semibold uppercase mb-1">💰 Denda</p>
                                        <p class="text-2xl font-bold text-red-700">Rp {{ number_format($penyewaan->denda, 0, ',', '.') }}</p>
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
                                <form action="{{ route('petugas.videobooth.approve', $penyewaan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                        ✓ Setujui
                                    </button>
                                </form>
                                <button onclick="showRejectModal()" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                    ✗ Tolak
                                </button>
                            @elseif($penyewaan->isApproved())
                                <form action="{{ route('petugas.videobooth.take', $penyewaan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                        📦 Tandai Diambil
                                    </button>
                                </form>
                            @elseif($penyewaan->isActive())
                                <button onclick="showReturnModal()" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                    ✓ Tandai Dikembalikan
                                </button>
                            @endif

                            <a href="{{ route('petugas.videobooth.index') }}" class="block text-center bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- REJECT MODAL -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-96">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tolak Permintaan</h3>
            <form action="{{ route('petugas.videobooth.reject', $penyewaan->id) }}" method="POST">
                @csrf
                <textarea name="alasan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-4" rows="3" placeholder="Alasan penolakan..."></textarea>
                <div class="flex gap-3">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 rounded-lg">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded-lg">
                        Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RETURN MODAL -->
    <div id="returnModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-96">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tandai Dikembalikan</h3>
            <form action="{{ route('petugas.videobooth.return', $penyewaan->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Kondisi</label>
                    <select name="kondisi" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>
                <textarea name="catatan" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-4" rows="2" placeholder="Catatan kondisi..."></textarea>
                <div>
                    <label class="block text-sm font-semibold mb-2">Denda (jika ada)</label>
                    <input type="number" name="denda" min="0" step="1000" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-4">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeReturnModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 rounded-lg">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectModal() {
            document.getElementById('rejectModal').classList.remove('hidden');
        }
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }
        function showReturnModal() {
            document.getElementById('returnModal').classList.remove('hidden');
        }
        function closeReturnModal() {
            document.getElementById('returnModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
