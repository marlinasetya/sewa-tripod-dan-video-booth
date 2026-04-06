<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Sewa VideoBooth') }}
            </h2>
            <a href="{{ route('user.videobooth.my-rentals') }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                📋 Penyewaan Saya
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($videobooths->isEmpty())
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-gray-500 text-lg">Tidak ada VideoBooth tersedia saat ini</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($videobooths as $booth)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                            @if($booth->gambar)
                                <div class="h-48 bg-gray-200 flex items-center justify-center">
                                    <img src="{{ asset('storage/' . $booth->gambar) }}" alt="{{ $booth->nama }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                                    <span class="text-6xl">📹</span>
                                </div>
                            @endif

                            <div class="p-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    {{ $booth->nama }}
                                </h3>
                                
                                <p class="text-sm text-gray-600 mb-2">
                                    <span class="font-semibold">Merk:</span> {{ $booth->merk ?? 'N/A' }}
                                </p>

                                <div class="grid grid-cols-2 gap-2 mb-4">
                                    <div class="bg-blue-50 p-3 rounded">
                                        <p class="text-xs text-blue-600 font-semibold">Stok</p>
                                        <p class="text-xl font-bold text-blue-900">{{ $booth->stok }}</p>
                                    </div>
                                    <div class="bg-green-50 p-3 rounded">
                                        <p class="text-xs text-green-600 font-semibold">Harga/Hari</p>
                                        <p class="text-lg font-bold text-green-900">
                                            Rp {{ number_format($booth->harga, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                @if($booth->deskripsi)
                                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                                        {{ $booth->deskripsi }}
                                    </p>
                                @endif

                                <a href="{{ route('user.videobooth.create', $booth->id) }}" 
                                   class="w-full inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                    Sewa Sekarang
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
