<h2>Data Presensi</h2>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Tanggal</th>
        <th>Masuk</th>
        <th>Pulang</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->user->name }}</td>
        <td>{{ $d->tanggal }}</td>
        <td>{{ $d->jam_masuk }}</td>
        <td>{{ $d->jam_pulang }}</td>
        <td>
            <img src="{{ asset('storage/' . $d->foto_masuk) }}" width="100">
        </td>
    </tr>
    @endforeach

</table>