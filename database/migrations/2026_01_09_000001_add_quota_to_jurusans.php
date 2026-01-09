<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('jurusans', function (Blueprint $table) {
        // Hanya tambah jika kolom belum ada
        if (!Schema::hasColumn('jurusans', 'kuota_per_kelas')) {
            $table->integer('kuota_per_kelas')->default(30)->after('nama_jurusan');
        }
        
        // Hanya tambah jika kolom belum ada
        if (!Schema::hasColumn('jurusans', 'max_kelas')) {
            $table->integer('max_kelas')->default(1)->after('kuota_per_kelas');
        }
    });
}

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn(['kuota_per_kelas','max_kelas','singkatan']);
        });
    }
};
