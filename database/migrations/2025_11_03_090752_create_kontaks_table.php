<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kontaks', function (Blueprint $table) {
            $table->id(); // id otomatis
            $table->string('nama'); // varchar(255)
            $table->text('alamat'); // tipe text
            $table->bigInteger('no_hp')->length(13); // int max 13
            $table->timestamps(); // waktu pengisian
        });
    }

    public function down()
    {
        Schema::dropIfExists('kontaks'); // hapus tabel jika sudah ada
    }
};
