<?php

namespace Database\Factories;

use App\Enums\CashFlowType;
use App\Models\CashFlow;
use App\Models\OrderPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CashFlow>
 */
class CashFlowFactory extends Factory
{
    protected $model = CashFlow::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => CashFlowType::EXPENSE,
            'category' => fake()->randomElement([
                'Kulakan Bahan',
                'Tinta Sablon & Obat Afdruk',
                'Film & Powder DTF',
                'Kertas & Laminasi Stiker',
                'Listrik, Air & Operasional',
            ]),
            'amount' => fake()->randomElement([120000, 250000, 380000, 450000]),
            'order_payment_id' => null,
            'order_id' => null,
            'description' => 'Pengeluaran operasional workshop Cindy Advertising',
            'date' => now(),
        ];
    }

    public function incomeForPayment(OrderPayment $payment, string $orderCode, string $customerName): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CashFlowType::INCOME,
            'category' => 'Pembayaran Order',
            'amount' => $payment->amount,
            'order_payment_id' => $payment->id,
            'order_id' => $payment->order_id,
            'description' => "Pembayaran {$orderCode} ({$customerName})",
            'date' => $payment->paid_at,
        ]);
    }
}
