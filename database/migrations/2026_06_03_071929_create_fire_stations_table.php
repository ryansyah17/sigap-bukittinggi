<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fire_stations', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat');
            $table->decimal('lat', 10, 8);
            $table->decimal('lng', 11, 8);
            $table->string('telepon', 20)->nullable();
            $table->string('wilayah_tanggung_jawab')->nullable();
            $table->enum('kota', ['bukittinggi', 'agam', 'padang_panjang'])->default('bukittinggi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fire_stations');
    }
};