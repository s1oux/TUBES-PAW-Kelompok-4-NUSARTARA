<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahan_baku', function (Blueprint $table) {
            $table->enum('tipe', ['primer', 'sekunder'])->default('primer')->after('satuan');
        });

        // Klasifikasi awal otomatis untuk bahan baku harian yang sudah ada di database
        DB::table('bahan_baku')
            ->where(function ($q) {
                $q->where('nama', 'like', '%Minyak%')
                    ->orWhere('nama', 'like', '%Gula%')
                    ->orWhere('nama', 'like', '%Garam%')
                    ->orWhere('nama', 'like', '%Bumbu%')
                    ->orWhere('nama', 'like', '%Kecap%')
                    ->orWhere('nama', 'like', '%Gas%');
            })
            ->update(['tipe' => 'sekunder']);
    }

    public function down(): void
    {
        Schema::table('bahan_baku', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }
};
