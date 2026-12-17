<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            if (!Schema::hasColumn('menu', 'label')) {
                $table->string('label')->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('menu', 'foto_url')) {
                $table->string('foto_url')->nullable()->after('label');
            }
        });
    }

    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            if (Schema::hasColumn('menu', 'foto_url')) {
                $table->dropColumn('foto_url');
            }
            if (Schema::hasColumn('menu', 'label')) {
                $table->dropColumn('label');
            }
        });
    }
};