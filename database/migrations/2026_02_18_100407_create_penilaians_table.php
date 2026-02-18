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
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            // 5.1 Relasi ke tabel Kelas
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            
            // 5.2 & 5.4 Data Penilaian
            // Kita gunakan json untuk menyimpan banyak skor kriteria dalam satu kolom (opsional) 
            // atau tambahkan kolom total_skor langsung
            $table->integer('total_skor')->default(0); 
            
            // 5.3 Implementasi Image Upload (Menyimpan path foto)
            $table->string('foto_bukti')->nullable(); 
            
            // Logika Tanggal Penilaian (Harian)
            $table->date('tanggal_input'); 
            
            $table->timestamps();
        });
    }
};