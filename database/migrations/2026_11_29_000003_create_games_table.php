<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel GAME (sesuai ERD)
        Schema::create('games', function (Blueprint $table) {
            $table->id('id_game');
            $table->foreignId('id_category')->constrained('categories', 'id_category')->restrictOnDelete();
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->string('nama_game');
            $table->text('deskripsi')->nullable();
            $table->string('cover')->nullable();
            $table->string('link_itch_io')->nullable();
            $table->string('link_github')->nullable();
            $table->unsignedInteger('harga')->default(0);
            $table->string('pengembang');
            $table->date('tanggal_rilis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};