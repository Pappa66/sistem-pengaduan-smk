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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');
            $table->date('tgl_pengaduan');
            $table->char('nis', 10);
            $table->text('isi_laporan');
            $table->string('lokasi', 50);
            $table->string('foto')->nullable();
            $table->enum('status', ['0', 'proses', 'selesai'])->default('0');
            $table->unsignedBigInteger('id_kategori');
            
            $table->foreign('nis')->references('nis')->on('siswa')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
