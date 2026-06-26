<?php

namespace App\Services;

use App\Models\Flow;
use App\Models\Rule;

/**
 * RuleMatcher
 * -----------
 * Evaluates the incoming visit "context" against a Flow's rules.
 * - Rules are evaluated in ascending priority (1,2,3,...).
 * - The FIRST enabled rule that matches is returned.
 * - What to do next (redirect / white_page / block) is decided by the rule's action_type.
 *
 * Context array keys expected:
 *   'country'  => "MA", "US", ...
 *   'device'   => "mobile" | "desktop" | null
 *   'os'       => "iOS" | "Android" | "Windows" | "Mac" | "Other" | null
 *   'browser'  => "Chrome" | "Safari" | "Firefox" | "Edge" | "Other" | null
 *   'referrer' => "https://example.com/..." | null
 *   'vpn'      => bool
 */
class RuleMatcher
{
    /**
     * Static entrypoint for convenience.
     */
    public static function match(Flow $flow, array $ctx): ?Rule
    {
        return (new self())->evaluate($flow, $ctx);
    }

    /**
     * Evaluate flow rules in order and return the first match, or null.
     */
    public function evaluate(Flow $flow, array $ctx): ?Rule
    {
        // Pull enabled rules ordered by priority (lowest first)
        /** @var \Illuminate\Support\Collection<int,Rule> $rules */
        $rules = $flow->rules()
            ->where('enabled', true)
            ->orderBy('priority', 'asc')
            ->get();

        foreach ($rules as $rule) {
            if ($this->matchesRule($rule, $ctx)) {
                return $rule; // FIRST MATCH WINS
            }
        }

        return null; // No rule matched
    }

    /**
     * Check if a single rule matches the given context.
     */
    protected function matchesRule(Rule $rule, array $ctx): bool
    {
        // 1) Country filter (allowlist behavior):
        //    If rule.countries is set, the visitor's country MUST be in it.
        if (!$this->matchList($rule->countries, $ctx['country'] ?? null, caseInsensitive: true)) {
            return false;
        }

        // 2) Device filter ("mobile"/"desktop")
        if (!$this->matchList($rule->devices, $ctx['device'] ?? null, caseInsensitive: true)) {
            return false;
        }

        // 3) OS filter ("iOS","Android","Windows","Mac","Other")
        if (!$this->matchList($rule->operating_systems, $ctx['os'] ?? null, caseInsensitive: true)) {
            return false;
        }

        // 4) Browser filter ("Chrome","Safari","Firefox","Edge","Other")
        if (!$this->matchList($rule->browsers, $ctx['browser'] ?? null, caseInsensitive: true)) {
            return false;
        }

        // 5) Require referrer?
        if ($rule->require_referrer && empty($ctx['referrer'])) {
            return false;
        }

        // 6) Block VPN/proxy?
        //    If the rule requires non-VPN traffic, and ctx says it's VPN → no match.
        if ($rule->block_vpn_proxy && ($ctx['vpn'] ?? false) === true) {
            return false;
        }

        // All checks passed → this rule matches
        return true;
    }

    /**
     * Match a scalar string $value against a list (array) of acceptable values.
     * If the list is empty or null → treat as "no filter" (always pass).
     */
    protected function matchList(?array $list, ?string $value, bool $caseInsensitive = false): bool
    {
        if (!$list || count($list) === 0) {
            return true; // no constraint set
        }
        if ($value === null || $value === '') {
            return false; // constraint exists but we have no value
        }

        if ($caseInsensitive) {
            $value = mb_strtolower($value);
            foreach ($list as $item) {
                if (mb_strtolower((string)$item) === $value) {
                    return true;
                }
            }
            return false;
        }

        // Case-sensitive (rare in our use; kept for completeness)
        foreach ($list as $item) {
            if ((string)$item === $value) {
                return true;
            }
        }
        return false;
    }
}
