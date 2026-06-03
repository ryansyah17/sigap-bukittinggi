<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aid_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evacuation_point_id')->constrained()->onDelete('cascade');
            $table->foreignId('disaster_id')->constrained()->onDelete('cascade');
            $table->enum('kategori', ['pangan', 'sandang', 'obat', 'logistik', 'lainnya']);
            $table->string('nama_item');
            $table->integer('jumlah_dibutuhkan');
            $table->string('satuan');
            $table->enum('urgency', ['normal', 'mendesak', 'kritis'])->default('normal');
            $table->enum('status', ['menunggu', 'sebagian', 'terpenuhi'])->default('menunggu');
            $table->unsignedBigInteger('requested_by');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aid_requests');
    }
};