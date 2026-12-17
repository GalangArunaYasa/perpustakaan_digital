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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publisher_id')->nullable()->constrained('publishers')->onDelete('cascade');
            $table->string('judul');
            $table->string('isbn')->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('jumlah_halaman')->default(0);
            $table->string('cover')->nullable();
            $table->enum('bahasa', ['Indonesia', 'Inggris'])->default('Indonesia');
            $table->string('edisi')->nullable();
            $table->integer('total_stock')->default(0);
            $table->integer('stock_tersedia')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
