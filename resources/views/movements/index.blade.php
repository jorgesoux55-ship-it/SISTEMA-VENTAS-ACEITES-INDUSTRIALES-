@extends('layouts.app')

@section('title', 'Kardex de Movimientos')
@section('header', 'Kardex de Inventario')
@section('subheader', 'Trazabilidad completa de todo lo que entra y sale de la tienda')

@section('content')
    <form method="GET" action="{{ route('movements.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-5 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Buscar motivo / SKU</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Venta, entrada, placa..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Producto</label>
                <select name="product_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Todos los productos</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" @selected((string) $productId === (string) $prod->id)>
                            [{{ $prod->sku }}] {{ $prod->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tipo</label>
                <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Todos</option>
                    @foreach(\App\Models\InventoryMovement::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Desde</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Hasta</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div class="mt-3 flex justify-end gap-2">
            <a href="{{ route('movements.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-600">Limpiar</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Filtrar Kardex</button>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left">Fecha / Hora</th>
                        <th class="px-4 py-3 text-left">Producto</th>
                        <th class="px-4 py-3 text-center">Movimiento</th>
                        <th class="px-4 py-3 text-right">Cantidad</th>
                        <th class="px-4 py-3 text-right">Anterior → Nuevo</th>
                        <th class="px-4 py-3 text-left">Detalle / Referencia</th>
                        <th class="px-4 py-3 text-left">Usuario</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movements as $mov)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-2.5 text-xs text-slate-500 whitespace-nowrap">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2.5">
                                @if($mov->product)
                                    <a href="{{ route('products.show', $mov->product) }}" class="font-semibold text-slate-900 hover:text-amber-600">
                                        {{ $mov->product->name }}
                                    </a>
                                    <div class="text-xs text-slate-400">{{ $mov->product->sku }}</div>
                                @else
                                    <span class="text-slate-400">Producto eliminado</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $mov->isIncoming() ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $mov->typeLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-right font-bold {{ $mov->isIncoming() ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $mov->isIncoming() ? '+' : '-' }}{{ number_format((float) $mov->quantity, 2) }} {{ $mov->product->unit ?? '' }}
                            </td>
                            <td class="px-4 py-2.5 text-right text-xs text-slate-600 whitespace-nowrap">
                                {{ number_format((float) $mov->stock_before, 2) }} → <span class="font-semibold text-slate-900">{{ number_format((float) $mov->stock_after, 2) }}</span>
                            </td>
                            <td class="px-4 py-2.5 text-xs">
                                <div class="font-medium text-slate-800">
                                    @if($mov->sale)
                                        <a href="{{ route('sales.show', $mov->sale) }}" class="text-sky-600 hover:underline">{{ $mov->reason }}</a>
                                    @elseif($mov->stockEntry)
                                        <a href="{{ route('entries.show', $mov->stockEntry) }}" class="text-sky-600 hover:underline">{{ $mov->reason }}</a>
                                    @else
                                        {{ $mov->reason }}
                                    @endif
                                </div>
                                @if($mov->notes)
                                    <div class="text-slate-400">{{ $mov->notes }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-xs text-slate-600">{{ $mov->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-400">No se encontraron movimientos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $movements->links() }}</div>
        @endif
    </div>
@endsection
