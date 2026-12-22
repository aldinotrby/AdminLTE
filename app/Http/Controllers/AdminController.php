<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    public function page1(): View
    {
        return view('admin.page1');
    }

    public function page2(): View
    {
        return view('admin.page2');
    }

    public function menunav(): View
    {
        $menus = DB::table('tbmenu')->orderBy('urutan')->orderBy('id_menu')->get();
        $indukNames = DB::table('tbmenu')->pluck('menu', 'id_menu');

        return view('admin.menunav', compact('menus', 'indukNames'));
    }

    public function menunav_tambah(): View
    {
        return view('admin.menunav_form', [
            'menu' => null,
            'indukOptions' => DB::table('tbmenu')->orderBy('id_menu')->pluck('menu', 'id_menu'),
        ]);
    }

    public function menunav_tambah_simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:200'],
            'urutan' => ['required', 'integer', 'min:0'],
            'id_induk' => ['nullable', 'integer', 'min:0'],
            'target' => ['nullable', 'string', 'max:10'],
        ]);

        DB::table('tbmenu')->insert([
            'menu' => $data['menu'],
            'link' => trim((string) ($data['link'] ?? '')),
            'urutan' => $data['urutan'],
            'id_induk' => $data['id_induk'] ?? 0,
            'target' => trim((string) ($data['target'] ?? '')),
        ]);

        return redirect('/menunav')->with('status', 'Menu baru berhasil ditambahkan.');
    }

    public function menunav_edit(Request $request): View|RedirectResponse
    {
        $menu = DB::table('tbmenu')->where('id_menu', $request->query('id'))->first();

        if (!$menu) {
            return redirect('/menunav')->with('status', 'Menu tidak ditemukan.');
        }

        return view('admin.menunav_form', [
            'menu' => $menu,
            'indukOptions' => DB::table('tbmenu')->where('id_menu', '!=', $menu->id_menu)->orderBy('id_menu')->pluck('menu', 'id_menu'),
        ]);
    }

    public function menunav_edit_simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_menu' => ['required', 'integer'],
            'menu' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:200'],
            'urutan' => ['required', 'integer', 'min:0'],
            'id_induk' => ['nullable', 'integer', 'min:0'],
            'target' => ['nullable', 'string', 'max:10'],
        ]);

        DB::table('tbmenu')->where('id_menu', $data['id_menu'])->update([
            'menu' => $data['menu'],
            'link' => trim((string) ($data['link'] ?? '')),
            'urutan' => $data['urutan'],
            'id_induk' => $data['id_induk'] ?? 0,
            'target' => trim((string) ($data['target'] ?? '')),
        ]);

        return redirect('/menunav')->with('status', 'Menu berhasil diubah.');
    }

    public function menunav_urutan_tambah(Request $request): RedirectResponse
    {
<<<<<<< HEAD
        $menu = DB::table('tbmenu')->where('urutan', $request->query('urutan'))->first();

        if (!$menu) {
            return redirect('/menunav')->OrderBy('urutan');
        }

        return view('admin.menunav_tambah', [
            'menu' => $menu,
            'indukOptions' => DB::table('tbmenu')->where('urutan', '!=', $menu->id_menu)->orderBy('urutan')->pluck('menu', 'urutan'),
        ]);
    }


    public function menunav_u_kurang(Request $request): View|RedirectResponse
    {
        $menu = DB::table('tbmenu')->where('urutan', $request->query('urutan'))->first();
=======
        $menu = DB::table('tbmenu')->where('id_menu', $request->query('id'))->first();
>>>>>>> 308485335a51d816c0f816678b1f4535da2b7843

        if (!$menu) {
            return redirect('/menunav')->with('status', 'Menu tidak ditemukan.');
        }

        DB::table('tbmenu')->where('id_menu', $menu->id_menu)->increment('urutan');

        return redirect('/menunav')->with('status', 'Urutan menu '.$menu->menu.' dinaikkan menjadi '.($menu->urutan + 1).'.');
    }

    public function menunav_urutan_kurang(Request $request): RedirectResponse
    {
        $menu = DB::table('tbmenu')->where('id_menu', $request->query('id'))->first();

        if (!$menu) {
            return redirect('/menunav')->with('status', 'Menu tidak ditemukan.');
        }

        if ($menu->urutan <= 0) {
            return redirect('/menunav')->with('status', 'Urutan menu '.$menu->menu.' sudah paling kecil (0).');
        }

        DB::table('tbmenu')->where('id_menu', $menu->id_menu)->decrement('urutan');

        return redirect('/menunav')->with('status', 'Urutan menu '.$menu->menu.' diturunkan menjadi '.($menu->urutan - 1).'.');
    }

    public function menunav_hapus(Request $request): RedirectResponse
    {
        DB::table('tbmenu')->where('id_menu', $request->query('id'))->delete();

        return redirect('/menunav')->with('status', 'Menu berhasil dihapus.');
    }

    public function artikel(): View
    {
        $posts = DB::table('tbpost')
            ->leftJoin('tbkategori', 'tbkategori.id_kategori', '=', 'tbpost.id_kategori')
            ->select('tbpost.*', 'tbkategori.kategori')
            ->orderBy('tbpost.id_post')
            ->get();

        return view('admin.artikel', compact('posts'));
    }

    public function artikel_tambah(): View
    {
        return view('admin.artikel_form', [
            'post' => null,
            'categories' => DB::table('tbkategori')->orderBy('id_kategori')->get(),
        ]);
    }

    public function artikel_tambah_simpan(Request $request): RedirectResponse
    {
        $data = $this->validateArtikel($request);
        $data['gambar'] = $request->hasFile('gambar')
            ? $this->simpanGambar($request->file('gambar'))
            : null;

        DB::table('tbpost')->insert($data);

        return redirect('/artikel')->with('status', 'Artikel baru berhasil ditambahkan.');
    }

    public function artikel_edit(Request $request): View|RedirectResponse
    {
        $post = DB::table('tbpost')->where('id_post', $request->query('id'))->first();

        if (!$post) {
            return redirect('/artikel')->with('status', 'Artikel tidak ditemukan.');
        }

        return view('admin.artikel_form', [
            'post' => $post,
            'categories' => DB::table('tbkategori')->orderBy('id_kategori')->get(),
        ]);
    }

    public function artikel_edit_simpan(Request $request): RedirectResponse
    {
        $request->validate(['id_post' => ['required', 'integer']]);

        $post = DB::table('tbpost')->where('id_post', (int) $request->input('id_post'))->first();

        if (!$post) {
            return redirect('/artikel')->with('status', 'Artikel tidak ditemukan.');
        }

        $data = $this->validateArtikel($request);
        $gambarLama = $post->gambar ?? null;
        $hapusLama = false;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
            $hapusLama = true;
        } elseif ($request->boolean('hapus_gambar')) {
            $data['gambar'] = null;
            $hapusLama = true;
        }
        // Tanpa file baru dan tanpa centang hapus, kolom gambar tidak disentuh.

        DB::table('tbpost')->where('id_post', $post->id_post)->update($data);

        if ($hapusLama) {
            $this->hapusFileGambar($gambarLama);
        }

        return redirect('/artikel')->with('status', 'Artikel berhasil diubah.');
    }

    public function artikel_hapus(Request $request): RedirectResponse
    {
        $post = DB::table('tbpost')->where('id_post', $request->query('id'))->first();

        if ($post) {
            DB::table('tbpost')->where('id_post', $post->id_post)->delete();
            $this->hapusFileGambar($post->gambar ?? null);
        }

        return redirect('/artikel')->with('status', 'Artikel berhasil dihapus.');
    }

    /**
     * Halaman admin yang hanya menampilkan gambar dari tabel tbpost.
     *
     * Query-nya sengaja hanya mengambil id_post, judul_post, dan gambar:
     * isi artikel, kategori, dan tanggal tidak ikut diambil karena memang
     * tidak ditampilkan di halaman ini. Judul hanya dipakai sebagai
     * keterangan kecil di bawah tiap gambar.
     */
    public function gambar(): View
    {
        $gambars = DB::table('tbpost')
            ->select('id_post', 'judul_post', 'gambar')
            ->orderBy('id_post')
            ->get();

        return view('admin.gambar', compact('gambars'));
    }

    private function validateArtikel(Request $request): array
    {
        $data = $request->validate([
            'judul_post' => ['required', 'string', 'max:100'],
            'isi_post' => ['required', 'string'],
            'tgl_post' => ['required', 'date_format:Y-m-d'],
            'id_kategori' => ['required', 'integer', 'exists:tbkategori,id_kategori'],
            'status' => ['required', 'integer', 'in:0,1'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'hapus_gambar' => ['nullable', 'boolean'],
        ]);

        return [
            'judul_post' => trim($data['judul_post']),
            'isi_post' => $data['isi_post'],
            'tgl_post' => $data['tgl_post'],
            'id_kategori' => (int) $data['id_kategori'],
            'status' => (int) $data['status'],
        ];
    }

    private function simpanGambar(UploadedFile $file): string
    {
        $folder = public_path('uploads/artikel');

        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $ekstensi = strtolower($file->extension() ?: 'jpg');
        $nama = now()->format('YmdHis') . '-' . Str::random(10) . '.' . $ekstensi;
        $file->move($folder, $nama);

        return 'uploads/artikel/' . $nama;
    }

    private function hapusFileGambar(?string $path): void
    {
        try {
            if ($path) {
                $file = public_path('uploads/artikel/' . basename($path));

                if (is_file($file)) {
                    unlink($file);
                }
            }
        } catch (\Throwable) {
            // File lama yang gagal dihapus tidak boleh menggagalkan simpan.
        }
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }


    // BELAJAR
    public function kategori()
    {
        $kategoris = DB::table('tbkategori')->get();
        return view('admin.kategori', compact('kategoris'));
    }

    


}
