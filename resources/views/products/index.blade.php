@extends('layouts.app')

@section('title', 'Productos y Stock')
@section('header', 'Productos y Stock')
@section('subheader', 'Catálogo de aceites por litros, filtros y componentes automotrices')

@section('actions')
    @if(auth()->user()->isOwner())
        <a href="{{ route('products.create') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-sm transition">
            + Nuevo Producto
        </a>
    @endif
@endsection

@section('content')
    {{-- Filters --}}
    <form method="GET" action="{{ route('products.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-5 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Buscar</label>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Nombre, SKU, marca o viscosidad..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Categoría</label>
                <select name="category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-amber-500 outline-none">
                    <option value="">Todas</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Marca</label>
                <select name="brand_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-amber-500 outline-none">
                    <option value="">Todas</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((string) $brandId === (string) $brand->id)>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Estado de Stock</label>
                <select name="stock_status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-amber-500 outline-none">
                    <option value="">Todos</option>
                    <option value="critical" @selected($stockFilter === 'critical')>Stock bajo o agotado</option>
                    <option value="low" @selected($stockFilter === 'low')>Solo stock bajo</option>
                    <option value="out" @selected($stockFilter === 'out')>Agotados</option>
                    <option value="ok" @selected($stockFilter === 'ok')>Stock normal</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2.5 px-3 rounded-lg cursor-pointer">
                    Filtrar
                </button>
                <a href="{{ route('products.index') }}" class="px-3 py-2.5 rounded-lg border border-slate-300 text-xs text-slate-600 hover:bg-slate-50">
                    Limpiar
                </a>
            </div>
        </div>

        @if(auth()->user()->isOwner())
            <label class="inline-flex items-center gap-2 mt-3 text-xs text-slate-600 cursor-pointer">
                <input type="checkbox" name="show_inactive" value="1" @checked($includeInactive) onchange="this.form.submit()" class="rounded border-slate-300">
                <span>Mostrar productos inactivos</span>
            </label>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left">SKU / Producto</th>
                        <th class="px-4 py-3 text-left">Categoría</th>
                        <th class="px-4 py-3 text-left">Viscosidad / Pres.</th>
                        <th class="px-4 py-3 text-right">Stock</th>
                        @if(auth()->user()->isOwner())
                            <th class="px-4 py-3 text-right">Costo</th>
                        @endif
                        <th class="px-4 py-3 text-right">P. Venta</th>
                        <th class="px-4 py-3 text-center">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50 {{ ! $product->is_active ? 'opacity-60' : '' }}">
                            <td class="px-4 py-3">
                                <a href="{{ route('products.show', $product) }}" class="font-semibold text-slate-900 hover:text-amber-600">
                                    {{ $product->name }}
                                </a>
                                <div class="text-xs text-slate-500">
                                    SKU: <span class="font-mono">{{ $product->sku }}</span>
                                    @if($product->brand) · {{ $product->brand->name }} @endif
                                    @if($product->location) · Ubic: {{ $product->location }} @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600 text-xs">{{ $product->category->name }}</td>
                            <td class="px-4 py-3 text-xs">
                                @if($product->viscosity)
                                    <span class="inline-block px-2 py-0.5 rounded bg-slate-100 font-semibold text-slate-700">{{ $product->viscosity }}</span>
                                @endif
                                <div class="text-slate-500 mt-0.5">{{ $product->presentation }}</div>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">
                                {{ $product->formattedStock() }}
                                <div class="text-[11px] font-normal text-slate-400">Mín: {{ number_format((float) $product->min_stock, $product->allow_decimal ? 2 : 0) }} {{ $product->unit }}</div>
                            </td>
                            @if(auth()->user()->isOwner())
                                <td class="px-4 py-3 text-right text-slate-600">${{ number_format((float) $product->cost_price, 2) }}</td>
                            @endif
                            <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format((float) $product->sale_price, 2) }}</td>
                            <td class="px-4 py-3 text-center">
                                @if(! $product->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200 text-slate-700">Inactivo</span>
                                @elseif($product->isOutOfStock())
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700">Agotado</span>
                                @elseif($product->isLowStock())
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Stock Bajo</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Disponible</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('products.show', $product) }}" class="text-xs font-medium text-sky-600 hover:underline">Detalle</a>
                                @if(auth()->user()->isOwner())
                                    <a href="{{ route('products.edit', $product) }}" class="text-xs font-medium text-amber-600 hover:underline">Editar</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isOwner() ? 8 : 7 }}" class="px-4 py-10 text-center text-slate-400">
                                No se encontraron productos con los filtros aplicados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
