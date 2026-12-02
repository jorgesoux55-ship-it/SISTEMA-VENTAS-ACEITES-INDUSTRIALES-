@extends('layouts.app')

@section('title', 'Historial de Ventas')
@section('header', 'Ventas y Salidas de Tienda')
@section('subheader', 'Registro de salidas de aceites por litros, filtros y repuestos')

@section('actions')
    <a href="{{ route('sales.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
        + Nueva Venta
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('sales.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-5 shadow-xs flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por N° venta, cliente o placa/vehículo..."
               class="flex-1 min-w-[220px] rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="payment_method" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Todos los métodos</option>
            @foreach(\App\Models\Sale::PAYMENT_METHODS as $key => $label)
                <option value="{{ $key }}" @selected($paymentMethod === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Todos los estados</option>
            <option value="completada" @selected($status === 'completada')>Completadas</option>
            <option value="anulada" @selected($status === 'anulada')>Anuladas</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Filtrar</button>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left">N° Venta</th>
                        <th class="px-4 py-3 text-left">Fecha</th>
                        <th class="px-4 py-3 text-left">Cliente / Vehículo</th>
                        <th class="px-4 py-3 text-center">Ítems</th>
                        <th class="px-4 py-3 text-center">Pago</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-left">Atendió</th>
                        <th class="px-4 py-3 text-center">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-semibold text-slate-900">{{ $sale->sale_number }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                @if($sale->customer)
                                    <a href="{{ route('customers.show', $sale->customer) }}" class="font-medium text-slate-800 hover:text-amber-600">
                                        {{ $sale->displayCustomer() }}
                                    </a>
                                @else
                                    <div class="font-medium text-slate-800">{{ $sale->displayCustomer() }}</div>
                                @endif
                                @if($sale->displayVehicle())
                                    <div class="text-xs text-slate-400">Vehículo: {{ $sale->displayVehicle() }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center font-semibold">{{ $sale->items_count }}</td>
                            <td class="px-4 py-3 text-center text-xs">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700">{{ $sale->paymentMethodLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">${{ number_format((float) $sale->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $sale->user->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $sale->isCancelled() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $sale->isCancelled() ? 'Anulada' : 'Completada' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('sales.show', $sale) }}" class="text-xs font-medium text-sky-600 hover:underline">Ver / Imprimir</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-slate-400">No hay ventas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sales->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $sales->links() }}</div>
        @endif
    </div>
@endsection
