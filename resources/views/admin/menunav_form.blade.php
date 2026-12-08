@extends('layouts.app')

@section('title', $menu ? 'Edit Menu' : 'Tambah Menu')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">{{ $menu ? 'Edit Menu' : 'Tambah Menu' }}</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/menunav') }}">Menu Navigasi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $menu ? 'Edit' : 'Baru' }}</li>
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
                <h3 class="card-title">{{ $menu ? 'Edit Menu' : 'Tambah Menu Baru' }}</h3>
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

                <form action="{{ $menu ? url('/menunav/edit_simpan') : url('/menunav/tambah_simpan') }}" method="post">
                    @csrf
                    @if ($menu)
                        <input type="hidden" name="id_menu" value="{{ $menu->id_menu }}" />
                    @endif
                    <div class="mb-3">
                        <label for="menu" class="form-label">Menu</label>
                        <input type="text" name="menu" id="menu" class="form-control" value="{{ old('menu', $menu->menu ?? '') }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="link" class="form-label">Link</label>
                        <input type="text" name="link" id="link" class="form-control" value="{{ old('link', $menu->link ?? '') }}" />
                    </div>
                    <div class="mb-3">
                        <label for="urutan" class="form-label">Urutan</label>
                        <input type="number" name="urutan" id="urutan" class="form-control" value="{{ old('urutan', $menu->urutan ?? 0) }}" min="0" required />
                    </div>
                    <div class="mb-3">
                        <label for="induk" class="form-label">Induk</label>
                        <select name="id_induk" id="induk" class="form-select">
                            <option value="0">Tanpa Induk</option>
                            @foreach ($indukOptions as $id => $option)
                                <option value="{{ $id }}" {{ (int) old('id_induk', $menu->id_induk ?? 0) === (int) $id ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="target" class="form-label">Target</label>
                        <input type="text" name="target" id="target" class="form-control" value="{{ old('target', $menu->target ?? '') }}" placeholder="_blank" />
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/menunav') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
