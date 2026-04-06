<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Penyewaan #{{ $penyewaan->id }}
            </h2>
            <a href="{{ route('admin.penyewaan.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if ($message = Session::get('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ $message }}
                </div>
            @endif

            <!-- Status & Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Status</h3>
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-blue-100 text-blue-800',
                                'active' => 'bg-green-100 text-green-800',
                                'returned' => 'bg-gray-100 text-gray-800',
                                'returned_rusak' => 'bg-orange-100 text-orange-800',
                                'returned_hilang' => 'bg-red-100 text-red-800',
                                'cancelled' => 'bg-gray-100 text-gray-800',
                                'rejected' => 'bg-red-100 text-red-800',
                            ];
                            $color = $statusColors[$penyewaan->status] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="inline-block px-3 py-1 rounded-full text-lg font-semibold {{ $color }}">
                            {{ $penyewaan->getStatusLabelAttribute() }}
                        </span>
                    </div>
                    <div class="space-x-2">
                        @if($penyewaan->isPending())
                            <button onclick="showApproveForm()" class="px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">✓ Setujui</button>
                            <button onclick="showRejectForm()" class="px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">✗ Tolak</button>
                        @elseif($penyewaan->isApproved())
                            <form method="POST" action="{{ route('admin.penyewaan.active', $penyewaan) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">▶ Aktifkan</button>
                            </form>
                        @elseif($penyewaan->isActive())
                            <button onclick="showReturnForm()" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">◄ Kembalikan</button>
                        @endif
                        
                        @if(!$penyewaan->isReturned() && !$penyewaan->isCancelled() && !($penyewaan->isPending()))
                            <a href="{{ route('admin.penyewaan.edit', $penyewaan) }}" class="px-3 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700 text-sm">✎ Edit</a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Main Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Informasi Penyewa -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Penyewa</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-gray-500">Nama:</span>
                            <strong class="text-gray-900 block">{{ $penyewaan->nama_penyewa }}</strong>
                        </div>
                        <div>
                            <span class="text-gray-500">No HP:</span>
                            <strong class="text-gray-900 block">{{ $penyewaan->no_hp }}</strong>
                        </div>
                        @if($penyewaan->user)
                            <div>
                                <span class="text-gray-500">User Terdaftar:</span>
                                <strong class="text-gray-900 block">
                                    {{ $penyewaan->user->name }} ({{ $penyewaan->user->email }})
                                </strong>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Informasi Item -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Item</h3>
                    <div class="space-y-3 text-sm">
                        @if($penyewaan->tripod)
                            <div>
                                <span class="text-gray-500">Type:</span>
                                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded">Tripod</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Nama Item:</span>
                                <strong class="text-gray-900 block">{{ $penyewaan->tripod->nama }}</strong>
                            </div>
                            <div>
                                <span class="text-gray-500">Merk:</span>
                                <strong class="text-gray-900 block">{{ $penyewaan->tripod->merk }}</strong>
                            </div>
                        @elseif($penyewaan->videobooth)
                            <div>
                                <span class="text-gray-500">Type:</span>
                                <span class="inline-block bg-purple-100 text-purple-800 px-2 py-1 rounded">Video Booth</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Nama Item:</span>
                                <strong class="text-gray-900 block">{{ $penyewaan->videobooth->nama }}</strong>
                            </div>
                        @endif
                        <div>
                            <span class="text-gray-500">Jumlah:</span>
                            <strong class="text-gray-900 block">{{ $penyewaan->jumlah }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rental Dates & Finances -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Tanggal -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Periode Sewa</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-gray-500">Tanggal Sewa:</span>
                            <strong class="text-gray-900 block">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</strong>
                        </div>
                        <div>
                            <span class="text-gray-500">Tanggal Kembali:</span>
                            <strong class="text-gray-900 block">{{ $penyewaan->tanggal_kembali->format('d/m/Y') }}</strong>
                        </div>
                        <div>
                            <span class="text-gray-500">Durasi:</span>
                            <strong class="text-gray-900 block">{{ $penyewaan->durasi_hari }} hari</strong>
                        </div>
                        @if($penyewaan->tanggal_sewa_aktual)
                            <div class="mt-2 pt-2 border-t border-gray-300">
                                <span class="text-gray-500">Tgl Sewa Aktual:</span>
                                <strong class="text-gray-900 block">{{ $penyewaan->tanggal_sewa_aktual->format('d/m/Y H:i') }}</strong>
                            </div>
                        @endif
                        @if($penyewaan->tanggal_kembali_aktual)
                            <div>
                                <span class="text-gray-500">Tgl Kembali Aktual:</span>
                                <strong class="text-gray-900 block">{{ $penyewaan->tanggal_kembali_aktual->format('d/m/Y H:i') }}</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Keuangan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Keuangan</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between pb-2 border-b">
                            <span class="text-gray-500">Total Harga:</span>
                            <strong class="text-gray-900">Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between pb-2 border-b">
                            <span class="text-gray-500">Denda:</span>
                            <strong class="text-gray-900">Rp {{ number_format($penyewaan->denda, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between pt-2 text-base font-semibold">
                            <span>Total Pembayaran:</span>
                            <span class="text-green-600">Rp {{ number_format($penyewaan->total_harga + $penyewaan->denda, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Return Information -->
            @if($penyewaan->isReturned())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengembalian</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Kondisi Kembali:</span>
                            @php
                                $kondisiColors = [
                                    'baik' => 'bg-green-100 text-green-800',
                                    'rusak' => 'bg-orange-100 text-orange-800',
                                    'hilang' => 'bg-red-100 text-red-800',
                                ];
                                $kondisiColor = $kondisiColors[$penyewaan->kondisi_kembali] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="inline-block px-2 py-1 rounded {{ $kondisiColor }}">
                                {{ ucfirst($penyewaan->kondisi_kembali) }}
                            </span>
                        </div>
                        @if($penyewaan->catatan_kembali)
                            <div>
                                <span class="text-gray-500">Catatan Kembali:</span>
                                <strong class="text-gray-900 block">{{ $penyewaan->catatan_kembali }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Notes -->
            @if($penyewaan->notes || $penyewaan->catatan_kembali)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Catatan</h3>
                    <div class="space-y-4">
                        @if($penyewaan->notes)
                            <div>
                                <span class="text-gray-500">Catatan Umum:</span>
                                <p class="text-gray-900 mt-2">{{ $penyewaan->notes }}</p>
                            </div>
                        @endif
                        @if($penyewaan->catatan_kembali && !$penyewaan->isReturned())
                            <div>
                                <span class="text-gray-500">Catatan Kembali:</span>
                                <p class="text-gray-900 mt-2">{{ $penyewaan->catatan_kembali }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Approve Form (Hidden) -->
    <div id="approveForm" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Setujui Penyewaan?</h3>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menyetujui penyewaan ini?</p>
            <div class="flex gap-3">
                <form method="POST" action="{{ route('admin.penyewaan.approve', $penyewaan) }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Ya, Setujui</button>
                </form>
                <button onclick="hideApproveForm()" class="flex-1 px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Batal</button>
            </div>
        </div>
    </div>

    <!-- Reject Form (Hidden) -->
    <div id="rejectForm" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tolak Penyewaan</h3>
            <form method="POST" action="{{ route('admin.penyewaan.reject', $penyewaan) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan *</label>
                    <textarea name="alasan_ditolak" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Tolak</button>
                    <button type="button" onclick="hideRejectForm()" class="flex-1 px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Return Form (Hidden) -->
    <div id="returnForm" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Kembalikan Item</h3>
            <form method="POST" action="{{ route('admin.penyewaan.return', $penyewaan) }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi Kembali *</label>
                    <select name="kondisi_kembali" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Kembali</label>
                    <textarea name="catatan_kembali" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Kembalikan</button>
                    <button type="button" onclick="hideReturnForm()" class="flex-1 px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showApproveForm() {
            document.getElementById('approveForm').style.display = 'flex';
        }
        function hideApproveForm() {
            document.getElementById('approveForm').style.display = 'none';
        }
        function showRejectForm() {
            document.getElementById('rejectForm').style.display = 'flex';
        }
        function hideRejectForm() {
            document.getElementById('rejectForm').style.display = 'none';
        }
        function showReturnForm() {
            document.getElementById('returnForm').style.display = 'flex';
        }
        function hideReturnForm() {
            document.getElementById('returnForm').style.display = 'none';
        }
    </script>
</x-app-layout>
