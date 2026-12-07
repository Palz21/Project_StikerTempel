<?php

namespace Database\Factories;

use App\Enums\ServiceCategory;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category = fake()->randomElement([
            ServiceCategory::CUP,
            ServiceCategory::PLASTIK,
            ServiceCategory::DTF_BAJU,
            ServiceCategory::STIKER,
        ]);

        $qty = match ($category) {
            ServiceCategory::CUP => fake()->randomElement([500, 1000, 1500]),
            ServiceCategory::PLASTIK => fake()->randomElement([500, 1000]),
            ServiceCategory::DTF_BAJU => fake()->randomElement([15, 25, 40]),
            ServiceCategory::STIKER => fake()->randomElement([20, 50, 100]),
            default => 10,
        };

        $unitPrice = match ($category) {
            ServiceCategory::CUP => fake()->randomElement([650, 800, 950]),
            ServiceCategory::PLASTIK => fake()->randomElement([500, 700, 850]),
            ServiceCategory::DTF_BAJU => fake()->randomElement([45000, 65000, 85000]),
            ServiceCategory::STIKER => fake()->randomElement([12000, 15000, 18000]),
            default => 25000,
        };

        return [
            'order_id' => Order::factory(),
            'category' => $category,
            'raw_material_id' => null,
            'item_name' => self::defaultItemName($category),
            'specs' => self::defaultSpecsFor($category),
            'qty' => $qty,
            'unit_price' => $unitPrice,
            'subtotal' => $qty * $unitPrice,
            'logo_url' => null,
        ];
    }

    public function category(ServiceCategory $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => $category,
            'item_name' => self::defaultItemName($category),
            'specs' => self::defaultSpecsFor($category),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSpecsFor(ServiceCategory $category): array
    {
        return match ($category) {
            ServiceCategory::CUP => [
                'size' => fake()->randomElement(['12oz', '14oz', '16oz', '22oz']),
                'cupType' => fake()->randomElement(['Datar', 'Oval']),
                'colorCount' => fake()->randomElement([1, 2]),
                'lidType' => fake()->randomElement(['Flat', 'Dome', 'Tanpa Tutup']),
            ],
            ServiceCategory::PLASTIK => [
                'size' => fake()->randomElement(['15x30', '20x35', '25x40']),
                'plasticColor' => fake()->randomElement(['Putih Susu', 'Bening', 'Hitam']),
                'colorCount' => fake()->randomElement([1, 2]),
                'sides' => fake()->randomElement(['1 Sisi', '2 Sisi']),
            ],
            ServiceCategory::DTF_BAJU => [
                'apparelType' => fake()->randomElement(['Kaos', 'Hoodie', 'Polo']),
                'bringOwnApparel' => false,
                'printArea' => fake()->randomElement(['Logo Dada', 'A4', 'A3']),
                'sizeBreakdown' => 'M:10, L:10, XL:5',
            ],
            ServiceCategory::STIKER => [
                'material' => fake()->randomElement(['Chromo', 'Vinyl', 'Transparan']),
                'size' => fake()->randomElement(['Bulat 5cm (A3+)', 'Kotak 6x4cm (A3+)', 'Oval 7x5cm (A3+)']),
                'cutType' => fake()->randomElement(['Kiss-Cut', 'Die-Cut', 'Potong Persegi']),
                'lamination' => fake()->randomElement(['Tanpa Laminasi', 'Glossy', 'Doff']),
            ],
            ServiceCategory::LAINNYA => [
                'customNotes' => 'Cetak kemasan custom sesuai catatan pelanggan',
            ],
        };
    }

    private static function defaultItemName(ServiceCategory $category): string
    {
        return match ($category) {
            ServiceCategory::CUP => 'Sablon Gelas Cup Custom',
            ServiceCategory::PLASTIK => 'Sablon Plastik Kemasan',
            ServiceCategory::DTF_BAJU => 'Sablon DTF Pakaian',
            ServiceCategory::STIKER => 'Cetak Stiker Custom A3+',
            ServiceCategory::LAINNYA => 'Pesanan Cetak Khusus',
        };
    }
}
