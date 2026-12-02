<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TbmenuSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('tbmenu')->count() > 0) {
            return;
        }

        $now = now();

        DB::table('tbmenu')->insert([
            ['menu' => 'Home', 'link' => null, 'urutan' => 1, 'induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'About', 'link' => '?page=about', 'urutan' => 2, 'induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'Service', 'link' => null, 'urutan' => 3, 'induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'Pages', 'link' => null, 'urutan' => 4, 'induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'Page 1', 'link' => null, 'urutan' => 1, 'induk' => 'Pages', 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'Page 2', 'link' => null, 'urutan' => 2, 'induk' => 'Pages', 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'Page 3', 'link' => null, 'urutan' => 3, 'induk' => 'Pages', 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'Contact', 'link' => null, 'urutan' => 6, 'induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['menu' => 'My New Menu', 'link' => 'link', 'urutan' => 4, 'induk' => null, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
