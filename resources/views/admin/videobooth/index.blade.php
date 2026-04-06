<x-app-layout>
<div style="min-height:100vh; background:linear-gradient(135deg,#ffc1e3,#ffd6ec,#ffe4f2); padding:30px;">
<div style="background:white; padding:25px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.08);">

<h2 style="font-size:26px; font-weight:bold; color:#db2777; margin-bottom:20px;">🎥 Sewa Video Booth</h2>

<a href="{{ route('admin.videobooth.create') }}" style="background:#ec4899; color:white; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:bold; box-shadow:0 4px 10px rgba(236,72,153,0.4);">+ Tambah Video Booth</a>

<table style="width:100%; margin-top:20px; border-collapse:collapse; overflow:hidden; border-radius:15px;">
<thead style="background:#f472b6; color:white;">
<tr>
<th style="padding:12px;">No</th>
<th style="padding:12px;">Gambar</th>
<th style="padding:12px;">Nama</th>
<th style="padding:12px;">Merk</th>
<th style="padding:12px;">Harga</th>
<th style="padding:12px;">Stok</th>
<th style="padding:12px;">Aksi</th>
</tr>
</thead>
<tbody>
@foreach ($videobooths as $item)
<tr style="text-align:center; background:#fff0f6; border-bottom:1px solid #fbcfe8;">
<td>{{ $loop->iteration }}</td>
<td>
@if($item->gambar)
<img src="{{ asset('storage/'.$item->gambar) }}" style="width:70px; height:70px; object-fit:cover; border-radius:10px;">
@endif
</td>
<td>{{ $item->nama }}</td>
<td>{{ $item->merk }}</td>
<td style="color:#db2777; font-weight:bold;">Rp {{ number_format($item->harga,0,',','.') }}</td>
<td>{{ $item->stok }}</td>
<td>
<a href="{{ route('admin.videobooth.edit',$item->id) }}" style="background:#f9a8d4; padding:6px 12px; border-radius:8px; text-decoration:none; color:black; font-weight:bold;">Edit</a>
<form action="{{ route('admin.videobooth.destroy',$item->id) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit" style="background:#ec4899; color:white; border:none; padding:6px 12px; border-radius:8px; font-weight:bold;">Hapus</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>

</div>
</div>
</x-app-layout>