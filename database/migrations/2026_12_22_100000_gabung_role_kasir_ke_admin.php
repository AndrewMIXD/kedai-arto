<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Role kasir dilebur ke admin, jadi cuma ada satu role dan satu PIN
    public function up(): void
    {
        DB::table('users')->where('email', 'kasir@kedaiarto.test')->update(['pin' => null]);
        DB::table('users')->where('role', 'kasir')->update(['role' => 'admin']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 10)->default('admin')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 10)->default('kasir')->change();
        });
    }
};
