<?php

// app/solutions/BillingNotifier.php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Notifications\PaymentPaidNotification;
use App\Notifications\PaymentFailedNotification;
use App\Notifications\PaymentRefundedNotification;

class BillingNotifier
{
    /**
     * @return bool sent?
     */
    protected function logOnce(int $paymentId, string $type): bool
    {
        try {
            DB::table('payment_notification_logs')->insert([
                'payment_id' => $paymentId,
                'type'       => $type,
                'sent_at'    => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return true; // inserted → first time
        } catch (\Throwable $e) {
            // unique constraint hit → already sent
            return false;
        }
    }

    protected function baseData(object $payment, object $user, array $extras = []): array
    {
        // parse plan label like "starter_month" => ["starter","month"]
        [$base, $interval] = array_pad(explode('_', strtolower((string)($payment->plan ?? ''))), 2, null);
        $planLabel = $base ? ucfirst($base) : 'Plan';

        return array_merge([
            'payment_id'         => (int)$payment->id,'first_name' => $user->first_name
            ?? Str::before((string) $user->name, ' ')
            ?: 'there',
            'plan_label'         => $planLabel,
            'interval'           => in_array($interval, ['month','year'], true) ? $interval : 'month',
            'amount'             => $payment->amount ?? 0,
            'currency'           => $payment->currency ?? 'USD',
            'receipt_url'        => $payment->receipt_url ?? null,
            'billing_portal_url' => url('/billing'),
            'update_payment_url' => url('/billing/payment-method'),
            'support_url'        => url('/support'),
        ], $extras);
    }

    public function sendPaid($user, object $payment): void
    {
        if (!$this->logOnce((int)$payment->id, 'paid')) return;

        $user->notify(new PaymentPaidNotification(
            $this->baseData($payment, $user)
        ));
    }

    public function sendFailed($user, object $payment): void
    {
        if (!$this->logOnce((int)$payment->id, 'failed')) return;

        $user->notify(new PaymentFailedNotification(
            $this->baseData($payment, $user)
        ));
    }

    public function sendRefunded($user, object $payment): void
    {
        if (!$this->logOnce((int)$payment->id, 'refunded')) return;

        $user->notify(new PaymentRefundedNotification(
            $this->baseData($payment, $user)
        ));
    }
}
