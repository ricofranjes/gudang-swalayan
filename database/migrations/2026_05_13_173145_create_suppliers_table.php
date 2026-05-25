<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $col) {
            $col->id();
            $col->string('nama_supplier');
            $col->string('kode_supplier')->unique()->nullable();
            $col->string('penanggung_jawab')->nullable();
            $col->string('telepon')->nullable();
            $col->text('alamat')->nullable();
            $col->string('email')->nullable();
            $col->boolean('is_active')->default(true);
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
