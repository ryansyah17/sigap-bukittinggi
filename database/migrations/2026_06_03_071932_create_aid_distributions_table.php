<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aid_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aid_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('aid_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('evacuation_point_id')->constrained()->onDelete('cascade');
            $table->integer('jumlah_dikirim');
            $table->integer('jumlah_diterima')->nullable();
            $table->unsignedBigInteger('officer_id');
            $table->enum('status', [
                'disiapkan',
                'dalam_perjalanan',
                'diterima',
                'sebagian_diterima',
                'gagal'
            ])->default('disiapkan');
            $table->decimal('officer_lat', 10, 8)->nullable();
            $table->decimal('officer_lng', 11, 8)->nullable();
            $table->timestamp('dikirim_at')->nullable();
            $table->timestamp('diterima_at')->nullable();
            $table->json('foto_bukti')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aid_distributions');
    }
};