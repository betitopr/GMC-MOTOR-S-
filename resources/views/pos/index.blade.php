@extends('layouts.pos')

@section('title', "GMC Motor's — POS")

@section('content')
    <div class="mx-auto flex min-h-dvh max-w-4xl flex-col pb-[calc(9rem+env(safe-area-inset-bottom,0px))] sm:pb-40"
         x-data="pos()" x-init="init()">
        <header class="sticky top-0 z-20 border-b border-white/10 bg-gradient-to-r from-gmc-navy via-gmc-navy to-gmc-navyLight shadow-lg shadow-gmc-navy/20">
            <div class="flex items-center justify-between gap-3 px-4 py-3.5 text-white">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-sm font-bold tracking-tight text-amber-400 ring-1 ring-white/20">
                        GMC
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-300">GMC Motor's</p>
                        <h1 class="truncate text-lg font-semibold leading-tight">Punto de venta</h1>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2 text-sm">
                    <span class="hidden max-w-[10rem] truncate text-slate-200 sm:inline" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('filament.admin.pages.dashboard') }}"
                           class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-white/15">
                            Panel admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-gmc-navy shadow-sm transition hover:bg-amber-400">
                            Salir
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 space-y-5 p-4 sm:p-5">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
                <div class="flex items-start gap-0 border-b border-slate-100 bg-slate-50/80 px-4 py-3 sm:px-5">
                    <div class="hidden h-10 w-1 shrink-0 rounded-full bg-amber-500 sm:block" aria-hidden="true"></div>
                    <div class="min-w-0 flex-1 sm:pl-4">
                        <h2 class="text-sm font-semibold text-gmc-navy">Código o nombre de producto</h2>
                        <p class="text-xs text-slate-500">Escáner USB (CODE128) o búsqueda por nombre (mín. 3 letras). Confirma con Enter.</p>
                    </div>
                </div>
                <div class="p-4 sm:p-5">
                    <label for="pos-barcode" class="sr-only">Código de barras</label>
                    <input id="pos-barcode" type="text" autocomplete="off" x-model="barcodeInput"
                           @keydown.enter.prevent="lookupBarcode()"
                           @input="searchResults = []"
                           @blur="lookupBarcodeBlur()"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 font-mono text-lg tracking-wide text-gmc-navy shadow-inner transition placeholder:text-slate-400 focus:border-amber-500/60 focus:bg-white focus:outline-none focus:ring-4 focus:ring-amber-500/15"
                           placeholder="Código o nombre del producto…">
                    <p class="mt-2 flex items-start gap-2 text-xs leading-relaxed text-slate-500">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Escanea el código completo o escribe al menos <strong class="text-slate-700">3 letras</strong> del nombre y pulsa <strong class="text-slate-700">Enter</strong>.</span>
                    </p>
                    <ul x-show="searchResults.length > 0" x-transition
                        class="mt-3 max-h-56 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-sm divide-y divide-slate-100">
                        <template x-for="item in searchResults" :key="item.id">
                            <li>
                                <button type="button"
                                        @mousedown.prevent="selectSearchResult(item)"
                                        class="flex w-full flex-col gap-0.5 px-4 py-3 text-left transition hover:bg-amber-50/80">
                                    <span class="font-medium text-slate-900" x-text="item.name"></span>
                                    <span class="font-mono text-xs text-slate-500">
                                        <span x-text="item.barcode || '—'"></span>
                                        · Stock: <span x-text="item.stock"></span>
                                        · <span x-text="'S/ ' + Number(item.sale_price).toFixed(2)"></span>
                                    </span>
                                </button>
                            </li>
                        </template>
                    </ul>
                    <p x-show="scanError" x-text="scanError" x-transition class="mt-3 flex items-center gap-2 rounded-lg border border-red-100 bg-red-50 px-3 py-2 text-sm text-red-700"></p>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-card">
                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-4 py-3.5 sm:px-5">
                    <h2 class="text-sm font-semibold text-gmc-navy">Carrito</h2>
                    <span class="rounded-full bg-slate-200/80 px-2.5 py-0.5 text-xs font-medium text-slate-600" x-text="cart.length + ' ítem(s)'"></span>
                </div>

                <template x-if="cart.length === 0">
                    <div class="flex flex-col items-center justify-center gap-3 px-6 py-14 text-center">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-slate-700">Carrito vacío</p>
                            <p class="mt-1 max-w-xs text-sm text-slate-500">Escanea un producto para agregarlo. Las líneas se fusionan si repites el mismo código.</p>
                        </div>
                    </div>
                </template>

                <ul class="divide-y divide-slate-100">
                    <template x-for="(line, idx) in cart" :key="line.id">
                        <li class="group flex flex-col gap-3 px-4 py-4 transition-colors hover:bg-slate-50/80 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4 sm:px-5">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium leading-snug text-slate-900" x-text="line.name"></p>
                                <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 font-mono text-xs text-slate-500">
                                    <span x-text="line.barcode || '—'"></span>
                                    <span class="text-slate-300">·</span>
                                    <span>Stock: <span class="font-medium text-slate-700" x-text="line.stock"></span></span>
                                </p>
                                <div class="mt-3 space-y-2">
                                    <label class="flex cursor-pointer items-center gap-2.5">
                                        <input type="checkbox"
                                               class="h-4 w-4 rounded border-slate-300 text-amber-500 focus:ring-amber-500/30"
                                               :checked="line.include_labor"
                                               @change="toggleLabor(line, $event.target.checked)">
                                        <span class="text-xs font-medium text-slate-700">Incluir mano de obra / Instalación</span>
                                    </label>
                                    <div x-show="line.include_labor" x-transition class="max-w-xs">
                                        <label class="sr-only">Costo de instalación</label>
                                        <input type="number"
                                               min="0.01"
                                               step="0.01"
                                               inputmode="decimal"
                                               placeholder="Ingresa el costo de instalación"
                                               x-model.number="line.labor_cost"
                                               class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-mono tabular-nums placeholder:text-slate-400 focus:border-amber-500/60 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
                                <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-2 py-1">
                                    <span class="text-xs text-slate-500">P. unit.</span>
                                    <span class="font-mono text-sm tabular-nums text-slate-800" x-text="'S/ ' + Number(line.sale_price).toFixed(2)"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <label class="sr-only">Cantidad</label>
                                    <input type="number" min="1" :max="line.stock" x-model.number="line.qty"
                                           @change="clampQty(line)"
                                           class="w-16 rounded-lg border border-slate-200 py-1.5 text-center font-mono text-sm focus:border-amber-500/60 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                                    <span class="min-w-[4.5rem] text-right font-mono text-sm font-semibold tabular-nums text-gmc-navy"
                                          x-text="'S/ ' + lineSubtotal(line).toFixed(2)"></span>
                                    <button type="button" @click="removeLine(idx)"
                                            class="rounded-lg p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600"
                                            title="Quitar del carrito">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>
            </section>
        </main>

        <div class="fixed bottom-0 left-0 right-0 z-30 border-t border-slate-200/90 bg-white/95 px-4 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-3 shadow-dock backdrop-blur-md sm:px-5">
            <div class="mx-auto flex max-w-4xl flex-col gap-4 rounded-t-2xl sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Total a cobrar</p>
                    <p class="font-mono text-3xl font-bold tabular-nums tracking-tight text-gmc-navy" x-text="'S/ ' + grandTotal().toFixed(2)"></p>
                </div>
                <div class="flex flex-wrap gap-2 sm:justify-end">
                    <button type="button" @click="quickDispatch()"
                            :disabled="cart.length === 0 || busy"
                            class="inline-flex min-h-[2.75rem] flex-1 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 disabled:pointer-events-none disabled:opacity-45 sm:flex-initial">
                        <svg x-show="!busy" class="h-4 w-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <svg x-show="busy" class="h-4 w-4 animate-spin text-slate-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
                        Despacho rápido
                    </button>
                    <button type="button" @click="openSaleModal()"
                            :disabled="cart.length === 0 || busy"
                            class="inline-flex min-h-[2.75rem] flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-br from-gmc-navy to-gmc-navyLight px-4 py-2.5 text-sm font-semibold text-white shadow-md transition hover:brightness-110 disabled:pointer-events-none disabled:opacity-45 sm:flex-initial">
                        <svg class="h-4 w-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Venta con comprobante
                    </button>
                </div>
            </div>
        </div>

        <div x-show="saleModal" x-cloak x-transition.opacity.duration.200ms
             class="fixed inset-0 z-50 flex items-end justify-center bg-gmc-navy/50 p-0 backdrop-blur-sm sm:items-center sm:p-4"
             style="display: none;">
            <div @click.outside="saleModal = false"
                 class="max-h-[92dvh] w-full max-w-lg overflow-y-auto rounded-t-3xl border border-slate-200/80 bg-white shadow-2xl sm:rounded-3xl">
                <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-4">
                    <h3 class="text-lg font-semibold text-gmc-navy">Venta con comprobante</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Boleta o factura según tipo. Se abrirá el comprobante al confirmar.</p>
                </div>
                <div class="space-y-4 p-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tipo</label>
                            <select x-model="saleForm.type" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-sm focus:border-amber-500/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                                <option value="BOLETA">Boleta</option>
                                <option value="FACTURA">Factura</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Pago</label>
                            <select x-model="saleForm.payment_method" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-sm focus:border-amber-500/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                                <option value="CASH">Efectivo</option>
                                <option value="YAPE">Yape</option>
                                <option value="TRANSFER">Transferencia</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Cliente / Razón social</label>
                        <input type="text" x-model="saleForm.customer_name" placeholder="Opcional en boleta"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">DNI / RUC</label>
                        <input type="text" x-model="saleForm.customer_document" placeholder="Factura: RUC 11 dígitos"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2.5 font-mono text-sm focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                        <p class="mt-1.5 text-xs text-slate-500">En <strong class="text-slate-700">factura</strong> son obligatorios RUC (11 dígitos) y razón social.</p>
                    </div>
                </div>
                <p x-show="saleError" x-text="saleError" class="px-6 pb-2 text-sm text-red-600"></p>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/50 px-6 py-4 sm:flex-row sm:justify-end">
                    <button type="button" @click="saleModal = false"
                            class="rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-white">Cancelar</button>
                    <button type="button" @click="submitSale()" :disabled="busy"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gmc-navy px-5 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-gmc-navyLight disabled:opacity-50">
                        <svg x-show="busy" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/></svg>
                        Confirmar venta
                    </button>
                </div>
            </div>
        </div>

        <div x-show="unknownModal" x-cloak x-transition.opacity.duration.200ms
             class="fixed inset-0 z-50 flex items-center justify-center bg-gmc-navy/45 p-4 backdrop-blur-sm"
             style="display: none;">
            <div class="w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl">
                <div class="bg-amber-50 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gmc-navy">Producto no encontrado</h3>
                    </div>
                </div>
                <div class="px-6 py-5">
                    <p class="text-sm text-slate-600">Código leído:</p>
                    <p class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm text-gmc-navy" x-text="unknownBarcode"></p>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">Registra el producto en el panel administrativo (Productos) y vuelve a intentar.</p>
                    <button type="button" @click="unknownModal = false"
                            class="mt-6 w-full rounded-xl bg-gmc-navy py-3 text-sm font-semibold text-white transition hover:bg-gmc-navyLight">Entendido</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('pos', () => ({
        barcodeInput: '',
        searchResults: [],
        scanError: '',
        cart: [],
        busy: false,
        saleModal: false,
        saleError: '',
        unknownModal: false,
        unknownBarcode: '',
        saleForm: {
            type: 'BOLETA',
            payment_method: 'CASH',
            customer_name: '',
            customer_document: '',
        },
        init() {},
        csrf() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        },
        async json(url, options = {}) {
            const headers = {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': this.csrf(),
                'X-Requested-With': 'XMLHttpRequest',
                ...(options.headers || {}),
            };
            if (options.body && !(options.body instanceof FormData)) {
                headers['Content-Type'] = 'application/json';
            }
            return fetch(url, { credentials: 'same-origin', ...options, headers });
        },
        lookupBarcodeBlur() {
            if (this.barcodeInput.trim().length >= 1) {
                this.lookupBarcode();
            }
        },
        async lookupBarcode() {
            this.scanError = '';
            this.searchResults = [];
            const code = this.barcodeInput.trim();
            if (!code) return;
            const res = await this.json(`{{ url('/api/products/barcode') }}/${encodeURIComponent(code)}`);
            if (res.status === 404) {
                this.unknownBarcode = code;
                this.unknownModal = true;
                this.barcodeInput = '';
                return;
            }
            if (!res.ok) {
                const data = await res.json().catch(() => ({}));
                this.scanError = data.message || 'Error al buscar el producto.';
                return;
            }
            const data = await res.json();
            if (data.multiple && Array.isArray(data.products)) {
                this.searchResults = data.products;
                return;
            }
            this.selectSearchResult(data);
        },
        selectSearchResult(p) {
            this.searchResults = [];
            this.addOrMergeLine(p);
            this.barcodeInput = '';
        },
        addOrMergeLine(p) {
            const existing = this.cart.find((l) => l.id === p.id);
            if (existing) {
                if (existing.qty >= p.stock) {
                    this.scanError = 'No hay más stock disponible.';
                    return;
                }
                existing.qty += 1;
                return;
            }
            if (p.stock < 1) {
                this.scanError = 'Producto sin stock.';
                return;
            }
            this.cart.push({
                id: p.id,
                name: p.name,
                barcode: p.barcode,
                sale_price: p.sale_price,
                stock: p.stock,
                qty: 1,
                include_labor: false,
                labor_cost: 0,
            });
        },
        toggleLabor(line, enabled) {
            line.include_labor = enabled;
            if (! enabled) {
                line.labor_cost = 0;
            }
        },
        clampQty(line) {
            line.qty = Math.max(1, Math.min(parseInt(line.qty, 10) || 1, line.stock));
        },
        removeLine(idx) {
            this.cart.splice(idx, 1);
        },
        lineProductSubtotal(line) {
            return Number(line.sale_price) * Number(line.qty);
        },
        lineSubtotal(line) {
            const product = this.lineProductSubtotal(line);
            const labor = line.include_labor ? Number(line.labor_cost) || 0 : 0;
            return product + labor;
        },
        grandTotal() {
            return this.cart.reduce((s, l) => s + this.lineSubtotal(l), 0);
        },
        validateLaborItems() {
            const invalid = this.cart.find((l) => l.include_labor && (!Number(l.labor_cost) || Number(l.labor_cost) <= 0));
            if (invalid) {
                return `Ingresa el costo de instalación para «${invalid.name}».`;
            }
            return '';
        },
        async quickDispatch() {
            this.busy = true;
            this.scanError = '';
            try {
                const res = await this.json(`{{ route('pos.quick-dispatch') }}`, {
                    method: 'POST',
                    body: JSON.stringify({
                        items: this.cart.map((l) => ({ product_id: l.id, quantity: l.qty })),
                    }),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const msg = data.errors?.items?.[0] || data.message || 'No se pudo despachar.';
                    this.scanError = msg;
                    return;
                }
                if (data.products) {
                    data.products.forEach((row) => {
                        const line = this.cart.find((l) => l.id === row.product_id);
                        if (line) line.stock = row.stock;
                    });
                }
                this.cart = [];
            } finally {
                this.busy = false;
            }
        },
        openSaleModal() {
            this.saleError = '';
            this.saleModal = true;
        },
        async submitSale() {
            this.busy = true;
            this.saleError = '';
            const laborError = this.validateLaborItems();
            if (laborError) {
                this.saleError = laborError;
                this.busy = false;
                return;
            }
            try {
                const res = await this.json(`{{ route('pos.sales.store') }}`, {
                    method: 'POST',
                    body: JSON.stringify({
                        type: this.saleForm.type,
                        payment_method: this.saleForm.payment_method,
                        customer_name: this.saleForm.customer_name || null,
                        customer_document: this.saleForm.customer_document || null,
                        items: this.cart.map((l) => ({
                            product_id: l.id,
                            quantity: l.qty,
                            include_labor: !!l.include_labor,
                            labor_cost: l.include_labor ? Number(l.labor_cost) || 0 : null,
                        })),
                    }),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const first = Object.values(data.errors || {})[0];
                    this.saleError = Array.isArray(first) ? first[0] : (data.message || 'Error en la venta.');
                    return;
                }
                const invoiceId = data.invoice_id;
                this.saleModal = false;
                this.cart = [];
                window.open(`{{ url('/invoices') }}/${invoiceId}/pdf`, '_blank');
            } finally {
                this.busy = false;
            }
        },
    }));
});
</script>
@endpush
