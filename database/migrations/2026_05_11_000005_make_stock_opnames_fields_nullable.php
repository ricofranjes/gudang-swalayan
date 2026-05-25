<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            // Make nullable without dropping foreign key
            $table->foreignId('item_id')->nullable()->change();
            $table->integer('system_qty')->nullable()->change();
            $table->integer('physical_qty')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->foreignId('item_id')->nullable(false)->change();
            $table->integer('system_qty')->nullable(false)->change();
            $table->integer('physical_qty')->nullable(false)->change();
        });
    }
};
