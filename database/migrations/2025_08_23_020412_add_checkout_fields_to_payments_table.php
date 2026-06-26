<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Add only if they don't exist yet
            if (!Schema::hasColumn('payments', 'method')) {
                $table->string('method', 32)->nullable()->after('currency');   // e.g., card, tether
            }
            if (!Schema::hasColumn('payments', 'processor')) {
                $table->string('processor', 32)->nullable()->after('method');  // e.g., stripe, paypal
            }
            if (!Schema::hasColumn('payments', 'period')) {
                $table->string('period', 32)->nullable()->after('processor');  // e.g., "1 month"
            }
            if (!Schema::hasColumn('payments', 'receipt_url')) {
                $table->string('receipt_url')->nullable()->after('tx_hash');
            }
            if (!Schema::hasColumn('payments', 'meta')) {
                $table->json('meta')->nullable()->after('receipt_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Drop in reverse if you need rollback
            if (Schema::hasColumn('payments', 'meta'))        $table->dropColumn('meta');
            if (Schema::hasColumn('payments', 'receipt_url')) $table->dropColumn('receipt_url');
            if (Schema::hasColumn('payments', 'period'))      $table->dropColumn('period');
            if (Schema::hasColumn('payments', 'processor'))   $table->dropColumn('processor');
            if (Schema::hasColumn('payments', 'method'))      $table->dropColumn('method');
        });
    }
};
