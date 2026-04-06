<x-app-layout>
<x-slot name="header">
    <h2 style="font-size:28px; font-weight:bold; color:#db2777;">
        ✨ Tambah Tripod
    </h2>
</x-slot>

<div style="min-height:100vh; background:linear-gradient(135deg,#ff9ecf,#ffc1e3,#ffd6ec); padding:40px;">

<div style="max-width:600px; margin:auto; background:#ffe4ec; padding:30px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">

<form action="{{ route('admin.tripod.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<!-- Nama Tripod -->
<div style="margin-bottom:20px;">
<label style="font-weight:bold;">Nama Tripod</label>
<input type="text"
name="nama_tripod"
value="{{ old('nama_tripod') }}"
required
style="width:100%; padding:10px; border-radius:10px; border:2px solid #f472b6;">
</div>

<!-- Merk -->
<div style="margin-bottom:20px;">
<label style="font-weight:bold;">Merk</label>
<input type="text"
name="merk"
value="{{ old('merk') }}"
required
style="width:100%; padding:10px; border-radius:10px; border:2px solid #f472b6;">
</div>

<!-- Harga Sewa -->
<div style="margin-bottom:20px;">
<label style="font-weight:bold;">Harga Sewa</label>
<input type="number"
name="harga_sewa"
value="{{ old('harga_sewa') }}"
required
style="width:100%; padding:10px; border-radius:10px; border:2px solid #f472b6;">
</div>

<!-- Stok -->
<div style="margin-bottom:20px;">
<label style="font-weight:bold;">Stok</label>
<input type="number"
name="stok"
value="{{ old('stok') }}"
required
style="width:100%; padding:10px; border-radius:10px; border:2px solid #f472b6;">
</div>

<!-- Upload Gambar -->
<div style="margin-bottom:20px;">
<label style="font-weight:bold;">Upload Gambar</label>
<input type="file"
name="gambar"
style="width:100%; padding:10px; border-radius:10px; border:2px solid #f472b6;">
</div>

<!-- Tombol -->
<div style="display:flex; justify-content:space-between; margin-top:25px;">

<a href="{{ route('admin.tripod.index') }}"
style="background:#f9a8d4; padding:10px 20px; border-radius:10px; text-decoration:none; color:black; font-weight:bold;">
⬅ Kembali
</a>

<button type="submit"
style="background:#ec4899; padding:10px 25px; border-radius:10px; color:white; font-weight:bold; border:none;">
💾 Simpan Data
</button>

</div>

</form>
</div>
</div>
</x-app-layout>