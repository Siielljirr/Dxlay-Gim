<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel CATEGORY (sesuai ERD)
        Schema::create('categories', function (Blueprint $table) {
            $table->id('id_category');
            $table->string('nama_category')->unique();
            $table->string('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};