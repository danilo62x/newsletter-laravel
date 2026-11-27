@props(['plan' => 'plan'])
<span x-data class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="window.nlHelpers.badgeClass(window.nlHelpers.PLAN_COLOR[{{ $plan }}])">
    <template x-if="{{ $plan }} !== 'gratis'"><x-icon name="crown" :size="12" :strokeWidth="2.2" /></template>
    <span x-text="$t('plans.' + {{ $plan }} + '.name')"></span>
</span>
