<?php

namespace App\Support\Billing;

use Carbon\CarbonInterface;

class Labels
{
    /** "basic_month" => "Basic · Monthly" */
    public static function planLabelFromCode(?string $code): string
    {
        if (!$code) return '—';
        [$base, $intv] = array_pad(explode('_', $code, 2), 2, null);

        $names = config('plans.names', []);
        $name  = $names[strtolower($base ?? '')] ?? ucfirst((string)$base);

        if ($intv === 'month') return "{$name} · Monthly";
        if ($intv === 'year')  return "{$name} · Yearly";
        return $name ?: '—';
    }

    /** MRR from code using config prices (yearly/12) */
    public static function mrrFromCode(?string $code): float
    {
        if (!$code) return 0.0;
        [$base, $intv] = array_pad(explode('_', $code, 2), 2, null);

        $p = config("plans.prices." . strtolower((string)$base), []);
        $price = $p[$intv] ?? 0;

        if (!$price) return 0.0;
        return $intv === 'year' ? round($price / 12, 2) : (float)$price;
    }

    /**
     * Returns [active_until, label] in ISO8601 + friendly label.
     * Reads a common set of fields you already use.
     */
    public static function nextDateAndLabel(array $s): array
    {
        $now = now();

        $status         = strtolower((string)($s['status'] ?? ''));
        $trialEndsAt    = self::asCarbon($s['trial_ends_at'] ?? null);
        $periodEnd      = self::asCarbon($s['current_period_end'] ?? null);
        $cancelsAt      = self::asCarbon($s['cancels_at'] ?? null);
        $onGrace        = (bool)($s['on_grace_period'] ?? false);

        // Order of precedence
        if ($status === 'trialing' && $trialEndsAt) {
            return [$trialEndsAt->toIso8601String(), ($trialEndsAt->isPast() ? 'Trial ended on' : 'Trial ends on')];
        }

        // if canceled at period end → Ends on <current_period_end>
        if ($onGrace && $periodEnd) {
            return [$periodEnd->toIso8601String(), 'Ends on'];
        }

        // active (renewal) or expired
        if ($periodEnd) {
            $label = $periodEnd->isPast() ? 'Expired on' : 'Renews on';
            return [$periodEnd->toIso8601String(), $label];
        }

        // fallback: cancels_at if exists
        if ($cancelsAt) {
            $label = $cancelsAt->isPast() ? 'Expired on' : 'Ends on';
            return [$cancelsAt->toIso8601String(), $label];
        }

        return [null, '—'];
    }

    private static function asCarbon($v): ?CarbonInterface
    {
        try {
            return $v ? \Illuminate\Support\Carbon::parse($v) : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
