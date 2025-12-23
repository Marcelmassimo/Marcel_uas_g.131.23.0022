<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('merk');
            $table->string('tipe');
            $table->integer('tahun');
            $table->decimal('harga', 15, 2);
            $table->integer('stok');
            $table->text('deskripsi');
            $table->string('warna');
            $table->integer('cc');
            $table->string('transmisi');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('motors');
    }
};
