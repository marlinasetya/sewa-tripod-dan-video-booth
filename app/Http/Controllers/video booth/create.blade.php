<x-app-layout>

<div style="min-height:100vh; background:linear-gradient(135deg,#ffc1e3,#ffd6ec,#ffe4f2); padding:30px;">

<div style="background:white; padding:25px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); max-width:700px; margin:auto;">

<h2 style="font-size:24px; font-weight:bold; color:#e91e63; margin-bottom:20px;">
🎥 Tambah Video Booth
</h2>

<form action="{{ route('admin.videobooth.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<!-- Nama -->
<div style="margin-bottom:15px;">
<label style="font-weight:600;">Nama Video Booth</label>
<input type="text" name="nama"
style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;"
required>
</div>

<!-- Merk -->
<div style="margin-bottom:15px;">
<label style="font-weight:600;">Merk</label>
<input type="text" name="merk"
style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;"
required>
</div>

<!-- Harga -->
<div style="margin-bottom:15px;">
<label style="font-weight:600;">Harga</label>
<input type="number" name="harga"
style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;"
required>
</div>

<!-- Stok -->
<div style="margin-bottom:15px;">
<label style="font-weight:600;">Stok</label>
<input type="number" name="stok"
style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;"
required>
</div>

<!-- Gambar -->
<div style="margin-bottom:20px;">
<label style="font-weight:600;">Upload Gambar</label>
<input type="file" name="gambar"
style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
</div>

<!-- Tombol -->
<div style="display:flex; gap:10px;">
<button type="submit"
style="background:#ec4899; color:white; padding:10px 20px; border:none; border-radius:10px;">
💾 Simpan
</button>

<a href="{{ route('videobooth.index') }}"
style="background:#9ca3af; color:white; padding:10px 20px; border-radius:10px; text-decoration:none;">
⬅ Kembali
</a>
</div>

</form>

</div>
</div>

</x-app-layout>