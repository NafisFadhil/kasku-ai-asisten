<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->unsignedBigInteger('id_user');
            $table->string('nama_kategori', 100);
            $table->string('jenis', 20); // MASUK | KELUAR
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(['id_user', 'nama_kategori', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
