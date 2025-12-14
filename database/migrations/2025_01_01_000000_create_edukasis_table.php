<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEdukasisTable extends Migration
{
    public function up()
    {
        Schema::create('edukasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('isi');
            $table->string('thumbnail')->nullable(); // nama file atau path relatif
            $table->string('kategori')->nullable();
            $table->boolean('publish')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('edukasis');
    }
}
