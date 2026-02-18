<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kriteria'); // Ieu nu dipilari ku Seeder!
            $table->integer('bobot');        // Ieu oge kedah aya!
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('kriterias');
    }
};