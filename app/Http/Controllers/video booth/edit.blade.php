<x-app-layout>

<div style="min-height:100vh; background:linear-gradient(135deg,#ffc1e3,#ffd6ec,#ffe4f2); padding:30px;">

<div style="background:white; padding:25px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); max-width:600px; margin:auto;">

<h2 style="font-size:22px; font-weight:bold; margin-bottom:20px;">
Edit Video Booth
</h2>

<form action="{{ route('videobooth.update', $data->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<label>Nama</label>
<input type="text" name="nama" value="{{ $data->nama }}" class="border p-2 w-full mb-3">

<label>Merk</label>
<input type="text" name="merk" value="{{ $data->merk }}" class="border p-2 w-full mb-3">

<label>Harga</label>
<input type="number" name="harga" value="{{ $data->harga }}" class="border p-2 w-full mb-3">

<label>Stok</label>
<input type="number" name="stok" value="{{ $data->stok }}" class="border p-2 w-full mb-3">

<label>Gambar Lama</label><br>
@if($data->gambar)
<img src="{{ asset('storage/'.$data->gambar) }}" width="120" class="mb-3">
@endif

<label>Ganti Gambar</label>
<input type="file" name="gambar" class="border p-2 w-full mb-4">

<button type="submit" style="background:#ec4899; color:white; padding:10px 20px; border-radius:10px;">
Update Data
</button>

</form>

</div>
</div>

</x-app-layout>