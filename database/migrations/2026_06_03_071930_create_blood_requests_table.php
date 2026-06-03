<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_pasien');
            $table->enum('golongan', ['A', 'B', 'AB', 'O']);
            $table->enum('rhesus', ['+', '-']);
            $table->integer('jumlah_kantong')->default(1);
            $table->string('rs_tujuan');
            $table->text('alasan')->nullable();
            $table->enum('urgency', ['normal', 'mendesak', 'kritis'])->default('normal');
            $table->enum('status', ['menunggu', 'diproses', 'terpenuhi', 'ditolak'])->default('menunggu');
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->text('catatan_pmi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};