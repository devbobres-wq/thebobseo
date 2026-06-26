<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // prevent duplicate emails
            $table->timestamp('trial_expiring_notified_at')->nullable()->after('trial_ends_at');
            $table->timestamp('expiring_notified_at')->nullable()->after('current_period_end');
            $table->timestamp('expired_notified_at')->nullable()->after('expiring_notified_at');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'trial_expiring_notified_at',
                'expiring_notified_at',
                'expired_notified_at',
            ]);
        });
    }
};
