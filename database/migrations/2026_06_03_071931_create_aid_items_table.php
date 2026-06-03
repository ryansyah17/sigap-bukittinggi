<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aid_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disaster_id')->constrained()->onDelete('cascade');
            $table->enum('kategori', ['pangan', 'sandang', 'obat', 'logistik', 'lainnya']);
            $table->string('nama_item');
            $table->string('satuan');
            $table->integer('jumlah_tersedia')->default(0);
            $table->integer('jumlah_terdistribusi')->default(0);
            $table->string('sumber')->nullable()->comment('donatur/pemerintah/ngo');
            $table->string('donatur_nama')->nullable();
            $table->string('donatur_kontak', 20)->nullable();
            $table->unsignedBigInteger('registered_by');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aid_items');
    }
};