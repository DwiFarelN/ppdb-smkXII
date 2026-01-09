<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('gelombangs', 'active')) {
            Schema::table('gelombangs', function (Blueprint $table) {
                $table->boolean('active')->default(true)->after('biaya');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('gelombangs', 'active')) {
            Schema::table('gelombangs', function (Blueprint $table) {
                $table->dropColumn('active');
            });
        }
    }
};
