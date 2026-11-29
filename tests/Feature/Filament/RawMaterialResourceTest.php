<?php

namespace Tests\Feature\Filament;

use App\Enums\CashFlowType;
use App\Enums\ServiceCategory;
use App\Enums\UserRole;
use App\Filament\Resources\RawMaterialResource\Pages\CreateRawMaterial;
use App\Filament\Resources\RawMaterialResource\Pages\ListRawMaterials;
use App\Models\CashFlow;
use App\Models\RawMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RawMaterialResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_and_create_raw_materials(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(CreateRawMaterial::class)
            ->fillForm([
                'name' => 'Cup PP 16oz Oval Polos',
                'category' => ServiceCategory::CUP->value,
                'unit' => 'pcs',
                'stock_qty' => 500,
                'min_stock' => 100,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('raw_materials', [
            'name' => 'Cup PP 16oz Oval Polos',
            'category' => ServiceCategory::CUP->value,
            'stock_qty' => 500,
            'min_stock' => 100,
        ]);

        Livewire::test(ListRawMaterials::class)
            ->assertCanSeeTableRecords(RawMaterial::all());
    }

    public function test_restock_action_increments_stock_and_records_cash_flow_expense(): void
    {
        $owner = User::factory()->create([
            'role' => UserRole::OWNER,
            'is_active' => true,
        ]);

        $material = RawMaterial::create([
            'name' => 'Plastik HD Plong 20x30',
            'category' => ServiceCategory::PLASTIK,
            'unit' => 'lembar',
            'stock_qty' => 80,
            'min_stock' => 100,
        ]);

        $this->actingAs($owner);

        Livewire::test(ListRawMaterials::class)
            ->callTableAction('restock', $material, data: [
                'added_qty' => 250,
                'record_expense' => true,
                'total_cost' => 175000,
                'note' => 'Kulakan grosir Sidoarjo',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertSame(330, $material->fresh()->stock_qty);

        $expense = CashFlow::query()->where('category', 'Kulakan Bahan')->first();
        $this->assertNotNull($expense);
        $this->assertSame(CashFlowType::EXPENSE, $expense->type);
        $this->assertSame(175000, $expense->amount);
    }

    public function test_only_owner_can_delete_raw_material(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        $owner = User::factory()->create([
            'role' => UserRole::OWNER,
            'is_active' => true,
        ]);

        $material = RawMaterial::create([
            'name' => 'Vinyl Stiker A3+ Glossy',
            'category' => ServiceCategory::STIKER,
            'unit' => 'lembar',
            'stock_qty' => 50,
            'min_stock' => 20,
        ]);

        $this->actingAs($admin);
        Livewire::test(ListRawMaterials::class)
            ->assertTableActionHidden('delete', $material);

        $this->actingAs($owner);
        Livewire::test(ListRawMaterials::class)
            ->assertTableActionVisible('delete', $material)
            ->callTableAction('delete', $material);

        $this->assertDatabaseMissing('raw_materials', ['id' => $material->id]);
    }
}
