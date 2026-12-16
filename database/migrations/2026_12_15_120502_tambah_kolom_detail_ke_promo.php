<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promo', function (Blueprint $table) {
            $ada = fn (string $n) => Schema::hasColumn('promo', $n);

            if (! $ada('nama'))            $table->string('nama', 100)->nullable();
            if (! $ada('slug'))            $table->string('slug')->nullable()->unique();
            if (! $ada('tagline'))         $table->string('tagline')->nullable();
            if (! $ada('deskripsi'))       $table->text('deskripsi')->nullable();
            if (! $ada('kode'))            $table->string('kode', 30)->nullable()->unique();
            if (! $ada('potongan'))        $table->string('potongan', 50)->nullable();
            if (! $ada('hari_berlaku'))    $table->string('hari_berlaku', 100)->nullable();
            if (! $ada('jam_mulai'))       $table->time('jam_mulai')->nullable();
            if (! $ada('jam_selesai'))     $table->time('jam_selesai')->nullable();
            if (! $ada('tanggal_mulai'))   $table->date('tanggal_mulai')->nullable();
            if (! $ada('tanggal_selesai')) $table->date('tanggal_selesai')->nullable();
            if (! $ada('syarat'))          $table->text('syarat')->nullable();
            if (! $ada('cara_klaim'))      $table->text('cara_klaim')->nullable();
            if (! $ada('gambar'))          $table->string('gambar')->nullable();
            if (! $ada('status_aktif'))    $table->boolean('status_aktif')->default(true);
        });
    }

    public function down(): void
    {
        //
    }
};