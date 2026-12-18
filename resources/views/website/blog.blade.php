@extends('website.blog_layout')

@section('title', 'Blog')
@section('heading', e($kategoriAktif ? $kategoriAktif->kategori : 'Blog'))
@section('subheading', e($cari !== '' ? 'Hasil pencarian untuk "'.$cari.'".' : 'Artikel dari tabel tbpost database 3e.'))

@section('content')
    @forelse ($posts as $post)
        <article class="blog-item">
            <div class="row-item">
                <div class="entry-meta">
                    <span class="publish_date">{{ $post->tanggal }}</span>
                    <span><i>by</i> Admin</span>
                    <span><i>in</i> {{ $post->kategori ?? 'Tanpa kategori' }}</span>
                </div>
                <div class="blog-content">
                    @if (! empty($post->gambar))
                        <a href="{{ url('/blog/detail?id='.$post->id_post) }}"><img class="post-image" src="{{ asset($post->gambar) }}" alt="{{ $post->judul_post }}" /></a>
                    @endif
                    <h2><a href="{{ url('/blog/detail?id='.$post->id_post) }}">{{ $post->judul_post }}</a></h2>
                    <p>{{ $post->ringkasan }}</p>
                    <a class="btn btn-primary" href="{{ url('/blog/detail?id='.$post->id_post) }}">Read More</a>
                </div>
            </div>
        </article>
    @empty
        <div class="blog-item">
            <h2>Belum ada artikel</h2>
            <p>Tidak ada artikel terbit yang cocok. <a href="{{ url('/blog') }}">Lihat semua artikel</a>.</p>
        </div>
    @endforelse
@endsection
