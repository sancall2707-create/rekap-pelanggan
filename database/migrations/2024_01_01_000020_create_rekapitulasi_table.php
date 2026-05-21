<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekapitulasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelanggan')->constrained('pelanggan')->onDelete('cascade');
            $table->integer('jumlah_transaksi');
            $table->decimal('total_nilai', 15, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->date('tanggal_rekap');
            $table->tinyInteger('periode_bulan');
            $table->smallInteger('periode_tahun');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekapitulasi');
    }
};
