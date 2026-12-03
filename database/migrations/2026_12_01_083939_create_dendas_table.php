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
        Schema::create('dendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengembalian_id')->constrained('pengembalians')->onDelete('cascade');
            $table->enum('jenis_denda', ['terlambat', 'rusak', 'hilang'])->comment('Jenis denda: terlambat, rusak, hilang');
            $table->decimal('jumlah_denda', 10, 2)->default(0)->comment('Jumlah denda yang harus dibayarkan');
            $table->text('catatan')->nullable()->comment('Catatan tambahan terkait denda');
            $table->enum('status', ['belum_dibayar','sebagian_dibayar','sudah_dibayar'])->default('belum_dibayar')->comment('Status pembayaran denda');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dendas');
    }
};
