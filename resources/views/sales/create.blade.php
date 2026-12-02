@extends('layouts.app')

@section('title', 'Nueva Venta / Salida')
@section('header', 'Registrar Venta / Salida')
@section('subheader', 'Despacho de litros de aceite, filtros y repuestos con descuento automático de stock')

@section('content')
    @if(auth()->user()->isWorker())
        @include('partials.worker_pos')
    @else
        @php
            $isOwner = auth()->user()->isOwner();
            $productsJson = $products->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'brand' => $p->brand?->name,
                'viscosity' => $p->viscosity,
                'unit' => $p->unit,
                'stock' => (float) $p->stock,
                'allow_decimal' => $p->allow_decimal,
                'sale_price' => (float) $p->sale_price,
            ])->values();

            $vehiclesJson = $vehicles->map(fn ($v) => [
                'id' => $v->id,
                'customer_id' => $v->customer_id,
                'plate' => $v->plate,
                'brand_model' => $v->brand_model,
                'recommended_viscosity' => $v->recommended_viscosity,
                'last_mileage' => $v->last_mileage,
            ])->values();
        @endphp

        @if($products->isEmpty())
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 text-sm text-blue-900">
                No hay productos con stock disponible en este momento. Registra primero una <a href="{{ route('entries.create') }}" class="underline font-bold">entrada de inventario</a>.
            </div>
        @else
            <form method="POST" action="{{ route('sales.store') }}" class="space-y-6">
                @csrf
                <div class="blue-panel rounded-2xl p-5 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Cliente Registrado</label>
                            <select id="sale-customer-id" name="customer_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                <option value="">Cliente eventual / mostrador</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>
                                        {{ $customer->name }} @if($customer->document_number) ({{ $customer->document_number }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Vehículo Registrado</label>
                            <select id="sale-vehicle-id" name="vehicle_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                <option value="">Sin vehículo seleccionado</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" @selected((string) old('vehicle_id') === (string) $vehicle->id)>
                                        {{ $vehicle->plate }} · {{ $vehicle->brand_model }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="vehicle-hint" class="text-[11px] text-blue-700 mt-1 hidden"></div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kilometraje Servicio</label>
                            <input type="number" id="sale-mileage" name="mileage_at_service" min="0" value="{{ old('mileage_at_service') }}" placeholder="Ej. 85400"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Método de Pago *</label>
                            <select name="payment_method" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                @foreach(\App\Models\Sale::PAYMENT_METHODS as $key => $label)
                                    <option value="{{ $key }}" @selected(old('payment_method', 'efectivo') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre Cliente Eventual</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Opcional"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Vehículo / Placa Eventual</label>
                            <input type="text" name="vehicle_info" value="{{ old('vehicle_info') }}" placeholder="Ej. Toyota Hilux · ABC-123"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Notas</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Cambio de aceite y filtro..."
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                </div>

                <div class="blue-panel rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-blue-100 flex items-center justify-between">
                        <h2 class="font-bold text-sm text-slate-900">Detalle de Productos</h2>
                        <button type="button" id="add-sale-row"
                                class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-cyan-500 text-white text-xs font-bold cursor-pointer">
                            + Agregar Producto
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-blue-50/70 text-slate-600 text-xs uppercase border-b border-blue-100">
                                <tr>
                                    <th class="px-4 py-2.5 text-left">Producto</th>
                                    <th class="px-4 py-2.5 text-right w-32">Disponible</th>
                                    <th class="px-4 py-2.5 text-right w-36">Cantidad</th>
                                    <th class="px-4 py-2.5 text-right w-36">P. Unitario ($)</th>
                                    <th class="px-4 py-2.5 text-right w-32">Subtotal</th>
                                    <th class="px-4 py-2.5 text-center w-16"></th>
                                </tr>
                            </thead>
                            <tbody id="sale-rows" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>

                    <div class="px-5 py-4 bg-blue-50/50 border-t border-blue-100 flex flex-wrap items-center justify-between gap-4">
                        <div class="text-sm text-slate-700">
                            Total a Cobrar: <span id="sale-grand-total" class="text-2xl font-black text-blue-700">$0.00</span>
                        </div>

                        <div class="flex gap-3 ml-auto">
                            <a href="{{ route('sales.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-sm text-slate-700 bg-white">Cancelar</a>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-cyan-500 text-white font-bold text-sm cursor-pointer shadow-md">
                                Confirmar Venta y Descontar Stock
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    @endif
@endsection

@if(auth()->user()->isOwner())
@push('scripts')
<script>
    const saleProducts = @json($productsJson);
    const saleVehicles = @json($vehiclesJson);
    const saleIsOwner = @json($isOwner);
    const saleRowsEl = document.getElementById('sale-rows');
    const customerSelect = document.getElementById('sale-customer-id');
    const vehicleSelect = document.getElementById('sale-vehicle-id');
    const vehicleHint = document.getElementById('vehicle-hint');
    let saleRowIdx = 0;

    if (vehicleSelect) {
        vehicleSelect.addEventListener('change', () => {
            const v = saleVehicles.find(item => String(item.id) === vehicleSelect.value);
            if (v) {
                if (customerSelect && v.customer_id) customerSelect.value = String(v.customer_id);
                const parts = [];
                if (v.recommended_viscosity) parts.push(`Aceite rec: ${v.recommended_viscosity}`);
                if (v.last_mileage) parts.push(`Últ. km: ${v.last_mileage}`);
                if (parts.length > 0 && vehicleHint) {
                    vehicleHint.textContent = parts.join(' · ');
                    vehicleHint.classList.remove('hidden');
                }
            } else if (vehicleHint) {
                vehicleHint.classList.add('hidden');
            }
        });
    }

    if (saleRowsEl) {
        function buildSaleOptions() {
            return '<option value="">Selecciona producto...</option>' +
                saleProducts.map(p => {
                    const spec = p.viscosity ? ` · ${p.viscosity}` : '';
                    return `<option value="${p.id}">[${p.sku}] ${p.name}${spec} (Disp: ${p.stock} ${p.unit})</option>`;
                }).join('');
        }

        function addSaleRow() {
            const idx = saleRowIdx++;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-4 py-2.5">
                    <select name="items[${idx}][product_id]" required class="sale-product w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm bg-white">
                        ${buildSaleOptions()}
                    </select>
                </td>
                <td class="px-4 py-2.5 text-right text-xs font-semibold text-slate-600 sale-stock">-</td>
                <td class="px-4 py-2.5">
                    <input type="number" name="items[${idx}][quantity]" step="0.01" min="0.01" required value="1"
                           class="sale-qty w-full rounded-xl border border-slate-300 px-2.5 py-2 text-sm text-right">
                </td>
                <td class="px-4 py-2.5">
                    <input type="number" name="items[${idx}][unit_price]" step="0.01" min="0" value="0.00"
                           class="sale-price w-full rounded-xl border border-slate-300 bg-white px-2.5 py-2 text-sm text-right">
                </td>
                <td class="px-4 py-2.5 text-right font-bold text-slate-900 sale-subtotal">$0.00</td>
                <td class="px-4 py-2.5 text-center">
                    <button type="button" class="remove-sale-row text-rose-600 hover:text-rose-800 text-xs font-bold cursor-pointer">Quitar</button>
                </td>
            `;
            saleRowsEl.appendChild(tr);

            const select = tr.querySelector('.sale-product');
            const qtyInput = tr.querySelector('.sale-qty');
            const priceInput = tr.querySelector('.sale-price');
            const stockEl = tr.querySelector('.sale-stock');

            select.addEventListener('change', () => {
                const prod = saleProducts.find(p => String(p.id) === select.value);
                if (prod) {
                    stockEl.textContent = `${prod.stock} ${prod.unit}`;
                    qtyInput.max = prod.stock;
                    qtyInput.step = prod.allow_decimal ? '0.01' : '1';
                    qtyInput.min = prod.allow_decimal ? '0.01' : '1';
                    if (!prod.allow_decimal) qtyInput.value = Math.max(1, Math.round(parseFloat(qtyInput.value) || 1));
                    priceInput.value = prod.sale_price.toFixed(2);
                } else {
                    stockEl.textContent = '-';
                    priceInput.value = '0.00';
                }
                recalcSaleTotals();
            });

            qtyInput.addEventListener('input', recalcSaleTotals);
            priceInput.addEventListener('input', recalcSaleTotals);

            tr.querySelector('.remove-sale-row').addEventListener('click', () => {
                if (saleRowsEl.children.length > 1) {
                    tr.remove();
                    recalcSaleTotals();
                }
            });
        }

        function recalcSaleTotals() {
            let grand = 0;
            saleRowsEl.querySelectorAll('tr').forEach(tr => {
                const qty = parseFloat(tr.querySelector('.sale-qty')?.value || 0);
                const price = parseFloat(tr.querySelector('.sale-price')?.value || 0);
                const sub = qty * price;
                grand += sub;
                tr.querySelector('.sale-subtotal').textContent = '$' + sub.toFixed(2);
            });
            document.getElementById('sale-grand-total').textContent = '$' + grand.toFixed(2);
        }

        document.getElementById('add-sale-row').addEventListener('click', addSaleRow);
        addSaleRow();
    }
</script>
@endpush
@endif
