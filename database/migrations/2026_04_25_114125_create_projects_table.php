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
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title');         // Judul proyek kamu
        $table->text('description');     // Penjelasan singkat proyek
        $table->string('image')->nullable(); // Untuk simpan nama file foto proyek
        $table->string('tech_stack')->nullable(); // Misal: Laravel, React, MySQL
        $table->string('link')->nullable();  // Link ke GitHub atau demo
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
