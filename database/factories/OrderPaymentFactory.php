<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderPayment>
 */
class OrderPaymentFactory extends Factory
{
    protected $model = OrderPayment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'amount' => 150000,
            'payment_method' => fake()->randomElement([
                PaymentMethod::TRANSFER,
                PaymentMethod::TUNAI,
                PaymentMethod::QRIS,
            ]),
            'proof_url' => null,
            'note' => 'Pembayaran pesanan',
            'paid_at' => now(),
        ];
    }
}
