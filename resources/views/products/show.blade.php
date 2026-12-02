@extends('layouts.app')

@section('title', $product->name)
@section('header', $product->name)
@section('subheader', "SKU: {$product->sku} · {$product->category->name}")

@section('actions')
    <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        Volver al Catálogo
    </a>
    @if(auth()->user()->isOwner())
        <a href="{{ route('products.edit', $product) }}" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold">
            Editar Producto
        </a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left details --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase text-slate-500">Stock Disponible</span>
                    @if($product->isOutOfStock())
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">Agotado</span>
                    @elseif($product->isLowStock())
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Stock Bajo</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Normal</span>
                    @endif
                </div>
                <div class="text-3xl font-black text-slate-900">{{ $product->formattedStock() }}</div>
                <div class="text-xs text-slate-500">Stock mínimo de alerta: {{ number_format((float) $product->min_stock, $product->allow_decimal ? 2 : 0) }} {{ $product->unit }}</div>

                <dl class="pt-3 border-t border-slate-100 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Precio de Venta</dt>
                        <dd class="font-bold text-slate-900">${{ number_format((float) $product->sale_price, 2) }} / {{ $product->unit }}</dd>
                    </div>
                    @if(auth()->user()->isOwner())
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Precio de Costo</dt>
                            <dd class="font-medium text-slate-700">${{ number_format((float) $product->cost_price, 2) }} / {{ $product->unit }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Marca</dt>
                        <dd class="font-medium text-slate-800">{{ $product->brand?->name ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Proveedor habitual</dt>
                        <dd class="font-medium text-slate-800">{{ $product->defaultSupplier?->name ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Viscosidad / Ref.</dt>
                        <dd class="font-medium text-slate-800">{{ $product->viscosity ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Presentación</dt>
                        <dd class="font-medium text-slate-800">{{ $product->presentation }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Ubicación</dt>
                        <dd class="font-medium text-slate-800">{{ $product->location ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Venta en decimales</dt>
                        <dd class="font-medium text-slate-800">{{ $product->allow_decimal ? 'Sí (litros fraccionados)' : 'Solo enteros' }}</dd>
                    </div>
                </dl>

                @if($product->description)
                    <div class="pt-3 border-t border-slate-100 text-xs text-slate-600">
                        <div class="font-semibold text-slate-700 mb-1">Notas</div>
                        {{ $product->description }}
                    </div>
                @endif
            </div>

            @if(auth()->user()->isOwner())
                {{-- Ajuste manual de stock (Solo Dueño) --}}
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                    <h2 class="font-bold text-sm text-slate-900 mb-3">Ajuste Manual de Stock (Dueño)</h2>
                    <form method="POST" action="{{ route('products.adjust', $product) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tipo de ajuste</label>
                            <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                                <option value="ajuste_positivo">Sumar al inventario (+)</option>
                                <option value="ajuste_negativo">Restar del inventario (-) / Merma</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Cantidad ({{ $product->unit }})</label>
                            <input type="number" name="quantity" step="{{ $product->allow_decimal ? '0.01' : '1' }}" min="{{ $product->allow_decimal ? '0.01' : '1' }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Motivo *</label>
                            <input type="text" name="reason" required placeholder="Ej. Conteo físico, derrame, uso taller"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Notas adicionales</label>
                            <input type="text" name="notes" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2.5 rounded-lg cursor-pointer">
                            Aplicar Ajuste
                        </button>
                    </form>
                </div>

                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar este producto del catálogo?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2 px-4 rounded-lg border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-semibold cursor-pointer">
                        Eliminar Producto
                    </button>
                </form>
            @endif
        </div>

        {{-- Right: Product Kardex --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden self-start">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-bold text-slate-900 text-sm">Kardex del Producto (Entradas y Salidas)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Fecha</th>
                            <th class="px-4 py-2.5 text-center">Tipo</th>
                            <th class="px-4 py-2.5 text-right">Cantidad</th>
                            <th class="px-4 py-2.5 text-right">Stock Ant. → Nuevo</th>
                            <th class="px-4 py-2.5 text-left">Motivo / Usuario</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($movements as $mov)
                            <tr>
                                <td class="px-4 py-2.5 text-xs text-slate-500 whitespace-nowrap">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $mov->isIncoming() ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $mov->typeLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold {{ $mov->isIncoming() ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $mov->isIncoming() ? '+' : '-' }}{{ number_format((float) $mov->quantity, 2) }} {{ $product->unit }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-xs text-slate-600">
                                    {{ number_format((float) $mov->stock_before, 2) }} → <span class="font-semibold text-slate-900">{{ number_format((float) $mov->stock_after, 2) }}</span>
                                </td>
                                <td class="px-4 py-2.5 text-xs">
                                    <div class="font-medium text-slate-800">{{ $mov->reason }}</div>
                                    <div class="text-slate-400">{{ $mov->user->name ?? '-' }} @if($mov->notes) · {{ $mov->notes }} @endif</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-xs">Sin movimientos aún.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($movements->hasPages())
                <div class="px-4 py-3 border-t border-slate-200">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
