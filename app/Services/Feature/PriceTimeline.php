<?php
namespace App\Services\Feature;

/** Half-open price intervals; a zero-length interval is a cancelled future price. */
final class PriceTimeline
{
    public static function status(string $start, ?string $end, string $now): string
    {
        if ($end !== null && $end === $start) return 'Cancelled';
        if ($end !== null && $end <= $now) return 'Retired';
        if ($start > $now) return 'Scheduled';
        return 'Current';
    }
    public static function overlaps(string $a, ?string $b, string $c, ?string $d): bool
    {
        if (($b !== null && $b <= $a) || ($d !== null && $d <= $c)) return false;
        return ($d === null || $a < $d) && ($b === null || $c < $b);
    }
}
