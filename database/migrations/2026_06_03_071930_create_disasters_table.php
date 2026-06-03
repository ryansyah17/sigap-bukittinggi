<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disasters', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe', ['banjir', 'longsor', 'gempa', 'kebakaran_hutan', 'angin_kencang', 'lainnya']);
            $table->text('deskripsi')->nullable();
            $table->decimal('lat', 10, 8);
            $table->decimal('lng', 11, 8);
            $table->integer('radius_dampak')->default(0)->comment('meter');
            $table->string('wilayah');
            $table->enum('kota', ['bukittinggi', 'agam', 'padang_panjang'])->default('bukittinggi');
            $table->enum('status', ['aktif', 'mereda', 'selesai'])->default('aktif');
            $table->integer('jumlah_korban')->default(0);
            $table->integer('jumlah_pengungsi')->default(0);
            $table->unsignedBigInteger('declared_by');
            $table->timestamp('declared_at')->useCurrent();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disasters');
    }
};