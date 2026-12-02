@extends('layouts.app')

@section('title', 'Proveedores')
@section('header', 'Proveedores')
@section('subheader', 'Distribuidores de lubricantes y autopartes')

@section('actions')
    <a href="{{ route('suppliers.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-sm">
        + Nuevo Proveedor
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('suppliers.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-5 shadow-xs flex gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, RUC/NIT o contacto..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Buscar</button>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left">Proveedor / RUC</th>
                    <th class="px-4 py-3 text-left">Contacto</th>
                    <th class="px-4 py-3 text-left">Teléfono / Correo</th>
                    <th class="px-4 py-3 text-center">Entradas</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900">{{ $supplier->name }}</div>
                            @if($supplier->tax_id)
                                <div class="text-xs text-slate-500">Doc/RUC: {{ $supplier->tax_id }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-700">{{ $supplier->contact_name ?: '-' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            <div>{{ $supplier->phone ?: '-' }}</div>
                            <div class="text-slate-400">{{ $supplier->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $supplier->stock_entries_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $supplier->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $supplier->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="text-xs font-medium text-amber-600 hover:underline">Editar</a>
                            <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline" onsubmit="return confirm('¿Eliminar o desactivar este proveedor?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-600 hover:underline cursor-pointer">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-400">No hay proveedores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($suppliers->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $suppliers->links() }}</div>
        @endif
    </div>
@endsection
