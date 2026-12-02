@if(session('success'))
    <div class="no-print mb-4 rounded-xl border border-emerald-400/30 bg-emerald-500/15 px-4 py-3 text-sm {{ auth()->user()->isOwner() ? 'text-emerald-800 bg-emerald-50 border-emerald-200' : 'text-emerald-200' }} flex items-center justify-between">
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="no-print mb-4 rounded-xl border border-rose-400/30 bg-rose-500/15 px-4 py-3 text-sm {{ auth()->user()->isOwner() ? 'text-rose-800 bg-rose-50 border-rose-200' : 'text-rose-200' }}">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="no-print mb-4 rounded-xl border border-rose-400/30 bg-rose-500/15 px-4 py-3 text-sm {{ auth()->user()->isOwner() ? 'text-rose-800 bg-rose-50 border-rose-200' : 'text-rose-200' }}">
        <div class="font-semibold mb-1">Revisa los siguientes errores:</div>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
