@extends('layouts.app')

@section('title', $customer->name)
@section('header', $customer->name)
@section('subheader', $customer->document_number ? "Doc: {$customer->document_number}" : 'Cliente registrado')

@section('actions')
    <a href="{{ route('customers.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        Volver
    </a>
    <a href="{{ route('customers.edit', $customer) }}" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold">
        Editar Cliente
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-2 text-sm">
                <div class="font-bold text-slate-900 mb-2">Datos de Contacto</div>
                <div><span class="text-slate-500">Teléfono:</span> {{ $customer->phone ?: '-' }}</div>
                <div><span class="text-slate-500">Correo:</span> {{ $customer->email ?: '-' }}</div>
                <div><span class="text-slate-500">Dirección:</span> {{ $customer->address ?: '-' }}</div>
                @if($customer->notes)
                    <div class="pt-2 text-xs text-slate-600 border-t border-slate-100">{{ $customer->notes }}</div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <h2 class="font-bold text-sm text-slate-900 mb-3">+ Agregar Vehículo</h2>
                <form method="POST" action="{{ route('customers.vehicles.store', $customer) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Placa *</label>
                        <input type="text" name="plate" required placeholder="Ej. XYZ-890" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Marca / Modelo *</label>
                        <input type="text" name="brand_model" required placeholder="Ej. Hino Dutro 500" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Motor</label>
                            <select name="engine_type" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm bg-white">
                                <option value="">-</option>
                                @foreach(\App\Models\Vehicle::ENGINE_TYPES as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Viscosidad Rec.</label>
                            <input type="text" name="recommended_viscosity" placeholder="15W-40" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Último Kilometraje</label>
                        <input type="number" name="last_mileage" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold py-2.5 rounded-lg cursor-pointer">
                        Guardar Vehículo
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 font-bold text-sm text-slate-900">
                    Vehículos Registrados ({{ $customer->vehicles->count() }})
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Placa</th>
                            <th class="px-4 py-2.5 text-left">Vehículo</th>
                            <th class="px-4 py-2.5 text-left">Aceite Rec.</th>
                            <th class="px-4 py-2.5 text-right">Últ. Km</th>
                            <th class="px-4 py-2.5 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->vehicles as $vehicle)
                            <tr>
                                <td class="px-4 py-2.5 font-mono font-bold text-slate-900">{{ $vehicle->plate }}</td>
                                <td class="px-4 py-2.5">
                                    <div class="font-medium text-slate-800">{{ $vehicle->brand_model }}</div>
                                    <div class="text-xs text-slate-400">{{ $vehicle->engine_type ?: '-' }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-xs font-semibold text-amber-700">{{ $vehicle->recommended_viscosity ?: '-' }}</td>
                                <td class="px-4 py-2.5 text-right text-xs text-slate-600">{{ $vehicle->last_mileage ? number_format($vehicle->last_mileage) . ' km' : '-' }}</td>
                                <td class="px-4 py-2.5 text-right">
                                    <form method="POST" action="{{ route('customers.vehicles.destroy', [$customer, $vehicle]) }}" onsubmit="return confirm('¿Quitar este vehículo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-600 hover:underline cursor-pointer">Quitar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-xs text-slate-400">Sin vehículos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 font-bold text-sm text-slate-900">
                    Historial de Compras / Cambios de Aceite
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Venta</th>
                            <th class="px-4 py-2.5 text-left">Fecha</th>
                            <th class="px-4 py-2.5 text-left">Vehículo / Km</th>
                            <th class="px-4 py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->sales as $sale)
                            <tr>
                                <td class="px-4 py-2.5 font-mono font-semibold">
                                    <a href="{{ route('sales.show', $sale) }}" class="text-sky-600 hover:underline">{{ $sale->sale_number }}</a>
                                </td>
                                <td class="px-4 py-2.5 text-xs text-slate-600">{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-700">
                                    {{ $sale->displayVehicle() ?: '-' }}
                                    @if($sale->mileage_at_service)
                                        <span class="text-slate-400">· {{ number_format($sale->mileage_at_service) }} km</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-right font-bold">${{ number_format((float) $sale->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-xs text-slate-400">Sin ventas registradas para este cliente.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
