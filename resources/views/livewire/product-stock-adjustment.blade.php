<div class="col-span-full mt-4 border-t border-gray-200 pt-5 dark:border-gray-700">
    <div class="rounded-xl border border-gray-200 bg-gray-50/80 p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900/40">
        <div class="flex items-start gap-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-700 dark:bg-primary-950 dark:text-primary-300">
                <x-heroicon-o-arrows-up-down class="h-5 w-5" />
            </div>
            <div>
                <h4 class="text-sm font-semibold text-gray-950 dark:text-white">Ajuste de stock</h4>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Acción independiente del botón «Guardar cambios».
                </p>
            </div>
        </div>

        <div class="mt-5">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Stock actual</p>
            <div class="mt-1.5 inline-flex items-center rounded-lg bg-primary-50 px-4 py-2 ring-1 ring-primary-200 dark:bg-primary-950/50 dark:ring-primary-800">
                <span class="font-mono text-2xl font-bold tabular-nums text-primary-800 dark:text-primary-200">
                    {{ $displayStock }}
                </span>
                <span class="ml-2 text-xs font-medium text-primary-600/80 dark:text-primary-300/80">unidades</span>
            </div>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2 sm:max-w-xs">
                <label for="adjust-qty" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Cantidad
                </label>
                <div class="flex items-stretch gap-2">
                    <button
                        type="button"
                        wire:click="bumpQty(-1)"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-xl font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-800 dark:bg-red-950/50 dark:text-red-300 dark:hover:bg-red-950"
                        title="Restar 1"
                    >
                        −
                    </button>
                    <input
                        id="adjust-qty"
                        type="number"
                        wire:model="adjustQty"
                        step="1"
                        placeholder="0"
                        class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-center font-mono text-sm shadow-sm transition focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 dark:border-gray-600 dark:bg-gray-950 dark:text-white"
                    />
                    <button
                        type="button"
                        wire:click="bumpQty(1)"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-green-200 bg-green-50 text-xl font-semibold text-green-700 transition hover:bg-green-100 dark:border-green-800 dark:bg-green-950/50 dark:text-green-300 dark:hover:bg-green-950"
                        title="Sumar 1"
                    >
                        +
                    </button>
                </div>
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                    Positivo = entrada, negativo = salida.
                </p>
            </div>

            <div class="sm:col-span-2">
                <label for="adjust-reason" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Motivo (opcional)
                </label>
                <input
                    id="adjust-reason"
                    type="text"
                    wire:model="adjustReason"
                    maxlength="255"
                    placeholder="merma, devolución, ajuste de inventario..."
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm transition focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 dark:border-gray-600 dark:bg-gray-950 dark:text-white"
                />
            </div>
        </div>

        <div class="mt-5">
            <x-filament::button
                type="button"
                wire:click="applyAdjustment"
                wire:loading.attr="disabled"
                color="primary"
                size="sm"
            >
                <span wire:loading.remove wire:target="applyAdjustment" class="inline-flex items-center gap-2">
                    Aplicar ajuste
                </span>
                <span wire:loading wire:target="applyAdjustment" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                    </svg>
                    Aplicando…
                </span>
            </x-filament::button>
        </div>
    </div>
</div>
