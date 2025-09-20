@extends('layout')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Tambah Pasien</h1>

    <form action="{{ route('pasiens.store') }}" method="POST">
        @csrf

        {{-- NIS / NIP --}}
        <div class="mb-3">
            <label for="nis_nip" class="form-label">NIS / NIP</label>
            <input
                type="text"
                name="nis_nip"
                id="nis_nip"
                class="form-control @error('nis_nip') is-invalid @enderror"
                value="{{ old('nis_nip') }}"
                maxlength="50"
            >
            @error('nis_nip')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nama --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                maxlength="150"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tanggal Pendaftaran (DOB) --}}
        <div class="mb-3">
            <label for="dob" class="form-label">Tanggal Pendaftaran</label>
            <input
                type="date"
                name="dob"
                id="dob"
                class="form-control @error('dob') is-invalid @enderror"
                value="{{ old('dob') }}"
            >
            @error('dob')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Jenis Kelamin --}}
        <div class="mb-3">
            <label for="gender" class="form-label">Jenis Kelamin</label>
            <select
                name="gender"
                id="gender"
                class="form-select @error('gender') is-invalid @enderror"
            >
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                <option value="laki-laki" {{ old('gender') == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            </select>
            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pasiens.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
