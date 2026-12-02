<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    public const TYPES = [
        'entrada' => 'Entrada',
        'salida' => 'Salida',
        'ajuste_positivo' => 'Ajuste (+)',
        'ajuste_negativo' => 'Ajuste (-)',
    ];

    public const SOURCES = [
        'sale' => 'Venta',
        'stock_entry' => 'Entrada / Compra',
        'initial' => 'Stock Inicial',
        'manual' => 'Ajuste Manual',
    ];

    protected $fillable = [
        'product_id',
        'user_id',
        'sale_id',
        'stock_entry_id',
        'type',
        'source',
        'quantity',
        'stock_before',
        'stock_after',
        'unit_cost',
        'reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'stock_before' => 'decimal:2',
            'stock_after' => 'decimal:2',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function stockEntry(): BelongsTo
    {
        return $this->belongsTo(StockEntry::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function sourceLabel(): string
    {
        return self::SOURCES[$this->source] ?? ucfirst($this->source);
    }

    public function isIncoming(): bool
    {
        return in_array($this->type, ['entrada', 'ajuste_positivo'], true);
    }
}
