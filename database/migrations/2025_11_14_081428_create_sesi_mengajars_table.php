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
        Schema::create('sesi_mengajar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_id')->constrained('penugasan_mengajar')->onDelete('cascade');
            $table->date('tanggal_sesi');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->enum('status', ['akan_datang', 'selesai', 'dibatalkan'])->default('akan_datang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesi_mengajar');
    }
};
