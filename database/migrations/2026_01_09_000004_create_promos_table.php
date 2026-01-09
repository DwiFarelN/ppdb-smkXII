<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('nama_promo');
            $table->text('deskripsi')->nullable();
            $table->enum('tipe', ['percent', 'nominal'])->default('percent');
            $table->decimal('nilai', 10, 2)->default(0); // percent or nominal
            $table->boolean('active')->default(false);
            $table->unsignedBigInteger('gelombang_id')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();

            $table->foreign('gelombang_id')->references('id')->on('gelombangs')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
