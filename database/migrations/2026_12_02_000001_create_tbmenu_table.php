<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbmenu', function (Blueprint $table) {
            $table->id('id_menu');
            $table->string('menu', 100);
            $table->string('link', 200)->default('');
            $table->integer('urutan')->default(0);
            $table->integer('id_induk')->default(0);
            $table->string('target', 10)->default('');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbmenu');
    }
};
