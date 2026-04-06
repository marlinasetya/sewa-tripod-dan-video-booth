<x-app-layout>
<div style="min-height:100vh; background:linear-gradient(135deg,#ffc1e3,#ffd6ec,#ffe4f2); padding:30px; display:flex; justify-content:center; align-items:center;">
    <form action="{{ route('admin.videobooth.store') }}" method="POST" enctype="multipart/form-data"
        style="background:white; padding:25px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.08); width:360px;">
        @csrf
        <h2 style="font-size:24px; font-weight:bold; color:#db2777; text-align:center; margin-bottom:20px;">🎥 Tambah Video Booth</h2>

        @if(session('success'))
        <div style="background:#ffe6ec; border:1px solid #f8cbd0; color:#a63654; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center;">
            {{ session('success') }}
        </div>
        @endif

        <div style="margin-bottom:15px;">
            <label for="nama" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Nama</label>
            <input id="nama" name="nama" type="text" placeholder="Masukkan nama" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="merk" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Merk</label>
            <input id="merk" name="merk" type="text" placeholder="Masukkan merk" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="harga" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Harga</label>
            <input id="harga" name="harga" type="number" placeholder="Masukkan harga" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="stok" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Stok</label>
            <input id="stok" name="stok" type="number" placeholder="Masukkan stok" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="deskripsi" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan deskripsi"
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px;"></textarea>
        </div>

        <div style="margin-bottom:20px;">
            <label for="gambar" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Upload Gambar</label>
            <input id="gambar" name="gambar" type="file"
                style="width:100%; padding:8px; border:1.5px solid #f8cbd0; border-radius:8px;">
        </div>

        <button type="submit"
            style="width:100%; padding:12px; background:#f8cbd0; color:#a63654; font-weight:bold; border:none; border-radius:10px; cursor:pointer;">
            Simpan
        </button>
    </form>
</div>
</x-app-layout>