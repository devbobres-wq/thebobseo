<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('priority')->default(100);
            $table->json('countries')->nullable();
            $table->json('devices')->nullable();
            $table->json('operating_systems')->nullable();
            $table->json('browsers')->nullable();
            $table->boolean('require_referrer')->default(false);
            $table->boolean('block_vpn_proxy')->default(false);
            $table->enum('action_type', ['redirect','white_page','block'])->default('white_page');
            $table->string('action_url')->nullable(); // used when action_type=redirect
            $table->boolean('enabled')->default(true);
            $table->timestamps();

            $table->index(['flow_id','priority']);
            $table->index(['enabled']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('rules');
    }
};
