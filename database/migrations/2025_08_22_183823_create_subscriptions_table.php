<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_subscriptions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan')->default('Pro');          // display label
            $table->string('status')->default('trialing');   // trialing|active|canceled|past_due
            $table->timestamp('trial_ends_at')->nullable();  // 7-day trial end
            $table->timestamp('current_period_end')->nullable(); // useful for UI (“renews on”)
            $table->timestamp('cancels_at')->nullable();     // if scheduled cancel
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
