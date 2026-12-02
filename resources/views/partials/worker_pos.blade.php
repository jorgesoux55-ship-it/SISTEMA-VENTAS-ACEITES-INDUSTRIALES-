@php
    $productsJson = $products->map(fn ($p) => [
        'id' => $p->id,
        'category_id' => $p->category_id,
        'category_name' => $p->category->name,
        'name' => $p->name,
        'sku' => $p->sku,
        'brand' => $p->brand?->name ?? '',
        'viscosity' => $p->viscosity ?? '',
        'presentation' => $p->presentation,
        'unit' => $p->unit,
        'stock' => (float) $p->stock,
        'allow_decimal' => $p->allow_decimal,
        'sale_price' => (float) $p->sale_price,
        'image' => $p->imageUrl(),
    ])->values();

    $vehiclesJson = $vehicles->map(fn ($v) => [
        'id' => $v->id,
        'customer_id' => $v->customer_id,
        'plate' => $v->plate,
        'brand_model' => $v->brand_model,
        'recommended_viscosity' => $v->recommended_viscosity,
        'last_mileage' => $v->last_mileage,
    ])->values();
@endphp

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    {{-- Left 8 cols: Visual Showroom Catalog --}}
    <div class="xl:col-span-8 space-y-5">
        {{-- Search + Category Pills --}}
        <div class="rounded-2xl bg-[#08163a]/90 border border-blue-400/20 p-4 backdrop-blur-md space-y-3 shadow-xl">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex-1 min-w-[220px] relative">
                    <input type="text" id="pos-search" placeholder="Buscar aceite, viscosidad (15W-40), filtro o código SKU..."
                           class="w-full rounded-xl bg-[#040c24] border border-blue-400/30 px-4 py-2.5 text-sm text-white placeholder-blue-300/45 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/25 outline-none">
                </div>
                <div class="text-xs text-sky-300 font-semibold px-2">
                    <span id="pos-visible-count">{{ $products->count() }}</span> disponibles
                </div>
            </div>

            <div class="flex flex-wrap gap-2" id="pos-category-filters">
                <button type="button" data-cat="all"
                        class="pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow cursor-pointer transition">
                    Todos
                </button>
                @foreach($categories as $category)
                    <button type="button" data-cat="{{ $category->id }}"
                            class="pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0d1f50] text-blue-200 border border-blue-400/20 hover:border-cyan-400/50 cursor-pointer transition">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Visual Product Cards Grid --}}
        @if($products->isEmpty())
            <div class="rounded-2xl bg-[#08163a] border border-amber-400/30 p-8 text-center text-amber-200 text-sm">
                No hay productos con stock disponible en este momento. Registra una entrada en <a href="{{ route('entries.create') }}" class="underline font-bold text-cyan-300">Entradas de Inventario</a>.
            </div>
        @else
            <div id="pos-product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($products as $product)
                    <div class="rb-card rounded-2xl overflow-hidden flex flex-col pos-product-card"
                         data-id="{{ $product->id }}"
                         data-category="{{ $product->category_id }}"
                         data-search="{{ strtolower($product->name . ' ' . $product->sku . ' ' . ($product->brand?->name ?? '') . ' ' . ($product->viscosity ?? '')) }}">
                        <div class="relative h-40 bg-[#040a1d] overflow-hidden">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-cover opacity-90 hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#060f28] via-transparent to-transparent"></div>

                            {{-- Top Left Viscosity / Spec Pill --}}
                            @if($product->viscosity)
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-blue-600/90 backdrop-blur-md text-[11px] font-black tracking-wide text-white border border-cyan-300/30 shadow">
                                    {{ $product->viscosity }}
                                </span>
                            @endif

                            {{-- Top Right Stock Pill --}}
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-[11px] font-bold backdrop-blur-md border {{ $product->isLowStock() ? 'bg-rose-600/85 border-rose-300/40 text-white' : 'bg-[#040d24]/85 border-sky-400/30 text-sky-200' }}">
                                {{ $product->formattedStock() }}
                            </span>

                            {{-- Bottom Brand Badge --}}
                            @if($product->brand)
                                <span class="absolute bottom-2.5 left-3 text-[11px] font-bold uppercase tracking-wider text-cyan-300">
                                    {{ $product->brand->name }}
                                </span>
                            @endif
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <div class="text-[11px] text-blue-300/70 font-medium">{{ $product->category->name }} · {{ $product->presentation }}</div>
                                <h3 class="font-bold text-sm text-white leading-snug mt-0.5 line-clamp-2">{{ $product->name }}</h3>
                                <div class="text-[11px] font-mono text-blue-300/60 mt-1">{{ $product->sku }}</div>
                            </div>

                            <div class="pt-3 border-t border-blue-400/15 flex items-center justify-between gap-2">
                                <div>
                                    <div class="text-[10px] uppercase tracking-wider text-blue-300/70">Precio / {{ $product->unit }}</div>
                                    <div class="text-lg font-black text-cyan-300">${{ number_format((float) $product->sale_price, 2) }}</div>
                                </div>
                                <button type="button"
                                        onclick="addToPosCart({{ $product->id }})"
                                        class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white text-xs font-extrabold shadow-md shadow-blue-600/30 cursor-pointer transition active:scale-95">
                                    + Agregar
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Right 4 cols: Sticky Modern POS Cart --}}
    <div class="xl:col-span-4 xl:sticky xl:top-24">
        <form method="POST" action="{{ route('sales.store') }}" id="pos-checkout-form"
              class="rounded-2xl bg-gradient-to-b from-[#0b1c48] via-[#081539] to-[#050d26] border border-sky-400/25 shadow-2xl overflow-hidden">
            @csrf
            <div class="px-5 py-4 border-b border-blue-400/20 bg-gradient-to-r from-blue-700/30 to-cyan-600/20 flex items-center justify-between">
                <div>
                    <h2 class="font-black text-base text-white tracking-tight">Ticket de Venta Rápida</h2>
                    <p class="text-[11px] text-sky-200/75">Descuento automático de stock en tiempo real</p>
                </div>
                <span id="pos-cart-badge" class="px-2.5 py-1 rounded-full bg-cyan-500/20 border border-cyan-400/40 text-cyan-200 text-xs font-black">
                    0 ítems
                </span>
            </div>

            <div class="p-5 space-y-4">
                {{-- Customer & Vehicle Quick Linking --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-1 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-blue-200/80 mb-1">Cliente Registrado</label>
                        <select id="pos-customer-id" name="customer_id" class="w-full rounded-xl bg-[#040c24] border border-blue-400/25 px-3 py-2 text-xs text-white outline-none focus:border-cyan-400">
                            <option value="">Cliente mostrador / eventual</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-blue-200/80 mb-1">Vehículo / Placa</label>
                            <select id="pos-vehicle-id" name="vehicle_id" class="w-full rounded-xl bg-[#040c24] border border-blue-400/25 px-2.5 py-2 text-xs text-white outline-none focus:border-cyan-400">
                                <option value="">Opcional</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->plate }} · {{ $vehicle->brand_model }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-blue-200/80 mb-1">Km Servicio</label>
                            <input type="number" name="mileage_at_service" min="0" placeholder="Ej. 85400"
                                   class="w-full rounded-xl bg-[#040c24] border border-blue-400/25 px-2.5 py-2 text-xs text-white placeholder-blue-300/40 outline-none focus:border-cyan-400">
                        </div>
                    </div>
                    <div id="pos-vehicle-hint" class="hidden rounded-lg bg-cyan-500/15 border border-cyan-400/30 px-3 py-1.5 text-[11px] text-cyan-200"></div>

                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="customer_name" placeholder="Nombre eventual"
                               class="w-full rounded-xl bg-[#040c24] border border-blue-400/20 px-3 py-2 text-xs text-white placeholder-blue-300/40 outline-none focus:border-cyan-400">
                        <input type="text" name="vehicle_info" placeholder="Placa eventual"
                               class="w-full rounded-xl bg-[#040c24] border border-blue-400/20 px-3 py-2 text-xs text-white placeholder-blue-300/40 outline-none focus:border-cyan-400">
                    </div>
                </div>

                {{-- Cart Items List --}}
                <div class="border-t border-b border-blue-400/15 py-3">
                    <div id="pos-cart-empty" class="py-6 text-center text-xs text-blue-200/60">
                        Haz clic en <span class="text-cyan-300 font-bold">+ Agregar</span> en cualquier aceite o filtro para armar el pedido.
                    </div>
                    <div id="pos-cart-items" class="space-y-2.5 max-h-[280px] overflow-y-auto pr-1"></div>
                </div>

                {{-- Payment & Notes --}}
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-blue-200/80 mb-1">Método de Pago</label>
                        <select name="payment_method" required class="w-full rounded-xl bg-[#040c24] border border-blue-400/25 px-3 py-2 text-xs text-white outline-none focus:border-cyan-400">
                            @foreach(\App\Models\Sale::PAYMENT_METHODS as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-blue-200/80 mb-1">Nota Rápida</label>
                        <input type="text" name="notes" placeholder="Cambio aceite..."
                               class="w-full rounded-xl bg-[#040c24] border border-blue-400/25 px-3 py-2 text-xs text-white placeholder-blue-300/40 outline-none focus:border-cyan-400">
                    </div>
                </div>

                {{-- Grand Total & Submit --}}
                <div class="rounded-xl bg-[#040c24]/90 border border-sky-400/25 p-4 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-200">Total a Cobrar</span>
                    <span id="pos-cart-total" class="text-2xl font-black bg-gradient-to-r from-cyan-300 to-blue-300 bg-clip-text text-transparent">$0.00</span>
                </div>

                <button type="submit" id="pos-submit-btn" disabled
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 via-sky-500 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 disabled:opacity-40 disabled:cursor-not-allowed text-white font-black text-sm shadow-lg shadow-blue-600/35 cursor-pointer transition">
                    Confirmar Venta y Emitir Ticket
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const posProducts = @json($productsJson);
    const posVehicles = @json($vehiclesJson);
    const posCart = [];

    const posSearchEl = document.getElementById('pos-search');
    const posCatBtns = document.querySelectorAll('.pos-cat-btn');
    const posCards = document.querySelectorAll('.pos-product-card');
    const posVisibleCountEl = document.getElementById('pos-visible-count');
    const posCartItemsEl = document.getElementById('pos-cart-items');
    const posCartEmptyEl = document.getElementById('pos-cart-empty');
    const posCartBadgeEl = document.getElementById('pos-cart-badge');
    const posCartTotalEl = document.getElementById('pos-cart-total');
    const posSubmitBtn = document.getElementById('pos-submit-btn');
    const posCustomerSelect = document.getElementById('pos-customer-id');
    const posVehicleSelect = document.getElementById('pos-vehicle-id');
    const posVehicleHint = document.getElementById('pos-vehicle-hint');

    let activeCat = 'all';

    function filterPosProducts() {
        const q = (posSearchEl?.value || '').trim().toLowerCase();
        let shown = 0;
        posCards.forEach(card => {
            const matchesCat = activeCat === 'all' || card.dataset.category === String(activeCat);
            const matchesSearch = q === '' || card.dataset.search.includes(q);
            const show = matchesCat && matchesSearch;
            card.classList.toggle('hidden', !show);
            if (show) shown++;
        });
        if (posVisibleCountEl) posVisibleCountEl.textContent = shown;
    }

    posCatBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeCat = btn.dataset.cat;
            posCatBtns.forEach(b => {
                b.className = 'pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0d1f50] text-blue-200 border border-blue-400/20 hover:border-cyan-400/50 cursor-pointer transition';
            });
            btn.className = 'pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow cursor-pointer transition';
            filterPosProducts();
        });
    });

    if (posSearchEl) {
        posSearchEl.addEventListener('input', filterPosProducts);
    }

    if (posVehicleSelect) {
        posVehicleSelect.addEventListener('change', () => {
            const v = posVehicles.find(x => String(x.id) === posVehicleSelect.value);
            if (v) {
                if (posCustomerSelect && v.customer_id) posCustomerSelect.value = String(v.customer_id);
                const info = [];
                if (v.recommended_viscosity) info.push(`Aceite recomendado: ${v.recommended_viscosity}`);
                if (v.last_mileage) info.push(`Último km: ${v.last_mileage}`);
                if (info.length && posVehicleHint) {
                    posVehicleHint.textContent = info.join(' · ');
                    posVehicleHint.classList.remove('hidden');
                }
            } else if (posVehicleHint) {
                posVehicleHint.classList.add('hidden');
            }
        });
    }

    window.addToPosCart = function(productId) {
        const product = posProducts.find(p => p.id === productId);
        if (!product) return;
        const existing = posCart.find(item => item.product_id === productId);
        if (existing) {
            const nextQty = Math.min(product.stock, existing.quantity + 1);
            existing.quantity = Math.round(nextQty * 100) / 100;
        } else {
            posCart.push({
                product_id: product.id,
                name: product.name,
                unit: product.unit,
                stock: product.stock,
                allow_decimal: product.allow_decimal,
                sale_price: product.sale_price,
                quantity: Math.min(product.stock, 1),
            });
        }
        renderPosCart();
    };

    window.updatePosQty = function(idx, val) {
        const item = posCart[idx];
        if (!item) return;
        let num = parseFloat(val);
        if (isNaN(num) || num <= 0) num = item.allow_decimal ? 0.5 : 1;
        if (!item.allow_decimal) num = Math.max(1, Math.round(num));
        if (num > item.stock) num = item.stock;
        item.quantity = Math.round(num * 100) / 100;
        renderPosCart();
    };

    window.removePosItem = function(idx) {
        posCart.splice(idx, 1);
        renderPosCart();
    };

    function renderPosCart() {
        posCartItemsEl.innerHTML = '';
        let grand = 0;

        if (posCart.length === 0) {
            posCartEmptyEl.classList.remove('hidden');
            posSubmitBtn.disabled = true;
        } else {
            posCartEmptyEl.classList.add('hidden');
            posSubmitBtn.disabled = false;
        }

        posCart.forEach((item, idx) => {
            const sub = item.quantity * item.sale_price;
            grand += sub;
            const row = document.createElement('div');
            row.className = 'rounded-xl bg-[#040c24] border border-blue-400/20 p-3 space-y-2';
            row.innerHTML = `
                <input type="hidden" name="items[${idx}][product_id]" value="${item.product_id}">
                <div class="flex items-start justify-between gap-2">
                    <div class="text-xs font-bold text-white leading-tight">${item.name}</div>
                    <button type="button" onclick="removePosItem(${idx})" class="text-[11px] text-rose-400 hover:text-rose-300 font-bold cursor-pointer">✕</button>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        <input type="number" name="items[${idx}][quantity]"
                               value="${item.quantity}"
                               step="${item.allow_decimal ? '0.01' : '1'}"
                               min="${item.allow_decimal ? '0.01' : '1'}"
                               max="${item.stock}"
                               onchange="updatePosQty(${idx}, this.value)"
                               class="w-20 rounded-lg bg-[#0b1c48] border border-blue-400/30 px-2 py-1 text-xs text-white text-right font-bold">
                        <span class="text-[11px] text-blue-200/75">${item.unit} × $${item.sale_price.toFixed(2)}</span>
                    </div>
                    <div class="text-sm font-black text-cyan-300">$${sub.toFixed(2)}</div>
                </div>
            `;
            posCartItemsEl.appendChild(row);
        });

        posCartBadgeEl.textContent = `${posCart.length} ${posCart.length === 1 ? 'ítem' : 'ítems'}`;
        posCartTotalEl.textContent = `$${grand.toFixed(2)}`;
    }
</script>
@endpush
