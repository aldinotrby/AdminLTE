@extends('website.blog_layout')

@section('title', e($post->judul_post))
@section('heading', 'Blog')
@section('subheading', e($post->kategori ?? 'Artikel'))

@section('content')
    <article class="blog-item">
        <div class="entry-meta">
            <span class="publish_date">{{ $post->tanggal }}</span>
            <span><i>by</i> Admin</span>
            <span><i>in</i> {{ $post->kategori ?? 'Tanpa kategori' }}</span>
        </div>
        <div class="blog-content">
            <h2>{{ $post->judul_post }}</h2>
            @if (! empty($post->gambar))
                <img class="post-image post-image-detail" src="{{ asset($post->gambar) }}" alt="{{ $post->judul_post }}" />
            @endif
            <div class="post-body">{!! nl2br(e($post->isi_post)) !!}</div>
            <p class="back"><a class="btn btn-primary" href="{{ url('/blog') }}">Kembali ke Blog</a></p>
        </div>
    </article>
@endsection
