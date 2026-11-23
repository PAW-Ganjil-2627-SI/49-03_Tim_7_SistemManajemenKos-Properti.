<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kamar')) {
            return;
        }

        Schema::create('kamar', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_kamar', 50);
            $table->string('tipe', 30);
            $table->string('ukuran', 20);
            $table->integer('harga');
            $table->text('fasilitas')->nullable();
            $table->string('gambar', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
