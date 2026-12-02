@extends('layouts.app')

@section('title', 'Marcas')
@section('header', 'Marcas de Lubricantes y Repuestos')
@section('subheader', 'Catálogo normalizado de marcas')

@section('actions')
    <a href="{{ route('brands.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-sm">
        + Nueva Marca
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left">Marca</th>
                    <th class="px-4 py-3 text-left">Origen</th>
                    <th class="px-4 py-3 text-center">Productos</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($brands as $brand)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $brand->name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $brand->country ?: '-' }}</td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $brand->products_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $brand->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $brand->is_active ? 'Activa' : 'Inactiva' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('brands.edit', $brand) }}" class="text-xs font-medium text-amber-600 hover:underline">Editar</a>
                            <form method="POST" action="{{ route('brands.destroy', $brand) }}" class="inline" onsubmit="return confirm('¿Eliminar esta marca?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-600 hover:underline cursor-pointer">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-400">No hay marcas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
