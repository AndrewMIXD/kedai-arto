<?php

use App\Models\Promo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Kolom tambahan yang dibutuhkan layar POS sesuai desain Figma.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->string('sub_grup', 40)->nullable();
            $table->string('catatan_kartu', 60)->nullable();
            $table->json('opsi')->nullable();
            $table->unsignedSmallInteger('urutan')->default(999);
            $table->softDeletes();
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('nama_pemesan', 60)->nullable();
            $table->string('catatan', 255)->nullable();
        });

        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->string('opsi', 255)->nullable();
            $table->string('catatan', 255)->nullable();
        });

        Schema::table('promo', function (Blueprint $table) {
            $table->unsignedInteger('min_belanja')->nullable();
            $table->unsignedInteger('batas_pemakaian')->nullable();
            $table->boolean('tampil_publik')->default(true);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('pin')->nullable();
        });

        // Promo lama yang slug-nya kosong bikin halaman /promo error
        Promo::whereNull('slug')->orWhere('slug', '')->get()->each->save();
    }

    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->dropColumn(['sub_grup', 'catatan_kartu', 'opsi', 'urutan', 'deleted_at']);
        });
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn(['nama_pemesan', 'catatan']);
        });
        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->dropColumn(['opsi', 'catatan']);
        });
        Schema::table('promo', function (Blueprint $table) {
            $table->dropColumn(['min_belanja', 'batas_pemakaian', 'tampil_publik']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('pin');
        });
    }
};
