@props([
    'blocks' => 'blocks',
    'compact' => false,
])
@php($text = $compact ? 'text-sm leading-relaxed' : 'text-base leading-relaxed')
{{-- Espelha newsletter/react components/nl/CampaignBody.tsx.
     É o MESMO corpo em blocos usado na página pública da edição e na prévia do
     editor — o que se vê é o que sai. `$blocks` é uma expressão Alpine. --}}
<div class="{{ $compact ? 'space-y-4' : 'space-y-6' }}" x-data>
    <template x-for="(block, i) in ({{ $blocks }} || [])" :key="i">
        <div class="min-w-0">
            <template x-if="block.type === 'heading'">
                <h2 class="pt-1 font-bold text-heading {{ $compact ? 'text-lg' : 'text-xl sm:text-2xl' }}" x-text="block.text"></h2>
            </template>

            <template x-if="block.type === 'quote'">
                <blockquote class="border-l-4 border-brand-500 py-1 pl-5 text-heading italic {{ $compact ? 'text-sm' : 'text-lg leading-relaxed' }}"
                    x-text="block.text"></blockquote>
            </template>

            <template x-if="block.type === 'list'">
                <ul class="space-y-2 pl-5">
                    <template x-for="(item, j) in (block.items || [])" :key="j">
                        <li class="list-disc text-body marker:text-brand-500 {{ $text }}" x-text="item"></li>
                    </template>
                </ul>
            </template>

            <template x-if="block.type === 'image'">
                <figure class="overflow-hidden rounded-xl border border-themed">
                    <img :src="window.nlHelpers.nlImage(block.seed || ('bloco-' + i), 1200, 700)" :alt="block.text || ''"
                        loading="lazy" class="aspect-[12/7] w-full object-cover" />
                    <template x-if="block.text">
                        <figcaption class="border-t border-themed px-4 py-2 text-xs text-muted" x-text="block.text"></figcaption>
                    </template>
                </figure>
            </template>

            <template x-if="block.type === 'link'">
                <a :href="block.href || '#'" :target="(block.href || '').startsWith('/') ? null : '_blank'"
                    :rel="(block.href || '').startsWith('/') ? null : 'noreferrer'"
                    class="flex items-start gap-3 rounded-xl border border-themed p-4 transition hover:border-brand-300 hover:bg-brand-50/40 dark:hover:bg-brand-500/5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="link" :size="18" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-heading" x-text="block.label"></span>
                        <template x-if="block.text">
                            <span class="mt-0.5 block text-xs text-muted" x-text="block.text"></span>
                        </template>
                        <span class="mt-1 block truncate text-[11px] text-brand-500" x-text="block.href || '#'"></span>
                    </span>
                    <x-icon name="arrow-right" :size="16" class="mt-1 shrink-0 text-muted" />
                </a>
            </template>

            <template x-if="block.type === 'divider'">
                <hr class="border-t border-themed" />
            </template>

            <template x-if="block.type === 'button'">
                <div>
                    <a :href="block.href || '#'" :target="(block.href || '').startsWith('/') ? null : '_blank'"
                        :rel="(block.href || '').startsWith('/') ? null : 'noreferrer'"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                        <span x-text="block.label"></span>
                        <template x-if="(block.href || '').startsWith('/')"><x-icon name="arrow-right" :size="16" /></template>
                        <template x-if="!(block.href || '').startsWith('/')"><x-icon name="external-link" :size="16" /></template>
                    </a>
                </div>
            </template>

            <template x-if="!['heading','quote','list','image','link','divider','button'].includes(block.type)">
                <p class="text-body {{ $text }}" x-text="block.text"></p>
            </template>
        </div>
    </template>
</div>
