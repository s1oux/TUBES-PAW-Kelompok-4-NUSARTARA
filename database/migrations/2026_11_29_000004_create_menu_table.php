<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_menu_id')->constrained('kategori_menu')->restrictOnDelete();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->string('foto')->nullable();
            $table->unsignedInteger('stok_porsi')->default(0);
            $table->boolean('tersedia')->default(true);
            $table->timestamps();

            $table->index('tersedia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
