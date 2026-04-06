<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('stok');
            $table->string('penerbit')->nullable()->after('deskripsi');
            $table->year('tahun_terbit')->nullable()->after('penerbit');
            $table->integer('jumlah_halaman')->nullable()->after('tahun_terbit');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'penerbit', 'tahun_terbit', 'jumlah_halaman']);
        });
    }
};
