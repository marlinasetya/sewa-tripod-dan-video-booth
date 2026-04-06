<x-app-layout>

<x-slot name="header">
    <h2 style="font-size:28px; font-weight:bold; color:black;">
        🌸 Data Tripod
    </h2>
</x-slot>

<div style="min-height:100vh; background:linear-gradient(to bottom right,#ffc0cb,#ffe4e6,#fbcfe8); padding:40px; color:black;">

    <div style="max-width:1100px; margin:auto; background:#ffe4ec; padding:40px; border-radius:25px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">

        <!-- Tombol Tambah -->
        <div style="margin-bottom:30px;">
            <a href="{{ route('admin.tripod.create') }}"
               style="background:#ec4899;
                      color:black;
                      padding:12px 25px;
                      border-radius:15px;
                      text-decoration:none;
                      font-weight:bold;
                      display:inline-block;">
                + Tambah Tripod
            </a>
        </div>

        <!-- Table -->
        <div style="overflow-x:auto; margin-top:20px;">
            <table style="width:100%; background:white; border-radius:20px; overflow:hidden; border-collapse:separate; border-spacing:0 12px;">

                <thead style="background:#f9a8d4; color:black;">
                    <tr>
                        <th style="padding:16px;">No</th>
                        <th style="padding:16px;">Gambar</th>
                        <th style="padding:16px;">Nama</th>
                        <th style="padding:16px;">Merk</th>
                        <th style="padding:16px;">Harga</th>
                        <th style="padding:16px;">Stok</th>
                        <th style="padding:16px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($tripods as $index => $tripod)

                    <tr style="text-align:center; background:white; box-shadow:0 3px 8px rgba(0,0,0,0.05); border-radius:15px;"
                        onmouseover="this.style.background='#fff1f2'"
                        onmouseout="this.style.background='white'">

                        <td style="padding:18px; font-weight:bold;">
                            {{ $index + 1 }}
                        </td>

                        <td style="padding:18px;">
                            <img src="{{ asset('storage/' . $tripod->gambar) }}"
                                 style="width:80px; height:80px; object-fit:cover; border-radius:12px;">
                        </td>

                        <td style="padding:18px; font-weight:bold;">
                            {{ $tripod->nama_tripod }}
                        </td>

                        <td style="padding:18px;">
                            {{ $tripod->merk }}
                        </td>

                        <td style="padding:18px; font-weight:bold;">
                            Rp {{ number_format($tripod->harga_sewa, 0, ',', '.') }}
                        </td>

                        <td style="padding:18px;">
                            <span style="background:#fbcfe8; padding:6px 16px; border-radius:20px; font-weight:bold;">
                                {{ $tripod->stok }}
                            </span>
                        </td>

                        <td style="padding:18px;">

                            <a href="{{ route('admin.tripod.edit', $tripod->id) }}"
                               style="background:#f472b6;
                                      padding:8px 15px;
                                      border-radius:10px;
                                      text-decoration:none;
                                      color:black;
                                      font-weight:bold;
                                      margin-right:6px;">
                                Edit
                            </a>

                            <form action="{{ route('admin.tripod.destroy', $tripod->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus data?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="background:#fb7185;
                                               padding:8px 15px;
                                               border-radius:10px;
                                               border:none;
                                               font-weight:bold;
                                               color:black;">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

</x-app-layout>