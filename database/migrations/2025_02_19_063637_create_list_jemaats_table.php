<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('list_jemaats', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('gender', ['pria', 'wanita']);
            $table->string('no_induk_jemaat');
            $table->date('tanggal_lahir');
            $table->string('gol_darah');
            $table->string('status_pernikahan');
            $table->text('address')->nullable();
            $table->string('wilayah')->nullable();
            $table->string('wilayah_lainnya')->nullable();
            $table->string('status_tempat_tinggal')->nullable();
            $table->string('status_tempat_tinggal_lainnya')->nullable();
            $table->string('pemakaman');
            $table->string('no_telepon')->nullable();
            $table->string('no_telepon_rumah')->nullable();
            $table->string('no_telepon_wa')->nullable();
            $table->string('email')->nullable();
            $table->json('area_ibadah_raya')->nullable(); // Store array of integers
            $table->date('tanggal_baptis_air')->nullable();
            $table->date('tanggal_bergabung')->nullable();
            $table->string('status_pendidikan')->nullable();
            $table->string('status_pendidikan_lainnya')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('pendidikan_terakhir_lainnya')->nullable();
            $table->string('nama_sekolah')->nullable();
            $table->string('lokasi_baptis_air')->nullable();
            $table->json('degree')->nullable();
            $table->json('fungsi_keterlibatan')->nullable();
            $table->string('nama_pks')->nullable();
            $table->string('nama_pemurid')->nullable();
            $table->string('fungsi_lainnya')->nullable();
            $table->json('spiritual_journey')->nullable();
            $table->string('spiritual_lainnya')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_jemaats');
    }
};
