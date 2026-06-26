<?php
namespace App\Support;

use GeoIp2\Database\Reader;

class Geo
{
    protected static ?Reader $reader = null;

    public static function countryCode(string $ip, ?string $dbPath = null): ?string
    {
        try {
            $dbPath ??= config('services.geoip.mmdb') ?: storage_path('app/geoip/GeoLite2-Country.mmdb');
            if (!self::$reader) {
                self::$reader = new Reader($dbPath);
            }
            $rec = self::$reader->country($ip);
            $code = $rec->country->isoCode ?? null;
            return $code ? strtoupper($code) : null;
        } catch (\Throwable $e) {
            return null; // fail-open: return null if lookup fails
        }
    }
}
