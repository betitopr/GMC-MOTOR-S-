<x-filament-panels::page>
    <div
        class="mx-auto max-w-xl space-y-4"
        x-data="{
            focusInput() {
                $nextTick(() => $refs.scannerInput?.focus());
            },
        }"
        x-on:scanner-refocus.window="focusInput()"
        x-init="focusInput()"
    >
        {{-- Encabezado de estado --}}
        <div
            class="rounded-xl border border-primary-200 bg-primary-50/60 p-5 shadow-sm transition-colors duration-200 dark:border-primary-800 dark:bg-primary-950/30"
            wire:loading.class="border-primary-300 bg-primary-100/80 dark:border-primary-700 dark:bg-primary-950/50"
            wire:target="searchBarcode"
        >
            <div class="flex items-start gap-4">
                <div
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-600 text-white shadow-sm dark:bg-primary-500"
                    wire:loading.class="opacity-70"
                    wire:target="searchBarcode"
                >
                    <x-heroicon-o-qr-code
                        class="h-7 w-7"
                        wire:loading.remove
                        wire:target="searchBarcode"
                    />
                    <svg
                        wire:loading
                        wire:target="searchBarcode"
                        class="h-6 w-6 animate-spin"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                </div>

                <div class="min-w-0 flex-1">
                    <p
                        class="text-lg font-semibold text-primary-900 dark:text-primary-100"
                        wire:loading.remove
                        wire:target="searchBarcode"
                    >
                        Listo para escanear
                    </p>
                    <p
                        class="text-lg font-semibold text-primary-900 dark:text-primary-100"
                        wire:loading
                        wire:target="searchBarcode"
                    >
                        Procesando código…
                    </p>
                    <p class="mt-1 text-sm text-primary-800/80 dark:text-primary-200/80">
                        Escanea o escribe el código y presiona Enter. El foco permanece en el campo.
                    </p>
                </div>

                <span
                    class="hidden shrink-0 items-center gap-1.5 rounded-full bg-primary-600/15 px-2.5 py-1 text-xs font-semibold text-primary-800 dark:bg-primary-400/15 dark:text-primary-200 sm:inline-flex"
                    wire:loading.remove
                    wire:target="searchBarcode"
                >
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary-500 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-primary-600 dark:bg-primary-400"></span>
                    </span>
                    En escucha
                </span>
            </div>
        </div>

        {{-- Campo de código --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <label for="scanner-barcode-input" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Código de producto
            </label>
            <input
                id="scanner-barcode-input"
                type="text"
                x-ref="scannerInput"
                wire:model="barcodeInput"
                wire:keydown.enter.prevent="searchBarcode"
                autocomplete="off"
                autofocus
                placeholder="Escanear o escribir código…"
                class="w-full rounded-xl border-2 border-gray-300 bg-white px-5 py-4 font-mono text-xl tracking-wide text-gray-950 shadow-sm transition focus:border-primary-500 focus:outline-none focus:ring-4 focus:ring-primary-500/20 dark:border-gray-600 dark:bg-gray-950 dark:text-white"
            />
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                Escanea el código aquí. El lector USB envía Enter automáticamente.
            </p>
        </div>

        {{-- Éxito post-confirmación (inline + toast Filament) --}}
        @if (filled($successFeedback))
            <div
                wire:key="success-{{ $successFeedback['stock'] }}-{{ md5($successFeedback['name']) }}"
                x-data
                x-init="setTimeout(() => $wire.dismissSuccessFeedback(), 2800)"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-1"
                class="rounded-xl border border-success-200 bg-success-50 p-4 dark:border-success-800 dark:bg-success-950/40"
            >
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-success-600 text-white dark:bg-success-500">
                        <x-heroicon-o-check class="h-6 w-6" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-success-900 dark:text-success-100">
                            Stock actualizado
                        </p>
                        <p class="mt-1 text-base font-semibold text-gray-950 dark:text-white">
                            {{ $successFeedback['name'] }}
                        </p>
                        <p class="mt-1 text-sm text-success-800 dark:text-success-200">
                            +1 unidad registrada. Nuevo stock:
                            <strong class="font-mono">{{ $successFeedback['stock'] }}</strong>
                            unidades.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Producto no encontrado --}}
        @if (filled($notFoundBarcode))
            <div
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-950/40"
                wire:key="not-found-{{ $notFoundBarcode }}"
            >
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-500 text-white">
                        <x-heroicon-o-exclamation-triangle class="h-6 w-6" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-amber-900 dark:text-amber-100">
                            No existe producto con ese código
                        </p>
                        <p class="mt-2 rounded-lg border border-amber-200/80 bg-white/60 px-3 py-2 font-mono text-sm text-amber-900 dark:border-amber-700 dark:bg-amber-950/30 dark:text-amber-200">
                            {{ $notFoundBarcode }}
                        </p>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <x-filament::button
                        tag="a"
                        :href="$this->getCreateProductUrl()"
                        color="primary"
                        size="sm"
                    >
                        Crear producto
                    </x-filament::button>
                    <x-filament::button
                        wire:click="dismissNotFound"
                        color="gray"
                        size="sm"
                    >
                        Continuar escaneando
                    </x-filament::button>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
