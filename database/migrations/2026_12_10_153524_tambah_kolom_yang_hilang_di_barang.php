<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            if (! Schema::hasColumn('barang', 'merk_tipe')) {
                $table->string('merk_tipe', 100)->nullable()->after('nama_barang');
            }
            if (! Schema::hasColumn('barang', 'keterangan')) {
                $table->string('keterangan', 20)->default('Tersedia');
            }
            if (! Schema::hasColumn('barang', 'terkunci')) {
                $table->boolean('terkunci')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            foreach (['merk_tipe', 'keterangan', 'terkunci'] as $kolom) {
                if (Schema::hasColumn('barang', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};