<?php

namespace App\Support;

class Money
{
    /** Mirrors the web app: "1,234.5 ج.م" style, no trailing .0 */
    public static function fmt(mixed $value, string $currency = 'ج.م'): string
    {
        $v = (float) $value;
        $decimals = fmod(abs($v), 1.0) > 0.0001 ? 2 : 0;

        return number_format($v, $decimals, '.', ',').' '.$currency;
    }

    public static function num(mixed $value, int $decimals = 1): string
    {
        $out = number_format((float) $value, $decimals, '.', '');

        return rtrim(rtrim($out, '0'), '.') ?: '0';
    }
}
