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
        Schema::create('paslon', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut');
            $table->foreignId('id_siswa_ketua')->unique()->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('id_siswa_wakil')->unique()->constrained('siswa')->cascadeOnDelete();
            $table->string('gambar_paslon');
            $table->longText('visi_misi')->nullable();
            $table->foreignId('periode_paslon')->constrained('periods')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paslon');
    }
};
