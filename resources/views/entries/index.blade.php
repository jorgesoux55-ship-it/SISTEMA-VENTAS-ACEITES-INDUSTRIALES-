@extends('layouts.app')

@section('title', 'Historial de Entradas')
@section('header', 'Entradas de Mercadería')
@section('subheader', 'Recepciones de aceites, filtros y repuestos al inventario')

@section('actions')
    <a href="{{ route('entries.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-sm">
        + Registrar Entrada
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('entries.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-5 shadow-xs flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por N° entrada, factura o proveedor..."
               class="flex-1 min-w-[220px] rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Todos los estados</option>
            <option value="registrada" @selected($status === 'registrada')>Registradas</option>
            <option value="anulada" @selected($status === 'anulada')>Anuladas</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">Filtrar</button>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left">N° Entrada</th>
                        <th class="px-4 py-3 text-left">Fecha</th>
                        <th class="px-4 py-3 text-left">Proveedor / Doc.</th>
                        <th class="px-4 py-3 text-center">Ítems</th>
                        @if(auth()->user()->isOwner())
                            <th class="px-4 py-3 text-right">Costo Total</th>
                        @endif
                        <th class="px-4 py-3 text-left">Registró</th>
                        <th class="px-4 py-3 text-center">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($entries as $entry)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-semibold text-slate-900">{{ $entry->entry_number }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $entry->entry_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $entry->supplier->name ?? 'Sin proveedor / Ingreso directo' }}</div>
                                @if($entry->invoice_number)
                                    <div class="text-xs text-slate-400">Doc: {{ $entry->invoice_number }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center font-semibold">{{ $entry->items_count }}</td>
                            @if(auth()->user()->isOwner())
                                <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format((float) $entry->total_cost, 2) }}</td>
                            @endif
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $entry->user->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $entry->isCancelled() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $entry->isCancelled() ? 'Anulada' : 'Registrada' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('entries.show', $entry) }}" class="text-xs font-medium text-sky-600 hover:underline">Ver detalle</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isOwner() ? 8 : 7 }}" class="px-4 py-8 text-center text-slate-400">No hay entradas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($entries->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">{{ $entries->links() }}</div>
        @endif
    </div>
@endsection
