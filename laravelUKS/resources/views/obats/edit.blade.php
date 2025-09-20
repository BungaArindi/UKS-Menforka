@extends('layout')

@section('content')
<div class="container">
    <h2>Edit Obat</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('obats.update', $obat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Kode Obat --}}
    <div class="mb-3">
        <label for="code" class="form-label">Kode Obat</label>
        <input
            type="text"
            id="code"
            name="code"
            class="form-control @error('code') is-invalid @enderror"
            value="{{ old('code', $obat->code) }}"
            required
        >
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nama Obat --}}
    <div class="mb-3">
        <label for="name" class="form-label">Nama Obat</label>
        <input
            type="text"
            id="name"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $obat->name) }}"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Foto Obat --}}
    <div class="mb-3">
        <label for="image" class="form-label">Gambar</label>

        {{-- Preview gambar lama --}}
        @if ($obat->image)
            <div class="mb-2">
                <img src="{{ asset($obat->image) }}" alt="Gambar Obat" width="120">
            </div>
        @endif

        <input
            type="file"
            id="image"
            name="image"
            class="form-control @error('image') is-invalid @enderror"
        >
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
    </div>

    {{-- Kategori --}}
    <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <input
            type="text"
            id="category"
            name="category"
            class="form-control @error('category') is-invalid @enderror"
            value="{{ old('category', $obat->category) }}"
        >
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Stok --}}
    <div class="mb-3">
        <label for="stock_current" class="form-label">Stok</label>
        <input
            type="number"
            id="stock_current"
            name="stock_current"
            class="form-control @error('stock_current') is-invalid @enderror"
            value="{{ old('stock_current', $obat->stock_current) }}"
            min="0"
            required
        >
        @error('stock_current')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Exp Date --}}
    <div class="mb-3">
        <label for="exp_date" class="form-label">Tanggal Kedaluwarsa</label>
        <input
            type="date"
            name="exp_date"
            class="form-control"
            value="{{ old('exp_date', $obat->exp_date) }}"
            required
        >
    </div>

    {{-- Tombol --}}
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('obats.index') }}" class="btn btn-secondary">Kembali</a>
</form> 

</div>
@endsection

<!-- 
<form action="{{ route('obats.update', $obat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Kode Obat --}}
    <div class="mb-3">
        <label for="code" class="form-label">Kode Obat</label>
        <input
            type="text"
            id="code"
            name="code"
            class="form-control @error('code') is-invalid @enderror"
            value="{{ old('code', $obat->code) }}"
            required
        >
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nama Obat --}}
    <div class="mb-3">
        <label for="name" class="form-label">Nama Obat</label>
        <input
            type="text"
            id="name"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $obat->name) }}"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Foto Obat --}}
    <div class="mb-3">
        <label for="image" class="form-label">Gambar</label>

        {{-- Preview gambar lama --}}
        @if ($obat->image)
            <div class="mb-2">
                <img src="{{ asset($obat->image) }}" alt="Gambar Obat" width="120">
            </div>
        @endif

        <input
            type="file"
            id="image"
            name="image"
            class="form-control @error('image') is-invalid @enderror"
        >
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
    </div>

    {{-- Kategori --}}
    <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <input
            type="text"
            id="category"
            name="category"
            class="form-control @error('category') is-invalid @enderror"
            value="{{ old('category', $obat->category) }}"
        >
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Stok --}}
    <div class="mb-3">
        <label for="stock_current" class="form-label">Stok</label>
        <input
            type="number"
            id="stock_current"
            name="stock_current"
            class="form-control @error('stock_current') is-invalid @enderror"
            value="{{ old('stock_current', $obat->stock_current) }}"
            min="0"
            required
        >
        @error('stock_current')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Exp Date --}}
    <div class="mb-3">
        <label for="exp_date" class="form-label">Tanggal Kedaluwarsa</label>
        <input
            type="date"
            name="exp_date"
            class="form-control"
            value="{{ old('exp_date', $obat->exp_date) }}"
            required
        >
    </div>

    {{-- Tombol --}}
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('obats.index') }}" class="btn btn-secondary">Kembali</a>
</form> -->
