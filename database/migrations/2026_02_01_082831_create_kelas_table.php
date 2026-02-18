<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas'); // Wajib aya ieu!
            $table->string('wali_kelas'); // Wajib aya ieu!
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('kelas');
    }
};