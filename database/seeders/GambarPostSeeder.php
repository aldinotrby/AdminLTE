<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Mengisi kolom gambar pada tabel tbpost supaya terisi semua.
 *
 * Tiap baris dipasangkan dengan file gambar yang sesuai judulnya, dan
 * path yang disimpan formatnya sama persis dengan hasil upload lewat form
 * artikel (AdminController::simpanGambar), yaitu
 * "uploads/artikel/nama-file.jpg", sehingga view cukup memanggil asset().
 * File gambarnya sendiri ditaruh di public/uploads/artikel/.
 *
 * Seeder ini hanya mengisi baris yang kolom gambarnya masih kosong, jadi
 * gambar yang sudah diupload sendiri lewat form tidak akan tertimpa dan
 * seeder aman dijalankan berulang-ulang. Baris tbpost tidak ada yang
 * dihapus atau ditambah.
 *
 * Cara menjalankan:
 *     php artisan db:seed --class=GambarPostSeeder
 */
class GambarPostSeeder extends Seeder
{
    /**
     * Pemetaan id_post => nama file gambar di public/uploads/artikel/.
     *
     * Id 17, 19, 20, 21, dan 22 judulnya kosong di database, jadi
     * gambarnya berupa penanda "Tanpa Judul" bernomor id masing-masing.
     *
     * @var array<int, string>
     */
    private array $gambar = [
        1 => '01-tripod.jpg',            // Tripod
        2 => '02-lensa-tetap.jpg',       // Lensa Tetap (Fix)
        3 => '03-diafragma.jpg',         // Diafragma
        4 => '04-filter-lensa.jpg',      // Filter Lensa
        5 => '05-gethuk.jpg',            // Gethuk
        6 => '06-tahu-takwa.jpg',        // Tahu Takwa
        7 => '07-rujak-cingur.jpg',      // Rujak Cingur
        8 => '08-martabak.jpg',          // Martabak
        9 => '09-tuban.jpg',             // Tuban
        10 => '10-kediri.jpg',           // Kediri
        11 => '11-malang.jpg',           // Malang
        12 => '12-nganjuk.jpg',          // Nganjuk
        13 => '13-sayur-asem.jpg',       // Sayur Asem
        14 => '14-sayur-lodeh.jpg',      // Sayur Lodeh
        15 => '15-tempe-mendoan.jpg',    // Tempe Mendoan
        16 => '16-wedang-jahe.jpg',      // Wedang Jahe
        17 => '17-tanpa-judul.png',      // (judul kosong)
        18 => '18-coba1.png',            // coba1
        19 => '19-tanpa-judul.png',      // (judul kosong)
        20 => '20-tanpa-judul.png',      // (judul kosong)
        21 => '21-tanpa-judul.png',      // (judul kosong)
        22 => '22-tanpa-judul.png',      // (judul kosong)
        23 => '23-aldino.png',           // Aldino
        24 => '24-aldino.png',           // Aldino
    ];

    public function run(): void
    {
        if (! Schema::hasTable('tbpost')) {
            $this->command?->warn('Tabel tbpost tidak ditemukan, GambarPostSeeder dilewati. Seeder ini memang hanya untuk database 3e yang sudah punya tabel tbpost.');

            return;
        }

        if (! Schema::hasColumn('tbpost', 'gambar')) {
            throw new RuntimeException(
                'Kolom gambar belum ada di tabel tbpost, jadi GambarPostSeeder belum bisa jalan. '.
                'Jalankan "php artisan migrate" dulu (migrasi biasa, bukan migrate:fresh, supaya data artikel tidak hilang), '.
                'lalu ulangi "php artisan db:seed --class=GambarPostSeeder".'
            );
        }

        $terisi = 0;
        $sudahAda = 0;
        $tidakDitemukan = [];

        foreach ($this->gambar as $idPost => $namaFile) {
            $baris = DB::table('tbpost')->where('id_post', $idPost)->first();

            if (! $baris) {
                $tidakDitemukan[] = $idPost;

                continue;
            }

            // Syarat "masih kosong" ikut ditulis di query update-nya, jadi
            // gambar hasil upload sendiri tidak mungkin tertimpa.
            $terisi += DB::table('tbpost')
                ->where('id_post', $idPost)
                ->where(function ($query) {
                    $query->whereNull('gambar')->orWhere('gambar', '');
                })
                ->update(['gambar' => 'uploads/artikel/'.$namaFile]);

            if (! empty($baris->gambar)) {
                $sudahAda++;
            }
        }

        $total = DB::table('tbpost')->count();
        $kosong = DB::table('tbpost')
            ->where(function ($query) {
                $query->whereNull('gambar')->orWhere('gambar', '');
            })
            ->count();

        $this->command?->info("GambarPostSeeder: {$terisi} baris baru terisi, {$sudahAda} baris sudah punya gambar jadi tidak diubah.");
        $this->command?->info("Kolom gambar tbpost sekarang terisi ".($total - $kosong)." dari {$total} baris.");

        if ($tidakDitemukan !== []) {
            $this->command?->warn('Id tbpost ini tidak ditemukan di database, jadi dilewati: '.implode(', ', $tidakDitemukan).'.');
        }

        // Path di database saja tidak cukup: file gambarnya juga harus ada,
        // kalau tidak halamannya menampilkan gambar rusak. Yang dicek hanya
        // file yang memang ditunjuk kolom gambar setelah seeder jalan.
        $fileHilang = DB::table('tbpost')
            ->whereIn('id_post', array_keys($this->gambar))
            ->pluck('gambar')
            ->filter()
            ->unique()
            ->reject(fn (string $path) => is_file(public_path($path)))
            ->map(fn (string $path) => basename($path))
            ->all();

        if ($fileHilang !== []) {
            $this->command?->warn(
                count($fileHilang).' file gambar belum ditemukan di public/uploads/artikel/ ('.
                implode(', ', $fileHilang).
                '). Ekstrak dulu file gambarnya ke folder itu, baru gambarnya muncul di halaman /gambar.'
            );
        }
    }
}
