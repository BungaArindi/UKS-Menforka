@extends('layout')

@section('content')
<div class="container">
    <h2>Daftar Obat</h2>
    <a href="{{ route('obats.store') }}" class="btn btn-primary mb-3">Tambah Obat</a>

    {{-- Flash message sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Exp Date</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $obat)
                <tr>
                    <td>{{ $obat->code }}</td>
                    <td>{{ $obat->name }}</td>
                    <td>{{ $obat->category }}</td>
                    <td>{{ $obat->stock_current }}</td>
                    <td>{{ $obat->exp_date }}</td>
                    
                    {{-- Ini kolom Gambar yang benar --}}
                    <td>
                        @if($obat->image)
                            <img src="{{ asset($obat->image) }}" alt="Gambar {{ $obat->name }}" width="100">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    {{-- Ini kolom Aksi yang benar --}}
                    <td>
                        <a href="{{ route('obats.show', $obat->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        <a href="{{ route('obats.edit', $obat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('obats.destroy', $obat->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection