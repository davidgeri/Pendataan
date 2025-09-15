<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data_pekerjaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('list_jemaat_id')->constrained('list_jemaats')->onDelete('cascade');
            $table->string('status');
            $table->string('nama_perusahaan')->nullable();
            $table->string('jenis_usaha')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('fax')->nullable();
            $table->string('lama_bekerja')->nullable();
            $table->string('jabatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pekerjaan');
    }
};

