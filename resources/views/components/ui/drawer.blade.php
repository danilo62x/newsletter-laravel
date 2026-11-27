@props([
    'open' => 'false',
    'close' => 'open = false',
    'title' => null,
    'subtitle' => null,
    'width' => 'max-w-md',
])
{{-- Gaveta lateral (espelha newsletter/react ui/Drawer.tsx).
     $open / $close / $title / $subtitle são expressões Alpine. --}}
<div class="fixed inset-0 z-[70]" :class="({{ $open }}) ? '' : 'pointer-events-none'" :aria-hidden="!({{ $open }})"
    @keydown.escape.window="{{ $close }}" x-data>
    <div class="absolute inset-0 bg-gray-900/50 transition-opacity" :class="({{ $open }}) ? 'opacity-100' : 'opacity-0'"
        @click="{{ $close }}"></div>
    <aside role="dialog" :aria-label="{{ $title ?? "''" }}"
        class="surface-card absolute right-0 top-0 flex h-full w-full {{ $width }} flex-col border-l shadow-theme-xl transition-transform duration-300"
        :class="({{ $open }}) ? 'translate-x-0' : 'translate-x-full'">
        <div class="flex items-start justify-between border-b border-themed px-5 py-4">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="truncate text-lg font-semibold text-heading" x-text="{{ $title }}"></h2>
                @endif
                @if ($subtitle)
                    <p class="mt-0.5 truncate text-xs text-muted" x-text="{{ $subtitle }}"></p>
                @endif
            </div>
            <button type="button" @click="{{ $close }}" :aria-label="$t('common.close')"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted hover:text-heading">
                <x-icon name="x" :size="20" />
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-4">{{ $slot }}</div>
        @isset($footer)
            <div class="border-t border-themed px-5 py-4">{{ $footer }}</div>
        @endisset
    </aside>
</div>
