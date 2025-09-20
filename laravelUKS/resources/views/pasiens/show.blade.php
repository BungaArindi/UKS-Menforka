@extends('layout')

@section('content')
<div class="container">
    <h2>Detail Pasien</h2>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $pasien->id }}</td>
        </tr>
        <tr>
            <th>NIS/NIP</th>
            <td>{{ $pasien->nis_nip }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>{{ $pasien->name }}</td>
        </tr>
        <tr>
            <th>Tanggal Pendaftaran</th>
            <td>{{ $pasien->dob }}</td>
        </tr>
        <tr>
            <th>Gender</th>
            <td>{{ $pasien->gender }}</td>
        </tr>
    </table>
    <a href="{{ route('pasiens.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
