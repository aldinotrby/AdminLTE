@extends('layouts.app')

@section('title', 'Page 1')

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Page 1</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Page 1</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Halaman Page 1</h3>
            </div>
            <div class="card-body">
                <p>Ini adalah konten halaman Page 1.</p>
                <p>Halaman ini hanya dapat diakses setelah login.</p>
            </div>
        </div>
    </div>
</div>
<!--end::App Content-->
@endsection
