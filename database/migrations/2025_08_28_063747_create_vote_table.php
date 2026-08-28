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
        Schema::create('vote', function (Blueprint $table) {
            $table->id();
            $table->string('nisn');
            $table->foreign('nisn')->references('nisn')->on('siswa')->cascadeOnDelete();
            $table->foreignId('id_paslon')->constrained('paslon')->cascadeOnDelete();
            $table->foreignId('id_period')->constrained('periods')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['nisn', 'id_period']); // 1 siswa hanya boleh vote 1x per periode
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote');
    }
};
