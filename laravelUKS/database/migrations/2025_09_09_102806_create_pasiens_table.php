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
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('nis_nip'); // Nomor Induk Siswa / NIP guru/staf
            $table->string('name');                          // Nama pasien
            $table->date('dob');                 // Tanggal lahir
            $table->enum('gender', ['Perempuan','laki-laki']);   // Jenis kelamin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
