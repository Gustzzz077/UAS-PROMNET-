<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // Menghubungkan ke tabel users
        $table->string('nama_lengkap');
        $table->text('alamat');
        $table->string('metode_pembayaran');
        $table->integer('total_harga');
        $table->timestamps();
    });
}
};
