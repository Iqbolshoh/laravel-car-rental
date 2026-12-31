<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Order;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/cars', '/cars?category=Sports', '/cars?category=Unknown', '/orders'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/cars/'.Car::first()->id)->assertOk();
    }

    public function test_booking_an_available_car_reserves_it(): void
    {
        $car = Car::where('status', 'available')->first();

        $this->post('/orders', [
            'car_id' => $car->id,
            'full_name' => 'Test Driver',
            'email' => 'driver@example.com',
            'phone' => '+1 555 000 0000',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
        ])->assertRedirect('/orders');

        $order = Order::latest('id')->first();
        $this->assertSame(3, $order->total_days);
        $this->assertSame('reserved', $car->fresh()->status);
    }

    public function test_a_completed_order_cannot_be_cancelled(): void
    {
        $order = Order::where('status', 'completed')->first();

        $this->patch("/orders/{$order->id}/cancel")->assertRedirect('/orders');

        $this->assertSame('completed', $order->fresh()->status);
    }

    public function test_a_pending_order_can_be_cancelled(): void
    {
        $order = Order::where('status', 'pending')->first();

        $this->patch("/orders/{$order->id}/cancel")->assertRedirect('/orders');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('available', $order->car->fresh()->status);
    }
}
