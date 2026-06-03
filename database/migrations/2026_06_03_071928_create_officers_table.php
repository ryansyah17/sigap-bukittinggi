<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officers', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('instansi', ['pmi', 'rs', 'puskesmas', 'damkar', 'bpbd', 'superadmin']);
            $table->string('jabatan')->nullable();
            $table->string('nomor_hp', 15)->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->string('unit_type')->nullable();
            $table->string('foto')->nullable();
            $table->string('fcm_token')->nullable();
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};