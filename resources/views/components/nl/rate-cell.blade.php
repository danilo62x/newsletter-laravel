@props([
    'value' => 'null',
    'label' => null,
    'bar' => false,
    'max' => 1,
    'tone' => 'brand',
])
{{-- Uma taxa derivada (espelha RateCell.tsx). Nunca recebe porcentagem pronta:
     recebe o número calculado (ou `null`) e decide como mostrar — `null` vira
     travessão, nunca 0%. `$value` é uma expressão Alpine. --}}
<div class="min-w-0" x-data>
    <div class="flex items-baseline gap-1.5">
        <span class="text-sm font-semibold" :class="({{ $value }}) === null || ({{ $value }}) === undefined ? 'text-muted' : 'text-heading'"
            x-text="$rate({{ $value }})"></span>
        @if ($label)
            <span class="truncate text-xs text-muted" x-text="{{ $label }}"></span>
        @endif
    </div>
    @if ($bar)
        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
            <div class="h-full rounded-full"
                :class="({{ $value }}) === null || ({{ $value }}) === undefined ? 'bg-gray-300 dark:bg-gray-700' : '{{ ['brand' => 'bg-brand-500', 'success' => 'bg-success-500', 'warning' => 'bg-warning-500', 'error' => 'bg-error-500'][$tone] ?? 'bg-brand-500' }}'"
                :style="`width: ${Math.min(100, ((({{ $value }}) ?? 0) / ({{ $max }} || 1)) * 100)}%`"></div>
        </div>
    @endif
    <template x-if="({{ $value }}) === null || ({{ $value }}) === undefined">
        <span class="sr-only" x-text="$t('metrics.notSentYet')"></span>
    </template>
</div>
