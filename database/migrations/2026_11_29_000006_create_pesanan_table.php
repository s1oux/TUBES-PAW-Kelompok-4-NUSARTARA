<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->date('tanggal_acara');
            $table->time('jam_acara');
            $table->text('alamat_antar');
            $table->text('catatan')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', [
                'menunggu_konfirmasi',
                'diproses',
                'siap_dikirim',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_konfirmasi');
            $table->enum('status_bayar', ['belum_bayar', 'dp', 'lunas'])->default('belum_bayar');
            $table->timestamps();

            $table->index(['status', 'tanggal_acara']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
