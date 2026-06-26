<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

class DetectLocale
{
public function handle($request, Closure $next)
{
    // On laisse Laravel utiliser la locale par défaut définie dans config/app.php
    return $next($request);
}

    private function negotiate(string $accept, array $active): ?string
    {
        if (!$accept) return null;
        $cands = [];
        foreach (explode(',', $accept) as $part) {
            $bits = explode(';', trim($part));
            $tag  = strtolower(trim($bits[0] ?? ''));
            $q    = 1.0;
            foreach ($bits as $b) {
                $b = trim($b);
                if (stripos($b, 'q=') === 0) $q = (float)substr($b, 2);
            }
            $primary = substr($tag, 0, 2);
            if (in_array($primary, $active, true)) {
                $cands[$primary] = max($cands[$primary] ?? 0, $q);
            }
        }
        if (!$cands) return null;
        arsort($cands, SORT_NUMERIC);
        return array_key_first($cands);
    }
}
