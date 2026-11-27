@props(['source' => 'source'])
<span x-data class="inline-flex items-center gap-1.5 text-xs text-muted">
    <template x-if="{{ $source }} === 'site'"><x-icon name="globe" :size="13" class="text-gray-400" /></template>
    <template x-if="{{ $source }} === 'importado'"><x-icon name="upload" :size="13" class="text-gray-400" /></template>
    <template x-if="{{ $source }} === 'indicacao'"><x-icon name="share" :size="13" class="text-gray-400" /></template>
    <template x-if="{{ $source }} === 'evento'"><x-icon name="calendar" :size="13" class="text-gray-400" /></template>
    <span x-text="$t('sources.' + {{ $source }})"></span>
</span>
