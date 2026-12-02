<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    public const PAYMENT_METHODS = [
        'efectivo' => 'Efectivo',
        'transferencia' => 'Transferencia',
        'tarjeta' => 'Tarjeta',
        'qr' => 'Pago QR',
    ];

    protected $fillable = [
        'sale_number',
        'user_id',
        'customer_id',
        'vehicle_id',
        'customer_name',
        'vehicle_info',
        'mileage_at_service',
        'payment_method',
        'sale_date',
        'total_amount',
        'status',
        'notes',
        'cancelled_by',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'sale_date' => 'datetime',
            'total_amount' => 'decimal:2',
            'mileage_at_service' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function cancelledByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function isCancelled(): bool
    {
        return $this->status === 'anulada';
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    public function displayCustomer(): string
    {
        return $this->customer?->name ?? ($this->customer_name ?: 'Cliente mostrador');
    }

    public function displayVehicle(): ?string
    {
        if ($this->vehicle) {
            return $this->vehicle->displayLabel();
        }

        return $this->vehicle_info ?: null;
    }
}
