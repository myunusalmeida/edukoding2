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
        Schema::create('periode_pertemuan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id');
            $table->integer('pertemuan_ke');
            $table->date('tanggal');
            $table->enum('status', ['belum', 'selesai', 'batal'])->default('belum');
            $table->timestamps();

            $table->foreign('pendaftaran_id')
                ->references('id')->on('pendaftaran_kelas')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_pertemuan');
    }
};
