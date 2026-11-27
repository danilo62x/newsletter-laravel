@props(['status' => 'status'])
<span x-data class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="window.nlHelpers.badgeClass(window.nlHelpers.SUB_COLOR[{{ $status }}])">
    <span class="h-1.5 w-1.5 rounded-full" :class="window.nlHelpers.badgeDotClass(window.nlHelpers.SUB_COLOR[{{ $status }}])"></span>
    <span x-text="$t('subStatuses.' + {{ $status }})"></span>
</span>
