@props([
    'automation' => 'automation',
    'onToggle' => null,
    'onRemove' => null,
])
{{-- Sequência: gatilho, depois os passos com a espera entre eles.
     Espelha newsletter/react components/nl/AutomationFlow.tsx. --}}
<div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6"
    x-data="{
        get a() { return this.{{ $automation }} },
        get offsets() { return window.nlHelpers.stepOffsets(this.a) },
        get total() { return window.nlHelpers.automationSent(this.a) },
        get rate() { return window.nlHelpers.automationOpenRate(this.a) },
    }">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                :class="a.active ? 'bg-success-50 text-success-600 dark:bg-success-500/15' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400'">
                <template x-if="a.trigger === 'inscricao'"><x-icon name="user-plus" :size="20" /></template>
                <template x-if="a.trigger === 'plano-pago'"><x-icon name="crown" :size="20" /></template>
                <template x-if="a.trigger === 'tag'"><x-icon name="tag" :size="20" /></template>
            </span>
            <div class="min-w-0">
                <h3 class="text-base font-semibold text-heading" x-text="a.name"></h3>
                <p class="mt-0.5 text-xs text-muted"
                    x-text="$t('automations.triggerLabel') + ': ' + $t('automations.triggers.' + a.trigger)"></p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs font-medium" :class="a.active ? 'text-success-600' : 'text-muted'"
                x-text="a.active ? $t('automations.active') : $t('automations.paused')"></span>
            <x-ui.switch-toggle checked="{{ $automation }}.active" toggle="{{ $onToggle ?? 'null' }}" />
            @if ($onRemove)
                <button type="button" @click="{{ $onRemove }}" :aria-label="$t('common.remove')"
                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                    <x-icon name="trash" :size="15" />
                </button>
            @endif
        </div>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-themed p-3">
            <p class="text-xs text-muted" x-text="$t('automations.steps')"></p>
            <p class="mt-1 text-lg font-bold text-heading" x-text="a.steps.length"></p>
        </div>
        <div class="rounded-xl border border-themed p-3">
            <p class="text-xs text-muted" x-text="$t('automations.totalSent')"></p>
            <p class="mt-1 text-lg font-bold text-heading" x-text="$number(total)"></p>
        </div>
        <div class="rounded-xl border border-themed p-3">
            <p class="text-xs text-muted" x-text="$t('metrics.openRate')"></p>
            <div class="mt-1"><x-nl.rate-cell value="rate" /></div>
        </div>
    </div>

    <ol class="mt-5 space-y-3">
        <li class="flex items-start gap-3">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-500 text-white">
                <x-icon name="zap" :size="15" />
            </span>
            <div class="min-w-0 flex-1 rounded-xl border border-dashed border-themed px-4 py-3">
                <p class="text-sm font-medium text-heading" x-text="$t('automations.triggers.' + a.trigger)"></p>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('automations.triggerHints.' + a.trigger)"></p>
            </div>
        </li>

        <template x-for="(step, i) in a.steps" :key="step.id">
            <li class="flex items-start gap-3">
                <div class="flex w-8 shrink-0 flex-col items-center">
                    <span class="h-4 w-px bg-[color:var(--tx-border)]"></span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full border border-themed bg-[color:var(--tx-card-bg)] text-xs font-semibold text-body"
                        x-text="i + 1"></span>
                </div>
                <div class="min-w-0 flex-1 rounded-xl border border-themed p-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            <x-icon name="clock" :size="11" />
                            <span x-text="step.waitDays === 0 ? $t('automations.immediately') : $t('automations.afterDays', { count: step.waitDays })"></span>
                        </span>
                        <span class="text-[11px] text-muted" x-text="$t('automations.dayOffset', { count: offsets[i] })"></span>
                    </div>
                    <p class="mt-2 text-sm font-medium text-heading" x-text="step.campaignTitle"></p>
                    <p class="mt-0.5 truncate text-xs text-muted" x-text="step.subject"></p>
                    <div class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-2">
                        <span class="text-xs text-muted" x-text="$t('automations.stepSent', { count: step.sent })"></span>
                        <x-nl.rate-cell value="window.nlHelpers.stepOpenRate(step.sent, step.opened)" label="$t('metrics.openRate')" />
                    </div>
                </div>
            </li>
        </template>
    </ol>
</div>
