<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Penyewaan VideoBooth Saya') }}
            </h2>
            <a href="{{ route('user.videobooth.index') }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                + Sewa VideoBooth Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if($rentals->isEmpty())
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-gray-500 text-lg mb-4">Anda belum memiliki penyewaan VideoBooth</p>
                    <a href="{{ route('user.videobooth.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        Mulai Sewa Sekarang
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($rentals as $rental)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                            <div class="p-6">
                                <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 items-start">
                                    <!-- ITEM INFO -->
                                    <div class="lg:col-span-2">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">
                                            {{ $rental->videobooth->nama ?? 'VideoBooth' }}
                                        </h3>
                                        <div class="space-y-1 text-sm text-gray-600">
                                            <p><span class="font-semibold">Merk:</span> {{ $rental->videobooth->merk ?? 'N/A' }}</p>
                                            <p><span class="font-semibold">Jumlah:</span> {{ $rental->jumlah }} unit</p>
                                            <p><span class="font-semibold">Durasi:</span> {{ $rental->durasi_hari }} hari</p>
                                        </div>
                                    </div>

                                    <!-- STATUS & PRICE -->
                                    <div>
                                        <div class="mb-3">
                                            <span class="px-3 py-1 rounded-full text-sm font-bold
                                                {{ $rental->status_color === 'yellow' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $rental->status_color === 'blue' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $rental->status_color === 'green' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $rental->status_color === 'orange' ? 'bg-orange-100 text-orange-800' : '' }}
                                                {{ $rental->status_color === 'red' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ $rental->status_color === 'gray' ? 'bg-gray-100 text-gray-800' : '' }}
                                            ">
                                                {{ $rental->status_label }}
                                            </span>
                                        </div>
                                        <p class="text-xl font-bold text-blue-600">
                                            Rp {{ number_format($rental->total_amount, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <!-- DATES -->
                                    <div class="text-sm space-y-1">
                                        <p class="text-gray-600">
                                            <span class="font-semibold">Sewa:</span> {{ $rental->tanggal_sewa->format('d M Y') }}
                                        </p>
                                        <p class="text-gray-600">
                                            <span class="font-semibold">Kembali:</span> {{ $rental->tanggal_kembali->format('d M Y') }}
                                        </p>
                                        @if($rental->isOverdue())
                                            <p class="text-red-600 font-semibold">⚠️ Sudah Terlambat</p>
                                        @elseif(!$rental->isReturned() && !$rental->isCancelled())
                                            <p class="text-green-600 text-sm">
                                                {{ $rental->days_remaining }} hari lagi
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <!-- ACTIONS -->
                                <div class="mt-4 flex gap-2 border-t border-gray-200 pt-4">
                                    <a href="{{ route('user.videobooth.detail', $rental->id) }}" 
                                       class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                        Lihat Detail
                                    </a>
                                    @if($rental->isPending())
                                        <form action="{{ route('user.videobooth.cancel', $rental->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin membatalkan?');">
                                            @csrf
                                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
