<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog') | Blog</title>
    <link href="{{ asset('css/blog.css') }}" rel="stylesheet">
</head>
<body>
<header id="header">
    <div class="top-bar">
        <div class="container">
            <span>Blog Praktikum Pemrograman Web</span>
            <a href="{{ url('/navigasi') }}">Website Navigasi</a>
        </div>
    </div>
    <nav class="navbar">
        <div class="container nav-inner">
            <a class="navbar-brand" href="{{ url('/blog') }}">Blog</a>
            <ul class="nav">
                @foreach ($menus as $menu)
                    <li>
                        <a href="{{ $menu->url }}" @if ($menu->target) target="{{ $menu->target }}" rel="noopener" @endif>{{ $menu->menu }}</a>
                        @if ($menu->children->isNotEmpty())
                            <ul class="dropdown-menu">
                                @foreach ($menu->children as $child)
                                    <li><a href="{{ $child->url }}" @if ($child->target) target="{{ $child->target }}" rel="noopener" @endif>{{ $child->menu }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
                <li class="active"><a href="{{ url('/blog') }}">Blog</a></li>
            </ul>
        </div>
    </nav>
</header>

<section id="blog">
    <div class="container">
        <div class="center">
            <h2>@yield('heading', 'Blog')</h2>
            <p class="lead">@yield('subheading', 'Artikel dari tabel tbpost database 3e.')</p>
        </div>
        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif
        <div class="row">
            <div class="col-content">
                @yield('content')
            </div>
            <aside class="col-sidebar">
                <div class="widget search">
                    <form action="{{ url('/blog') }}" method="get" role="search">
                        <input type="text" name="cari" class="search_box" autocomplete="off" placeholder="Search Here" value="{{ $cari ?? '' }}">
                        <button type="submit">Cari</button>
                    </form>
                </div>
                <div class="widget categories">
                    <h3>Categories</h3>
                    <ul class="blog_category">
                        @foreach ($categories as $category)
                            <li><a href="{{ url('/blog?kategori='.$category->id_kategori) }}">{{ $category->kategori }} <span class="badge">{{ $category->total }}</span></a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="widget">
                    <h3>Artikel Terbaru</h3>
                    <ul class="latest">
                        @forelse ($latest as $item)
                            <li>
                                <a href="{{ url('/blog/detail?id='.$item->id_post) }}">{{ $item->judul_post }}</a>
                                <span>{{ $item->tanggal }}</span>
                            </li>
                        @empty
                            <li>Belum ada artikel terbit.</li>
                        @endforelse
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<footer id="footer">
    <div class="container">
        <p>Blog Praktikum Pemrograman Web &mdash; data artikel, kategori, dan menu dari database 3e.</p>
    </div>
</footer>
</body>
</html>
