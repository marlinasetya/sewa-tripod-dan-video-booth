<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($penyewaan) ? __('Edit Penyewaan') : __('Tambah Penyewaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ isset($penyewaan) ? route('admin.penyewaan.update', $penyewaan) : route('admin.penyewaan.store') }}" class="space-y-6">
                        @csrf
                        @if(isset($penyewaan))
                            @method('PUT')
                        @endif

                        <!-- User atau Nama Penyewa -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pilih User (Opsional)</label>
                            <select name="user_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Pelanggan Baru --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (isset($penyewaan) && $penyewaan->user_id === $user->id) || old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Nama Penyewa -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Penyewa *</label>
                            <input type="text" name="nama_penyewa" value="{{ isset($penyewaan) ? $penyewaan->nama_penyewa : old('nama_penyewa') }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('nama_penyewa')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- No HP -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">No HP *</label>
                            <input type="text" name="no_hp" value="{{ isset($penyewaan) ? $penyewaan->no_hp : old('no_hp') }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('no_hp')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Item Type & Selection -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pilih Tripod *</label>
                                <select name="tripod_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Tidak ada --</option>
                                    @foreach($tripods as $tripod)
                                        <option value="{{ $tripod->id }}" {{ (isset($penyewaan) && $penyewaan->tripod_id === $tripod->id) || old('tripod_id') == $tripod->id ? 'selected' : '' }}>
                                            {{ $tripod->nama }} (Stok: {{ $tripod->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('tripod_id')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pilih Video Booth *</label>
                                <select name="videobooth_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Tidak ada --</option>
                                    @foreach($videobooths as $videobooth)
                                        <option value="{{ $videobooth->id }}" {{ (isset($penyewaan) && $penyewaan->videobooth_id === $videobooth->id) || old('videobooth_id') == $videobooth->id ? 'selected' : '' }}>
                                            {{ $videobooth->nama }} (Stok: {{ $videobooth->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('videobooth_id')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Jumlah -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah *</label>
                            <input type="number" name="jumlah" value="{{ isset($penyewaan) ? $penyewaan->jumlah : old('jumlah', 1) }}" min="1" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('jumlah')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tanggal Sewa & Kembali -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Sewa *</label>
                                <input type="date" name="tanggal_sewa" 
                                    value="{{ isset($penyewaan) ? $penyewaan->tanggal_sewa->format('Y-m-d') : old('tanggal_sewa') }}" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                @error('tanggal_sewa')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Kembali *</label>
                                <input type="date" name="tanggal_kembali" 
                                    value="{{ isset($penyewaan) ? $penyewaan->tanggal_kembali->format('Y-m-d') : old('tanggal_kembali') }}" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                @error('tanggal_kembali')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Total Harga & Denda -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Total Harga (Rp) *</label>
                                <input type="number" name="total_harga" step="0.01" 
                                    value="{{ isset($penyewaan) ? $penyewaan->total_harga : old('total_harga', 0) }}" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                @error('total_harga')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Denda (Rp)</label>
                                <input type="number" name="denda" step="0.01" 
                                    value="{{ isset($penyewaan) ? $penyewaan->denda : old('denda', 0) }}"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                @error('denda')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="pending" {{ (isset($penyewaan) && $penyewaan->status === 'pending') || old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ (isset($penyewaan) && $penyewaan->status === 'approved') || old('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="active" {{ (isset($penyewaan) && $penyewaan->status === 'active') || old('status') === 'active' ? 'selected' : '' }}>Sedang Disewa</option>
                                <option value="returned" {{ (isset($penyewaan) && $penyewaan->status === 'returned') || old('status') === 'returned' ? 'selected' : '' }}>Dikembalikan (Baik)</option>
                                <option value="returned_rusak" {{ (isset($penyewaan) && $penyewaan->status === 'returned_rusak') || old('status') === 'returned_rusak' ? 'selected' : '' }}>Dikembalikan (Rusak)</option>
                                <option value="returned_hilang" {{ (isset($penyewaan) && $penyewaan->status === 'returned_hilang') || old('status') === 'returned_hilang' ? 'selected' : '' }}>Dikembalikan (Hilang)</option>
                                <option value="cancelled" {{ (isset($penyewaan) && $penyewaan->status === 'cancelled') || old('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                <option value="rejected" {{ (isset($penyewaan) && $penyewaan->status === 'rejected') || old('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            @error('status')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Kondisi Kembali -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kondisi Kembali</label>
                            <select name="kondisi_kembali" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">-- Pilih --</option>
                                <option value="baik" {{ (isset($penyewaan) && $penyewaan->kondisi_kembali === 'baik') || old('kondisi_kembali') === 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak" {{ (isset($penyewaan) && $penyewaan->kondisi_kembali === 'rusak') || old('kondisi_kembali') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="hilang" {{ (isset($penyewaan) && $penyewaan->kondisi_kembali === 'hilang') || old('kondisi_kembali') === 'hilang' ? 'selected' : '' }}>Hilang</option>
                            </select>
                            @error('kondisi_kembali')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catatan</label>
                            <textarea name="notes" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ isset($penyewaan) ? $penyewaan->notes : old('notes') }}</textarea>
                            @error('notes')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Catatan Kembali -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catatan Kembali</label>
                            <textarea name="catatan_kembali" rows="2" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ isset($penyewaan) ? $penyewaan->catatan_kembali : old('catatan_kembali') }}</textarea>
                            @error('catatan_kembali')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                {{ isset($penyewaan) ? 'Perbarui' : 'Simpan' }}
                            </button>
                            <a href="{{ route('admin.penyewaan.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
