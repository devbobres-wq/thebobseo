<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('click_events', function (Blueprint $table) {
            // allow missing values when we can't determine them
            $table->unsignedBigInteger('rule_id')->nullable()->change();
            $table->string('country', 2)->nullable()->change();
            $table->string('destination_url')->nullable()->change();
            // if you have these, make sure they’re nullable too:
            if (Schema::hasColumn('click_events', 'decision')) {
                $table->string('decision')->nullable()->change();
            }
            if (Schema::hasColumn('click_events', 'referrer')) {
                $table->text('referrer')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('click_events', function (Blueprint $table) {
            // revert (optional; only if you really need strict mode again)
            $table->unsignedBigInteger('rule_id')->nullable(false)->change();
            $table->string('country', 2)->nullable(false)->change();
            $table->string('destination_url')->nullable(false)->change();
            if (Schema::hasColumn('click_events', 'decision')) {
                $table->string('decision')->nullable(false)->change();
            }
            if (Schema::hasColumn('click_events', 'referrer')) {
                $table->text('referrer')->nullable(false)->change();
            }
        });
    }
};
