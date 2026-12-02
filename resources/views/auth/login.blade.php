<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — {{ config('app.name', 'ACEITES') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#04091a] text-slate-100 flex items-center justify-center p-4 relative overflow-hidden">
    {{-- Ambient cobalt & cyan glow --}}
    <div class="pointer-events-none fixed inset-0">
        <div class="absolute -top-32 -left-32 w-[500px] h-[500px] rounded-full bg-blue-600/20 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] rounded-full bg-sky-500/20 blur-3xl"></div>
    </div>

    <div class="relative z-10 w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden border border-blue-400/20 shadow-2xl bg-[#07112b]/90 backdrop-blur-xl">
        {{-- Left Visual Showcase --}}
        <div class="lg:col-span-6 relative min-h-[240px] lg:min-h-[520px] flex flex-col justify-between p-8 overflow-hidden">
            <img src="{{ asset('images/catalog/hero-lubricants.jpg') }}" alt="Lubricantes ACEITES"
                 class="absolute inset-0 w-full h-full object-cover opacity-80">
            <div class="absolute inset-0 bg-gradient-to-t from-[#040a1d] via-[#071438]/70 to-[#0a225c]/50"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-500 via-sky-400 to-cyan-300 text-slate-950 font-black flex items-center justify-center text-xl shadow-lg shadow-blue-500/40">
                    A
                </div>
                <div>
                    <div class="font-black tracking-wider text-white text-lg">ACEITES</div>
                    <div class="text-[11px] uppercase tracking-widest text-sky-300 font-semibold">Lubricantes &amp; Repuestos</div>
                </div>
            </div>

            <div class="relative z-10 mt-auto">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 border border-sky-400/30 text-sky-200 text-[11px] font-semibold mb-3">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    Sistema Profesional de Inventario &amp; Ventas
                </div>
                <h2 class="text-2xl font-extrabold text-white leading-tight">
                    Control exacto por litros, filtros y repuestos automotrices.
                </h2>
                <p class="mt-2 text-xs text-blue-100/80 leading-relaxed">
                    Experiencia diferenciada para despacho rápido en mostrador y analítica ejecutiva de almacén.
                </p>
            </div>
        </div>

        {{-- Right Login Form --}}
        <div class="lg:col-span-6 p-8 sm:p-10 flex flex-col justify-center bg-gradient-to-b from-[#081434] to-[#050c21]">
            <div class="mb-7">
                <h1 class="text-2xl font-extrabold text-white tracking-tight">Bienvenido</h1>
                <p class="text-xs text-blue-200/70 mt-1">Ingresa tus credenciales según tu rol (Dueño o Trabajador)</p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                @if($errors->any())
                    <div class="rounded-xl bg-rose-500/15 border border-rose-400/30 px-4 py-3 text-sm text-rose-200">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-blue-200 mb-1.5">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl bg-[#0c1c46] border border-blue-400/25 px-4 py-3 text-sm text-white placeholder-blue-300/40 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/25 outline-none transition"
                           placeholder="correo@aceites.com">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-blue-200 mb-1.5">Contraseña</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl bg-[#0c1c46] border border-blue-400/25 px-4 py-3 text-sm text-white placeholder-blue-300/40 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/25 outline-none transition"
                           placeholder="••••••••">
                </div>

                <label class="flex items-center gap-2 text-xs text-blue-200/80 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-blue-400/40 bg-[#0c1c46] text-sky-400 focus:ring-sky-400">
                    <span>Mantener sesión iniciada</span>
                </label>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 via-blue-500 to-sky-500 hover:from-blue-500 hover:to-cyan-400 text-white font-bold text-sm shadow-lg shadow-blue-600/35 transition cursor-pointer">
                    Ingresar al Sistema
                </button>
            </form>
        </div>
    </div>
</body>
</html>
