<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftarans', 'gelombang_id')) {
                $table->unsignedBigInteger('gelombang_id')->nullable()->after('user_id');
                $table->foreign('gelombang_id')->references('id')->on('gelombangs')->onDelete('set null');
            }

            if (! Schema::hasColumn('pendaftarans', 'promo_id')) {
                $table->unsignedBigInteger('promo_id')->nullable()->after('gelombang_id');
                $table->foreign('promo_id')->references('id')->on('promos')->onDelete('set null');
            }

            if (! Schema::hasColumn('pendaftarans', 'final_biaya')) {
                $table->decimal('final_biaya', 10, 2)->nullable()->after('bukti_pembayaran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (Schema::hasColumn('pendaftarans','final_biaya')) {
                $table->dropColumn('final_biaya');
            }
            if (Schema::hasColumn('pendaftarans','promo_id')) {
                $table->dropForeign(['promo_id']);
                $table->dropColumn('promo_id');
            }
            if (Schema::hasColumn('pendaftarans','gelombang_id')) {
                $table->dropForeign(['gelombang_id']);
                $table->dropColumn('gelombang_id');
            }
        });
    }
};
