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
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('code');       // kode unik OB-0001
            $table->string('name');                // nama obat
            $table->string('category'); // kategori: tablet, sirup, dll
            $table->string('unit');                 // satuan: tablet, botol, dll
            $table->integer('stock_current'); // stok terkini
            $table->date('exp_date');       // tanggal kedaluwarsa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
