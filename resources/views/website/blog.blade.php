@extends('website.blog_layout')

@section('title', 'Blog | Corlate')

@section('content')
                    @forelse ($posts as $post)
                    <div class="blog-item">
                        <div class="row">
                            <div class="col-xs-12 col-sm-2 text-center">
                                <div class="entry-meta">
                                    <span id="publish_date">{{ $post->tanggal_singkat }}</span>
                                    <span><i class="fa fa-user"></i> <a href="#">Admin</a></span>
                                    <span><i class="fa fa-folder-open"></i> @if ($post->kategori)<a href="{{ url('/blog?kategori='.$post->id_kategori) }}">{{ $post->kategori }}</a>@else Tanpa kategori @endif</span>
                                    <span><i class="fa fa-comment"></i> <a href="{{ url('/blog/detail?id='.$post->id_post) }}#comments">2 Comments</a></span>
                                    <span><i class="fa fa-heart"></i><a href="#">56 Likes</a></span>
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-10 blog-content">
                                @if (! empty($post->gambar))
                                    <a href="{{ url('/blog/detail?id='.$post->id_post) }}"><img class="img-responsive img-blog" src="{{ asset($post->gambar) }}" width="100%" alt="{{ $post->judul_post }}" /></a>
                                @endif
                                <h2><a href="{{ url('/blog/detail?id='.$post->id_post) }}">{{ $post->judul_post }}</a></h2>
                                <h3>{{ $post->ringkasan }}</h3>
                                <a class="btn btn-primary readmore" href="{{ url('/blog/detail?id='.$post->id_post) }}">Read More <i class="fa fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div><!--/.blog-item-->
                    @empty
                    <div class="blog-item">
                        <div class="row">
                            <div class="col-xs-12 col-sm-10 col-sm-offset-2 blog-content">
                                <h2>Belum ada artikel</h2>
                                <h3>Tidak ada artikel terbit yang cocok.</h3>
                                <a class="btn btn-primary readmore" href="{{ url('/blog') }}">Lihat Semua Artikel <i class="fa fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div><!--/.blog-item-->
                    @endforelse

                    @if ($posts->hasPages())
                    <ul class="pagination pagination-lg">
                        @if ($posts->onFirstPage())
                            <li class="disabled"><a href="#"><i class="fa fa-long-arrow-left"></i>Previous Page</a></li>
                        @else
                            <li><a href="{{ $posts->previousPageUrl() }}"><i class="fa fa-long-arrow-left"></i>Previous Page</a></li>
                        @endif
                        @for ($i = 1; $i <= $posts->lastPage(); $i++)
                            <li class="{{ $i === $posts->currentPage() ? 'active' : '' }}"><a href="{{ $posts->url($i) }}">{{ $i }}</a></li>
                        @endfor
                        @if ($posts->hasMorePages())
                            <li><a href="{{ $posts->nextPageUrl() }}">Next Page<i class="fa fa-long-arrow-right"></i></a></li>
                        @else
                            <li class="disabled"><a href="#">Next Page<i class="fa fa-long-arrow-right"></i></a></li>
                        @endif
                    </ul><!--/.pagination-->
                    @endif
@endsection
