<x-app-layout>
<div style="min-height:100vh; background:linear-gradient(135deg,#ffc1e3,#ffd6ec,#ffe4f2); padding:30px; display:flex; justify-content:center; align-items:center;">
    <form action="{{ route('admin.videobooth.update', $videobooth->id) }}" method="POST" enctype="multipart/form-data"
        style="background:white; padding:25px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.08); width:400px;">
        @csrf
        @method('PUT')
        <h2 style="font-size:24px; font-weight:bold; color:#db2777; text-align:center; margin-bottom:20px;">✏️ Edit Video Booth</h2>

        @if(session('success'))
        <div style="background:#ffe6ec; border:1px solid #f8cbd0; color:#a63654; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center;">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div style="background:#fee; border:1px solid #f8cbd0; color:#c33; padding:10px; border-radius:6px; margin-bottom:15px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div style="margin-bottom:15px;">
            <label for="nama" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Nama</label>
            <input id="nama" name="nama" type="text" value="{{ $videobooth->nama }}" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="merk" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Merk</label>
            <input id="merk" name="merk" type="text" value="{{ $videobooth->merk }}" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="harga" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Harga</label>
            <input id="harga" name="harga" type="number" value="{{ $videobooth->harga }}" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="stok" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Stok</label>
            <input id="stok" name="stok" type="number" value="{{ $videobooth->stok }}" required
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="deskripsi" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                style="width:100%; padding:10px; border:1.5px solid #f8cbd0; border-radius:8px; box-sizing:border-box;">{{ $videobooth->deskripsi ?? '' }}</textarea>
        </div>

        @if($videobooth->gambar)
        <div style="margin-bottom:15px; padding:10px; background:#f5f5f5; border-radius:8px;">
            <p style="margin:0 0 10px 0; font-weight:bold; color:#666;">Gambar Sekarang:</p>
            <img src="{{ asset('storage/' . $videobooth->gambar) }}" alt="{{ $videobooth->nama }}" style="max-width:100%; max-height:150px; border-radius:6px;">
        </div>
        @endif

        <div style="margin-bottom:20px;">
            <label for="gambar" style="display:block; font-weight:bold; color:#b35c7a; margin-bottom:5px;">Ganti Gambar (Opsional)</label>
            <input id="gambar" name="gambar" type="file" accept="image/*"
                style="width:100%; padding:8px; border:1.5px solid #f8cbd0; border-radius:8px; box-sizing:border-box;">
            <small style="color:#999; display:block; margin-top:5px;">Format: JPG, PNG, JPEG. Max 2MB</small>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.videobooth.index') }}" 
                style="flex:1; padding:12px; background:#e0e0e0; color:#333; font-weight:bold; border:none; border-radius:10px; cursor:pointer; text-align:center; text-decoration:none;">
                Batal
            </a>
            <button type="submit"
                style="flex:1; padding:12px; background:#f8cbd0; color:#a63654; font-weight:bold; border:none; border-radius:10px; cursor:pointer;">
                Update
            </button>
        </div>
    </form>
</div>
</x-app-layout>
