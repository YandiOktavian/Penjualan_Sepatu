<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id(); // otomatis membuat kolom "id" sebagai primary key

            $table->unsignedBigInteger('id_pelanggan')->nullable();
            $table->unsignedBigInteger('id_kasir')->nullable();

            $table->date('tanggal_transaksi');
            $table->decimal('total_harga', 12, 2);
            $table->enum('metode_pembayaran', ['Tunai', 'Kredit']);
            $table->timestamps();

            // Foreign keys
            $table->foreign('id_pelanggan')
                ->references('id')
                ->on('pelanggans')
                ->onDelete('set null');

            $table->foreign('id_kasir')
                ->references('id')
                ->on('kasirs')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
