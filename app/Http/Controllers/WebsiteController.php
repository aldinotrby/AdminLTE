<?php

namespace App\Http\Controllers;

use DateTimeImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function navigasi(Request $request): View
    {
        $menus = $this->menus();
        $page = trim((string) $request->query('page', ''));

        if ($page === '') {
            return view('website.navigasi', [
                'menus' => $menus,
                'judul' => 'Home',
                'isi' => null,
                'isHome' => true,
            ]);
        }

        $key = Str::slug($page);
        $aliases = ['service' => 'services'];
        $lookup = $aliases[$key] ?? $key;

        $row = DB::table('tbpage')->get()
            ->first(fn ($item) => Str::slug((string) $item->judul_page) === $lookup);

        if ($row) {
            $judul = $row->judul_page;
            $isi = $row->isi_page;
        } else {
            $menu = $menus->flatMap(fn ($parent) => collect([$parent])->concat($parent->children))
                ->first(fn ($item) => Str::slug((string) $item->menu) === $key);
            $judul = $menu->menu ?? Str::title(str_replace('-', ' ', $key));
            $isi = null;
        }

        return view('website.navigasi', [
            'menus' => $menus,
            'judul' => $judul,
            'isi' => $isi,
            'isHome' => false,
        ]);
    }

    public function blog(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $kategoriId = $request->query('kategori');

        $query = $this->publishedPosts();
        $kategoriAktif = null;

        if (is_numeric($kategoriId)) {
            $kategoriAktif = DB::table('tbkategori')->where('id_kategori', (int) $kategoriId)->first();
            if ($kategoriAktif) {
                $query->where('tbpost.id_kategori', (int) $kategoriId);
            }
        }

        if ($cari !== '') {
            $like = '%'.addcslashes($cari, '%_\\').'%';
            $query->where(function ($q) use ($like) {
                $q->where('tbpost.judul_post', 'like', $like)
                    ->orWhere('tbpost.isi_post', 'like', $like);
            });
        }

        // Lima artikel per halaman supaya pagination bawaan template
        // Corlate di bawah daftar artikel benar-benar berfungsi, bukan
        // sekadar hiasan. withQueryString menjaga filter kategori dan
        // kata pencarian tetap terbawa saat pindah halaman.
        $posts = $query->orderByDesc('tbpost.tgl_post')->orderByDesc('tbpost.id_post')
            ->paginate(5)->withQueryString()
            ->through(fn ($post) => $this->decoratePost($post));

        return view('website.blog', array_merge($this->blogSidebar($cari), [
            'posts' => $posts,
            'cari' => $cari,
            'kategoriAktif' => $kategoriAktif,
        ]));
    }

    public function blogDetail(Request $request): View|RedirectResponse
    {
        $post = $this->publishedPosts()
            ->where('tbpost.id_post', (int) $request->query('id', 0))
            ->first();

        if (! $post) {
            return redirect('/blog')->with('status', 'Artikel tidak ditemukan atau belum diterbitkan.');
        }

        return view('website.blog_detail', array_merge($this->blogSidebar(''), [
            'post' => $this->decoratePost($post),
            'cari' => '',
        ]));
    }

    private function menus(): Collection
    {
        $rows = DB::table('tbmenu')
            ->orderBy('urutan')->orderBy('id_menu')->get()
            ->map(function ($row) {
                $row->url = $this->menuUrl($row);
                $target = trim((string) ($row->target ?? ''));
                $row->target = in_array($target, ['_blank', '_self', '_parent', '_top'], true) ? $target : '';
                $row->children = collect();

                return $row;
            });

        $ids = $rows->pluck('id_menu')->map(fn ($id) => (int) $id)->all();
        $parents = $rows->filter(fn ($row) => (int) $row->id_induk === 0 || ! in_array((int) $row->id_induk, $ids, true))->values();

        foreach ($parents as $parent) {
            $parent->children = $rows
                ->filter(fn ($row) => (int) $row->id_induk === (int) $parent->id_menu)
                ->values();
        }

        return $parents;
    }

    private function menuUrl(object $row): string
    {
        $link = trim((string) ($row->link ?? ''));

        if (Str::startsWith($link, '?')) {
            return url('/navigasi'.$link);
        }

        if (preg_match('#^(https?://|/)#', $link) === 1) {
            return Str::startsWith($link, '/') ? url($link) : $link;
        }

        $slug = Str::slug((string) $row->menu);

        return $slug === 'home' ? url('/navigasi') : url('/navigasi?page='.$slug);
    }

    private function publishedPosts()
    {
        return DB::table('tbpost')
            ->leftJoin('tbkategori', 'tbkategori.id_kategori', '=', 'tbpost.id_kategori')
            ->select('tbpost.*', 'tbkategori.kategori')
            ->where('tbpost.status', 1)
            ->whereRaw("TRIM(tbpost.judul_post) <> ''");
    }

    private function blogSidebar(string $cari): array
    {
        $categories = DB::table('tbkategori')
            ->leftJoin('tbpost', function ($join) {
                $join->on('tbpost.id_kategori', '=', 'tbkategori.id_kategori')
                    ->where('tbpost.status', 1)
                    ->whereRaw("TRIM(tbpost.judul_post) <> ''");
            })
            ->select('tbkategori.id_kategori', 'tbkategori.kategori')
            ->selectRaw('COUNT(tbpost.id_post) as total')
            ->groupBy('tbkategori.id_kategori', 'tbkategori.kategori')
            ->orderBy('tbkategori.id_kategori')
            ->get();

        $latest = $this->publishedPosts()
            ->orderByDesc('tbpost.tgl_post')->orderByDesc('tbpost.id_post')
            ->limit(5)->get()
            ->map(fn ($post) => $this->decoratePost($post));

        return [
            'menus' => $this->menus(),
            'categories' => $categories,
            'latest' => $latest,
            'cari' => $cari,
        ];
    }

    private function decoratePost(object $post): object
    {
        $post->tanggal = $this->formatTanggal((string) ($post->tgl_post ?? ''));
        $post->tanggal_singkat = $this->formatTanggalSingkat((string) ($post->tgl_post ?? ''));
        $text = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) ($post->isi_post ?? ''))));
        $post->ringkasan = Str::limit($text, 360);

        return $post;
    }

    private function formatTanggal(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return 'Tanpa tanggal';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();

        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return $value;
        }

        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $date->format('j').' '.$bulan[(int) $date->format('n')].' '.$date->format('Y');
    }
    /**
     * Tanggal gaya entry-meta template Corlate, mis. "07  NOV".
     */
    private function formatTanggalSingkat(string $value): string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', trim($value));
        $errors = DateTimeImmutable::getLastErrors();

        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return '--';
        }

        return strtoupper($date->format('d  M'));
    }
}
