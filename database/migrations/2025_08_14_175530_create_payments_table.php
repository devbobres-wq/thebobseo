<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('plan', ['basic','pro','agency']);
            $table->decimal('amount', 10, 2);
            $table->enum('currency', ['USDT','BTC','ETH']);
            $table->string('tx_hash')->unique();
            $table->enum('status', ['pending','confirmed','failed'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['user_id','status']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('payments');
    }
};
