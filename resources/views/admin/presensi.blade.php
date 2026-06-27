@extends('base.layout')
@section('page-title', 'Data Presensi')

@section('content')
<div class="card">

    <table border="1">
        <tr>
        <th>Nama</th>
        <th>Tanggal</th>
        <th>Jam Masuk</th>
        <th>Jam Pulang</th>
        <th>Foto Pulang</th>
        <th>Foto Pulang</th>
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
        <td>
            <img src="{{ asset('storage/' . $d->foto_pulang) }}" width="100">
        </td>
    </tr>
    @endforeach
    
</div>
</table>
@endsection