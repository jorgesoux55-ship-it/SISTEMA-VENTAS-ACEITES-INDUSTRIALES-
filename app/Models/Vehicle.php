<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    public const ENGINE_TYPES = [
        'Gasolina' => 'Gasolina',
        'Diésel' => 'Diésel',
        'Híbrido' => 'Híbrido',
        'Maquinaria' => 'Maquinaria Industrial',
    ];

    protected $fillable = [
        'customer_id',
        'plate',
        'brand_model',
        'year',
        'engine_type',
        'recommended_viscosity',
        'last_mileage',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'last_mileage' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function displayLabel(): string
    {
        return trim("{$this->plate} — {$this->brand_model}");
    }
}
