<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relasi dengan pesanan
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Metode dan status pembayaran
            $table->string('payment_method', 30);
            $table->string('payment_status', 30)
                ->default('pending');

            // Nominal pembayaran
            $table->unsignedBigInteger('amount');
            $table->char('currency', 3)->default('IDR');

            // Informasi Payment Gateway
            $table->string('provider', 50)->nullable();
            $table->string('transaction_reference')
                ->nullable()
                ->unique();

            // Bukti transfer manual
            $table->string('proof_path')->nullable();

            // Informasi waktu pembayaran
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            // Catatan dan data tambahan
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            // Index untuk pencarian
            $table->index('payment_status');
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};