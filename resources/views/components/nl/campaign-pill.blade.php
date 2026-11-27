@props(['campaign' => 'campaign'])
{{-- Estado da campanha (espelha StatusPill.tsx). "Atrasada" NÃO é um status
     gravado: é derivado de uma campanha ainda agendada com data no passado. --}}
<span x-data class="inline-flex">
    <template x-if="window.nlHelpers.isLate({{ $campaign }})">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-error-50 px-2.5 py-1 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
            <x-icon name="alert-triangle" :size="12" :strokeWidth="2.2" />
            <span x-text="$t('campaignStatuses.atrasada')"></span>
        </span>
    </template>
    <template x-if="!window.nlHelpers.isLate({{ $campaign }})">
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
            :class="window.nlHelpers.badgeClass(window.nlHelpers.CAMPAIGN_COLOR[{{ $campaign }}.status])">
            <template x-if="{{ $campaign }}.status === 'rascunho'"><x-icon name="edit" :size="12" :strokeWidth="2.2" /></template>
            <template x-if="{{ $campaign }}.status === 'agendada'"><x-icon name="clock" :size="12" :strokeWidth="2.2" /></template>
            <template x-if="{{ $campaign }}.status === 'enviada'"><x-icon name="check-circle" :size="12" :strokeWidth="2.2" /></template>
            <span x-text="$t('campaignStatuses.' + {{ $campaign }}.status)"></span>
        </span>
    </template>
</span>
