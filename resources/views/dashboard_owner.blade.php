@extends('layouts.app')

@section('title', 'Panel Ejecutivo')
@section('header', 'Panel Ejecutivo — Dirección y Almacén')
@section('subheader', 'Desplázate con la rueda del ratón para explorar cada módulo analítico en tiempo real')

@section('actions')
    <a href="{{ route('sales.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-cyan-500 text-white text-xs font-bold shadow-md shadow-blue-500/25 transition">
        + Nueva Venta
    </a>
    <a href="{{ route('entries.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-blue-950 text-sky-200 border border-blue-400/25 text-xs font-bold shadow-sm transition">
        + Nueva Entrada
    </a>
@endsection

@section('content')
    {{-- Sticky Module Navigation Rail --}}
    <div class="sticky top-[73px] z-20 mb-6">
        <div class="rounded-2xl bg-[#071333]/92 backdrop-blur-xl border border-blue-400/25 px-3 py-2.5 shadow-xl flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5" id="exec-nav-pills">
                <a href="#mod-resumen" data-target="mod-resumen"
                   class="exec-pill px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow transition">
                    1. Resumen Ejecutivo
                </a>
                <a href="#mod-ventas" data-target="mod-ventas"
                   class="exec-pill px-3.5 py-1.5 rounded-xl text-xs font-semibold text-blue-100/80 hover:bg-blue-900/60 transition">
                    2. Estadísticas de Ventas
                </a>
                <a href="#mod-almacen" data-target="mod-almacen"
                   class="exec-pill px-3.5 py-1.5 rounded-xl text-xs font-semibold text-blue-100/80 hover:bg-blue-900/60 transition">
                    3. Almacén &amp; Stock
                </a>
                <a href="#mod-kardex" data-target="mod-kardex"
                   class="exec-pill px-3.5 py-1.5 rounded-xl text-xs font-semibold text-blue-100/80 hover:bg-blue-900/60 transition">
                    4. Entradas, Salidas &amp; Kardex
                </a>
            </div>
            <div class="hidden md:flex items-center gap-2 text-[11px] text-sky-300 font-medium pr-2">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                <span>Módulo activo: <strong id="exec-active-label" class="text-white">Resumen Ejecutivo</strong></span>
            </div>
        </div>
    </div>

    <div class="space-y-10 pb-12">
        {{-- MODULE 1: RESUMEN EJECUTIVO --}}
        <section id="mod-resumen" data-title="Resumen Ejecutivo" class="exec-module is-active scroll-mt-36 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Módulo 01</span>
                    <h2 class="text-lg font-black text-slate-900">Pulso Financiero &amp; Tendencia Semanal</h2>
                </div>
                <span class="text-xs text-slate-500">Mes actual: {{ now()->locale('es')->translatedFormat('F Y') }}</span>
            </div>

            {{-- Executive Blue Gradient KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="rounded-2xl bg-gradient-to-br from-[#06102b] via-[#0c2159] to-[#13388f] text-white p-5 shadow-xl border border-blue-400/20">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-sky-300">Ventas de Hoy</div>
                    <div class="mt-2 text-3xl font-black">${{ number_format($salesTodayTotal, 2) }}</div>
                    <div class="mt-2 flex items-center justify-between text-xs text-blue-200/80">
                        <span>{{ $salesTodayCount }} venta(s)</span>
                        <span class="px-2 py-0.5 rounded-full bg-cyan-400/20 text-cyan-200 font-semibold">Hoy</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-[#071436] via-[#102b70] to-[#1d4ed8] text-white p-5 shadow-xl border border-sky-400/20">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-cyan-200">Facturado del Mes</div>
                    <div class="mt-2 text-3xl font-black">${{ number_format($monthRevenue, 2) }}</div>
                    <div class="mt-2 flex items-center justify-between text-xs text-blue-100/80">
                        <span>{{ $monthSalesCount }} comprobantes</span>
                        <span class="px-2 py-0.5 rounded-full bg-white/15 text-white font-semibold">Mes</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-[#06183b] via-[#0b316e] to-[#0284c7] text-white p-5 shadow-xl border border-cyan-300/25">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-cyan-200">Utilidad Bruta Mes</div>
                    <div class="mt-2 text-3xl font-black">${{ number_format($monthProfit, 2) }}</div>
                    <div class="mt-2 flex items-center justify-between text-xs text-cyan-100">
                        <span>Margen promedio</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-400/25 text-emerald-200 font-bold">{{ $profitMargin }}%</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-[#050d24] via-[#0c1d4a] to-[#1e3a8a] text-white p-5 shadow-xl border border-blue-400/20">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-sky-300">Capital en Bodega</div>
                    <div class="mt-2 text-3xl font-black">${{ number_format($inventoryCostValue, 2) }}</div>
                    <div class="mt-2 text-xs text-blue-200/80">
                        Valor venta: <strong class="text-cyan-300">${{ number_format($inventorySaleValue, 2) }}</strong>
                    </div>
                </div>
            </div>

            {{-- 7-Day Sales Bar Chart --}}
            @php
                $maxDaily = max(1, (float) $last7DaysSales->max('total'));
            @endphp
            <div class="blue-panel rounded-2xl p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Evolución de Ventas (Últimos 7 Días)</h3>
                        <p class="text-xs text-slate-500">Ingresos diarios por aceites, filtros y componentes</p>
                    </div>
                    <div class="text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-3 py-1 rounded-full">
                        Compras del mes: ${{ number_format($monthPurchases, 2) }}
                    </div>
                </div>
                <div class="grid grid-cols-7 gap-3 items-end h-44 pt-4">
                    @foreach($last7DaysSales as $day)
                        @php
                            $heightPct = $day['total'] > 0 ? max(10, round(($day['total'] / $maxDaily) * 100)) : 4;
                        @endphp
                        <div class="flex flex-col items-center h-full justify-end group">
                            <div class="text-[11px] font-bold text-blue-800 mb-1 opacity-80 group-hover:opacity-100">
                                ${{ number_format($day['total'], 0) }}
                            </div>
                            <div class="w-full max-w-[44px] rounded-t-xl transition-all duration-500 {{ $day['total'] > 0 ? 'bg-gradient-to-t from-blue-700 via-blue-500 to-cyan-400 shadow-md shadow-blue-500/20' : 'bg-slate-200' }}"
                                 style="height: {{ $heightPct }}%"></div>
                            <div class="mt-2 text-[11px] font-semibold text-slate-700">{{ $day['day_name'] }}</div>
                            <div class="text-[10px] text-slate-400">{{ $day['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- MODULE 2: ESTADÍSTICAS DE VENTAS --}}
        <section id="mod-ventas" data-title="Estadísticas de Ventas" class="exec-module scroll-mt-36 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Módulo 02</span>
                    <h2 class="text-lg font-black text-slate-900">Estadísticas de Ventas, Top Productos &amp; Equipo</h2>
                </div>
                <a href="{{ route('sales.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Ver todas las ventas →</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Top Selling Products --}}
                <div class="lg:col-span-7 blue-panel rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-blue-100 flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-sm">Top 5 Productos Más Vendidos (Mes)</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($topProducts as $item)
                            <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-blue-50/40">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if($item->product)
                                        <img src="{{ $item->product->imageUrl() }}" alt="{{ $item->product->name }}"
                                             class="w-11 h-11 rounded-xl object-cover border border-blue-200 flex-shrink-0">
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-slate-900 truncate">{{ $item->product->name ?? 'Producto' }}</div>
                                        <div class="text-xs text-slate-500">
                                            {{ $item->product->category->name ?? '' }} ·
                                            Cantidad: <strong>{{ number_format((float) $item->total_qty, 2) }} {{ $item->product->unit ?? '' }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right font-black text-blue-700 text-sm whitespace-nowrap">
                                    ${{ number_format((float) $item->total_amount, 2) }}
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-8 text-center text-xs text-slate-400">Sin ventas registradas este mes.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Payment Methods & Staff --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="blue-panel rounded-2xl p-5 space-y-3">
                        <h3 class="font-bold text-slate-900 text-sm">Ingresos por Método de Pago</h3>
                        @forelse($paymentBreakdown as $pay)
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="font-semibold text-slate-700">{{ $pay['method'] }} ({{ $pay['count'] }})</span>
                                    <span class="font-bold text-blue-800">${{ number_format($pay['total'], 2) }} · {{ $pay['pct'] }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-cyan-400" style="width: {{ $pay['pct'] }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="text-xs text-slate-400 py-4 text-center">Sin cobros este mes.</div>
                        @endforelse
                    </div>

                    <div class="blue-panel rounded-2xl p-5 space-y-3">
                        <h3 class="font-bold text-slate-900 text-sm">Desempeño por Vendedor (Mes)</h3>
                        @forelse($salesByUser as $seller)
                            <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100 last:border-0">
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $seller->user->name ?? 'Usuario' }}</div>
                                    <div class="text-xs text-slate-500">{{ $seller->count }} venta(s)</div>
                                </div>
                                <div class="font-black text-blue-700">${{ number_format((float) $seller->total, 2) }}</div>
                            </div>
                        @empty
                            <div class="text-xs text-slate-400 py-3 text-center">Sin datos aún.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        {{-- MODULE 3: ALMACÉN Y SALUD DE STOCK --}}
        <section id="mod-almacen" data-title="Almacén & Stock" class="exec-module scroll-mt-36 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Módulo 03</span>
                    <h2 class="text-lg font-black text-slate-900">Control de Almacén, Categorías &amp; Reposición</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Administrar catálogo →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-gradient-to-r from-blue-600 to-sky-500 text-white p-5 shadow-lg">
                    <div class="text-xs font-bold uppercase tracking-wider text-blue-100">Stock Saludable</div>
                    <div class="mt-1 text-3xl font-black">{{ $healthyStockCount }}</div>
                    <div class="text-xs text-blue-100 mt-1">Productos por encima del mínimo</div>
                </div>
                <div class="rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 text-white p-5 shadow-lg">
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-100">Stock Bajo</div>
                    <div class="mt-1 text-3xl font-black">{{ $lowStockCount - $outOfStockCount }}</div>
                    <div class="text-xs text-amber-100 mt-1">Requieren compra pronta</div>
                </div>
                <div class="rounded-2xl bg-gradient-to-r from-rose-600 to-red-500 text-white p-5 shadow-lg">
                    <div class="text-xs font-bold uppercase tracking-wider text-rose-100">Agotados</div>
                    <div class="mt-1 text-3xl font-black">{{ $outOfStockCount }}</div>
                    <div class="text-xs text-rose-100 mt-1">Sin unidades o litros disponibles</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Category Stock Breakdown --}}
                <div class="lg:col-span-5 blue-panel rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-blue-100">
                        <h3 class="font-bold text-slate-900 text-sm">Distribución de Almacén por Categoría</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach($stockByCategory as $cat)
                            <div class="px-5 py-3 flex items-center justify-between text-sm hover:bg-blue-50/40">
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $cat['name'] }}</div>
                                    <div class="text-xs text-slate-500">{{ $cat['products_count'] }} productos · {{ number_format($cat['units'], 2) }} L/Und</div>
                                </div>
                                <div class="text-right font-bold text-blue-800">${{ number_format($cat['cost_val'], 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Low Stock Critical Alerts --}}
                <div class="lg:col-span-7 blue-panel rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-blue-100 flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-sm">Alertas Críticas de Reposición</h3>
                        <a href="{{ route('products.index', ['stock_status' => 'critical']) }}" class="text-xs font-bold text-blue-600 hover:underline">Ver críticos</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-blue-50/70 text-slate-500 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-2.5 text-left">Producto</th>
                                    <th class="px-4 py-2.5 text-right">Actual</th>
                                    <th class="px-4 py-2.5 text-right">Mínimo</th>
                                    <th class="px-4 py-2.5 text-center">Nivel</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($lowStockProducts as $product)
                                    @php
                                        $ratio = (float) $product->min_stock > 0 ? min(100, round(((float) $product->stock / (float) $product->min_stock) * 100)) : 0;
                                    @endphp
                                    <tr class="hover:bg-blue-50/40">
                                        <td class="px-4 py-2.5">
                                            <a href="{{ route('products.show', $product) }}" class="font-semibold text-slate-900 hover:text-blue-600">
                                                {{ $product->name }}
                                            </a>
                                            <div class="text-xs text-slate-400">{{ $product->sku }} · {{ $product->category->name }}</div>
                                        </td>
                                        <td class="px-4 py-2.5 text-right font-bold text-slate-900">{{ $product->formattedStock() }}</td>
                                        <td class="px-4 py-2.5 text-right text-xs text-slate-500">{{ number_format((float) $product->min_stock, $product->allow_decimal ? 2 : 0) }} {{ $product->unit }}</td>
                                        <td class="px-4 py-2.5 w-32">
                                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                                <div class="h-full rounded-full {{ $product->isOutOfStock() ? 'bg-rose-600' : 'bg-amber-500' }}" style="width: {{ max(5, $ratio) }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Todo el almacén está por encima del mínimo.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- MODULE 4: ENTRADAS, SALIDAS Y KARDEX --}}
        <section id="mod-kardex" data-title="Entradas, Salidas & Kardex" class="exec-module scroll-mt-36 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-600">Módulo 04</span>
                    <h2 class="text-lg font-black text-slate-900">Flujo de Entradas, Salidas y Trazabilidad Kardex</h2>
                </div>
                <a href="{{ route('movements.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Abrir Kardex completo →</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="blue-panel rounded-2xl p-4">
                    <div class="text-xs text-slate-500 font-semibold">Entradas (Mes)</div>
                    <div class="text-2xl font-black text-emerald-600 mt-1">{{ $movementCounts['entrada'] ?? 0 }}</div>
                </div>
                <div class="blue-panel rounded-2xl p-4">
                    <div class="text-xs text-slate-500 font-semibold">Salidas / Ventas (Mes)</div>
                    <div class="text-2xl font-black text-blue-700 mt-1">{{ $movementCounts['salida'] ?? 0 }}</div>
                </div>
                <div class="blue-panel rounded-2xl p-4">
                    <div class="text-xs text-slate-500 font-semibold">Ajustes (+)</div>
                    <div class="text-2xl font-black text-sky-600 mt-1">{{ $movementCounts['ajuste_positivo'] ?? 0 }}</div>
                </div>
                <div class="blue-panel rounded-2xl p-4">
                    <div class="text-xs text-slate-500 font-semibold">Ajustes (-) / Mermas</div>
                    <div class="text-2xl font-black text-rose-600 mt-1">{{ $movementCounts['ajuste_negativo'] ?? 0 }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-8 blue-panel rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-blue-100">
                        <h3 class="font-bold text-slate-900 text-sm">Últimos Movimientos del Kardex</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-blue-50/70 text-slate-500 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-2.5 text-left">Producto / Motivo</th>
                                    <th class="px-4 py-2.5 text-center">Tipo</th>
                                    <th class="px-4 py-2.5 text-right">Cantidad</th>
                                    <th class="px-4 py-2.5 text-left">Usuario</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($recentMovements as $mov)
                                    <tr class="hover:bg-blue-50/40">
                                        <td class="px-4 py-2.5">
                                            <div class="font-semibold text-slate-900">{{ $mov->product->name ?? 'Producto' }}</div>
                                            <div class="text-xs text-slate-500">
                                                @if($mov->sale)
                                                    <a href="{{ route('sales.show', $mov->sale) }}" class="text-blue-600 hover:underline">{{ $mov->reason }}</a>
                                                @elseif($mov->stockEntry)
                                                    <a href="{{ route('entries.show', $mov->stockEntry) }}" class="text-blue-600 hover:underline">{{ $mov->reason }}</a>
                                                @else
                                                    {{ $mov->reason }}
                                                @endif
                                                · {{ $mov->created_at->format('d/m H:i') }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-2.5 text-center">
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $mov->isIncoming() ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-800' }}">
                                                {{ $mov->typeLabel() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2.5 text-right font-bold {{ $mov->isIncoming() ? 'text-emerald-700' : 'text-rose-700' }}">
                                            {{ $mov->isIncoming() ? '+' : '-' }}{{ number_format((float) $mov->quantity, 2) }} {{ $mov->product->unit ?? '' }}
                                        </td>
                                        <td class="px-4 py-2.5 text-xs text-slate-600">{{ $mov->user->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-xs text-slate-400">Sin movimientos registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-4 blue-panel rounded-2xl overflow-hidden self-start">
                    <div class="px-5 py-4 border-b border-blue-100 flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-sm">Últimas Entradas</h3>
                        <a href="{{ route('entries.index') }}" class="text-xs text-blue-600 font-semibold hover:underline">Ver todas</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($recentEntries as $entry)
                            <a href="{{ route('entries.show', $entry) }}" class="block px-5 py-3 hover:bg-blue-50/40">
                                <div class="flex justify-between items-center">
                                    <span class="font-mono text-xs font-bold text-blue-700">{{ $entry->entry_number }}</span>
                                    <span class="font-bold text-sm text-slate-900">${{ number_format((float) $entry->total_cost, 2) }}</span>
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $entry->supplier->name ?? 'Ingreso directo' }} · {{ $entry->entry_date->format('d/m/Y') }}</div>
                            </a>
                        @empty
                            <div class="px-5 py-6 text-center text-xs text-slate-400">Sin entradas aún.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    const execModules = document.querySelectorAll('.exec-module');
    const execPills = document.querySelectorAll('.exec-pill');
    const execActiveLabel = document.getElementById('exec-active-label');

    function setActiveModule(id) {
        execModules.forEach(mod => {
            if (mod.id === id) {
                mod.classList.add('is-active');
                if (execActiveLabel) execActiveLabel.textContent = mod.dataset.title || '';
            } else {
                mod.classList.remove('is-active');
            }
        });

        execPills.forEach(pill => {
            if (pill.dataset.target === id) {
                pill.className = 'exec-pill px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow transition';
            } else {
                pill.className = 'exec-pill px-3.5 py-1.5 rounded-xl text-xs font-semibold text-blue-100/80 hover:bg-blue-900/60 transition';
            }
        });
    }

    const observer = new IntersectionObserver((entries) => {
        let best = null;
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                if (!best || entry.intersectionRatio > best.intersectionRatio) {
                    best = entry;
                }
            }
        });
        if (best) {
            setActiveModule(best.target.id);
        }
    }, {
        rootMargin: '-22% 0px -38% 0px',
        threshold: [0.15, 0.35, 0.6]
    });

    execModules.forEach(mod => observer.observe(mod));
</script>
@endpush
