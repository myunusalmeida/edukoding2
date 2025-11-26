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
        Schema::create('detail_gaji_tutor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gaji_id')->constrained('gaji_tutor')->onDelete('cascade');
            $table->foreignId('sesi_id')->nullable()->constrained('sesi_mengajar')->onDelete('cascade');
            $table->integer('nominal');
            $table->enum('tipe', ['sesi', 'tambahan'])->default('sesi');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_gaji_tutor');
    }
};
