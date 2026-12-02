@extends('layouts.app')

@section('title', 'Clientes y Vehículos')
@section('header', 'Clientes y Vehículos')
@section('subheader', 'Registro de clientes, placas y viscosidades recomendadas')

@section('actions')
    <a href="{{ route('customers.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-sm">
        + Nuevo Cliente
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('customers.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-5 shadow-xs flex gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, documento, teléfono o placa..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Buscar</button>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left">Cliente / Doc.</th>
                    <th class="px-4 py-3 text-left">Contacto</th>
                    <th class="px-4 py-3 text-center">Vehículos</th>
                    <th class="px-4 py-3 text-center">Compras</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($customers as $customer)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('customers.show', $customer) }}" class="font-semibold text-slate-900 hover:text-amber-600">
                                {{ $customer->name }}
                            </a>
                            @if($customer->document_number)
                                <div class="text-xs text-slate-500">Doc: {{ $customer->document_number }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            <div>{{ $customer->phone ?: '-' }}</div>
                            <div class="text-slate-400">{{ $customer->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $customer->vehicles_count }}</td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $customer->sales_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $customer->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $customer->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('customers.show', $customer) }}" class="text-xs font-medium text-sky-600 hover:underline">Vehículos / Historial</a>
                            <a href="{{ route('customers.edit', $customer) }}" class="text-xs font-medium text-amber-600 hover:underline">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-400">No hay clientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($customers->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $customers->links() }}</div>
        @endif
    </div>
@endsection
