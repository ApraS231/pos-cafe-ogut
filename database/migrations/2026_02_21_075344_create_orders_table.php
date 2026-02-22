<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('customer_name')->nullable(); // Bisa kosong jika pelanggan tidak mau sebut nama
        $table->string('customer_wa')->nullable(); // Nomor WA untuk kirim struk
        $table->integer('total_amount');
        // Menggunakan string untuk kompatibilitas SQLite yang lebih baik ketimbang enum
        $table->string('payment_method')->default('tunai'); // Isi: 'tunai' atau 'qris'
        $table->string('status')->default('lunas'); // Isi: 'pending' atau 'lunas'
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
