<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    /** @var array<string, mixed>|null */
    private static ?array $cache = null;

    public static function defaults(): array
    {
        return [
            'currency' => 'EGP',
            'base_fare' => 12,
            'per_km' => 3.5,
            'per_min' => 0.6,
            'min_fare' => 22,
            'booking_fee' => 2,
            'commission_pct' => 7,
            'free_ride_enabled' => true,
            'free_ride_every' => 4,
            'avg_speed_kmh' => 25,
            'instapay' => env('YOURCAR_INSTAPAY', '01225933893'),
            'vodafone_cash' => env('YOURCAR_VODAFONE', '01225933893'),
            'payee_name' => 'Your Car',
            'support_phone' => env('YOURCAR_SUPPORT', '01225933893'),
            'city' => 'القاهرة',
            'admin_phone' => env('ADMIN_PHONE', '01225933893'),
        ];
    }

    /**
     * All settings as a typed array (numbers as int/float, flags as bool).
     */
    public static function all_(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $defaults = self::defaults();
        $rows = [];
        foreach (self::query()->get() as $row) {
            $rows[$row->key] = $row->value;
        }

        $out = [];
        foreach ($defaults as $key => $default) {
            $raw = array_key_exists($key, $rows) ? $rows[$key] : null;
            $out[$key] = self::castValue($key, $raw, $default);
        }
        foreach ($rows as $key => $value) {
            if (! array_key_exists($key, $out)) {
                $out[$key] = $value;
            }
        }

        return self::$cache = $out;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all_()[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $stored = is_bool($value) ? ($value ? '1' : '0') : (string) $value;
        self::query()->updateOrInsert(['key' => $key], ['value' => $stored]);
        self::$cache = null;
    }

    public static function flush(): void
    {
        self::$cache = null;
    }

    private static function castValue(string $key, mixed $raw, mixed $default): mixed
    {
        if ($raw === null) {
            return $default;
        }
        if (is_bool($default)) {
            return $raw === '1' || $raw === 'true' || $raw === true;
        }
        if (is_int($default) || is_float($default)) {
            return $default === (int) $default && is_int($default) ? (int) $raw : (float) $raw;
        }

        return (string) $raw;
    }
}
