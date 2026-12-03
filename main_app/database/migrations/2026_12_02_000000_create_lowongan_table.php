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
        Schema::create('lowongan', function (Blueprint $table) {
            $table->uuid()->primary();
            // Unit sekolah pemilik lowongan; null = lowongan umum yayasan (hanya superadmin)
            $table->foreignUuid('id_sekolah')->nullable()->index();
            $table->string('posisi');
            $table->string('jenis')->nullable();
            $table->text('deskripsi');
            $table->text('cara_melamar')->nullable();
            $table->date('batas_lamaran')->nullable();
            $table->string('status')->default('buka');
            $table->string('author');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
