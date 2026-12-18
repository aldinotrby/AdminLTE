@extends('layouts.app')

@section('title', $post ? 'Edit Artikel' : 'Tambah Artikel')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">{{ $post ? 'Edit Artikel' : 'Tambah Artikel' }}</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/artikel') }}">Artikel Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $post ? 'Edit' : 'Baru' }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $post ? 'Edit Artikel' : 'Tambah Artikel Baru' }}</h3>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ $post ? url('/artikel/edit_simpan') : url('/artikel/tambah_simpan') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @if ($post)
                        <input type="hidden" name="id_post" value="{{ $post->id_post }}" />
                    @endif
                    <div class="mb-3">
                        <label for="judul_post" class="form-label">Judul</label>
                        <input type="text" name="judul_post" id="judul_post" class="form-control" value="{{ old('judul_post', $post->judul_post ?? '') }}" maxlength="100" required />
                    </div>
                    <div class="mb-3">
                        <label for="isi_post" class="form-label">Isi</label>
                        <textarea name="isi_post" id="isi_post" class="form-control" rows="10" required>{{ old('isi_post', $post->isi_post ?? '') }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="tgl_post" class="form-label">Tanggal</label>
                            <input type="date" name="tgl_post" id="tgl_post" class="form-control" value="{{ old('tgl_post', $post->tgl_post ?? now()->format('Y-m-d')) }}" required />
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="id_kategori" class="form-label">Kategori</label>
                            <select name="id_kategori" id="id_kategori" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id_kategori }}" {{ (int) old('id_kategori', $post->id_kategori ?? 0) === (int) $category->id_kategori ? 'selected' : '' }}>{{ $category->kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="1" {{ (int) old('status', $post->status ?? 1) === 1 ? 'selected' : '' }}>Terbit</option>
                                <option value="0" {{ (int) old('status', $post->status ?? 1) === 0 ? 'selected' : '' }}>Draf</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        @if ($post && ! empty($post->gambar))
                            <div class="mb-2">
                                <img src="{{ asset($post->gambar) }}" alt="Gambar {{ $post->judul_post }}" style="max-width: 240px; max-height: 160px; object-fit: cover; border-radius: 4px;" />
                            </div>
                            <div class="form-check mb-2">
                                <input type="checkbox" name="hapus_gambar" id="hapus_gambar" class="form-check-input" value="1" />
                                <label for="hapus_gambar" class="form-check-label">Hapus gambar ini</label>
                            </div>
                        @endif
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" />
                        <div class="form-text">JPG, PNG, WebP, atau GIF, maksimal 2 MB. Kosongkan kalau gambarnya tidak mau diganti.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/artikel') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
