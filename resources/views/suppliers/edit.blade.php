@extends('layouts.app')

@section('title', 'Editar Proveedor')
@section('header', 'Editar Proveedor')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Razón Social / Nombre *</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">RUC / NIT / Cédula</label>
                <input type="text" name="tax_id" value="{{ old('tax_id', $supplier->tax_id) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Persona de Contacto</label>
                <input type="text" name="contact_name" value="{{ old('contact_name', $supplier->contact_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Teléfono</label>
                <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Dirección</label>
                <input type="text" name="address" value="{{ old('address', $supplier->address) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Notas</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('notes', $supplier->notes) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $supplier->is_active)) class="rounded border-slate-300">
                    <span>Proveedor activo</span>
                </label>
            </div>
            <div class="md:col-span-2 pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Cancelar</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm cursor-pointer">Actualizar</button>
            </div>
        </form>
    </div>
@endsection
