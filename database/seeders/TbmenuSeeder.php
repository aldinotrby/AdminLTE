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

        DB::table('tbmenu')->insert([
            ['menu' => 'Home', 'link' => null, 'urutan' => 1, 'id_induk' => 0, 'target' => null],
            ['menu' => 'About', 'link' => '?page=about', 'urutan' => 2, 'id_induk' => 0, 'target' => null],
            ['menu' => 'Service', 'link' => null, 'urutan' => 3, 'id_induk' => 0, 'target' => null],
            ['menu' => 'Pages', 'link' => null, 'urutan' => 4, 'id_induk' => 0, 'target' => null],
            ['menu' => 'Page 1', 'link' => null, 'urutan' => 1, 'id_induk' => 4, 'target' => null],
            ['menu' => 'Page 2', 'link' => null, 'urutan' => 2, 'id_induk' => 4, 'target' => null],
            ['menu' => 'Page 3', 'link' => null, 'urutan' => 3, 'id_induk' => 4, 'target' => null],
            ['menu' => 'Contact', 'link' => null, 'urutan' => 6, 'id_induk' => 0, 'target' => null],
            ['menu' => 'My New Menu', 'link' => 'link', 'urutan' => 4, 'id_induk' => 0, 'target' => '_blank'],
        ]);
    }
}
