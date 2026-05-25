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
        Schema::table('stock_audits', function (Blueprint $table) {
            $table->bigInteger('stock_before')->nullable()->default(0)->change();
            $table->bigInteger('stock_after')->nullable()->default(0)->change();
            $table->bigInteger('difference')->nullable()->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_audits', function (Blueprint $table) {
            $table->integer('stock_before')->change();
            $table->integer('stock_after')->change();
            $table->integer('difference')->change();
        });
    }
};
