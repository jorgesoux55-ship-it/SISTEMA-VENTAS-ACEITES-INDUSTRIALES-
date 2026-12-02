@extends('layouts.app')

@section('title', 'Editar Producto')
@section('header', 'Editar Producto')
@section('subheader', $product->name)

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('products.update', $product) }}">
            @csrf
            @method('PUT')
            @include('products._form')
            <div class="mt-6 pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('products.show', $product) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">
                    Cancelar
                </a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm cursor-pointer">
                    Actualizar Producto
                </button>
            </div>
        </form>
    </div>
@endsection
