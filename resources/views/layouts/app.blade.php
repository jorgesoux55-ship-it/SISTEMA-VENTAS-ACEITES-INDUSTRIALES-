<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') — {{ config('app.name', 'ACEITES') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isOwner = auth()->user()->isOwner();
@endphp
<body class="{{ $isOwner ? 'bg-gradient-to-br from-slate-100 via-blue-50/60 to-sky-100/50 text-slate-800' : 'bg-[#040a1c] text-slate-100' }} antialiased min-h-screen">

@if($isOwner)
    {{-- OWNER SYSTEMATIC BLUE GRADIENT SHELL --}}
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside id="sidebar" class="no-print bg-gradient-to-b from-[#040b20] via-[#09173e] to-[#061130] text-slate-100 w-full lg:w-68 lg:min-h-screen flex-shrink-0 flex flex-col border-r border-blue-400/15 shadow-2xl">
            <div class="px-5 py-5 border-b border-blue-400/15 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 via-sky-400 to-cyan-300 text-slate-950 font-black flex items-center justify-center text-lg shadow-lg shadow-blue-500/30">
                        A
                    </div>
                    <div>
                        <div class="font-black tracking-wide text-white leading-tight">ACEITES</div>
                        <div class="text-[11px] text-sky-300 font-semibold">Panel Ejecutivo · Dueño</div>
                    </div>
                </a>
                <button type="button" onclick="document.getElementById('nav-menu').classList.toggle('hidden')" class="lg:hidden px-3 py-1.5 rounded-lg bg-blue-900/60 text-blue-100 text-xs border border-blue-400/20">
                    Menú
                </button>
            </div>

            <nav id="nav-menu" class="hidden lg:flex flex-col flex-1 px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-sky-500 text-white font-bold shadow-md shadow-blue-600/30' : 'text-blue-100/80 hover:bg-blue-900/50 hover:text-white' }}">
                    <span>Panel Analítico</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-sky-400/80">
                    Operación &amp; Flujo
                </div>

                <a href="{{ route('sales.create') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('sales.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold' : 'text-cyan-300 hover:bg-blue-900/50 hover:text-cyan-200 font-semibold' }}">
                    <span>+ Nueva Venta / Salida</span>
                </a>

                <a href="{{ route('entries.create') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('entries.create') ? 'bg-gradient-to-r from-blue-600 to-sky-500 text-white font-bold' : 'text-sky-300 hover:bg-blue-900/50 hover:text-sky-200 font-semibold' }}">
                    <span>+ Registrar Entrada</span>
                </a>

                <a href="{{ route('sales.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('sales.index', 'sales.show') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Historial de Ventas</span>
                </a>

                <a href="{{ route('entries.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('entries.index', 'entries.show') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Historial de Entradas</span>
                </a>

                <a href="{{ route('movements.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('movements.*') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Kardex (Entradas/Salidas)</span>
                </a>

                <a href="{{ route('customers.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('customers.*') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Clientes y Vehículos</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-sky-400/80">
                    Catálogo &amp; Almacén
                </div>

                <a href="{{ route('products.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('products.*') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Productos y Stock</span>
                </a>

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('categories.*') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Categorías</span>
                </a>

                <a href="{{ route('brands.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('brands.*') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Marcas</span>
                </a>

                <a href="{{ route('suppliers.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('suppliers.*') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Proveedores</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-sky-400/80">
                    Administración
                </div>

                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition {{ request()->routeIs('users.*') ? 'bg-blue-800/70 text-white font-semibold border border-blue-400/25' : 'text-blue-100/75 hover:bg-blue-900/40 hover:text-white' }}">
                    <span>Usuarios y Roles</span>
                </a>

                <div class="mt-auto pt-4 border-t border-blue-400/15">
                    <div class="px-3.5 py-2.5 rounded-xl bg-blue-950/70 border border-blue-400/20 mb-2">
                        <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</div>
                        <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold uppercase rounded-full bg-gradient-to-r from-blue-500/30 to-cyan-500/30 text-sky-200 border border-sky-400/30">
                            {{ auth()->user()->roleLabel() }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3.5 py-2 rounded-xl text-xs text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 transition cursor-pointer">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="no-print bg-white/85 backdrop-blur-md border-b border-blue-100 px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
                <div>
                    <h1 class="text-xl font-extrabold bg-gradient-to-r from-slate-900 via-blue-900 to-blue-700 bg-clip-text text-transparent">@yield('header', 'Panel Ejecutivo')</h1>
                    @hasSection('subheader')
                        <p class="text-xs text-slate-500 mt-0.5">@yield('subheader')</p>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @yield('actions')
                </div>
            </header>

            <main class="flex-1 p-6">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>
@else
    {{-- WORKER RED-BULL-STYLE MODERN BLUE SHOWROOM SHELL --}}
    <div class="min-h-screen flex flex-col bg-gradient-to-br from-[#030817] via-[#061233] to-[#040b20] text-slate-100">
        {{-- Top Racing Accent Line --}}
        <div class="no-print h-1 w-full bg-gradient-to-r from-blue-600 via-cyan-400 to-rose-500"></div>

        <header class="no-print sticky top-0 z-40 bg-[#050e28]/90 backdrop-blur-xl border-b border-blue-400/20 shadow-xl">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 via-sky-400 to-cyan-300 text-slate-950 font-black flex items-center justify-center text-lg shadow-lg shadow-sky-500/30">
                        A
                    </div>
                    <div>
                        <div class="font-black tracking-wider text-white text-base leading-none">ACEITES <span class="text-sky-400">PRO</span></div>
                        <div class="text-[11px] text-blue-200/75 font-medium mt-0.5">Mostrador &amp; Ventas Rápidas</div>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center gap-1.5 text-xs font-semibold">
                    <a href="{{ route('dashboard') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow-md shadow-blue-500/30' : 'text-blue-100/80 hover:bg-blue-900/60 hover:text-white' }}">
                        Showroom Ventas
                    </a>
                    <a href="{{ route('sales.create') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('sales.create') ? 'bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow-md shadow-blue-500/30' : 'text-cyan-300 hover:bg-blue-900/60' }}">
                        + Nueva Venta
                    </a>
                    <a href="{{ route('sales.index') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('sales.index', 'sales.show') ? 'bg-blue-800/80 text-white border border-blue-400/30' : 'text-blue-100/80 hover:bg-blue-900/60' }}">
                        Ventas
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('products.*') ? 'bg-blue-800/80 text-white border border-blue-400/30' : 'text-blue-100/80 hover:bg-blue-900/60' }}">
                        Catálogo
                    </a>
                    <a href="{{ route('customers.index') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('customers.*') ? 'bg-blue-800/80 text-white border border-blue-400/30' : 'text-blue-100/80 hover:bg-blue-900/60' }}">
                        Clientes / Placas
                    </a>
                    <a href="{{ route('entries.index', ) }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('entries.*') ? 'bg-blue-800/80 text-white border border-blue-400/30' : 'text-blue-100/80 hover:bg-blue-900/60' }}">
                        Entradas
                    </a>
                    <a href="{{ route('movements.index') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('movements.*') ? 'bg-blue-800/80 text-white border border-blue-400/30' : 'text-blue-100/80 hover:bg-blue-900/60' }}">
                        Kardex
                    </a>
                </nav>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-white">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] uppercase tracking-wider text-sky-400 font-bold">{{ auth()->user()->roleLabel() }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 border border-rose-400/30 text-rose-200 text-xs font-semibold cursor-pointer transition">
                            Salir
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 py-6">
            @hasSection('header')
                @if(!View::hasSection('hide_worker_header'))
                    <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h1 class="text-2xl font-black text-white tracking-tight">@yield('header')</h1>
                            @hasSection('subheader')
                                <p class="text-xs text-blue-200/70 mt-0.5">@yield('subheader')</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            @yield('actions')
                        </div>
                    </div>
                @endif
            @endif

            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
@endif

@stack('scripts')
</body>
</html>
