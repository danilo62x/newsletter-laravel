@props([
    'page' => 'page',
    'totalPages' => 'totalPages',
    'set' => 'page = p',
])
{{-- Espelha newsletter/react ui/Pagination.tsx.
     `$set` é uma expressão Alpine que recebe a página escolhida na variável `p`. --}}
@php($btn = 'flex h-10 min-w-10 items-center justify-center rounded-lg border border-themed px-3 text-sm font-medium transition disabled:opacity-40')
<nav class="flex items-center justify-center gap-2" aria-label="Pagination" x-data
    x-show="({{ $totalPages }}) > 1" x-cloak>
    <button type="button" aria-label="Previous" :disabled="({{ $page }}) <= 1"
        @click="((p) => { {{ $set }} })(({{ $page }}) - 1)"
        class="{{ $btn }} text-muted hover:text-heading">
        <x-icon name="chevron-left" :size="16" />
    </button>
    <template x-for="(item, i) in window.nlHelpers.pageNumbers({{ $page }}, {{ $totalPages }})" :key="i">
        <span>
            <template x-if="item === '...'">
                <span class="px-1 text-muted">…</span>
            </template>
            <template x-if="item !== '...'">
                <button type="button" @click="((p) => { {{ $set }} })(item)"
                    class="{{ $btn }}"
                    :class="item === ({{ $page }}) ? 'border-brand-500 bg-brand-500 text-white' : 'text-body hover:text-heading'"
                    x-text="item"></button>
            </template>
        </span>
    </template>
    <button type="button" aria-label="Next" :disabled="({{ $page }}) >= ({{ $totalPages }})"
        @click="((p) => { {{ $set }} })(({{ $page }}) + 1)"
        class="{{ $btn }} text-muted hover:text-heading">
        <x-icon name="chevron-right" :size="16" />
    </button>
</nav>
