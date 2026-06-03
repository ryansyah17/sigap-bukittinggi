<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evacuation_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disaster_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->string('alamat');
            $table->decimal('lat', 10, 8);
            $table->decimal('lng', 11, 8);
            $table->integer('kapasitas')->default(0);
            $table->integer('jumlah_pengungsi')->default(0);
            $table->string('pic_nama')->nullable();
            $table->string('pic_hp', 15)->nullable();
            $table->enum('status', ['aktif', 'penuh', 'tutup'])->default('aktif');
            $table->text('fasilitas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evacuation_points');
    }
};