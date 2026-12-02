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
        Schema::create('mutasi_donasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_donasi_id')->constrained('program_donasi')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('jenis', 10);
            $table->string('keterangan');
            $table->unsignedBigInteger('jumlah');
            $table->timestamps();

            $table->index(['program_donasi_id', 'jenis']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_donasi');
    }
};
