<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data_keluarga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('list_jemaat_id')->constrained('list_jemaats')->onDelete('cascade');
            $table->date('tanggal_pernikahan')->nullable();
            $table->string('nama_pasangan')->nullable();
            $table->string('tempat_lahir_pasangan')->nullable();
            $table->date('tanggal_lahir_pasangan')->nullable();
            $table->json('data_anak')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_keluarga');
    }
};

