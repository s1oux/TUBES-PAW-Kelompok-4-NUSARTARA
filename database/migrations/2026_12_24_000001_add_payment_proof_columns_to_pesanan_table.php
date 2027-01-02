<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->enum('jenis_bayar', ['dp', 'lunas'])->nullable()->after('status_bayar');
            $table->enum('metode_bayar', ['qris', 'transfer_bank'])->nullable()->after('jenis_bayar');
            $table->decimal('nominal_bayar', 12, 2)->nullable()->after('metode_bayar');
            $table->string('bukti_bayar')->nullable()->after('nominal_bayar');
            $table->enum('status_verifikasi', [
                'belum_upload',
                'menunggu_verifikasi',
                'terverifikasi',
                'ditolak',
            ])->default('belum_upload')->after('bukti_bayar');
            $table->text('catatan_verifikasi')->nullable()->after('status_verifikasi');
            $table->foreignId('diverifikasi_oleh')->nullable()->after('catatan_verifikasi')->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable()->after('diverifikasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diverifikasi_oleh');
            $table->dropColumn([
                'jenis_bayar',
                'metode_bayar',
                'nominal_bayar',
                'bukti_bayar',
                'status_verifikasi',
                'catatan_verifikasi',
                'diverifikasi_pada',
            ]);
        });
    }
};
