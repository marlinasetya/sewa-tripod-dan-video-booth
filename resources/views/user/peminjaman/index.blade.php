<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-pink-100 py-10 px-6">

        <div class="max-w-7xl mx-auto">

            <!-- HEADER -->
            <div class="mb-12 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-pink-500">
                        Riwayat Peminjaman
                    </h1>
                    <p class="text-gray-600 mt-2 text-base md:text-lg">
                        Kelola tripod yang dipinjam
                    </p>
                </div>

                <div class="bg-white p-4 rounded-3xl shadow-md border border-pink-100 w-fit">
                    <img src="https://cdn-icons-png.flaticon.com/512/3143/3143615.png" class="w-20 md:w-24">
                </div>

            </div>

            <!-- TAB FILTER -->
            <div class="flex gap-2 mb-8 flex-wrap">
                <a href="{{ route('user.peminjaman.index') }}" 
                   class="px-6 py-3 rounded-2xl font-semibold transition {{ request('status') == '' || request('status') == 'Dipinjam' ? 'bg-pink-500 text-white shadow-lg' : 'bg-white text-gray-700 border border-pink-100 hover:bg-pink-50' }}">
                    Dipinjam Sekarang
                </a>
                <a href="{{ route('user.peminjaman.index', ['status' => 'Dikembalikan']) }}" 
                   class="px-6 py-3 rounded-2xl font-semibold transition {{ request('status') == 'Dikembalikan' ? 'bg-pink-500 text-white shadow-lg' : 'bg-white text-gray-700 border border-pink-100 hover:bg-pink-50' }}">
                    Sudah Dikembalikan
                </a>
            </div>

            <!-- TABEL PEMINJAMAN -->
            @if($peminjamans->count() > 0)
                <div class="bg-white rounded-3xl shadow-xl p-6 md:p-8 border border-pink-100 overflow-hidden">

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">

                            <thead>
                                <tr class="bg-gradient-to-r from-pink-100 to-pink-200 text-pink-700">
                                    <th class="px-6 py-4 text-left font-semibold">No</th>
                                    <th class="px-6 py-4 text-left font-semibold">Tripod</th>
                                    <th class="px-6 py-4 text-left font-semibold">Tanggal Pinjam</th>
                                    <th class="px-6 py-4 text-left font-semibold">Tanggal Kembali</th>
                                    <th class="px-6 py-4 text-left font-semibold">Status</th>
                                    <th class="px-6 py-4 text-left font-semibold">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">

                                @forelse($peminjamans as $item)

                                <tr class="hover:bg-pink-50 transition">

                                    <td class="px-6 py-5 text-gray-500 font-semibold">
                                        {{ $loop->iteration }}
                                    </td>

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
                                            @else
                                                <p class="text-gray-400">Item tidak ditemukan</p>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-6 py-5 text-gray-600">
                                        {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-5 text-gray-600">
                                        @if($item->tanggal_kembali)
                                            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        @if($item->status == 'dipinjam')
                                            <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-semibold">
                                                Dipinjam
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                                                Dikembalikan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        @if($item->status == 'dipinjam')
                                            <form action="{{ route('user.peminjaman.kembalikan', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" 
                                                    onclick="return confirm('Yakin ingin mengembalikan tripod ini?')"
                                                    class="text-white bg-pink-500 px-4 py-2 rounded-lg hover:bg-pink-600 transition font-semibold text-sm">
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-sm italic">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                                @empty

                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <img src="https://cdn-icons-png.flaticon.com/512/2820/2820506.png" class="w-16 h-16 mx-auto mb-4 opacity-30">
                                        <p class="text-gray-400 font-semibold">
                                            Belum ada peminjaman
                                        </p>
                                    </td>
                                </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>

                <!-- PAGINATION -->
                @if($peminjamans->hasPages())
                    <div class="mt-8">
                        {{ $peminjamans->links() }}
                    </div>
                @endif

            @else

                <div class="bg-white rounded-3xl shadow-xl p-12 border border-pink-100 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/2820/2820506.png" class="w-20 h-20 mx-auto mb-6 opacity-40">
                    <h3 class="text-lg font-semibold text-gray-600 mb-2">Belum Ada Peminjaman</h3>
                    <p class="text-gray-500 mb-6">Mulai sewa tripod untuk memulai</p>
                    <a href="{{ route('user.tripod.index') }}" class="inline-block bg-gradient-to-r from-pink-400 to-pink-500 text-white px-8 py-3 rounded-2xl hover:shadow-lg transition font-semibold">
                        Lihat Tripod Tersedia
                    </a>
                </div>

            @endif

        </div>

    </div>
</x-app-layout>
