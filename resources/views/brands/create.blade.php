@extends('layouts.app')

@section('title', 'Nueva Marca')
@section('header', 'Nueva Marca')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('brands.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ej. Shell, Mobil, Castrol, Mann-Filter"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">País / Origen</label>
                <input type="text" name="country" value="{{ old('country') }}" placeholder="Ej. Alemania, EE.UU., Reino Unido"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                <span>Marca activa</span>
            </label>
            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('brands.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Cancelar</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm cursor-pointer">Guardar</button>
            </div>
        </form>
    </div>
@endsection
