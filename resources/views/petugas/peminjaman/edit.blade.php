<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Penyewaan') }}
            </h2>
            <a href="{{ route('petugas.peminjaman.show', $peminjaman->id) }}" class="text-blue-600 hover:text-blue-900">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if($peminjaman->status !== 'dipinjam')
                <div class="mb-4 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded">
                    ⚠️ Penyewaan ini sudah {{ $peminjaman->status }}. Hanya penyewaan yang sedang dipinjam yang bisa diedit.
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('petugas.peminjaman.update', $peminjaman->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- User Selection -->
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih User <span class="text-red-500">*</span>
                            </label>
                            <select name="user_id" id="user_id" {{ $peminjaman->status !== 'dipinjam' ? 'disabled' : '' }} required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $peminjaman->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tripod Selection -->
                        <div>
                            <label for="item_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih Tripod <span class="text-red-500">*</span>
                            </label>
                            <select name="item_id" id="item_id" {{ $peminjaman->status !== 'dipinjam' ? 'disabled' : '' }} onchange="updateStok()" required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                @foreach($tripods as $tripod)
                                    <option value="{{ $tripod->id }}" 
                                            data-stok="{{ $tripod->stok }}"
                                            data-harga="{{ $tripod->harga_sewa }}"
                                            {{ $peminjaman->item_id == $tripod->id ? 'selected' : '' }}>
                                        {{ $tripod->nama_tripod }} ({{ $tripod->merk }}) - Stok: {{ $tripod->stok }}
                                    </option>
                                @endforeach
                            </select>
                            @error('item_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Stok Info -->
                        <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <p class="text-sm text-blue-700">
                                <strong>Stok Tersedia:</strong> <span id="stok-tersedia">-</span> unit
                            </p>
                            <p class="text-sm text-blue-700">
                                <strong>Harga/Hari:</strong> <span id="harga-sewa">-</span>
                            </p>
                        </div>

                        <!-- Quantity & Date -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-2">
                                    Jumlah <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="jumlah" id="jumlah" min="1" 
                                       value="{{ $peminjaman->jumlah }}" 
                                       {{ $peminjaman->status !== 'dipinjam' ? 'disabled' : '' }} required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                @error('jumlah')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Pinjam <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" 
                                       value="{{ $peminjaman->tanggal_pinjam->format('Y-m-d') }}" 
                                       {{ $peminjaman->status !== 'dipinjam' ? 'disabled' : '' }} required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                @error('tanggal_pinjam')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="p-4 bg-gray-100 rounded-lg">
                            <p class="text-sm font-semibold text-gray-700">
                                Status: <span class="px-2 py-1 rounded bg-{{ $peminjaman->status === 'dipinjam' ? 'yellow' : 'green' }}-100 text-{{ $peminjaman->status === 'dipinjam' ? 'yellow' : 'green' }}-800">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            </p>
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-center gap-4">
                            @if($peminjaman->status === 'dipinjam')
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                                    💾 Simpan Perubahan
                                </button>
                                <form action="{{ route('petugas.peminjaman.destroy', $peminjaman->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus penyewaan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            @else
                                <button type="button" disabled class="bg-gray-400 text-white font-bold py-2 px-6 rounded-lg cursor-not-allowed">
                                    Tidak Bisa Diedit
                                </button>
                            @endif
                            <a href="{{ route('petugas.peminjaman.show', $peminjaman->id) }}" 
                               class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-6 rounded-lg transition">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

    <script>
        function updateStok() {
            const select = document.getElementById('item_id');
            const option = select.options[select.selectedIndex];
            const stok = option.getAttribute('data-stok');
            const harga = option.getAttribute('data-harga');
            
            document.getElementById('stok-tersedia').textContent = stok || '-';
            document.getElementById('harga-sewa').textContent = harga ? 'Rp ' + parseInt(harga).toLocaleString('id-ID') : '-';
        }
        
        window.addEventListener('DOMContentLoaded', updateStok);
    </script>
</x-app-layout>
