@extends('layout')

@section('title', $obat->name)

@section('content')
    <div class="container mb-4">
         <div class="row">
        <!-- Cover Buku -->
        <div class="col-md-4 text-center">
            <img src="{{ asset($obat->image) }}" alt="gambar obat" class="img-fluid rounded shadow" style="max-height: 500px;">
        </div>

        <!-- Detail Buku -->
        <div class="col-md-8">
            <h2>{{ $obat->name }}</h2>
            <p><strong>Kode Obat:</strong> {{ $obat->code }}</p>
            <p><strong>Kategori:</strong> {{ $obat->category }}</p>
            <p><strong>Stok:</strong> {{ $obat->stock_current }}</p>
            <p><strong>Exp Date:</strong> {{ $obat->exp_date }}</p>

        <div claa="mt-3">
            <div style="margin-top:14px;">
                <a class="btn btn-warning" href="{{ route('obats.edit', $obat   ) }}">Edit</a>
                <a class="btn btn-primary" href="{{ route('obats.index') }}">Back</a>
            </div>
        </div>
        @endsection
