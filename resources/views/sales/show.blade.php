@extends('layouts.app')

@section('title', "Venta {$sale->sale_number}")
@section('header', "Comprobante {$sale->sale_number}")
@section('subheader', "Fecha: {$sale->sale_date->format('d/m/Y H:i')} · Atendido por: {$sale->user->name}")

@section('actions')
    <button type="button" onclick="window.print()"
            class="px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">
        Imprimir Comprobante
    </button>
    <a href="{{ route('sales.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        Volver
    </a>
@endsection

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-200">
                <div>
                    <div class="text-lg font-black text-slate-900">ACEITES — Lubricantes &amp; Repuestos</div>
                    <div class="text-xs text-slate-500 mt-0.5">Comprobante interno de venta · {{ $sale->sale_number }}</div>
                    <div class="mt-3 space-y-1 text-sm">
                        <div><span class="text-slate-500">Cliente:</span> <span class="font-semibold">{{ $sale->displayCustomer() }}</span></div>
                        @if($sale->displayVehicle())
                            <div><span class="text-slate-500">Vehículo / Placa:</span> <span class="font-medium">{{ $sale->displayVehicle() }}</span></div>
                        @endif
                        @if($sale->mileage_at_service)
                            <div><span class="text-slate-500">Kilometraje:</span> <span class="font-medium">{{ number_format($sale->mileage_at_service) }} km</span></div>
                        @endif
                        <div><span class="text-slate-500">Pago:</span> <span class="font-medium">{{ $sale->paymentMethodLabel() }}</span></div>
                        <div><span class="text-slate-500">Atendió:</span> <span class="font-medium">{{ $sale->user->name }}</span></div>
                        @if($sale->notes)
                            <div><span class="text-slate-500">Notas:</span> <span class="text-slate-700">{{ $sale->notes }}</span></div>
                        @endif
                    </div>
                </div>

                <div class="text-right">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $sale->isCancelled() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $sale->isCancelled() ? 'ANULADA' : 'COMPLETADA' }}
                    </span>
                    <div class="mt-3 text-xs text-slate-400">Total Venta</div>
                    <div class="text-3xl font-black text-slate-900">${{ number_format((float) $sale->total_amount, 2) }}</div>
                </div>
            </div>

            <div class="overflow-x-auto mt-4">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Producto</th>
                            <th class="px-4 py-2.5 text-right">Cantidad</th>
                            <th class="px-4 py-2.5 text-right">P. Unit.</th>
                            <th class="px-4 py-2.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($sale->items as $item)
                            <tr>
                                <td class="px-4 py-2.5">
                                    <div class="font-semibold text-slate-900">{{ $item->product->name ?? 'Producto' }}</div>
                                    <div class="text-xs text-slate-400">{{ $item->product->sku ?? '' }} @if($item->product?->viscosity) · {{ $item->product->viscosity }} @endif</div>
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold">
                                    {{ number_format((float) $item->quantity, $item->product?->allow_decimal ? 2 : 0) }} {{ $item->product->unit ?? '' }}
                                </td>
                                <td class="px-4 py-2.5 text-right text-slate-600">${{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="px-4 py-2.5 text-right font-bold text-slate-900">${{ number_format((float) $item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(auth()->user()->isOwner() && ! $sale->isCancelled())
            <div class="no-print bg-rose-50 rounded-xl border border-rose-200 p-5">
                <h3 class="font-bold text-sm text-rose-900 mb-2">Anular Venta (Solo Dueño)</h3>
                <p class="text-xs text-rose-700 mb-3">Al anular esta venta, los productos vendidos volverán al stock automáticamente y se registrará en el Kardex.</p>
                <form method="POST" action="{{ route('sales.cancel', $sale) }}" class="flex flex-wrap gap-3" onsubmit="return confirm('¿Seguro que deseas anular esta venta y devolver el stock?');">
                    @csrf
                    <input type="text" name="reason" placeholder="Motivo de anulación..." class="flex-1 min-w-[200px] rounded-lg border border-rose-300 bg-white px-3 py-2 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">
                        Anular Venta
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
