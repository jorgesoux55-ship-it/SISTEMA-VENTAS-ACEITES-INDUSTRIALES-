@extends('layouts.app')

@section('title', 'Showroom Ventas')
@section('hide_worker_header', '1')

@section('content')
    {{-- Red Bull Inspired Hero Banner --}}
    <div class="relative rounded-3xl overflow-hidden border border-sky-400/25 shadow-2xl mb-7">
        <img src="{{ asset('images/catalog/hero-lubricants.jpg') }}" alt="ACEITES Racing Showroom"
             class="absolute inset-0 w-full h-full object-cover opacity-85">
        <div class="absolute inset-0 bg-gradient-to-r from-[#03091f]/95 via-[#07194a]/80 to-[#0a2d7a]/45"></div>

        <div class="relative z-10 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/25 border border-cyan-400/40 text-cyan-200 text-[11px] font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    Estación de Despacho · {{ auth()->user()->name }}
                </div>
                <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-tight">
                    Lubricantes por <span class="bg-gradient-to-r from-cyan-300 to-blue-400 bg-clip-text text-transparent">Litros</span>, Filtros &amp; Repuestos
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-blue-100/80">
                    Selecciona aceites a granel, galoneras, filtros o repuestos con imagen y emite tu comprobante al instante.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-3 min-w-[280px]">
                <div class="rounded-2xl bg-[#040d26]/85 backdrop-blur-md border border-sky-400/25 p-3.5">
                    <div class="text-[10px] uppercase tracking-wider text-sky-300 font-bold">Mis Ventas Hoy</div>
                    <div class="text-xl font-black text-white mt-0.5">${{ number_format($mySalesTodayTotal, 2) }}</div>
                    <div class="text-[11px] text-cyan-300">{{ $mySalesTodayCount }} despacho(s)</div>
                </div>
                <div class="rounded-2xl bg-[#040d26]/85 backdrop-blur-md border border-sky-400/25 p-3.5">
                    <div class="text-[10px] uppercase tracking-wider text-sky-300 font-bold">Total Tienda Hoy</div>
                    <div class="text-xl font-black text-white mt-0.5">${{ number_format($salesTodayTotal, 2) }}</div>
                    <div class="text-[11px] text-blue-200/75">{{ $salesTodayCount }} venta(s)</div>
                </div>
                <div class="rounded-2xl bg-[#040d26]/85 backdrop-blur-md border border-sky-400/25 p-3.5">
                    <div class="text-[10px] uppercase tracking-wider text-sky-300 font-bold">Catálogo Activo</div>
                    <div class="text-xl font-black text-white mt-0.5">{{ $activeProductsCount }}</div>
                    <div class="text-[11px] text-blue-200/75">Ítems en tienda</div>
                </div>
                <a href="{{ route('products.index', ['stock_status' => 'critical']) }}"
                   class="rounded-2xl bg-[#040d26]/85 backdrop-blur-md border {{ $lowStockCount > 0 ? 'border-rose-400/50' : 'border-sky-400/25' }} p-3.5 hover:border-cyan-400 transition">
                    <div class="text-[10px] uppercase tracking-wider text-sky-300 font-bold">Alertas Stock</div>
                    <div class="text-xl font-black {{ $lowStockCount > 0 ? 'text-rose-300' : 'text-emerald-300' }} mt-0.5">{{ $lowStockCount }}</div>
                    <div class="text-[11px] text-blue-200/75">Por reponer</div>
                </a>
            </div>
        </div>
    </div>

    {{-- Visual POS Showroom --}}
    @include('partials.worker_pos')

    {{-- Recent Worker Sales --}}
    <div class="mt-8 rounded-2xl bg-[#071333]/90 border border-blue-400/20 overflow-hidden shadow-xl">
        <div class="px-5 py-4 border-b border-blue-400/15 flex items-center justify-between">
            <h2 class="font-bold text-sm text-white">Tus Últimas Ventas Registradas</h2>
            <a href="{{ route('sales.index') }}" class="text-xs text-cyan-300 hover:underline font-semibold">Ver historial completo</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#040b20] text-blue-200/70 text-xs uppercase border-b border-blue-400/15">
                    <tr>
                        <th class="px-4 py-3 text-left">Comprobante</th>
                        <th class="px-4 py-3 text-left">Fecha</th>
                        <th class="px-4 py-3 text-left">Cliente / Vehículo</th>
                        <th class="px-4 py-3 text-center">Pago</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Ticket</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-400/10">
                    @forelse($recentMySales as $sale)
                        <tr class="hover:bg-blue-900/25">
                            <td class="px-4 py-3 font-mono font-bold text-cyan-300">{{ $sale->sale_number }}</td>
                            <td class="px-4 py-3 text-xs text-blue-100/75">{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-white">{{ $sale->displayCustomer() }}</div>
                                @if($sale->displayVehicle())
                                    <div class="text-xs text-blue-200/65">{{ $sale->displayVehicle() }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-sky-200">{{ $sale->paymentMethodLabel() }}</td>
                            <td class="px-4 py-3 text-right font-black text-white">${{ number_format((float) $sale->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('sales.show', $sale) }}" class="text-xs font-bold text-cyan-300 hover:underline">Ver / Imprimir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-xs text-blue-200/60">Aún no has registrado ventas hoy.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
