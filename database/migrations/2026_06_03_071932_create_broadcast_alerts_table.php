<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('broadcast_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('pesan');
            $table->enum('tipe', ['bencana', 'evakuasi', 'informasi', 'peringatan']);
            $table->enum('area', ['bukittinggi', 'agam', 'padang_panjang', 'semua'])->default('semua');
            $table->unsignedBigInteger('sent_by');
            $table->integer('total_penerima')->default(0);
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('broadcast_alerts');
    }
};