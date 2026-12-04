<?php

namespace Database\Factories;

use App\Enums\DesignStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PickupMethod;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    private static int $sequence = 100;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        self::$sequence++;
        $seq = str_pad((string) self::$sequence, 3, '0', STR_PAD_LEFT);

        return [
            'uuid' => (string) Str::uuid(),
            'order_code' => 'ORD-'.now()->format('ym').'-'.$seq,
            'source' => OrderSource::ADMIN,
            'customer_name' => fake()->randomElement([
                'Kedai Kopi Senja',
                'Warung Mbak Sari',
                'Minuman Segar Nusantara',
                'Snack Berkah Sidoarjo',
                'Komunitas Lari Delta',
                'Bakso Cak Rudi',
                'Es Teh Poci Alun-Alun',
                'Boutique Melati',
                'Roti Bakar Jaya',
                'Katering Ibu Ning',
            ]).' '.fake()->numberBetween(1, 99),
            'customer_wa' => '6281'.fake()->numerify('#########'),
            'status' => OrderStatus::WAITING_ACC_PAYMENT,
            'design_status' => DesignStatus::PENDING,
            'revision_count' => 0,
            'pickup_method' => PickupMethod::SELF_PICKUP,
            'tracking_number' => null,
            'total_price' => 0,
            'current_mockup_url' => null,
            'notes' => null,
            'stock_deducted' => false,
            'cancelled_at' => null,
            'cancel_reason' => null,
            'refund_amount' => 0,
        ];
    }

    public function fromClientLink(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => OrderSource::CLIENT_LINK,
            'status' => OrderStatus::PENDING_REVIEW,
        ]);
    }

    public function inStage(OrderStatus $status): static
    {
        $stockDeducted = in_array($status, [
            OrderStatus::PRODUCTION_QUEUE,
            OrderStatus::IN_PROGRESS,
            OrderStatus::READY_FOR_PICKUP,
            OrderStatus::COMPLETED,
        ], true);

        return $this->state(fn (array $attributes) => [
            'status' => $status,
            'stock_deducted' => $stockDeducted,
            'design_status' => $stockDeducted ? DesignStatus::APPROVED : DesignStatus::WAITING_ACC,
        ]);
    }

    public function cancelled(string $reason = 'Dibatalkan atas permintaan pelanggan', int $refundAmount = 0): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::CANCELLED,
            'cancelled_at' => now(),
            'cancel_reason' => $reason,
            'refund_amount' => $refundAmount,
        ]);
    }
}
