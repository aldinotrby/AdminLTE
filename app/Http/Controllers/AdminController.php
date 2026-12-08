<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $menus = DB::table('tbmenu')->orderBy('id_menu')->get();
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
            'menu' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'urutan' => ['required', 'integer', 'min:0'],
            'id_induk' => ['nullable', 'integer', 'min:0'],
            'target' => ['nullable', 'string', 'max:255'],
        ]);

        DB::table('tbmenu')->insert([
            'menu' => $data['menu'],
            'link' => $data['link'] ?? null,
            'urutan' => $data['urutan'],
            'id_induk' => $data['id_induk'] ?? 0,
            'target' => $data['target'] ?: null,
        ]);

        return redirect('/menunav')->with('status', 'Menu baru berhasil ditambahkan.');
    }

    public function menunav_edit(Request $request): View|RedirectResponse
    {
        $menu = DB::table('tbmenu')->where('id_menu', $request->query('id'))->first();

        if (! $menu) {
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
            'menu' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'urutan' => ['required', 'integer', 'min:0'],
            'id_induk' => ['nullable', 'integer', 'min:0'],
            'target' => ['nullable', 'string', 'max:255'],
        ]);

        DB::table('tbmenu')->where('id_menu', $data['id_menu'])->update([
            'menu' => $data['menu'],
            'link' => $data['link'] ?? null,
            'urutan' => $data['urutan'],
            'id_induk' => $data['id_induk'] ?? 0,
            'target' => $data['target'] ?: null,
        ]);

        return redirect('/menunav')->with('status', 'Menu berhasil diubah.');
    }

    public function menunav_hapus(Request $request): RedirectResponse
    {
        DB::table('tbmenu')->where('id_menu', $request->query('id'))->delete();

        return redirect('/menunav')->with('status', 'Menu berhasil dihapus.');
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
}
