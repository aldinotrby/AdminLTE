<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        $this->call(TbmenuSeeder::class);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Mengisi kolom gambar tbpost yang masih kosong. Untuk database 3e
        // yang sudah berisi, jalankan seeder ini sendiri supaya Test User
        // di atas tidak ikut dibuat lagi:
        //     php artisan db:seed --class=GambarPostSeeder
        $this->call(GambarPostSeeder::class);
    }
}
