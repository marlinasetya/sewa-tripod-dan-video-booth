<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Manage Penyewaan VideoBooth') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- STATS -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-md p-6 text-white">
                    <p class="text-sm font-semibold opacity-90">Menunggu Approval</p>
                    <p class="text-4xl font-bold">{{ $stats['pending'] }}</p>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-md p-6 text-white">
                    <p class="text-sm font-semibold opacity-90">Disetujui</p>
                    <p class="text-4xl font-bold">{{ $stats['approved'] }}</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-md p-6 text-white">
                    <p class="text-sm font-semibold opacity-90">Aktif</p>
                    <p class="text-4xl font-bold">{{ $stats['active'] }}</p>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-md p-6 text-white">
                    <p class="text-sm font-semibold opacity-90">Dikembalikan</p>
                    <p class="text-4xl font-bold">{{ $stats['returned'] }}</p>
                </div>
                <div class="bg-gradient-to-br from-gray-500 to-gray-600 rounded-lg shadow-md p-6 text-white">
                    <p class="text-sm font-semibold opacity-90">Dibatalkan</p>
                    <p class="text-4xl font-bold">{{ $stats['cancelled'] }}</p>
                </div>
            </div>

            <!-- TABLE -->
            @if($rentals->isEmpty())
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-gray-500">Tidak ada data penyewaan VideoBooth</p>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">Gambar</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">Penyewa</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">VideoBooth</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">Periode</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($rentals as $rental)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-900 font-mono">#{{ $rental->id }}</td>
                                        <td class="px-6 py-4">
                                            @if($rental->videobooth && $rental->videobooth->gambar)
                                                <img src="{{ asset('storage/' . $rental->videobooth->gambar) }}" 
                                                     alt="{{ $rental->videobooth->nama }}" 
                                                     class="h-12 w-12 object-cover rounded-lg">
                                            @else
                                                <div class="h-12 w-12 bg-gray-300 rounded-lg flex items-center justify-center">
                                                    <span class="text-lg">📹</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <p class="font-semibold text-gray-900">{{ $rental->user->name ?? 'Guest' }}</p>
                                            <p class="text-xs text-gray-500">{{ $rental->user->email ?? '' }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                            {{ $rental->videobooth->nama ?? 'N/A' }}<br>
                                            <span class="text-xs text-gray-500">x{{ $rental->jumlah }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $rental->tanggal_sewa->format('d M') }} - {{ $rental->tanggal_kembali->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-bold text-blue-600">
                                            Rp {{ number_format($rental->total_harga, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                                {{ $rental->status_color === 'yellow' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $rental->status_color === 'blue' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $rental->status_color === 'green' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $rental->status_color === 'orange' ? 'bg-orange-100 text-orange-800' : '' }}
                                                {{ $rental->status_color === 'red' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ $rental->status_color === 'gray' ? 'bg-gray-100 text-gray-800' : '' }}
                                            ">
                                                {{ $rental->status_label }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <a href="{{ route('petugas.videobooth.detail', $rental->id) }}" 
                                               class="text-blue-600 hover:text-blue-900 font-semibold">
                                                Lihat Detail →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
