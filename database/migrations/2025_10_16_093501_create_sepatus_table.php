<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sepatus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sepatu');
            $table->string('merek');
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->string('ukuran')->nullable();
            $table->integer('stok')->default(0);
            $table->decimal('harga', 12, 2);
            $table->string('gambar')->nullable();
            $table->timestamps();

            $table->foreign('kategori_id')->references('id')->on('kategoris')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sepatus');
    }
};
