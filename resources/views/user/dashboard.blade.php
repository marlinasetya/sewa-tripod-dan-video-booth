<x-app-layout>
<div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-pink-100 py-10 px-6">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="mb-12 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-pink-500">
                    Dashboard User
                </h1>
                <p class="text-gray-500 mt-2 text-base md:text-lg">
                    Kelola penyewaan tripod dengan mudah
                </p>
            </div>

            <div class="bg-white p-4 rounded-3xl shadow-md border border-pink-100 w-fit">
                <img src="https://cdn-icons-png.flaticon.com/512/2920/2920244.png" class="w-20 md:w-24">
            </div>

        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 mb-12">

            <div class="bg-pink-100 text-pink-600 p-6 rounded-3xl shadow-md hover:shadow-lg transition">
                <p class="text-sm opacity-70">Tripod Tersedia</p>
                <p class="text-3xl md:text-4xl font-bold mt-2">
                    {{ $tripods->where('stok', '>', 0)->count() }}
                </p>
            </div>

            <div class="bg-rose-100 text-rose-500 p-6 rounded-3xl shadow-md hover:shadow-lg transition">
                <p class="text-sm opacity-70">Sedang Dipinjam</p>
                <p class="text-3xl md:text-4xl font-bold mt-2">
                    {{ $peminjamans->count() }}
                </p>
            </div>

            <a href="{{ route('user.peminjaman.index') }}" class="block bg-pink-200 text-pink-700 p-6 rounded-3xl shadow-md hover:shadow-lg transition cursor-pointer hover:scale-105">
                <p class="text-sm opacity-70">Total Peminjaman</p>
                <p class="text-3xl md:text-4xl font-bold mt-2">
                    {{ $peminjamans->count() }}
                </p>
            </a>

        </div>

        <!-- PEMINJAMAN AKTIF -->
        @if($peminjamans->count() > 0)
            <div class="bg-white rounded-3xl shadow-xl p-6 md:p-8 border border-pink-100 mb-8">

                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl md:text-2xl font-bold text-pink-500">
                        Sedang Dipinjam
                    </h2>
                    <a href="{{ route('user.peminjaman.index') }}" class="text-pink-600 hover:text-pink-700 font-semibold text-sm">
                        Lihat Semua →
                    </a>
                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full text-sm">

                        <thead>
                            <tr class="bg-gradient-to-r from-pink-100 to-pink-200 text-pink-700">
                                <th class="px-6 py-4 text-left font-semibold">Tripod</th>
                                <th class="px-6 py-4 text-left font-semibold">Tanggal Pinjam</th>
                                <th class="px-6 py-4 text-left font-semibold">Status</th>
                                <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">

                            @foreach($peminjamans as $item)

                            <tr class="hover:bg-pink-50 transition">

                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        @php
                                            $tripod = \App\Models\Tripod::find($item->item_id);
                                        @endphp
                                        @if($tripod)
                                            <div class="bg-pink-50 p-2 rounded-xl border border-pink-100">
                                                @if($tripod->gambar)
                                                    <img src="{{ asset('storage/'.$tripod->gambar) }}" class="w-12 h-12 object-contain">
                                                @else
                                                    <img src="https://cdn-icons-png.flaticon.com/512/2920/2920244.png" class="w-12 h-12 object-contain">
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-700">{{ $tripod->nama_tripod }}</p>
                                                <p class="text-xs text-gray-500">{{ $tripod->merk }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-6 py-5 text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                </td>

                                <td class="px-6 py-5">
                                    <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-semibold">
                                        Dipinjam
                                    </span>
                                </td>

                                <td class="px-6 py-5">
                                    <form action="{{ route('user.peminjaman.kembalikan', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                            onclick="return confirm('Yakin ingin mengembalikan tripod ini?')"
                                            class="text-white bg-pink-500 px-3 py-1 rounded-lg hover:bg-pink-600 transition font-semibold text-xs">
                                            Kembalikan
                                        </button>
                                    </form>
                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        @endif

        <!-- TABEL TRIPOD TERSEDIA -->
        <div class="bg-white rounded-3xl shadow-xl p-6 md:p-8 border border-pink-100">

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl md:text-2xl font-bold text-pink-500">
                    Daftar Tripod Tersedia
                </h2>
                <a href="{{ route('user.tripod.index') }}" class="text-pink-600 hover:text-pink-700 font-semibold text-sm">
                    Lihat Semua →
                </a>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead>
                        <tr class="bg-gradient-to-r from-pink-100 to-pink-200 text-pink-700">
                            <th class="px-6 py-4 text-left font-semibold">No</th>
                            <th class="px-6 py-4 text-left font-semibold">Gambar</th>
                            <th class="px-6 py-4 text-left font-semibold">Merk</th>
                            <th class="px-6 py-4 text-left font-semibold">Harga</th>
                            <th class="px-6 py-4 text-left font-semibold">Stok</th>
                            <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @forelse($tripods->where('stok', '>', 0) as $item)

                        <tr class="hover:bg-pink-50 hover:scale-[1.01] transition duration-300">

                            <td class="px-6 py-5 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-5">
                                <div class="bg-pink-50 p-3 rounded-2xl border border-pink-100 w-fit shadow-sm">
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/'.$item->gambar) }}" class="w-16 h-16 object-contain">
                                    @else
                                        <img src="https://cdn-icons-png.flaticon.com/512/2920/2920244.png" class="w-16 h-16 object-contain">
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-5 text-gray-700 font-semibold">
                                {{ $item->merk }}
                            </td>

                            <td class="px-6 py-5 text-pink-600 font-bold">
                                Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                                <span class="text-gray-400 text-xs font-normal">/hari</span>
                            </td>

                            <td class="px-6 py-5 text-gray-700 font-semibold">
                                {{ $item->stok }} unit
                            </td>

                            <td class="px-6 py-5">
                                <form action="{{ route('user.tripod.sewa', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-gradient-to-r from-pink-400 to-pink-500 text-white px-5 py-2 rounded-xl hover:scale-105 hover:shadow-md transition text-sm font-semibold">
                                        Sewa
                                    </button>
                                </form>
                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-gray-400">
                                Semua tripod sedang disewa
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>
</x-app-layout>