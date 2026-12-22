@extends('layouts.app')

@section('title', 'Menu Navigasi')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Menu Navigasi</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Menu Navigasi</li>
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
                <a href="{{ url('/menunav/tambah') }}" class="btn btn-primary btn-sm">Baru</a>
                <a href="{{ url('/navigasi') }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener">Lihat Website Navigasi</a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Menu</th>
                            <th>Link</th>
                            <th>Urutan</th>
                            <th>Induk</th>
                            <th>Target</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row->menu }}</td>
                                <td>{{ $row->link }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ url('/menunav/urutan_kurang?id='.$row->id_menu) }}"
                                       class="btn btn-outline-secondary btn-sm px-2 py-0"
                                       title="Turunkan urutan {{ $row->menu }}"
                                       aria-label="Turunkan urutan {{ $row->menu }}">-</a>
                                    <span class="d-inline-block text-center" style="min-width: 2rem;">{{ $row->urutan }}</span>
                                    <a href="{{ url('/menunav/urutan_tambah?id='.$row->id_menu) }}"
                                       class="btn btn-outline-secondary btn-sm px-2 py-0"
                                       title="Naikkan urutan {{ $row->menu }}"
                                       aria-label="Naikkan urutan {{ $row->menu }}">+</a>
                                </td>
                                <td>{{ $row->id_induk ? ($indukNames[$row->id_induk] ?? '-') : '-' }}</td>
                                <td>{{ $row->target }}</td>
                                <td>
                                    <a href="{{ url('/menunav/edit?id='.$row->id_menu) }}">Edit</a> |
                                    <a href="{{ url('/menunav/hapus?id='.$row->id_menu) }}" onclick="return confirm('Hapus menu {{ $row->menu }}?')">Hapus</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada menu. Klik tombol Baru untuk menambah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
