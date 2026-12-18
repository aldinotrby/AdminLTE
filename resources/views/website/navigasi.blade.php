<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }} | Navigasi</title>
    <style>
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; color: #222; }
        .wrap { width: 1000px; max-width: 100%; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; }
        .header { background: yellow; height: 150px; }
        .header td, .footer td { text-align: center; font-size: 24px; }
        .nav { padding: 12px 16px; }
        .nav ul { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 8px 24px; align-items: flex-start; }
        .nav ul ul { display: block; margin: 6px 0 0 14px; }
        .nav li { margin: 2px 0; }
        .nav a { color: #0645ad; text-decoration: none; }
        .nav a:hover { text-decoration: underline; }
        .main { background: green; min-height: 300px; }
        .main td { vertical-align: top; padding: 24px; }
        .main .left { width: 220px; text-align: center; color: #fff; font-size: 20px; }
        .main .content { color: #fff; line-height: 1.7; }
        .main .content h1 { margin-top: 0; }
        .footer { background: lime; height: 100px; }
    </style>
</head>
<body>
<div class="wrap">
    <table class="header">
        <tr>
            <td>Header</td>
        </tr>
    </table>
    <table>
        <tr>
            <td class="nav">
                <ul>
                    @foreach ($menus as $menu)
                        <li>
                            <a href="{{ $menu->url }}" @if ($menu->target) target="{{ $menu->target }}" rel="noopener" @endif>{{ $menu->menu }}</a>
                            @if ($menu->children->isNotEmpty())
                                <ul>
                                    @foreach ($menu->children as $child)
                                        <li><a href="{{ $child->url }}" @if ($child->target) target="{{ $child->target }}" rel="noopener" @endif>{{ $child->menu }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                    <li><a href="{{ url('/blog') }}">Blog</a></li>
                </ul>
            </td>
        </tr>
    </table>
    <table class="main">
        <tr>
            <td class="left">Left</td>
            <td class="content">
                <h1>{{ $judul }}</h1>
                @if ($isHome)
                    <p>Home</p>
                @elseif ($isi !== null && trim((string) $isi) !== '')
                    <p>{!! nl2br(e($isi)) !!}</p>
                @else
                    <p>Isi halaman {{ $judul }} belum ada di tabel tbpage.</p>
                @endif
            </td>
        </tr>
    </table>
    <table class="footer">
        <tr>
            <td>Footer</td>
        </tr>
    </table>
</div>
</body>
</html>
