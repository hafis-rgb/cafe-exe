<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 20)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('table_number');
            $table->string('note', 150)->nullable();
            $table->unsignedInteger('total_amount');
            $table->unsignedTinyInteger('status')->default(0); // 0: Baru, 1: Diproses, 2: Selesai
            $table->enum('payment_method', ['tunai', 'qris', 'transfer'])->default('tunai');
            $table->unsignedTinyInteger('payment_status')->default(0); // 0: Belum dibayar, 1: Menunggu verifikasi, 2: Lunas
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};