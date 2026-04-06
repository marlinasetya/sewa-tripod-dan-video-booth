<h2>Data Video Booth</h2>

<a href="{{ route('admin.videobooth.create') }}">Tambah Video Booth</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Merk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($videobooths as $vb)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>
                <img src="{{ asset('storage/'.$vb->gambar) }}" width="80">
            </td>

            <td>{{ $vb->nama }}</td>
            <td>{{ $vb->merk }}</td>
            <td>{{ $vb->harga }}</td>
            <td>{{ $vb->stok }}</td>

            <td>
                <a href="{{ route('admin.videobooth.edit',$vb->id) }}">Edit</a>

                <form action="{{ route('admin.videobooth.destroy',$vb->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>