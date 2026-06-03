<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('tipe', [
                'kebakaran',
                'banjir',
                'longsor',
                'gempa',
                'kecelakaan',
                'medis',
                'lainnya'
            ]);
            $table->text('deskripsi');
            $table->json('foto')->nullable();
            $table->decimal('lat', 10, 8);
            $table->decimal('lng', 11, 8);
            $table->string('alamat_detail')->nullable();
            $table->enum('kota', ['bukittinggi', 'agam', 'padang_panjang'])->default('bukittinggi');
            $table->enum('status', [
                'masuk',
                'diverifikasi',
                'diproses',
                'selesai',
                'ditolak'
            ])->default('masuk');
            $table->string('assigned_unit_type')->nullable();
            $table->unsignedBigInteger('assigned_unit_id')->nullable();
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->timestamp('response_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->tinyInteger('rating')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_reports');
    }
};