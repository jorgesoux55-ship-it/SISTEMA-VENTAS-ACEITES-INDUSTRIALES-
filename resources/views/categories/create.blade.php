@extends('layouts.app')

@section('title', 'Nueva Categoría')
@section('header', 'Nueva Categoría')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nombre *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ej. Aceites Industriales / Hidráulicos"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo *</label>
                <select name="type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    @foreach(\App\Models\Category::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Descripción</label>
                <input type="text" name="description" value="{{ old('description') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Cancelar</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm cursor-pointer">Guardar</button>
            </div>
        </form>
    </div>
@endsection
