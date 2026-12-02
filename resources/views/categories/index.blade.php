@extends('layouts.app')

@section('title', 'Categorías')
@section('header', 'Categorías')
@section('subheader', 'Clasificación de aceites, filtros y componentes')

@section('actions')
    <a href="{{ route('categories.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-bold shadow-sm">
        + Nueva Categoría
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left">Nombre</th>
                    <th class="px-4 py-3 text-left">Tipo</th>
                    <th class="px-4 py-3 text-left">Descripción</th>
                    <th class="px-4 py-3 text-center">Productos</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">{{ $category->typeLabel() }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $category->description ?: '-' }}</td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $category->products_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('categories.edit', $category) }}" class="text-xs font-medium text-amber-600 hover:underline">Editar</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-600 hover:underline cursor-pointer">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-400">No hay categorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
