<h3>Laporan Operasional Bank Sampah</h3>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>Tanggal</th>
        <th>Tipe</th>
        <th>Keterangan</th>
        <th>Jumlah</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $item->tanggal }}</td>
        <td>{{ $item->tipe }}</td>
        <td>{{ $item->keterangan }}</td>
        <td>{{ $item->jumlah }}</td>
    </tr>
    @endforeach
</table>