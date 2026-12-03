<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengembalians', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel pengembalian, detail_peminjaman, dan exemplar_books
            $table->foreignId('pengembalian_id')->constrained('pengembalians')->onDelete('cascade');
            $table->foreignId('detail_peminjaman_id')->constrained('detail_peminjamans')->onDelete('cascade');
            $table->foreignId('exemplar_id')->constrained('exemplar_books')->onDelete('cascade');
            
            // Kondisi buku saat kembali (misal: baik, rusak_ringan, rusak_berat, hilang)
            $table->string('kondisi_kembali')->default('baik');
            $table->text('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes(); // Untuk kolom deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};
