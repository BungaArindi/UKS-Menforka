@extends('layout')

@section('content')
<div class="container mt-5">
    <h1>Tambahkan Data Obat</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <form action="{{ route('obats.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="code" class="form-label">Kode Obat</label>
            <input type="text" name="code" id="code" class="form-control"
                placeholder="Masukan Kode Obat" value="{{ old('code') }}">
            @error('code')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Obat</label>
            <input type="text" name="name" id="name" class="form-control"
                placeholder="Masukan Nama Obat" value="{{ old('name') }}">
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar</label>
            <input type="file" name="image" id="image" class="form-control">
            @error('image')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Jenis Obat</label>
            <textarea name="category" id="category" class="form-control"
                placeholder="Masukan jenis obat">{{ old('category') }}</textarea>
            @error('category')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="unit" class="form-label">Unit</label>
            <input type="text" name="unit" id="unit" class="form-control"
                placeholder="Masukan unit" value="{{ old('unit') }}">
            @error('unit')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="exp_date" class="form-label">Tanggal Kedaluwarsa</label>
            <input type="date" name="exp_date" id="exp_date" class="form-control"
                value="{{ old('exp_date') }}">
            @error('exp_date')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="stock_current" class="form-label">Stok Obat</label>
            <input type="number" name="stock_current" id="stock_current" class="form-control"
                placeholder="Masukan stok obat" value="{{ old('stock_current') }}" min="0">
            @error('stock_current')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="{{ route('obats.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection