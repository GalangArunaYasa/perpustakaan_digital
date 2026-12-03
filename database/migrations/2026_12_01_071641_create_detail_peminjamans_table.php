<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjamans', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel peminjaman & exemplar
            $table->foreignId('peminjaman_id')->constrained('peminjamans')->onDelete('cascade');
            $table->foreignId('exemplar_id')->constrained('exemplar_books')->onDelete('cascade');
            
            // Status item (misal: dipinjam, dikembalikan, hilang, rusak)
            $table->string('status')->default('dipinjam');
            
            $table->timestamps();
            $table->softDeletes(); // Untuk kolom deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjamans');
    }
};
