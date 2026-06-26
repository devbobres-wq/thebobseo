<?php

// app/Console/Commands/SendSubscriptionReminders.php
namespace App\Console\Commands;

use App\Mail\SubscriptionExpiredMail;
use App\Mail\SubscriptionExpiringMail;
use App\Mail\TrialExpiringMail;
use App\Models\Subscription;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendSubscriptionReminders extends Command
{
    protected $signature = 'subs:reminders
        {--trial-window=2 : Days before trial end}
        {--expiring-window=3 : Days before subscription end}';

    protected $description = 'Send trial/subscription expiring and expired emails.';

    public function handle(): int
    {
        $now = CarbonImmutable::now();

        $trialWindow    = (int) $this->option('trial-window');     // default 2 days
        $expireWindow   = (int) $this->option('expiring-window');  // default 3 days
        $trialEdge      = $now->addDays($trialWindow);
        $expireEdge     = $now->addDays($expireWindow);

        // 1) Trial ending soon (not yet notified)
        $trialExpiring = Subscription::query()
            ->where('status', 'trial')
            ->whereNotNull('trial_ends_at')
            ->whereBetween('trial_ends_at', [$now, $trialEdge])
            ->whereNull('trial_expiring_notified_at')
            ->with('user')
            ->get();

        foreach ($trialExpiring as $sub) {
            if (!$sub->user) { continue; }
            Mail::to($sub->user->email)->send(new TrialExpiringMail($sub));
            $sub->forceFill(['trial_expiring_notified_at' => now()])->save();
            $this->info("Trial-expiring mail sent to user #{$sub->user_id}");
        }

        // 2) Subscription period ending soon (not yet notified)
        $subExpiring = Subscription::query()
            ->whereIn('status', ['active','canceled']) // still running access
            ->whereNotNull('current_period_end')
            ->whereBetween('current_period_end', [$now, $expireEdge])
            ->whereNull('expiring_notified_at')
            ->with('user')
            ->get();

        foreach ($subExpiring as $sub) {
            if (!$sub->user) { continue; }
            Mail::to($sub->user->email)->send(new SubscriptionExpiringMail($sub));
            $sub->forceFill(['expiring_notified_at' => now()])->save();
            $this->info("Expiring mail sent to user #{$sub->user_id}");
        }

        // 3) Expired (trial or subscription) → set status=expired + notify once
        $expired = Subscription::query()
            ->whereNull('expired_notified_at')
            ->where(function ($q) use ($now) {
                $q->where(function ($q2) use ($now) {
                    $q2->where('status', 'trial')
                        ->whereNotNull('trial_ends_at')
                        ->where('trial_ends_at', '<', $now);
                })->orWhere(function ($q3) use ($now) {
                    $q3->whereIn('status', ['active','canceled'])
                        ->whereNotNull('current_period_end')
                        ->where('current_period_end', '<', $now);
                });
            })
            ->with('user')
            ->get();

        foreach ($expired as $sub) {
            if (!$sub->user) { continue; }

            DB::transaction(function () use ($sub) {
                // mark expired
                $sub->forceFill([
                    'status' => 'expired',
                    'expired_notified_at' => now(),
                ])->save();

                Mail::to($sub->user->email)->send(new SubscriptionExpiredMail($sub));
            });

            $this->info("Expired mail sent to user #{$sub->user_id} and status updated.");
        }

        $this->info('Done.');
        return Command::SUCCESS;
    }
}
