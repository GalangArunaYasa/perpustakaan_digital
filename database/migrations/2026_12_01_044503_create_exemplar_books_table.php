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
        Schema::create('exemplar_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
            $table->foreignId('rak_id')->nullable()->constrained('rak_books')->nullOnDelete();
            $table->string('kode_salinan', 50)->unique();
            $table->enum('status', ['dipinjam', 'tersedia', 'diperbaiki', 'hilang'])->default('tersedia');
            $table->enum('kondisi_buku', ['baik', 'rusak'])->default('baik');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['book_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exemplar_books');
    }
};
