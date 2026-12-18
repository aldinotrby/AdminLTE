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
            ['menu' => 'Home', 'link' => '', 'urutan' => 1, 'id_induk' => 0, 'target' => ''],
            ['menu' => 'About', 'link' => '?page=about', 'urutan' => 2, 'id_induk' => 0, 'target' => ''],
            ['menu' => 'Service', 'link' => '', 'urutan' => 3, 'id_induk' => 0, 'target' => ''],
            ['menu' => 'Pages', 'link' => '', 'urutan' => 4, 'id_induk' => 0, 'target' => ''],
            ['menu' => 'Page 1', 'link' => '', 'urutan' => 1, 'id_induk' => 4, 'target' => ''],
            ['menu' => 'Page 2', 'link' => '', 'urutan' => 2, 'id_induk' => 4, 'target' => ''],
            ['menu' => 'Page 3', 'link' => '', 'urutan' => 3, 'id_induk' => 4, 'target' => ''],
            ['menu' => 'Contact', 'link' => '', 'urutan' => 6, 'id_induk' => 0, 'target' => ''],
            ['menu' => 'My New Menu', 'link' => 'link', 'urutan' => 4, 'id_induk' => 0, 'target' => '_blank'],
        ]);
    }
}
