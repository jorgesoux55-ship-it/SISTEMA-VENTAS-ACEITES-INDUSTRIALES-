@extends('layouts.app')

@section('title', "Entrada {$entry->entry_number}")
@section('header', "Entrada {$entry->entry_number}")
@section('subheader', "Fecha: {$entry->entry_date->format('d/m/Y')} · Registrado por: {$entry->user->name}")

@section('actions')
    <a href="{{ route('entries.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        Volver
    </a>
@endsection

@section('content')
    <div class="max-w-4xl space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-slate-200">
                <div class="space-y-1 text-sm">
                    <div><span class="text-slate-500">Proveedor:</span> <span class="font-semibold text-slate-900">{{ $entry->supplier->name ?? 'Ingreso directo / Sin proveedor' }}</span></div>
                    <div><span class="text-slate-500">N° Documento / Factura:</span> <span class="font-medium">{{ $entry->invoice_number ?: '-' }}</span></div>
                    @if($entry->notes)
                        <div><span class="text-slate-500">Notas:</span> <span class="text-slate-700">{{ $entry->notes }}</span></div>
                    @endif
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $entry->isCancelled() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $entry->isCancelled() ? 'ANULADA' : 'REGISTRADA' }}
                    </span>
                    @if(auth()->user()->isOwner())
                        <div class="mt-2 text-2xl font-black text-slate-900">${{ number_format((float) $entry->total_cost, 2) }}</div>
                        <div class="text-xs text-slate-400">Costo total de entrada</div>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto mt-4">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Producto</th>
                            <th class="px-4 py-2.5 text-right">Cantidad Ingresada</th>
                            @if(auth()->user()->isOwner())
                                <th class="px-4 py-2.5 text-right">Costo Unit.</th>
                                <th class="px-4 py-2.5 text-right">Subtotal</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($entry->items as $item)
                            <tr>
                                <td class="px-4 py-2.5">
                                    <div class="font-semibold text-slate-900">{{ $item->product->name ?? 'Producto' }}</div>
                                    <div class="text-xs text-slate-400">{{ $item->product->sku ?? '' }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-right font-bold text-emerald-700">
                                    +{{ number_format((float) $item->quantity, 2) }} {{ $item->product->unit ?? '' }}
                                </td>
                                @if(auth()->user()->isOwner())
                                    <td class="px-4 py-2.5 text-right text-slate-600">${{ number_format((float) $item->unit_cost, 2) }}</td>
                                    <td class="px-4 py-2.5 text-right font-semibold text-slate-900">${{ number_format((float) $item->subtotal, 2) }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(auth()->user()->isOwner() && ! $entry->isCancelled())
            <div class="bg-rose-50 rounded-xl border border-rose-200 p-5">
                <h3 class="font-bold text-sm text-rose-900 mb-2">Anular Entrada (Solo Dueño)</h3>
                <p class="text-xs text-rose-700 mb-3">Al anular esta entrada, las cantidades ingresadas serán descontadas del inventario actual y quedará registro en el Kardex.</p>
                <form method="POST" action="{{ route('entries.cancel', $entry) }}" class="flex flex-wrap gap-3" onsubmit="return confirm('¿Seguro que deseas anular esta entrada y revertir el stock?');">
                    @csrf
                    <input type="text" name="reason" placeholder="Motivo de anulación..." class="flex-1 min-w-[200px] rounded-lg border border-rose-300 bg-white px-3 py-2 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">
                        Anular Entrada
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
