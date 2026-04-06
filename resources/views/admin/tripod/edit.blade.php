<x-app-layout>

<x-slot name="header">
<h2 class="text-2xl font-bold text-black">
✨ Edit Tripod
</h2>
</x-slot>

<div class="min-h-[80vh] p-10 bg-gradient-to-br from-pink-200 via-pink-100 to-pink-300 rounded-2xl">

<div class="max-w-xl mx-auto bg-pink-100 p-8 rounded-2xl shadow-lg">

<form action="{{ route('admin.tripod.update',$tripod->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<!-- Nama -->
<div class="mb-6">
<label class="block font-bold mb-2">Nama Tripod</label>
<input type="text"
name="nama_tripod"
value="{{ old('nama_tripod',$tripod->nama_tripod) }}"
class="w-full p-3 rounded border border-pink-400 text-black"
required>
</div>

<!-- Merk -->
<div class="mb-6">
<label class="block font-bold mb-2">Merk</label>
<input type="text"
name="merk"
value="{{ old('merk',$tripod->merk) }}"
class="w-full p-3 rounded border border-pink-400 text-black"
required>
</div>

<!-- Harga -->
<div class="mb-6">
<label class="block font-bold mb-2">Harga Sewa</label>
<input type="number"
name="harga_sewa"
value="{{ old('harga_sewa',$tripod->harga_sewa) }}"
class="w-full p-3 rounded border border-pink-400 text-black"
required>
</div>

<!-- Stok -->
<div class="mb-6">
<label class="block font-bold mb-2">Stok</label>
<input type="number"
name="stok"
value="{{ old('stok',$tripod->stok) }}"
class="w-full p-3 rounded border border-pink-400 text-black"
required>
</div>

<!-- Gambar -->
<div class="mb-6">
<label class="block font-bold mb-2">Upload Gambar</label>
<input type="file"
name="gambar"
class="w-full p-3 rounded border border-pink-400 text-black">

@if($tripod->gambar)
<img src="{{ asset('storage/'.$tripod->gambar) }}"
class="mt-3 max-w-[150px] rounded">
@endif
</div>

<!-- Tombol -->
<div class="flex justify-between mt-6">

<a href="{{ route('admin.tripod.index') }}"
class="bg-pink-200 px-5 py-3 rounded font-bold text-black hover:bg-pink-300">
← Kembali
</a>

<button type="submit"
class="bg-pink-400 px-6 py-3 rounded font-bold text-black hover:bg-pink-500">
💾 Update Data
</button>

</div>

</form>
</div>
</div>
</x-app-layout>