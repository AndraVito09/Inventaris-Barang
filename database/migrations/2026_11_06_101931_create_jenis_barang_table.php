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
        Schema::create('jenis_barang', function (Blueprint $table) {
            $table->id('id_jenis_barang');
            $table->string('nama_jenis_barang');
            $table->string('foto_barang')->nullable();
            $table->timestamps();
        });

        Schema::table('barang', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jenis_barang')->nullable()->change();
            $table->foreign('id_jenis_barang')->references('id_jenis_barang')->on('jenis_barang')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->dropForeign(['id_jenis_barang']);
        });

        Schema::dropIfExists('jenis_barang');
    }
};
