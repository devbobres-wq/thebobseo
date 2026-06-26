<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // Ensure there is 1 subscription per user (required for ON DUPLICATE KEY later)
            if (! Schema::hasColumn('subscriptions', 'user_id')) {
                $table->unsignedBigInteger('user_id')->index();
            }
            // Add missing columns our frontend expects
            if (! Schema::hasColumn('subscriptions', 'plan'))               $table->string('plan', 32)->default('trial');
            if (! Schema::hasColumn('subscriptions', 'status'))             $table->string('status', 32)->default('active');
            if (! Schema::hasColumn('subscriptions', 'on_grace_period'))    $table->boolean('on_grace_period')->default(false);
            if (! Schema::hasColumn('subscriptions', 'trial_ends_at'))      $table->dateTime('trial_ends_at')->nullable();
            if (! Schema::hasColumn('subscriptions', 'cancels_at'))         $table->dateTime('cancels_at')->nullable();
            if (! Schema::hasColumn('subscriptions', 'current_period_end')) $table->dateTime('current_period_end')->nullable();
            if (! Schema::hasColumn('subscriptions', 'renews_at'))          $table->dateTime('renews_at')->nullable();
            if (! Schema::hasColumn('subscriptions', 'expires_at'))         $table->dateTime('expires_at')->nullable();

            // timestamps if you don’t have them
            if (! Schema::hasColumn('subscriptions', 'created_at'))         $table->timestamp('created_at')->nullable();
            if (! Schema::hasColumn('subscriptions', 'updated_at'))         $table->timestamp('updated_at')->nullable();
        });

        // Add unique index on user_id if missing (needed for upsert)
        if (! Schema::hasColumn('subscriptions', 'user_id')) {
            // n/a, we already added above
        }
        // Some hosts don’t let us detect indexes easily; try-catch in a separate migration in real life.
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->unique('user_id', 'subscriptions_user_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // Keep it simple: don’t drop columns on down in production
            // (You can drop them here if you really need to rollback.)
        });
    }
};
