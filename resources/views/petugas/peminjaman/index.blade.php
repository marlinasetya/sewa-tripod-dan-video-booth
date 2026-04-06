<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data Penyewaan') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('petugas.peminjaman.laporan') }}" class="text-purple-600 hover:text-purple-900 font-semibold">
                    📊 Laporan
                </a>
                <a href="{{ route('petugas.dashboard') }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                    ← Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <!-- QUICK ACTION BUTTON -->
            <div class="mb-6">
                <a href="{{ route('petugas.peminjaman.create') }}" 
                   class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition">
                    ➕ Tambah Penyewaan Baru
                </a>
            </div>

            <!-- FILTERS -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('petugas.peminjaman.index') }}" class="flex gap-4 flex-wrap">
                        
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Cari Nama User
                            </label>
                            <input type="text" name="search" placeholder="Ketik nama..." 
                                   value="{{ $search }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>

                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Filter Status
                            </label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="">Semua Status</option>
                                <option value="dipinjam" {{ $status === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="dikembalikan" {{ $status === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                                🔍 Filter
                            </button>
                            <a href="{{ route('petugas.peminjaman.index') }}" 
                               class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg transition">
                                Reset
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <!-- TABLE -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    @if($peminjamans->count() > 0)

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item Dipinjam</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Kembali</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($peminjamans as $peminjaman)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $loop->iteration + ($peminjamans->currentPage() - 1) * $peminjamans->perPage() }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="font-semibold">{{ $peminjaman->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $peminjaman->user->email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @php
                                                    $item = null;
                                                    $itemName = '';
                                                    if($peminjaman->item_type === \App\Models\Tripod::class) {
                                                        $item = \App\Models\Tripod::find($peminjaman->item_id);
                                                        $itemName = $item ? $item->nama_tripod : 'Tripod Terhapus';
                                                    }
                                                @endphp
                                                <div class="font-semibold text-gray-900">{{ $itemName }}</div>
                                                <div class="text-xs text-gray-500">
                                                    @if($item)
                                                        {{ $item->merk ?? 'N/A' }}
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                                {{ $peminjaman->jumlah }} unit
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @if($peminjaman->tanggal_kembali)
                                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}
                                                @else
                                                    <span class="text-gray-400 italic">-</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($peminjaman->status === 'dipinjam')
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Dipinjam
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Dikembalikan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                <a href="{{ route('petugas.peminjaman.show', $peminjaman->id) }}" 
                                                   class="text-blue-600 hover:text-blue-900 font-semibold">
                                                    👁️ Detail
                                                </a>
                                                
                                                @if($peminjaman->status === 'dipinjam')
                                                    <a href="{{ route('petugas.peminjaman.edit', $peminjaman->id) }}" 
                                                       class="text-yellow-600 hover:text-yellow-900 font-semibold">
                                                        ✏️ Edit
                                                    </a>
                                                    
                                                    <form action="{{ route('petugas.peminjaman.konfirmasi-kembali', $peminjaman->id) }}" 
                                                          method="POST" 
                                                          class="inline"
                                                          onsubmit="return confirm('Konfirmasi pengembalian item?');">
                                                        @csrf
                                                        <button type="submit" class="text-green-600 hover:text-green-900 font-semibold">
                                                            ✓ Kembalikan
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINATION -->
                        <div class="mt-6">
                            {{ $peminjamans->links() }}
                        </div>

                    @else

                        <div class="text-center py-12">
                            <p class="text-gray-500 text-lg">Tidak ada data penyewaan</p>
                        </div>

                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
