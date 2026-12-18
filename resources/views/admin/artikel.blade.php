@extends('layouts.app')

@section('title', 'Artikel Blog')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Artikel Blog</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Artikel Blog</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <a href="{{ url('/artikel/tambah') }}" class="btn btn-primary btn-sm">Baru</a>
                <a href="{{ url('/blog') }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener">Lihat Blog</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if (! empty($row->gambar))
                                        <img src="{{ asset($row->gambar) }}" alt="Gambar {{ $row->judul_post }}" width="70" height="46" style="object-fit: cover; border-radius: 4px;" />
                                    @else
                                        <span class="d-inline-flex align-items-center justify-content-center text-muted border rounded" style="width: 70px; height: 46px; background: #f4f4f4;" title="Belum ada gambar">&mdash;</span>
                                    @endif
                                </td>
                                <td>{{ trim((string) $row->judul_post) !== '' ? $row->judul_post : '(tanpa judul)' }}</td>
                                <td>{{ $row->kategori ?? '-' }}</td>
                                <td>{{ $row->tgl_post }}</td>
                                <td>{{ (int) $row->status === 1 ? 'Terbit' : 'Draf' }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ url('/artikel/edit?id='.$row->id_post) }}">Edit</a> |
                                    <a href="{{ url('/artikel/hapus?id='.$row->id_post) }}" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada artikel. Klik tombol Baru untuk menambah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
