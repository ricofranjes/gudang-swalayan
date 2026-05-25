<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->string('title')->nullable()->after('id'); // Judul/Nama pelaksana
            $table->string('no_opnam')->nullable()->after('title'); // Nomor stock opname
            $table->string('gudang')->nullable()->after('no_opnam'); // Nama gudang
            $table->date('tanggal_pelaksanaan')->nullable()->after('gudang'); // Tanggal pelaksanaan
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null')->after('tanggal_pelaksanaan'); // Kategori
        });
    }

    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['title', 'no_opnam', 'gudang', 'tanggal_pelaksanaan', 'category_id']);
        });
    }
};
