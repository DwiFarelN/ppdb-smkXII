<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('pendaftarans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('jurusan_id')->constrained();
        $table->string('no_pendaftaran')->unique();
        $table->string('nisn', 10);
        $table->string('nama_lengkap');
        $table->string('asal_sekolah');
        $table->decimal('nilai_rata_rata', 5, 2);
        
        // Tambahan data Ortu/Wali dari langkah sebelumnya
        $table->string('nama_ayah')->nullable();
        $table->string('nama_ibu')->nullable();
        $table->string('nama_wali')->nullable();
        $table->string('no_hp_ortu')->nullable();

        // Tambahan fitur Pembayaran Baru
        $table->string('bukti_pembayaran')->nullable();
        $table->enum('status_pembayaran', ['belum_bayar', 'menunggu_konfirmasi', 'lunas'])->default('belum_bayar');

        $table->enum('status_ppdb', ['pending', 'terverifikasi', 'lulus', 'tidak_lulus'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
