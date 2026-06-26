<?php

namespace App\Console\Commands;

use App\Mail\SubscriptionLifecycleMail;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendSubscriptionLifecycleNotifications extends Command
{
    protected $signature = 'subs:lifecycle-notices {--dry-run : Show what would be sent without sending}';
    protected $description = 'Send trial/renew/expire lifecycle emails with one-time guards using *_notified_at columns.';

    // Tunable windows
    const TRIAL_NOTICE_DAYS  = 3; // send when now >= trial_ends_at - 3d and no prior notice
    const MONTHLY_RENEW_DAYS = 3;
    const YEARLY_RENEW_DAYS  = 7;
    const EXPIRE_NOTICE_DAYS = 7;

    public function handle(): int
    {
        $now = Carbon::now();

        $this->info('Scanning subscriptions for lifecycle notifications…');

        $total = 0;
        $total += $this->trialEndingSoon($now);
        $total += $this->renewingSoon($now);
        $total += $this->expiringSoon($now);
        $total += $this->expired($now);

        $this->info("Done. Notices sent: {$total}");

        return self::SUCCESS;
    }

    protected function trialEndingSoon(Carbon $now): int
    {
        $cut = (clone $now)->addDays(self::TRIAL_NOTICE_DAYS);

        $q = Subscription::query()
            ->whereNotNull('trial_ends_at')
            ->whereNull('trial_expiring_notified_at')
            ->where('trial_ends_at', '>', $now)      // still in trial
            ->where('trial_ends_at', '<=', $cut);

        return $this->process($q, function ($sub) use ($now) {
            [$planLabel, $interval] = $this->parsePlan($sub->plan);

            return [
                'case'         => 'trial_ending_soon',
                'when'         => $sub->trial_ends_at,
                'plan'         => $planLabel,
                'interval'     => $interval,
                'markColumn'   => 'trial_expiring_notified_at',
            ];
        });
    }

    protected function renewingSoon(Carbon $now): int
    {
        // Only for auto-renewing subs (renews_at present)
        $q = Subscription::query()
            ->whereNotNull('renews_at')
            ->whereNull('expiring_notified_at')  // reuse this guard for the “soon” email
            ->where('renews_at', '>', $now);

        // Process in PHP to decide the window based on interval (month/year)
        return $this->process($q, function ($sub) use ($now) {
            [$planLabel, $interval] = $this->parsePlan($sub->plan);
            $days = ($interval === 'year') ? self::YEARLY_RENEW_DAYS : self::MONTHLY_RENEW_DAYS;

            $start = (clone $sub->renews_at)->subDays($days);
            if ($now->lt($start) || $now->gte($sub->renews_at)) {
                return null; // not in window
            }

            return [
                'case'         => 'renewing_soon',
                'when'         => $sub->renews_at,
                'plan'         => $planLabel,
                'interval'     => $interval,
                'amount'       => $sub->amount ?? null,   // if you store it
                'currency'     => $sub->currency ?? null, // if you store it
                'markColumn'   => 'expiring_notified_at',  // one-time
            ];
        });
    }

    protected function expiringSoon(Carbon $now): int
    {
        // Non-renewing (renews_at null) and has an end
        $q = Subscription::query()
            ->whereNull('renews_at')
            ->whereNull('expiring_notified_at')
            ->where(function ($w) use ($now) {
                $w->where(function ($w2) use ($now) {
                    $w2->whereNotNull('expires_at')
                       ->where('expires_at', '>', $now)
                       ->where('expires_at', '<=', (clone $now)->addDays(self::EXPIRE_NOTICE_DAYS));
                })->orWhere(function ($w3) use ($now) {
                    $w3->whereNotNull('current_period_end')
                       ->where('current_period_end', '>', $now)
                       ->where('current_period_end', '<=', (clone $now)->addDays(self::EXPIRE_NOTICE_DAYS));
                });
            });

        return $this->process($q, function ($sub) {
            [$planLabel, $interval] = $this->parsePlan($sub->plan);
            $end = $sub->expires_at ?? $sub->current_period_end;

            return [
                'case'         => 'expiring_soon',
                'when'         => $end,
                'plan'         => $planLabel,
                'interval'     => $interval,
                'markColumn'   => 'expiring_notified_at',
            ];
        });
    }

    protected function expired(Carbon $now): int
    {
        $q = Subscription::query()
            ->whereNull('expired_notified_at')
            ->where(function ($w) use ($now) {
                $w->whereNotNull('expires_at')->where('expires_at', '<=', $now)
                  ->orWhere(function ($w2) use ($now) {
                      $w2->whereNotNull('current_period_end')->where('current_period_end', '<=', $now);
                  });
            });

        return $this->process($q, function ($sub) {
            [$planLabel, $interval] = $this->parsePlan($sub->plan);
            $end = $sub->expires_at ?? $sub->current_period_end;

            return [
                'case'         => 'expired',
                'when'         => $end,
                'plan'         => $planLabel,
                'interval'     => $interval,
                'markColumn'   => 'expired_notified_at',
            ];
        });
    }

    /**
     * Generic processor: chunk, send, mark.
     */
    protected function process($baseQuery, \Closure $map): int
    {
        $sent = 0;
        $dry  = (bool)$this->option('dry-run');

        $baseQuery->with('user')->chunkById(200, function ($subs) use (&$sent, $map, $dry) {
            foreach ($subs as $sub) {
                $payload = $map($sub);
                if (!$payload) continue;

                $case       = $payload['case'];
                $when       = $payload['when'];
                $plan       = $payload['plan'];
                $interval   = $payload['interval'];
                $markColumn = $payload['markColumn'];
                $user       = $sub->user;

                if (!$user || !$user->email) continue;

                if ($dry) {
                    $this->line("DRY: {$user->email} ← {$case} ({$plan}/{$interval}) on {$when}");
                    continue;
                }

                // send
                Mail::to($user->email)->queue(new SubscriptionLifecycleMail(
                    $user,
                    $case,
                    $plan,
                    $interval,
                    (string)$when,
                    manageUrl: url('/billing'),
                    reactivateUrl: url('/billing/reactivate'),
                    updatePaymentUrl: url('/billing/payment-method'),
                    supportUrl: url('/support'),
                    amount: $sub->amount ?? null,
                    currency: $sub->currency ?? null
                ));

                // mark notified in same loop
                DB::table('subscriptions')->where('id', $sub->id)->update([
                    $markColumn => Carbon::now(),
                    'updated_at'=> Carbon::now(),
                ]);

                $sent++;
            }
        });

        return $sent;
    }

    protected function parsePlan(?string $raw): array
    {
        $raw = $raw ? Str::lower(trim($raw)) : '';
        if ($raw === '') return ['Plan', 'month'];
        [$base, $interval] = array_pad(explode('_', $raw, 2), 2, null);
        $label    = $base ? ucfirst($base) : 'Plan';
        $interval = in_array($interval, ['month','year'], true) ? $interval : 'month';
        return [$label, $interval];
    }
}
