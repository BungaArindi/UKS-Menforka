@extends('layout')

@section('content')
<div class="container">
    <h2>Edit Pasien</h2>
    <form action="{{ route('pasiens.update', $pasien->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>NIS/NIP</label>
            <input type="text" name="nis_nip" class="form-control" value="{{ old('nis_nip', $pasien->nis_nip) }}">
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $pasien->name) }}">
        </div>
        <div class="mb-3">
            <label>Tanggal Pendaftaran</label>
            <input type="date" name="dop" class="form-control" value="{{ old('dop', $pasien->dop) }}">
        </div>
        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="Perempuan" {{ $pasien->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                <option value="laki-laki" {{ $pasien->gender == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('pasiens.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
