<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_kategori');
            $table->date('tanggal')->index();
            $table->string('jenis', 20); // MASUK | KELUAR
            $table->decimal('nominal', 14, 2);
            $table->string('deskripsi', 255)->nullable();
            $table->string('sumber', 20)->default('web'); // web | web_chat | telegram
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('categories')
                ->restrictOnDelete();

            $table->index(['id_user', 'tanggal', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
