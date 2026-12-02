<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockEntry;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function recordSale(User $user, array $data): Sale
    {
        return DB::transaction(function () use ($user, $data) {
            $rawItems = $data['items'] ?? [];
            if (empty($rawItems)) {
                throw ValidationException::withMessages([
                    'items' => 'Debes agregar al menos un producto a la venta.',
                ]);
            }

            $productIds = collect($rawItems)->pluck('product_id')->unique()->sort()->values();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $requestedTotals = [];
            foreach ($rawItems as $item) {
                $pid = (int) $item['product_id'];
                $qty = round((float) $item['quantity'], 2);
                $requestedTotals[$pid] = ($requestedTotals[$pid] ?? 0) + $qty;
            }

            foreach ($requestedTotals as $pid => $totalQty) {
                $product = $products->get($pid);
                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Uno de los productos seleccionados no existe o está inactivo.',
                    ]);
                }
                if ($totalQty <= 0) {
                    throw ValidationException::withMessages([
                        'items' => "La cantidad para {$product->name} debe ser mayor a cero.",
                    ]);
                }
                if (! $product->allow_decimal && fmod($totalQty, 1.0) !== 0.0) {
                    throw ValidationException::withMessages([
                        'items' => "El producto {$product->name} se vende en cantidades enteras ({$product->unit}).",
                    ]);
                }
                if ((float) $product->stock < $totalQty) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para {$product->name}. Disponible: {$product->formattedStock()}.",
                    ]);
                }
            }

            $customerId = ! empty($data['customer_id']) ? (int) $data['customer_id'] : null;
            $vehicleId = ! empty($data['vehicle_id']) ? (int) $data['vehicle_id'] : null;

            $customerName = $data['customer_name'] ?? null;
            $vehicleInfo = $data['vehicle_info'] ?? null;
            $mileage = ! empty($data['mileage_at_service']) ? (int) $data['mileage_at_service'] : null;

            $vehicle = $vehicleId ? Vehicle::with('customer')->find($vehicleId) : null;
            if ($vehicle) {
                $customerId = $customerId ?: $vehicle->customer_id;
                $vehicleInfo = $vehicleInfo ?: $vehicle->displayLabel();
                if ($mileage && (! $vehicle->last_mileage || $mileage > $vehicle->last_mileage)) {
                    $vehicle->update(['last_mileage' => $mileage]);
                }
            }

            if ($customerId && empty($customerName)) {
                $customerName = Customer::whereKey($customerId)->value('name');
            }

            $sale = Sale::create([
                'sale_number' => $this->nextNumber('VTA', Sale::class, 'sale_number'),
                'user_id' => $user->id,
                'customer_id' => $customerId,
                'vehicle_id' => $vehicleId,
                'customer_name' => $customerName,
                'vehicle_info' => $vehicleInfo,
                'mileage_at_service' => $mileage,
                'payment_method' => $data['payment_method'] ?? 'efectivo',
                'sale_date' => $data['sale_date'] ?? now(),
                'total_amount' => 0,
                'status' => 'completada',
                'notes' => $data['notes'] ?? null,
            ]);

            $totalAmount = 0;

            foreach ($rawItems as $item) {
                /** @var Product $product */
                $product = $products->get((int) $item['product_id']);
                $qty = round((float) $item['quantity'], 2);

                $unitPrice = $user->isOwner() && isset($item['unit_price']) && $item['unit_price'] !== ''
                    ? round((float) $item['unit_price'], 2)
                    : (float) $product->sale_price;

                $subtotal = round($qty * $unitPrice, 2);
                $totalAmount += $subtotal;

                $stockBefore = (float) $product->stock;
                $stockAfter = round($stockBefore - $qty, 2);

                $product->update(['stock' => $stockAfter]);

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'unit_cost_snapshot' => (float) $product->cost_price,
                    'subtotal' => $subtotal,
                ]);

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'sale_id' => $sale->id,
                    'type' => 'salida',
                    'source' => 'sale',
                    'quantity' => $qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_cost' => (float) $product->cost_price,
                    'reason' => "Venta {$sale->sale_number}",
                    'notes' => $vehicleInfo ?: $customerName,
                ]);
            }

            $sale->update(['total_amount' => round($totalAmount, 2)]);

            return $sale->load(['items.product', 'user', 'customer', 'vehicle']);
        });
    }

    public function cancelSale(Sale $sale, User $owner, ?string $reason = null): Sale
    {
        return DB::transaction(function () use ($sale, $owner, $reason) {
            $sale = Sale::whereKey($sale->id)->lockForUpdate()->with('items')->firstOrFail();

            if ($sale->isCancelled()) {
                throw ValidationException::withMessages([
                    'sale' => 'Esta venta ya fue anulada previamente.',
                ]);
            }

            $productIds = $sale->items->pluck('product_id')->unique()->sort()->values();
            $products = Product::withTrashed()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($sale->items as $item) {
                $product = $products->get($item->product_id);
                if (! $product) {
                    continue;
                }
                $qty = (float) $item->quantity;
                $stockBefore = (float) $product->stock;
                $stockAfter = round($stockBefore + $qty, 2);

                $product->update(['stock' => $stockAfter]);

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $owner->id,
                    'sale_id' => $sale->id,
                    'type' => 'ajuste_positivo',
                    'source' => 'sale',
                    'quantity' => $qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_cost' => (float) $item->unit_cost_snapshot,
                    'reason' => "Anulación de venta {$sale->sale_number}",
                    'notes' => $reason,
                ]);
            }

            $sale->update([
                'status' => 'anulada',
                'cancelled_by' => $owner->id,
                'cancelled_at' => now(),
                'notes' => trim(($sale->notes ? $sale->notes . "\n" : '') . 'Anulada: ' . ($reason ?: 'Sin motivo especificado')),
            ]);

            return $sale;
        });
    }

    public function recordEntry(User $user, array $data): StockEntry
    {
        return DB::transaction(function () use ($user, $data) {
            $rawItems = $data['items'] ?? [];
            if (empty($rawItems)) {
                throw ValidationException::withMessages([
                    'items' => 'Debes agregar al menos un producto a la entrada.',
                ]);
            }

            $productIds = collect($rawItems)->pluck('product_id')->unique()->sort()->values();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($rawItems as $item) {
                $product = $products->get((int) $item['product_id']);
                $qty = round((float) $item['quantity'], 2);
                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Uno de los productos seleccionados no existe.',
                    ]);
                }
                if ($qty <= 0) {
                    throw ValidationException::withMessages([
                        'items' => "La cantidad para {$product->name} debe ser mayor a cero.",
                    ]);
                }
                if (! $product->allow_decimal && fmod($qty, 1.0) !== 0.0) {
                    throw ValidationException::withMessages([
                        'items' => "El producto {$product->name} requiere cantidades enteras ({$product->unit}).",
                    ]);
                }
            }

            $entry = StockEntry::create([
                'entry_number' => $this->nextNumber('ENT', StockEntry::class, 'entry_number'),
                'supplier_id' => $data['supplier_id'] ?? null,
                'user_id' => $user->id,
                'invoice_number' => $data['invoice_number'] ?? null,
                'entry_date' => $data['entry_date'] ?? now()->toDateString(),
                'total_cost' => 0,
                'status' => 'registrada',
                'notes' => $data['notes'] ?? null,
            ]);

            $totalCost = 0;

            foreach ($rawItems as $item) {
                /** @var Product $product */
                $product = $products->get((int) $item['product_id']);
                $qty = round((float) $item['quantity'], 2);

                $unitCost = $user->isOwner() && isset($item['unit_cost']) && $item['unit_cost'] !== ''
                    ? round((float) $item['unit_cost'], 2)
                    : (float) $product->cost_price;

                $subtotal = round($qty * $unitCost, 2);
                $totalCost += $subtotal;

                $stockBefore = (float) $product->stock;
                $stockAfter = round($stockBefore + $qty, 2);

                $updateData = ['stock' => $stockAfter];
                if ($user->isOwner() && $unitCost > 0) {
                    $updateData['cost_price'] = $unitCost;
                }
                $product->update($updateData);

                $entry->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_cost' => $unitCost,
                    'subtotal' => $subtotal,
                ]);

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'stock_entry_id' => $entry->id,
                    'type' => 'entrada',
                    'source' => 'stock_entry',
                    'quantity' => $qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_cost' => $unitCost,
                    'reason' => "Entrada {$entry->entry_number}" . ($entry->invoice_number ? " (Doc: {$entry->invoice_number})" : ''),
                    'notes' => $data['notes'] ?? null,
                ]);
            }

            $entry->update(['total_cost' => round($totalCost, 2)]);

            return $entry->load(['items.product', 'supplier', 'user']);
        });
    }

    public function cancelEntry(StockEntry $entry, User $owner, ?string $reason = null): StockEntry
    {
        return DB::transaction(function () use ($entry, $owner, $reason) {
            $entry = StockEntry::whereKey($entry->id)->lockForUpdate()->with('items')->firstOrFail();

            if ($entry->isCancelled()) {
                throw ValidationException::withMessages([
                    'entry' => 'Esta entrada ya fue anulada previamente.',
                ]);
            }

            $productIds = $entry->items->pluck('product_id')->unique()->sort()->values();
            $products = Product::withTrashed()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($entry->items as $item) {
                $product = $products->get($item->product_id);
                if (! $product) {
                    continue;
                }
                $qty = (float) $item->quantity;
                if ((float) $product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'entry' => "No se puede anular: el stock actual de {$product->name} ({$product->formattedStock()}) es menor a la cantidad ingresada ({$qty}).",
                    ]);
                }
            }

            foreach ($entry->items as $item) {
                $product = $products->get($item->product_id);
                if (! $product) {
                    continue;
                }
                $qty = (float) $item->quantity;
                $stockBefore = (float) $product->stock;
                $stockAfter = round($stockBefore - $qty, 2);

                $product->update(['stock' => $stockAfter]);

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $owner->id,
                    'stock_entry_id' => $entry->id,
                    'type' => 'ajuste_negativo',
                    'source' => 'stock_entry',
                    'quantity' => $qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'unit_cost' => (float) $item->unit_cost,
                    'reason' => "Anulación de entrada {$entry->entry_number}",
                    'notes' => $reason,
                ]);
            }

            $entry->update([
                'status' => 'anulada',
                'cancelled_by' => $owner->id,
                'cancelled_at' => now(),
                'notes' => trim(($entry->notes ? $entry->notes . "\n" : '') . 'Anulada: ' . ($reason ?: 'Sin motivo especificado')),
            ]);

            return $entry;
        });
    }

    public function recordAdjustment(
        Product $product,
        User $owner,
        string $type,
        float $quantity,
        string $reason,
        ?string $notes = null
    ): InventoryMovement {
        return DB::transaction(function () use ($product, $owner, $type, $quantity, $reason, $notes) {
            /** @var Product $product */
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $qty = round($quantity, 2);

            if ($qty <= 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'La cantidad del ajuste debe ser mayor a cero.',
                ]);
            }

            if (! $product->allow_decimal && fmod($qty, 1.0) !== 0.0) {
                throw ValidationException::withMessages([
                    'quantity' => "El producto {$product->name} requiere cantidades enteras ({$product->unit}).",
                ]);
            }

            $stockBefore = (float) $product->stock;

            if ($type === 'ajuste_negativo') {
                if ($stockBefore < $qty) {
                    throw ValidationException::withMessages([
                        'quantity' => "No puedes descontar {$qty} {$product->unit}; el stock actual es {$product->formattedStock()}.",
                    ]);
                }
                $stockAfter = round($stockBefore - $qty, 2);
            } else {
                $type = 'ajuste_positivo';
                $stockAfter = round($stockBefore + $qty, 2);
            }

            $product->update(['stock' => $stockAfter]);

            return InventoryMovement::create([
                'product_id' => $product->id,
                'user_id' => $owner->id,
                'type' => $type,
                'source' => 'manual',
                'quantity' => $qty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'unit_cost' => (float) $product->cost_price,
                'reason' => $reason,
                'notes' => $notes,
            ]);
        });
    }

    private function nextNumber(string $prefix, string $modelClass, string $column): string
    {
        $datePart = now()->format('Ymd');
        $like = "{$prefix}-{$datePart}-%";

        $last = $modelClass::where($column, 'like', $like)
            ->orderByDesc($column)
            ->value($column);

        $seq = 1;
        if ($last) {
            $parts = explode('-', $last);
            $seq = ((int) end($parts)) + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $datePart, $seq);
    }
}
