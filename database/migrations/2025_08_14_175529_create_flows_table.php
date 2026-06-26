<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('flows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('domain')->unique();
            $table->string('white_page_url');
            $table->string('offer_page_url');
            $table->enum('status', ['active','paused'])->default('active');
            $table->unsignedInteger('max_clicks_per_ip_per_day')->nullable();
            $table->timestamps();

            $table->index(['user_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('flows');
    }
};
