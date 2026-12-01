<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->string('status_barang', 20)->default('Tersedia')->change();
        });

        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('status_peminjaman', 20)->default('Dipinjam')->change();
        });
    }

    public function down(): void
    {
        
    }
};
