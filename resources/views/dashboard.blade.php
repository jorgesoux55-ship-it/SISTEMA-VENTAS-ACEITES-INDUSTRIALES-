@extends('layouts.app')

@section('title', 'Panel Principal')
@section('header', 'Panel Principal')
@section('subheader', 'Resumen operativo de aceites, filtros y movimientos de tienda')

@section('actions')
    <a href="{{ route('sales.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
        + Nueva Venta (Salida)
    </a>
    <a href="{{ route('entries.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold shadow-sm transition">
        + Nueva Entrada
    </a>
@endsection

@section('content')
    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ventas de Hoy</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">${{ number_format($salesTodayTotal, 2) }}</div>
            <div class="mt-1 text-xs text-emerald-600 font-medium">{{ $salesTodayCount }} venta(s) completada(s)</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Entradas de Hoy</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $entriesTodayCount }}</div>
            <div class="mt-1 text-xs text-sky-600 font-medium">Recepciones de mercadería</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Productos Activos</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $activeProductsCount }}</div>
            <div class="mt-1 text-xs text-slate-500">Aceites, filtros y componentes</div>
        </div>

        <div class="bg-white rounded-xl border {{ $lowStockCount > 0 ? 'border-amber-300 bg-amber-50/40' : 'border-slate-200' }} p-5 shadow-xs">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alertas Stock Bajo</div>
            <div class="mt-2 text-2xl font-bold {{ $lowStockCount > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ $lowStockCount }}</div>
            <div class="mt-1 text-xs {{ $lowStockCount > 0 ? 'text-amber-700 font-medium' : 'text-emerald-600' }}">
                {{ $lowStockCount > 0 ? 'Requieren reposición' : 'Todo el inventario en orden' }}
            </div>
        </div>
    </div>

    @if($ownerMetrics)
        {{-- Owner-only financial metrics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
            <div class="bg-slate-900 text-white rounded-xl p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-amber-400">Ventas del Mes (Dueño)</div>
                <div class="mt-2 text-2xl font-bold">${{ number_format($ownerMetrics['month_revenue'], 2) }}</div>
                <div class="mt-1 text-xs text-slate-400">Facturado acumulado mes actual</div>
            </div>
            <div class="bg-slate-900 text-white rounded-xl p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Utilidad Bruta Mes</div>
                <div class="mt-2 text-2xl font-bold">${{ number_format($ownerMetrics['month_profit'], 2) }}</div>
                <div class="mt-1 text-xs text-slate-400">Margen estimado sobre costo</div>
            </div>
            <div class="bg-slate-900 text-white rounded-xl p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-sky-400">Valor Inventario (Costo)</div>
                <div class="mt-2 text-2xl font-bold">${{ number_format($ownerMetrics['inventory_cost_value'], 2) }}</div>
                <div class="mt-1 text-xs text-slate-400">Precio venta: ${{ number_format($ownerMetrics['inventory_sale_value'], 2) }}</div>
            </div>
            <div class="bg-slate-900 text-white rounded-xl p-5 shadow-xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-300">Compras del Mes</div>
                <div class="mt-2 text-2xl font-bold">${{ number_format($ownerMetrics['month_purchases'], 2) }}</div>
                <div class="mt-1 text-xs text-slate-400">Entradas registradas este mes</div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Low stock alert table --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900 text-sm">Productos con Stock Bajo o Agotado</h2>
                <a href="{{ route('products.index', ['stock_status' => 'critical']) }}" class="text-xs text-amber-600 hover:underline font-medium">
                    Ver todos
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Producto</th>
                            <th class="px-4 py-2.5 text-right">Stock</th>
                            <th class="px-4 py-2.5 text-right">Mínimo</th>
                            <th class="px-4 py-2.5 text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($lowStockProducts as $product)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2.5">
                                    <a href="{{ route('products.show', $product) }}" class="font-medium text-slate-800 hover:text-amber-600">
                                        {{ $product->name }}
                                    </a>
                                    <div class="text-xs text-slate-400">{{ $product->sku }} · {{ $product->category->name }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold text-slate-900">{{ $product->formattedStock() }}</td>
                                <td class="px-4 py-2.5 text-right text-slate-500">{{ number_format((float) $product->min_stock, $product->allow_decimal ? 2 : 0) }} {{ $product->unit }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    @if($product->isOutOfStock())
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700">Agotado</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Stock Bajo</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    No hay productos por debajo del stock mínimo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent movements --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900 text-sm">Últimos Movimientos (Kardex)</h2>
                <a href="{{ route('movements.index') }}" class="text-xs text-amber-600 hover:underline font-medium">
                    Ver historial completo
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Producto</th>
                            <th class="px-4 py-2.5 text-center">Tipo</th>
                            <th class="px-4 py-2.5 text-right">Cant.</th>
                            <th class="px-4 py-2.5 text-left">Responsable</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentMovements as $mov)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2.5">
                                    <div class="font-medium text-slate-800">{{ $mov->product->name ?? 'Producto' }}</div>
                                    <div class="text-xs text-slate-400">{{ $mov->reason }} · {{ $mov->created_at->format('d/m H:i') }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $mov->isIncoming() ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $mov->typeLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold {{ $mov->isIncoming() ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $mov->isIncoming() ? '+' : '-' }}{{ number_format((float) $mov->quantity, 2) }} {{ $mov->product->unit ?? '' }}
                                </td>
                                <td class="px-4 py-2.5 text-xs text-slate-600">{{ $mov->user->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    Aún no hay movimientos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
