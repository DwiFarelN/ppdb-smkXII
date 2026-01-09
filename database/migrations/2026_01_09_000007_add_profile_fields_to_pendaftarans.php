<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pendaftarans', 'nomor_pendaftaran')) {
                $table->string('nomor_pendaftaran')->nullable()->after('no_pendaftaran');
            }
            if (! Schema::hasColumn('pendaftarans', 'tempat_lahir')) {
                $table->string('tempat_lahir')->nullable()->after('asal_sekolah');
            }
            if (! Schema::hasColumn('pendaftarans', 'jenis_kelamin')) {
                $table->string('jenis_kelamin')->nullable()->after('tempat_lahir');
            }
            if (! Schema::hasColumn('pendaftarans', 'tinggi_badan')) {
                $table->integer('tinggi_badan')->nullable()->after('jenis_kelamin');
            }
            if (! Schema::hasColumn('pendaftarans', 'berat_badan')) {
                $table->integer('berat_badan')->nullable()->after('tinggi_badan');
            }
            if (! Schema::hasColumn('pendaftarans', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable()->after('berat_badan');
            }
            if (! Schema::hasColumn('pendaftarans', 'agama')) {
                $table->string('agama')->nullable()->after('tanggal_lahir');
            }
            if (! Schema::hasColumn('pendaftarans', 'nik')) {
                $table->string('nik')->nullable()->after('agama');
            }
            if (! Schema::hasColumn('pendaftarans', 'anak_ke')) {
                $table->integer('anak_ke')->nullable()->after('nik');
            }
            if (! Schema::hasColumn('pendaftarans', 'alamat')) {
                $table->text('alamat')->nullable()->after('anak_ke');
            }
            if (! Schema::hasColumn('pendaftarans', 'desa')) {
                $table->string('desa')->nullable()->after('alamat');
            }
            if (! Schema::hasColumn('pendaftarans', 'rt_rw')) {
                $table->string('rt_rw')->nullable()->after('desa');
            }
            if (! Schema::hasColumn('pendaftarans', 'kelurahan')) {
                $table->string('kelurahan')->nullable()->after('rt_rw');
            }
            if (! Schema::hasColumn('pendaftarans', 'kecamatan')) {
                $table->string('kecamatan')->nullable()->after('kelurahan');
            }
            if (! Schema::hasColumn('pendaftarans', 'kode_pos')) {
                $table->string('kode_pos')->nullable()->after('kecamatan');
            }
            if (! Schema::hasColumn('pendaftarans', 'kota')) {
                $table->string('kota')->nullable()->after('kode_pos');
            }
            if (! Schema::hasColumn('pendaftarans', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('kota');
            }
            if (! Schema::hasColumn('pendaftarans', 'tipe_kelas')) {
                $table->string('tipe_kelas')->nullable()->after('jurusan_id');
            }
            if (! Schema::hasColumn('pendaftarans', 'status')) {
                $table->string('status')->nullable()->after('tipe_kelas');
            }
            if (! Schema::hasColumn('pendaftarans', 'progress')) {
                $table->integer('progress')->default(0)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $cols = ['nomor_pendaftaran','tempat_lahir','jenis_kelamin','tinggi_badan','berat_badan','tanggal_lahir','agama','nik','anak_ke','alamat','desa','rt_rw','kelurahan','kecamatan','kode_pos','kota','no_hp','tipe_kelas','status','progress'];
            foreach ($cols as $c) {
                if (Schema::hasColumn('pendaftarans', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
