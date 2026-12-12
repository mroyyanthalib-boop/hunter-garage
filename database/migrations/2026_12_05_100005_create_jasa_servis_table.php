<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jasa_servis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jasa')->unique();
            $table->string('nama_jasa');
            $table->bigInteger('tarif')->default(0);
            $table->integer('estimasi_menit')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jasa_servis');
    }
};