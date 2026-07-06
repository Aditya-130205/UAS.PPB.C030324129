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
    Schema::create('jenis_registrasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('id_jenis_registrasi')->unique(); // ID Jenis Registrasi dari form
        $table->string('jenis_registrasi');             // Nama Jenis Registrasi
        $table->integer('urutan_tampil');               // Urutan Tampil (Angka)
        $table->text('keterangan')->nullable();         // Keterangan (Boleh kosong)
        $table->enum('keperluan_peradilan', ['Ya', 'Tidak'])->default('Tidak'); // Pilihan Ya/Tidak
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_registrasis');
    }
};
