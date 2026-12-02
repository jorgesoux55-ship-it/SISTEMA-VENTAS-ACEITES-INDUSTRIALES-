@php
    $isEdit = isset($product);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Código / SKU *</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" required
               placeholder="Ej. ACE-15W40-L o FLT-PH3593A"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Categoría *</label>
        <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-amber-500 outline-none">
            <option value="">Selecciona categoría...</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre del Producto *</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
               placeholder="Ej. Aceite Shell Rimula R4 X 15W-40 (A Granel)"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Marca</label>
        <select name="brand_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-amber-500 outline-none">
            <option value="">Sin marca / Genérico</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" @selected((string) old('brand_id', $product->brand_id ?? '') === (string) $brand->id)>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Proveedor Habitual</label>
        <select name="default_supplier_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-amber-500 outline-none">
            <option value="">Sin proveedor asignado</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected((string) old('default_supplier_id', $product->default_supplier_id ?? '') === (string) $supplier->id)>
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Viscosidad / Especificación / Referencia</label>
        <input type="text" name="viscosity" value="{{ old('viscosity', $product->viscosity ?? '') }}"
               placeholder="15W-40, ISO VG 68, SAE 90, W712/95..."
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Presentación *</label>
        <input type="text" name="presentation" value="{{ old('presentation', $product->presentation ?? 'A granel (Litro)') }}" required
               placeholder="A granel (Litro), Bidón 4L, Balde 20L, Unidad..."
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Unidad de Medida *</label>
        <select name="unit" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-amber-500 outline-none">
            @foreach(\App\Models\Product::UNITS as $code => $label)
                <option value="{{ $code }}" @selected(old('unit', $product->unit ?? 'L') === $code)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    @if(! $isEdit)
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Stock Inicial *</label>
            <input type="number" step="0.01" min="0" name="stock" value="{{ old('stock', '0') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
        </div>
    @else
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Stock Actual</label>
            <input type="text" value="{{ $product->formattedStock() }}" disabled
                   class="w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-600">
            <p class="text-[11px] text-slate-400 mt-1">Usa Entradas, Ventas o Ajuste de Inventario para cambiar stock.</p>
        </div>
    @endif

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Stock Mínimo (Alerta) *</label>
        <input type="number" step="0.01" min="0" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? '10') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Precio de Costo ($) *</label>
        <input type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price', $product->cost_price ?? '0.00') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Precio de Venta ($) *</label>
        <input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '0.00') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Ubicación en Tienda / Bodega</label>
        <input type="text" name="location" value="{{ old('location', $product->location ?? '') }}"
               placeholder="Ej. Tambor #2, Estante B-3"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
    </div>

    <div class="flex flex-col justify-center gap-2 pt-2">
        <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
            <input type="checkbox" name="allow_decimal" value="1" @checked(old('allow_decimal', $product->allow_decimal ?? true)) class="rounded border-slate-300">
            <span>Permitir cantidades decimales (ej. venta de 3.5 litros)</span>
        </label>
        <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="rounded border-slate-300">
            <span>Producto activo para la venta</span>
        </label>
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 mb-1">Notas / Compatibilidad</label>
        <textarea name="description" rows="3" placeholder="Aplicaciones recomendadas, motores diésel/gasolina, vehículos compatibles..."
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>
