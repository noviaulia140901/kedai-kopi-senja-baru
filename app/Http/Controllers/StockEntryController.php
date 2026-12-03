<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockEntry;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockEntryController extends Controller
{
    public function index()
    {
        $stockEntries = StockEntry::with(['ingredient', 'enteredBy'])
            ->latest('entry_date')
            ->latest('id')
            ->paginate(10);

        $ingredients = Ingredient::query()
            ->orderBy('name')
            ->get();

        return view('manajer.stock-entries.index', compact(
            'stockEntries',
            'ingredients'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingredient_id' => [
                'required',
                'exists:ingredients,id',
            ],
            'quantity' => [
                'required',
                'numeric',
                'decimal:0,3',
                'gt:0',
            ],
            'unit_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
            ],
            'supplier_name' => [
                'nullable',
                'string',
                'max:150',
            ],
            'entry_date' => [
                'required',
                'date',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $ingredient = Ingredient::whereKey($validated['ingredient_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantityMilli = (int) round(
                (float) $validated['quantity'] * 1000
            );
            $stockBeforeMilli = (int) round(
                (float) $ingredient->current_stock * 1000
            );
            $stockAfterMilli = $stockBeforeMilli + $quantityMilli;

            $totalPrice = round(
                ($quantityMilli / 1000) * (float) $validated['unit_price'],
                2
            );

            $entry = StockEntry::create([
                'ingredient_id' => $ingredient->id,
                'entered_by' => auth()->user()->getAuthIdentifier(),
                'quantity' => number_format($quantityMilli / 1000, 3, '.', ''),
                'unit_price' => $validated['unit_price'],
                'total_price' => $totalPrice,
                'supplier_name' => $validated['supplier_name'] ?? null,
                'entry_date' => $validated['entry_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $ingredient->current_stock = number_format(
                $stockAfterMilli / 1000,
                3,
                '.',
                ''
            );
            $ingredient->save();

            StockMovement::create([
                'ingredient_id' => $ingredient->id,
                'user_id' => auth()->user()->getAuthIdentifier(),
                'stock_entry_id' => $entry->id,
                'movement_type' => 'stok_masuk',
                'quantity' => number_format($quantityMilli / 1000, 3, '.', ''),
                'stock_before' => number_format($stockBeforeMilli / 1000, 3, '.', ''),
                'stock_after' => number_format($stockAfterMilli / 1000, 3, '.', ''),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('manajer.stock-entries.index')
            ->with('success', 'Stok bahan baku berhasil ditambahkan.');
    }
}
