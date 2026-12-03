<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'base_unit',
        'current_stock',
        'minimum_stock',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'current_stock' => 'decimal:3',
            'minimum_stock' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function getIsActiveAttribute($value): bool
    {
        return (float) ($this->attributes['current_stock'] ?? 0) > 0;
    }

    protected static function booted(): void
    {
        static::saving(function (Ingredient $ingredient) {
            $ingredient->is_active = (float) $ingredient->current_stock > 0;
        });
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    public function stockEntries(): HasMany
    {
        return $this->hasMany(StockEntry::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(IngredientPrice::class);
    }
}
