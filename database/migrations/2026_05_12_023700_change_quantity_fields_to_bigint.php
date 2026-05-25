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
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->bigInteger('quantity')->change();
            $table->bigInteger('quantity_remaining')->change();
        });

        Schema::table('stock_opname_items', function (Blueprint $table) {
            $table->bigInteger('system_qty')->nullable()->default(0)->change();
            $table->bigInteger('original_system_qty')->nullable()->default(0)->change();
            $table->bigInteger('physical_qty')->nullable()->default(0)->change();
            $table->bigInteger('difference')->nullable()->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_batches', function (Blueprint $table) {
            $table->integer('quantity')->change();
            $table->integer('quantity_remaining')->change();
        });

        Schema::table('stock_opname_items', function (Blueprint $table) {
            $table->integer('system_qty')->change();
            $table->integer('original_system_qty')->change();
            $table->integer('physical_qty')->change();
            $table->integer('difference')->change();
        });
    }
};
