<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-pink-100 py-10 px-6">

        <div class="max-w-7xl mx-auto">

            <!-- HEADER -->
            <div class="mb-12">
                <h1 class="text-3xl md:text-4xl font-bold text-pink-500">
                    Daftar Tripod Tersedia
                </h1>
                <p class="text-gray-600 mt-2 text-base md:text-lg">
                    Pilih tripod dan sewa sekarang
                </p>
            </div>

            <!-- GRID TRIPOD -->
            @if($tripods->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($tripods as $tripod)
                        <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                            
                            <!-- GAMBAR -->
                            <div class="relative bg-gradient-to-br from-pink-100 to-rose-100 p-6 h-48 flex items-center justify-center">
                                @if($tripod->gambar)
                                    <img src="{{ asset('storage/'.$tripod->gambar) }}" alt="{{ $tripod->merk }}" class="w-full h-full object-contain">
                                @else
                                    <img src="https://cdn-icons-png.flaticon.com/512/2920/2920244.png" alt="Tripod" class="w-32 h-32 object-contain">
                                @endif
                                
                                <!-- STATUS BADGE -->
                                @if($tripod->stok > 0)
                                    <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-md">
                                        Tersedia
                                    </div>
                                @else
                                    <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-md">
                                        Habis
                                    </div>
                                @endif
                            </div>

                            <!-- INFO -->
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">
                                    {{ $tripod->nama_tripod }}
                                </h3>
                                
                                <p class="text-gray-600 text-sm mb-4">
                                    <span class="font-semibold">Merk:</span> {{ $tripod->merk }}
                                </p>

                                @if($tripod->deskripsi)
                                    <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                                        {{ $tripod->deskripsi }}
                                    </p>
                                @endif

                                <!-- STATS -->
                                <div class="grid grid-cols-2 gap-4 mb-6 py-4 border-t border-b border-pink-100">
                                    <div>
                                        <p class="text-gray-500 text-xs font-semibold">Harga/Hari</p>
                                        <p class="text-pink-600 font-bold text-lg">
                                            Rp {{ number_format($tripod->harga_sewa, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-xs font-semibold">Stok</p>
                                        <p class="text-pink-600 font-bold text-lg">
                                            {{ $tripod->stok }}
                                        </p>
                                    </div>
                                </div>

                                <!-- BUTTON -->
                                @if($tripod->stok > 0)
                                    <form action="{{ route('user.tripod.sewa', $tripod->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full bg-gradient-to-r from-pink-400 to-pink-500 text-white px-6 py-3 rounded-xl hover:shadow-lg hover:scale-105 transition font-semibold duration-300">
                                            Sewa Sekarang
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full bg-gray-300 text-gray-500 px-6 py-3 rounded-xl font-semibold cursor-not-allowed">
                                        Stok Habis
                                    </button>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl shadow-lg p-12 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/2820/2820506.png" class="w-20 h-20 mx-auto mb-4 opacity-50">
                    <p class="text-gray-500 text-lg font-semibold">
                        Belum ada tripod tersedia saat ini
                    </p>
                </div>
            @endif

        </div>

    </div>
</x-app-layout>