@props([
    'subject' => "''",
    'preheader' => "''",
    'senderName' => "''",
    'senderEmail' => "''",
])
{{-- Prévia do e-mail em LARGURA REAL (600px no computador, 375px no celular),
     com a linha de assunto por cima — espelha DevicePreview.tsx. O quadro nunca
     encolhe: quem rola é o contêiner com overflow-x-auto. --}}
<div x-data="{
        get device() { return this.$store.ui.previewDevice },
        get width() { return window.nlHelpers.PREVIEW_WIDTH[this.device] },
    }">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <button type="button" @click="$store.ui.setPreviewDevice('desktop')" :aria-pressed="device === 'desktop'"
                class="inline-flex h-9 items-center gap-1.5 rounded-lg px-3 text-xs font-medium transition"
                :class="device === 'desktop' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                <x-icon name="monitor" :size="14" />
                <span x-text="$t('editor.preview.desktop')">Computador</span>
            </button>
            <button type="button" @click="$store.ui.setPreviewDevice('mobile')" :aria-pressed="device === 'mobile'"
                class="inline-flex h-9 items-center gap-1.5 rounded-lg px-3 text-xs font-medium transition"
                :class="device === 'mobile' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                <x-icon name="smartphone" :size="14" />
                <span x-text="$t('editor.preview.mobile')">Celular</span>
            </button>
        </div>
        <span class="text-xs text-muted" x-text="$t('editor.preview.width', { width })"></span>
    </div>

    <div class="overflow-x-auto pb-1">
        <div class="surface-card mx-auto overflow-hidden rounded-2xl border shadow-theme-md"
            :style="`width: ${width}px; min-width: ${width}px`">
            <div class="border-b border-themed px-4 py-3">
                <p class="truncate text-xs text-muted">
                    <span x-text="({{ $senderName }}) || $t('editor.preview.sender')"></span>
                    <template x-if="{{ $senderEmail }}">
                        <span class="text-gray-400" x-text="'<' + ({{ $senderEmail }}) + '>'"></span>
                    </template>
                </p>
                <p class="mt-1 truncate text-sm font-semibold text-heading"
                    x-text="({{ $subject }}) || $t('editor.preview.noSubject')"></p>
                <template x-if="{{ $preheader }}">
                    <p class="mt-0.5 truncate text-xs text-muted" x-text="{{ $preheader }}"></p>
                </template>
            </div>
            <div class="px-5 py-6">{{ $slot }}</div>
            <div class="border-t border-themed px-5 py-4 text-center text-[11px] text-muted"
                x-text="$t('editor.preview.footer')"></div>
        </div>
    </div>
</div>
