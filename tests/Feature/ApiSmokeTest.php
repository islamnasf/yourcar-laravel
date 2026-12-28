<?php

namespace Tests\Feature;

use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_ping_and_public_settings(): void
    {
        $this->getJson('/api/ping')->assertOk()->assertJson(['ok' => true]);
        $this->getJson('/api/settings/public')
            ->assertOk()
            ->assertJson(['currency' => 'EGP', 'commissionPct' => 7, 'bookingFee' => 2]);
    }

    public function test_rider_can_register_request_and_cancel_a_ride(): void
    {
        $register = $this->postJson('/api/register', [
            'role' => 'rider',
            'name' => 'أحمد عميل',
            'phone' => '01001234567',
            'password' => '123456',
        ])->assertOk();

        $token = $register->json('token');
        $headers = ['Authorization' => 'Bearer '.$token];

        $this->postJson('/api/estimate', [
            'from' => ['lat' => 30.0444, 'lng' => 31.2357],
            'to' => ['lat' => 30.0626, 'lng' => 31.2497],
        ], $headers)->assertOk()->assertJsonStructure(['fare', 'total', 'distanceKm']);

        $ride = $this->postJson('/api/rides', [
            'from' => ['lat' => 30.0444, 'lng' => 31.2357, 'label' => 'التحرير'],
            'to' => ['lat' => 30.0626, 'lng' => 31.2497, 'label' => 'العتبة'],
        ], $headers)->assertOk()->json('ride');

        $this->postJson('/api/rides/'.$ride['id'].'/cancel', [], $headers)
            ->assertOk()
            ->assertJsonPath('ride.status', 'cancelled');
    }

    public function test_driver_needs_approval_then_completes_a_ride_with_commission(): void
    {
        $rider = User::query()->create([
            'name' => 'عميل', 'phone' => '01001112222', 'password' => '123456', 'role' => 'rider', 'status' => 'active',
        ]);
        $driver = User::query()->create([
            'name' => 'سواق', 'phone' => '01099887766', 'password' => '123456', 'role' => 'driver',
            'status' => 'pending', 'car_model' => 'لانسر', 'car_plate' => 'س ط ص 123',
        ]);

        $this->postJson('/api/login', ['phone' => $driver->phone, 'password' => '123456'])->assertStatus(403);

        $driver->status = 'active';
        $driver->save();

        $driverToken = $this->postJson('/api/login', ['phone' => $driver->phone, 'password' => '123456'])
            ->assertOk()->json('token');

        $ride = Ride::query()->create([
            'code' => 'TEST1234', 'rider_id' => $rider->id, 'from_lat' => 30.04, 'from_lng' => 31.23,
            'from_label' => 'أ', 'to_lat' => 30.06, 'to_lng' => 31.25, 'to_label' => 'ب',
            'distance_km' => 3, 'duration_min' => 8, 'fare' => 100, 'booking_fee' => 2, 'total' => 102,
            'commission_pct' => 7, 'status' => 'requested', 'pay_method' => 'cash',
        ]);

        $headers = ['Authorization' => 'Bearer '.$driverToken];
        $this->postJson('/api/rides/'.$ride->code.'/accept', [], $headers)->assertOk();

        foreach (['arrived', 'started', 'completed'] as $status) {
            $this->postJson('/api/rides/'.$ride->code.'/status', ['status' => $status], $headers)->assertOk();
        }

        $ride->refresh();
        $this->assertSame('completed', $ride->status);
        $this->assertEquals(7.0, $ride->commission);
        $this->assertEquals(93.0, $ride->driver_earning);
    }
}
