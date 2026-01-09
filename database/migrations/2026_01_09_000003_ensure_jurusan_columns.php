<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('jurusans', 'kuota_per_kelas')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->integer('kuota_per_kelas')->default(30)->after('nama_jurusan');
            });
        }

        if (! Schema::hasColumn('jurusans', 'max_kelas')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->integer('max_kelas')->default(1)->after('kuota_per_kelas');
            });
        }

        if (! Schema::hasColumn('jurusans', 'singkatan')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->string('singkatan')->nullable()->after('max_kelas');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('jurusans', 'singkatan')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->dropColumn('singkatan');
            });
        }

        if (Schema::hasColumn('jurusans', 'max_kelas')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->dropColumn('max_kelas');
            });
        }

        if (Schema::hasColumn('jurusans', 'kuota_per_kelas')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->dropColumn('kuota_per_kelas');
            });
        }
    }
};
