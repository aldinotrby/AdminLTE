@extends('layouts.app')

@section('title', 'Gambar')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Gambar</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Gambar</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        {{-- Halaman ini hanya menampilkan gambar dari tabel tbpost,
             tanpa isi artikel, kategori, tanggal, maupun tabel data. --}}
        <div class="row g-3">
            @forelse ($gambars as $row)
                @php
                    $judul = trim((string) $row->judul_post);
                    $keterangan = $judul !== '' ? $judul : 'Tanpa judul (#'.$row->id_post.')';
                @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100">
                        @if (! empty($row->gambar))
                            <img src="{{ asset($row->gambar) }}" alt="Gambar {{ $keterangan }}"
                                 class="card-img-top"
                                 style="aspect-ratio: 4 / 3; object-fit: cover;" loading="lazy" />
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center text-muted bg-body-tertiary rounded-top"
                                 style="aspect-ratio: 4 / 3;">
                                <i class="bi bi-image fs-2"></i>
                                <span class="small">Belum ada gambar</span>
                            </div>
                        @endif
                        <div class="card-body py-2 px-3">
                            <p class="card-text small text-center mb-0">{{ $keterangan }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center text-muted">Belum ada gambar di tabel tbpost.</div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
