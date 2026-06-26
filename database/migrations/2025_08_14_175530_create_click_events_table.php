<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('click_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rule_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_hash', 128);
            $table->string('country', 3)->nullable();
            $table->string('device', 32)->nullable();
            $table->string('os', 64)->nullable();
            $table->string('browser', 64)->nullable();
            $table->text('referrer')->nullable();
            $table->boolean('vpn_detected')->default(false);
            $table->enum('decision', ['redirect','white_page','block']);
            $table->string('destination_url');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['flow_id','created_at']);
            $table->index(['rule_id']);
            $table->index(['ip_hash']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('click_events');
    }
};
