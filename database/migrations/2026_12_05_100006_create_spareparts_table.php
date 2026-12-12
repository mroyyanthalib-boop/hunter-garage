<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spareparts', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sku')->unique();
            $table->string('nama_sparepart');
            $table->string('kategori')->nullable();
            $table->string('merk')->nullable();
            $table->string('tipe_kendaraan')->nullable();
            $table->string('lokasi_rak')->nullable();
            $table->string('satuan')->default('pcs');
            $table->integer('stok_minimum')->default(5);
            $table->bigInteger('harga_modal')->default(0);
            $table->bigInteger('harga_jual')->default(0);
            $table->integer('stok')->default(0);
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spareparts');
    }
};