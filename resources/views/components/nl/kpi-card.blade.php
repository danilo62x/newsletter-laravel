@props([
    'titleKey' => null,
    'title' => null,
    'value' => "''",
    'icon' => 'chart',
    'accent' => 'brand',
    'accentExpr' => null,
    'hint' => null,
    'trend' => null,
    'trendValue' => null,
])
{{-- Espelha newsletter/react components/nl/KpiCard.tsx.
     `$value`, `$hint`, `$trend`, `$trendValue` e `$accentExpr` são expressões
     Alpine avaliadas em atributos (identificadores nus valem, é o with(scope));
     `$accent` é o nome fixo do acento quando ele não muda. --}}
@php($accentJs = $accentExpr ?: "'".$accent."'")
<div class="surface-card rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6" x-data>
    <div class="flex items-start justify-between gap-3">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
            :class="window.nlHelpers.KPI_BG[{{ $accentJs }}] || window.nlHelpers.KPI_BG.brand">
            <x-icon name="{{ $icon }}" :size="22"
                ::class="window.nlHelpers.KPI_COLOR[{{ $accentJs }}] || window.nlHelpers.KPI_COLOR.brand" />
        </div>
        @if ($trend)
            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
                :class="({{ $trend }}) === 'up' ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'">
                <template x-if="({{ $trend }}) === 'up'"><x-icon name="arrow-up" :size="12" :strokeWidth="2.5" /></template>
                <template x-if="({{ $trend }}) !== 'up'"><x-icon name="arrow-down" :size="12" :strokeWidth="2.5" /></template>
                @if ($trendValue)<span x-text="{{ $trendValue }}"></span>@endif
            </span>
        @endif
    </div>
    <div class="mt-5 min-w-0">
        @if ($titleKey)
            <span class="text-sm text-muted" data-i18n="{{ $titleKey }}" x-text="$t('{{ $titleKey }}')"></span>
        @else
            <span class="text-sm text-muted" x-text="{{ $title }}"></span>
        @endif
        <h4 class="mt-2 text-title-sm font-bold break-words text-heading" x-text="{{ $value }}"></h4>
        @if ($hint)
            <p class="mt-1 text-xs text-muted" x-text="{{ $hint }}"></p>
        @endif
    </div>
</div>
