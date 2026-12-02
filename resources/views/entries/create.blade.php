@extends('layouts.app')

@section('title', 'Registrar Entrada')
@section('header', 'Registrar Entrada de Inventario')
@section('subheader', 'Ingreso de litros de aceite, filtros y repuestos a bodega')

@section('content')
    @php
        $isOwner = auth()->user()->isOwner();
        $productsJson = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'unit' => $p->unit,
            'stock' => (float) $p->stock,
            'allow_decimal' => $p->allow_decimal,
            'cost_price' => (float) $p->cost_price,
        ])->values();
    @endphp

    <form method="POST" action="{{ route('entries.store') }}" class="space-y-6">
        @csrf
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Proveedor</label>
                <select name="supplier_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Ingreso directo / Sin proveedor</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected((string) old('supplier_id') === (string) $supplier->id)>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">N° Factura / Guía</label>
                <input type="text" name="invoice_number" value="{{ old('invoice_number') }}" placeholder="Ej. F001-00458"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Fecha de Entrada *</label>
                <input type="date" name="entry_date" value="{{ old('entry_date', now()->toDateString()) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Notas</label>
                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Observaciones de recepción..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-sm text-slate-900">Productos a Ingresar</h2>
                <button type="button" id="add-entry-row"
                        class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold cursor-pointer">
                    + Agregar Fila
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Producto</th>
                            <th class="px-4 py-2.5 text-right w-32">Stock Actual</th>
                            <th class="px-4 py-2.5 text-right w-36">Cantidad</th>
                            @if($isOwner)
                                <th class="px-4 py-2.5 text-right w-36">Costo Unit. ($)</th>
                                <th class="px-4 py-2.5 text-right w-32">Subtotal</th>
                            @endif
                            <th class="px-4 py-2.5 text-center w-16"></th>
                        </tr>
                    </thead>
                    <tbody id="entry-rows" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>

            <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                @if($isOwner)
                    <div class="text-sm text-slate-700">
                        Costo Total de Entrada: <span id="entry-grand-total" class="text-lg font-black text-slate-900">$0.00</span>
                    </div>
                @else
                    <div class="text-xs text-slate-500">Al guardar, se sumarán las cantidades al stock y quedará registrado en el Kardex.</div>
                @endif

                <div class="flex gap-3 ml-auto">
                    <a href="{{ route('entries.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 bg-white">Cancelar</a>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm cursor-pointer">
                        Registrar Entrada
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const entryProducts = @json($productsJson);
    const entryIsOwner = @json($isOwner);
    const entryRowsEl = document.getElementById('entry-rows');
    let entryRowIdx = 0;

    function buildEntryOptions() {
        return '<option value="">Selecciona producto...</option>' +
            entryProducts.map(p => `<option value="${p.id}">[${p.sku}] ${p.name} (${p.unit})</option>`).join('');
    }

    function addEntryRow() {
        const idx = entryRowIdx++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="px-4 py-2.5">
                <select name="items[${idx}][product_id]" required class="entry-product w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm bg-white">
                    ${buildEntryOptions()}
                </select>
            </td>
            <td class="px-4 py-2.5 text-right text-xs text-slate-500 entry-stock">-</td>
            <td class="px-4 py-2.5">
                <input type="number" name="items[${idx}][quantity]" step="0.01" min="0.01" required value="1"
                       class="entry-qty w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm text-right">
            </td>
            ${entryIsOwner ? `
            <td class="px-4 py-2.5">
                <input type="number" name="items[${idx}][unit_cost]" step="0.01" min="0" value="0.00"
                       class="entry-cost w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm text-right">
            </td>
            <td class="px-4 py-2.5 text-right font-semibold text-slate-900 entry-subtotal">$0.00</td>
            ` : ''}
            <td class="px-4 py-2.5 text-center">
                <button type="button" class="remove-row text-rose-600 hover:text-rose-800 text-xs font-bold cursor-pointer">Quitar</button>
            </td>
        `;
        entryRowsEl.appendChild(tr);

        const select = tr.querySelector('.entry-product');
        const qtyInput = tr.querySelector('.entry-qty');
        const costInput = tr.querySelector('.entry-cost');
        const stockEl = tr.querySelector('.entry-stock');

        select.addEventListener('change', () => {
            const prod = entryProducts.find(p => String(p.id) === select.value);
            if (prod) {
                stockEl.textContent = `${prod.stock} ${prod.unit}`;
                qtyInput.step = prod.allow_decimal ? '0.01' : '1';
                qtyInput.min = prod.allow_decimal ? '0.01' : '1';
                if (!prod.allow_decimal) {
                    qtyInput.value = Math.max(1, Math.round(parseFloat(qtyInput.value) || 1));
                }
                if (costInput) costInput.value = prod.cost_price.toFixed(2);
            } else {
                stockEl.textContent = '-';
            }
            recalcEntryTotals();
        });

        qtyInput.addEventListener('input', recalcEntryTotals);
        if (costInput) costInput.addEventListener('input', recalcEntryTotals);

        tr.querySelector('.remove-row').addEventListener('click', () => {
            if (entryRowsEl.children.length > 1) {
                tr.remove();
                recalcEntryTotals();
            }
        });
    }

    function recalcEntryTotals() {
        if (!entryIsOwner) return;
        let grand = 0;
        entryRowsEl.querySelectorAll('tr').forEach(tr => {
            const qty = parseFloat(tr.querySelector('.entry-qty')?.value || 0);
            const cost = parseFloat(tr.querySelector('.entry-cost')?.value || 0);
            const sub = qty * cost;
            grand += sub;
            const subEl = tr.querySelector('.entry-subtotal');
            if (subEl) subEl.textContent = '$' + sub.toFixed(2);
        });
        const totalEl = document.getElementById('entry-grand-total');
        if (totalEl) totalEl.textContent = '$' + grand.toFixed(2);
    }

    document.getElementById('add-entry-row').addEventListener('click', addEntryRow);
    addEntryRow();
</script>
@endpush
