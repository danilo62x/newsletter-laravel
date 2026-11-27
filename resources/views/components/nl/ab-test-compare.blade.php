@props(['campaign' => 'campaign'])
{{-- `$campaign` é um identificador simples do escopo do chamador (prefixado com
     `this.` dentro dos getters, porque o with(scope) só vale em atributo). --}}
{{-- Teste A/B de assunto (espelha AbTestCompare.tsx): as duas variantes lado a
     lado, com a vencedora (maior abertura) marcada. A divisão dos envios é
     determinística por slug — a vencedora é a mesma em qualquer sessão. --}}
<div x-data="{
        get variants() { return window.nlHelpers.abVariants(this.{{ $campaign }}) },
        get best() { return Math.max(...(this.variants || []).map((v) => v.openRate), 0.0001) },
    }">
    <template x-if="!variants">
        <p class="rounded-xl border border-dashed border-themed px-4 py-6 text-center text-sm text-muted"
            x-text="$t('reports.noAb')"></p>
    </template>

    <template x-if="variants">
        <div class="grid gap-4 sm:grid-cols-2">
            <template x-for="v in variants" :key="v.key">
                <div class="relative rounded-xl border p-4 transition"
                    :class="v.winner ? 'border-success-300 bg-success-50/60 dark:border-success-500/40 dark:bg-success-500/10' : 'border-themed'">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg text-xs font-bold"
                            :class="v.winner ? 'bg-success-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300'"
                            x-text="v.key"></span>
                        <template x-if="v.winner">
                            <span class="inline-flex items-center gap-1 rounded-full bg-success-500 px-2 py-0.5 text-[11px] font-semibold text-white">
                                <x-icon name="crown" :size="11" />
                                <span x-text="$t('reports.winner')"></span>
                            </span>
                        </template>
                    </div>

                    <p class="mt-3 text-sm font-medium text-heading" x-text="v.subject"></p>

                    <div class="mt-4 flex items-end justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-title-sm font-bold text-heading" x-text="$rate(v.openRate)"></p>
                            <p class="text-xs text-muted" x-text="$t('metrics.openRate')"></p>
                        </div>
                        <p class="text-right text-xs text-muted"
                            x-text="$t('reports.abSplit', { opened: $number(v.opened), sent: $number(v.sent) })"></p>
                    </div>

                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        <div class="h-full rounded-full"
                            :class="v.winner ? 'bg-success-500' : 'bg-gray-300 dark:bg-gray-600'"
                            :style="`width: ${(v.openRate / best) * 100}%`"></div>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>
