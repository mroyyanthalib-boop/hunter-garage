<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('no_wo')->unique();
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggans')->nullOnDelete();
            $table->foreignId('mekanik_id')->nullable()->constrained('mekaniks')->nullOnDelete();
            $table->string('plat_nomor');
            $table->string('jenis_kendaraan');
            $table->text('keluhan')->nullable();
            $table->enum('status', ['antre', 'dikerjakan', 'selesai', 'lunas'])->default('antre');
            $table->timestamp('tanggal_masuk')->useCurrent();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};