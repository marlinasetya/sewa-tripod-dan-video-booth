<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Form Sewa: ' . $videobooth->nama) }}
            </h2>
            <a href="{{ route('user.videobooth.index') }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                
                <!-- ITEM INFO -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">📹 Detail VideoBooth</h3>
                </div>
                <div class="p-6 border-b border-gray-200">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Nama</p>
                            <p class="text-lg font-bold text-gray-900">{{ $videobooth->nama }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Merk</p>
                            <p class="text-lg font-bold text-gray-900">{{ $videobooth->merk ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Stok Tersedia</p>
                            <p class="text-2xl font-bold text-green-600">{{ $videobooth->stok }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Harga/Hari</p>
                            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($videobooth->harga, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- FORM SEWA -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white">📋 Form Penyewaan</h3>
                </div>
                <form action="{{ route('user.videobooth.store', $videobooth->id) }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <!-- JUMLAH -->
                    <div>
                        <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Unit <span class="text-red-600">*</span>
                        </label>
                        <input type="number" 
                               name="jumlah" 
                               id="jumlah"
                               min="1" 
                               max="{{ $videobooth->stok }}"
                               value="{{ old('jumlah', 1) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               required
                               @change="updateTotal">

                        @error('jumlah')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TANGGAL SEWA -->
                    <div>
                        <label for="tanggal_sewa" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Sewa <span class="text-red-600">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_sewa" 
                               id="tanggal_sewa"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('tanggal_sewa') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               required
                               @change="updateTotal">

                        @error('tanggal_sewa')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- DURASI -->
                    <div>
                        <label for="durasi_hari" class="block text-sm font-semibold text-gray-700 mb-2">
                            Durasi (Hari) <span class="text-red-600">*</span>
                        </label>
                        <input type="number" 
                               name="durasi_hari" 
                               id="durasi_hari"
                               min="1" 
                               max="30"
                               value="{{ old('durasi_hari', 1) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               required
                               @change="updateTotal">

                        @error('durasi_hari')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TOTAL HARGA (DISPLAY ONLY) -->
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Total Harga Perkiraan</p>
                        <p class="text-3xl font-bold text-blue-600">
                            Rp <span id="total-price">0</span>
                        </p>
                    </div>

                    <!-- CATATAN -->
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                            Catatan Khusus
                        </label>
                        <textarea name="notes" 
                                  id="notes"
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                  placeholder="Misal: kebutuhan khusus, bantuan instalasi, dll">{{ old('notes') }}</textarea>
                    </div>

                    <!-- BUTTONS -->
                    <div class="flex gap-3">
                        <a href="{{ route('user.videobooth.index') }}" 
                           class="flex-1 text-center bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-4 rounded-lg transition">
                            Batal
                        </a>
                        <button type="submit" 
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition">
                            Kirim Permintaan Sewa
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <input type="hidden" id="hargaPerHari" value="{{ $videobooth->harga }}">

    <script>
        const hargaPerHari = parseInt(document.getElementById('hargaPerHari').value);

        function updateTotal() {
            const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
            const durasi = parseInt(document.getElementById('durasi_hari').value) || 0;
            const total = jumlah * durasi * hargaPerHari;
            
            document.getElementById('total-price').textContent = 
                new Intl.NumberFormat('id-ID').format(total);
        }

        // Update on page load
        document.addEventListener('DOMContentLoaded', updateTotal);
        document.getElementById('jumlah').addEventListener('change', updateTotal);
        document.getElementById('durasi_hari').addEventListener('change', updateTotal);
    </script>
</x-app-layout>
