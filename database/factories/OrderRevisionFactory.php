<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderRevision;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderRevision>
 */
class OrderRevisionFactory extends Factory
{
    protected $model = OrderRevision::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'version' => 1,
            'mockup_url' => '/files/demo-mockup-v1.png',
            'client_note' => null,
            'admin_note' => 'Draft mockup desain siap dicek oleh pelanggan.',
        ];
    }
}
