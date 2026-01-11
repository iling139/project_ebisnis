<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('order_code')->unique();

            $table->decimal('total', 15, 2);
            $table->decimal('margin', 15, 2)->default(0);

            // STATUS PESANAN
            $table->enum('status', [
                'belum_dibayar',
                'dikemas',
                'dikirim',
                'selesai',
                'dibatalkan'                
            ])->default('belum_dibayar');

            // STATUS PEMBAYARAN
            $table->enum('payment_status', [
                'menunggu_pembayaran',
                'lunas',
                'gagal'
            ])->default('menunggu_pembayaran');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
