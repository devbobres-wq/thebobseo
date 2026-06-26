<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // guard each add so running migrate twice won’t crash
            if (!Schema::hasColumn('payments', 'method')) {
                $table->string('method', 30)->after('currency');        // e.g. 'card','tether','paypal'
            }
            if (!Schema::hasColumn('payments', 'processor')) {
                $table->string('processor', 50)->nullable()->after('method'); // e.g. 'stripe','manual','paypal'
            }
            if (!Schema::hasColumn('payments', 'period')) {
                $table->string('period', 30)->nullable()->after('processor'); // e.g. '1 month','1 year'
            }
            if (!Schema::hasColumn('payments', 'receipt_url')) {
                $table->string('receipt_url')->nullable()->after('paid_at');
            }
            if (!Schema::hasColumn('payments', 'meta')) {
                $table->json('meta')->nullable()->after('receipt_url'); // extra payload
            }

            // optional helpful indexes
            if (!Schema::hasColumn('payments', 'status')) {
                // if your table didn’t have status, add it (comment out if it already exists)
                $table->string('status', 20)->default('pending')->after('tx_hash');
            }
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'meta'))        $table->dropColumn('meta');
            if (Schema::hasColumn('payments', 'receipt_url')) $table->dropColumn('receipt_url');
            if (Schema::hasColumn('payments', 'period'))      $table->dropColumn('period');
            if (Schema::hasColumn('payments', 'processor'))   $table->dropColumn('processor');
            if (Schema::hasColumn('payments', 'method'))      $table->dropColumn('method');
            // don’t drop 'status' here unless you know it didn’t exist before
        });
    }
};
