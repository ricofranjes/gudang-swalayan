<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Kosongkan data lama karena strukturnya berubah total
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('notifications')->truncate();
        DB::table('requests')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
            $table->dropColumn(['item_id', 'quantity_requested']);
            $table->string('no_permintaan')->unique()->after('id');
            $table->string('divisi')->nullable()->after('user_id');
        });

        Schema::create('request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->onDelete('cascade');
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->integer('quantity_requested');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_items');

        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['no_permintaan', 'divisi']);
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->integer('quantity_requested');
        });
    }
};
