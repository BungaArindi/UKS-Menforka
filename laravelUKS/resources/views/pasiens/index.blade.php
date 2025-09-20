@extends('layout')

@section('content')
<div class="container">
    <h2>Daftar Pasien</h2>
    <a href="{{ route('pasiens.create') }}" class="btn btn-primary mb-3">Tambah Pasien</a>

    {{-- Flash message sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS/NIP</th>
                <th>Nama</th>
                <th>Tanggal Pendaftaran</th>
                <th>Gender</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pasien as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nis_nip }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->dob }}</td>
                    <td>{{ $p->gender }}</td>
                    <td>
                        <a href="{{ route('pasiens.show', $p->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        <a href="{{ route('pasiens.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('pasiens.destroy', $p->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data pasien.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
