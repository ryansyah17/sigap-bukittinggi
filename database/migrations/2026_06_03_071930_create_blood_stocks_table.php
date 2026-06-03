<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_stocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pmi_officer_id')->nullable();
            $table->enum('golongan', ['A', 'B', 'AB', 'O']);
            $table->enum('rhesus', ['+', '-']);
            $table->integer('jumlah_kantong')->default(0);
            $table->enum('status', ['aman', 'menipis', 'kritis'])->default('aman');
            $table->timestamps();

            $table->unique(['golongan', 'rhesus']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_stocks');
    }
};