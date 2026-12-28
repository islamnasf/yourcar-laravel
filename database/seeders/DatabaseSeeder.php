<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Setting::defaults() as $key => $value) {
            if (Setting::query()->where('key', $key)->doesntExist()) {
                Setting::put($key, $value);
            }
        }
        Setting::flush();

        $phone = preg_replace('/[^\d+]/', '', (string) env('ADMIN_PHONE', '01225933893'));
        $phone = preg_replace('/^\+20/', '0', $phone);
        $password = (string) env('ADMIN_PASS', 'Yourcar@2026');

        $admin = User::query()->firstOrCreate(
            ['role' => User::ROLE_ADMIN],
            [
                'name' => 'مدير Your Car',
                'phone' => $phone,
                'password' => $password,
                'status' => 'active',
            ]
        );

        if (! $admin->wasRecentlyCreated) {
            // Keep the existing password unless a reset is explicitly requested.
            $admin->phone = $phone;
            if (env('ADMIN_FORCE_PASS', false)) {
                $admin->password = $password;
            }
            $admin->save();
        }
    }
}
