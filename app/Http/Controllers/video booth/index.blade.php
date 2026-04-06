<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-black">
            🌸 Data Video Booth 360°
        </h2>
    </x-slot>

    <div class="min-h-screen p-10 bg-gradient-to-br from-pink-200 via-pink-100 to-pink-300">
        <div class="max-w-7xl mx-auto bg-white p-8 rounded-2xl shadow-lg">

            <!-- Tombol Tambah -->
            <div class="mb-6">
                <a href="{{ route('admin.videobooth.create') }}"
                   class="bg-pink-400 text-white px-4 py-2 rounded font-bold hover:bg-pink-500">
                    + Tambah Video Booth
                </a>
            </div>

            <!-- Tabel Data Video Booth -->
            <div class="overflow-x-auto">
                <table class="w-full table-auto border-collapse border border-gray-200">
                    <thead class="bg-pink-200 text-black">
                        <tr>
                            <th class="px-4 py-2">No</th>
                            <th class="px-4 py-2">Gambar</th>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Merk</th>
                            <th class="px-4 py-2">Harga</th>
                            <th class="px-4 py-2">Stok</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $videobooth)
                            <tr class="text-center border-b border-gray-100 hover:bg-pink-50">
                                <td class="px-4 py-2 font-bold">{{ $index + 1 }}</td>
                                <td class="px-4 py-2">
                                    @if($videobooth->gambar)
                                        <img src="{{ asset('storage/'.$videobooth->gambar) }}" 
                                             class="w-20 h-20 object-cover rounded">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-2 font-bold">{{ $videobooth->nama }}</td>
                                <td class="px-4 py-2">{{ $videobooth->merk }}</td>
                                <td class="px-4 py-2 font-bold">Rp {{ number_format($videobooth->harga,0,',','.') }}</td>
                                <td class="px-4 py-2">{{ $videobooth->stok }}</td>
                                <td class="px-4 py-2">

                                    <!-- Tombol Edit -->
                                    <a href="{{ route('admin.videobooth.edit', $videobooth->id) }}"
                                       class="bg-yellow-400 px-3 py-1 rounded font-bold text-black hover:bg-yellow-500 mr-2">
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('admin.videobooth.destroy', $videobooth->id) }}" 
                                          method="POST" class="inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-400 px-3 py-1 rounded font-bold text-black hover:bg-red-500">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-gray-500">Belum ada data Video Booth</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>