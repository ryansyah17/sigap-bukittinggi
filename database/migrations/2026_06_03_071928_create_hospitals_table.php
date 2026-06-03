<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe', ['rs', 'puskesmas']);
            $table->string('alamat');
            $table->decimal('lat', 10, 8);
            $table->decimal('lng', 11, 8);
            $table->string('telepon', 20)->nullable();
            $table->integer('kapasitas_igd')->default(0);
            $table->integer('igd_tersedia')->default(0);
            $table->enum('kota', ['bukittinggi', 'agam', 'padang_panjang'])->default('bukittinggi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};