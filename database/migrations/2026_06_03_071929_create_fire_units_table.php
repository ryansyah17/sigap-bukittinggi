<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fire_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fire_station_id')->constrained()->onDelete('cascade');
            $table->string('nomor_kendaraan', 20);
            $table->enum('tipe', ['pemadam', 'rescue', 'tangki']);
            $table->enum('status', ['tersedia', 'bertugas', 'maintenance'])->default('tersedia');
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->timestamp('lokasi_updated_at')->nullable();
            $table->unsignedBigInteger('officer_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fire_units');
    }
};