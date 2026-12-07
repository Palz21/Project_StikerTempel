<?php

namespace Database\Factories;

use App\Enums\ServiceCategory;
use App\Models\RawMaterial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RawMaterial>
 */
class RawMaterialFactory extends Factory
{
    protected $model = RawMaterial::class;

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

        $unit = $category === ServiceCategory::STIKER ? 'lembar' : 'pcs';

        return [
            'name' => match ($category) {
                ServiceCategory::CUP => 'Cup PP '.fake()->randomElement(['12oz', '14oz', '16oz', '22oz']).' '.fake()->randomElement(['Datar', 'Oval']),
                ServiceCategory::PLASTIK => 'Plastik '.fake()->randomElement(['15x30', '20x35', '25x40']).' '.fake()->randomElement(['Putih Susu', 'Bening', 'Hitam']),
                ServiceCategory::DTF_BAJU => 'Kaos Polos '.fake()->randomElement(['Combed 30s', 'Combed 24s']).' '.fake()->randomElement(['Hitam', 'Putih', 'Navy']),
                default => 'Stiker '.fake()->randomElement(['Vinyl Putih', 'Chromo', 'Transparan']).' A3+',
            },
            'category' => $category,
            'stock_qty' => fake()->numberBetween(200, 1200),
            'min_stock' => 100,
            'unit' => $unit,
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_qty' => 25,
            'min_stock' => 100,
        ]);
    }

    public function safeStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_qty' => 600,
            'min_stock' => 100,
        ]);
    }
}
