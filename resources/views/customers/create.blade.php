@extends('layouts.app')

@section('title', 'Nuevo Cliente')
@section('header', 'Nuevo Cliente')
@section('subheader', 'Opcionalmente puedes registrar su primer vehículo')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('customers.store') }}" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre / Razón Social *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">DNI / RUC / NIT</label>
                    <input type="text" name="document_number" value="{{ old('document_number') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Teléfono</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Correo</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Dirección</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Primer Vehículo (Opcional)</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Placa</label>
                        <input type="text" name="plate" value="{{ old('plate') }}" placeholder="ABC-123" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Marca y Modelo</label>
                        <input type="text" name="brand_model" value="{{ old('brand_model') }}" placeholder="Toyota Hilux 2.8" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Motor</label>
                        <select name="engine_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="">Seleccionar...</option>
                            @foreach(\App\Models\Vehicle::ENGINE_TYPES as $key => $label)
                                <option value="{{ $key }}" @selected(old('engine_type') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Viscosidad Rec.</label>
                        <input type="text" name="recommended_viscosity" value="{{ old('recommended_viscosity') }}" placeholder="15W-40" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kilometraje Actual</label>
                        <input type="number" name="last_mileage" min="0" value="{{ old('last_mileage') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('customers.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Cancelar</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm cursor-pointer">Guardar Cliente</button>
            </div>
        </form>
    </div>
@endsection
