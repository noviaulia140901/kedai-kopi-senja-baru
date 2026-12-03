<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IngredientControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_status_is_derived_and_stock_entry_reactivates_ingredient(): void
    {
        $manager = User::factory()->create(['role' => 'manajer']);
        $ingredient = Ingredient::create([
            'name' => 'Biji Kopi',
            'base_unit' => 'g',
            'current_stock' => 5,
            'minimum_stock' => 0,
            'is_active' => false,
        ]);

        $this->assertTrue($ingredient->is_active);

        $this->actingAs($manager)
            ->put(route('manajer.ingredients.update', $ingredient), [
                'name' => $ingredient->name,
                'base_unit' => $ingredient->base_unit,
                'current_stock' => 0,
                'minimum_stock' => 0,
            ])
            ->assertSessionHasNoErrors();

        $this->assertFalse($ingredient->fresh()->is_active);

        DB::table('ingredients')
            ->where('id', $ingredient->id)
            ->update(['is_active' => true]);
        $this->assertFalse($ingredient->fresh()->is_active);

        $this->get(route('manajer.stock-entries.index'))
            ->assertOk()
            ->assertSee('Biji Kopi');

        $this->post(route('manajer.stock-entries.store'), [
            'ingredient_id' => $ingredient->id,
            'quantity' => '5',
            'unit_price' => '20000',
            'entry_date' => '2026-12-03',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'current_stock' => '5.000',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('stock_entries', [
            'ingredient_id' => $ingredient->id,
            'quantity' => '5.000',
            'unit_price' => '20000.00',
            'total_price' => '100000.00',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'ingredient_id' => $ingredient->id,
            'movement_type' => 'stok_masuk',
            'quantity' => '5.000',
            'stock_before' => '0.000',
            'stock_after' => '5.000',
        ]);
        $this->assertDatabaseCount('stock_entries', 1);
        $this->assertDatabaseCount('stock_movements', 1);
    }
}
