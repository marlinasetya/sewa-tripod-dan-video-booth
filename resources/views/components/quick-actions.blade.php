@props(['peminjaman'])

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
        <h3 class="text-lg font-bold text-white">⚡ Aksi Cepat</h3>
    </div>

    <div class="p-6 space-y-3">
        <!-- Status Current -->
        <div class="bg-blue-50 p-4 rounded-lg mb-4">
            <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Status Saat Ini</p>
            <p class="text-xl font-bold text-blue-900">
                {{ $peminjaman->status_label }}
            </p>
        </div>

        <!-- Action Buttons based on Status -->
        @if($peminjaman->status_detail === 'baru')
            <!-- CONFIRM BORROWING FORM -->
            <form action="{{ route('petugas.peminjaman.confirm', $peminjaman->id) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        📅 Tanggal Kembali Estimasi (WAJIB)
                    </label>
                    <input type="date" name="tanggal_kembali_estimasi" 
                           value="{{ old('tanggal_kembali_estimasi', $peminjaman->tanggal_kembali_estimasi?->format('Y-m-d')) }}"
                           required min="{{ now()->addDay()->format('Y-m-d') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('tanggal_kembali_estimasi')
                        <span class="text-red-600 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        📝 Catatan (Opsional)
                    </label>
                    <textarea name="catatan" rows="2" placeholder="Catatan tambahan untuk peminjaman ini..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('catatan', $peminjaman->catatan) }}</textarea>
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-lg transition">
                    ✅ Konfirmasi Peminjaman
                </button>
            </form>

        @elseif($peminjaman->status_detail === 'dikonfirmasi')
            <!-- MARK AS TAKEN -->
            <form action="{{ route('petugas.peminjaman.take', $peminjaman->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 rounded-lg transition mb-2">
                    📦 Tandai Sudah Diambil
                </button>
            </form>

        @elseif($peminjaman->status_detail === 'diambil')
            <!-- RETURN FORM -->
            <form action="{{ route('petugas.peminjaman.return', $peminjaman->id) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Kondisi Pengembalian
                    </label>
                    <select name="kondisi" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="baik">✅ Baik</option>
                        <option value="rusak">⚠️ Rusak</option>
                        <option value="hilang">❌ Hilang</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Catatan Pengembalian
                    </label>
                    <textarea name="catatan_pengembalian" rows="2" placeholder="Deskripsi kondisi item..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        💰 Denda (Opsional, Rp)
                    </label>
                    <input type="number" name="denda" placeholder="0" min="0" step="1000"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition">
                    🔄 Konfirmasi Pengembalian
                </button>
            </form>

        @else
            <!-- GENERIC ACTIONS -->
            @if($peminjaman->status !== 'dikembalikan')
                <div class="space-y-2">
                    <button onclick="openModal('damagedModal')" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 rounded-lg transition">
                        ⚠️ Tandai Rusak
                    </button>
                    <button onclick="openModal('lostModal')" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded-lg transition">
                        ❌ Tandai Hilang
                    </button>
                </div>
            @endif
        @endif

        <!-- ALTERNATIVE: Direct Note -->
        @if($peminjaman->status !== 'dikembalikan')
            <hr class="my-3">
            <form action="{{ route('petugas.peminjaman.note', $peminjaman->id) }}" method="POST" class="space-y-2">
                @csrf
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    📝 Tambah Catatan
                </label>
                <textarea name="catatan" rows="2" placeholder="Catatan tambahan..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                <button type="submit" class="w-full bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 rounded-lg transition text-sm">
                    ✏️ Simpan Catatan
                </button>
            </form>
        @endif
    </div>
</div>

<script>
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.showModal();
        }
    }
</script>
