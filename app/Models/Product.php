<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    public const UNITS = [
        'L' => 'Litros (L)',
        'Und' => 'Unidades (Und)',
        'Gal' => 'Galones (Gal)',
        'Kg' => 'Kilogramos (Kg)',
    ];

    protected $fillable = [
        'category_id',
        'brand_id',
        'default_supplier_id',
        'sku',
        'name',
        'viscosity',
        'presentation',
        'unit',
        'allow_decimal',
        'stock',
        'min_stock',
        'cost_price',
        'sale_price',
        'location',
        'image_path',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'allow_decimal' => 'boolean',
            'stock' => 'decimal:2',
            'min_stock' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function defaultSupplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'default_supplier_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockEntryItems(): HasMany
    {
        return $this->hasMany(StockEntryItem::class);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock')->where('is_active', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isLowStock(): bool
    {
        return (float) $this->stock <= (float) $this->min_stock;
    }

    public function isOutOfStock(): bool
    {
        return (float) $this->stock <= 0;
    }

    public function formattedStock(): string
    {
        $decimals = $this->allow_decimal ? 2 : 0;
        $num = number_format((float) $this->stock, $decimals, '.', ',');
        if ($this->allow_decimal) {
            $num = rtrim(rtrim($num, '0'), '.');
        }
        return $num . ' ' . $this->unit;
    }

    public function imageUrl(): string
    {
        if ($this->image_path && file_exists(public_path($this->image_path))) {
            return asset($this->image_path);
        }

        $categorySlug = $this->category?->slug ?? '';
        $categoryType = $this->category?->type ?? '';

        if (str_contains($categorySlug, 'industriales') || str_contains(strtolower($this->presentation ?? ''), 'tambor') || str_contains(strtolower($this->presentation ?? ''), 'balde')) {
            return asset('images/catalog/oil-industrial.jpg');
        }

        if ($categoryType === 'filtro') {
            return asset('images/catalog/filter-auto.jpg');
        }

        if (in_array($categoryType, ['aditivo', 'componente', 'otro'], true)) {
            return asset('images/catalog/parts-additives.jpg');
        }

        return asset('images/catalog/oil-motor.jpg');
    }
}
