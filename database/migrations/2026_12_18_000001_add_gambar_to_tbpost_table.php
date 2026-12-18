<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbpost') && ! Schema::hasColumn('tbpost', 'gambar')) {
            Schema::table('tbpost', function (Blueprint $table) {
                $table->string('gambar')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tbpost') && Schema::hasColumn('tbpost', 'gambar')) {
            Schema::table('tbpost', function (Blueprint $table) {
                $table->dropColumn('gambar');
            });
        }
    }
};
