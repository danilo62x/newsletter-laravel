@props([
    'campaign' => 'campaign',
    'variant' => 'card',
])
{{-- Espelha newsletter/react components/nl/IssueCard.tsx.
     `$campaign` é uma expressão Alpine (por exemplo `c` dentro de um x-for). --}}
@php($c = $campaign)
@if ($variant === 'row')
    <a :href="'{{ url('/edicao') }}/' + {{ $c }}.slug"
        class="flex items-start gap-4 rounded-xl border border-themed p-4 transition hover:border-brand-300 hover:bg-brand-50/40 dark:hover:bg-brand-500/5">
        <img :src="window.nlHelpers.nlImage('capa-' + {{ $c }}.slug, 720, 420)" alt="" loading="lazy"
            class="hidden h-20 w-28 shrink-0 rounded-lg object-cover sm:block" />
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <template x-if="{{ $c }}.series">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                        x-text="{{ $c }}.series"></span>
                </template>
                <span class="text-xs text-muted" x-text="{{ $c }}.sentAt ? $date({{ $c }}.sentAt) : ''"></span>
            </div>
            <h3 class="mt-1.5 text-base font-semibold text-heading" x-text="{{ $c }}.title"></h3>
            <p class="mt-1 line-clamp-2 text-sm text-muted" x-text="window.nlHelpers.excerptFromBlocks({{ $c }}.blocks, 180)"></p>
            <span class="mt-2 inline-flex items-center gap-1.5 text-xs text-muted">
                <x-icon name="clock" :size="13" />
                <span x-text="$t('common.readingMinutes', { count: window.nlHelpers.readingMinutes({{ $c }}.blocks) })"></span>
            </span>
        </div>
    </a>
@elseif ($variant === 'feature')
    <a :href="'{{ url('/edicao') }}/' + {{ $c }}.slug"
        class="surface-card group grid overflow-hidden rounded-2xl border shadow-theme-sm transition hover:shadow-theme-lg lg:grid-cols-2">
        <img :src="window.nlHelpers.nlImage('capa-' + {{ $c }}.slug, 1200, 700)" alt="" loading="lazy"
            class="h-56 w-full object-cover lg:h-full" />
        <div class="flex min-w-0 flex-col justify-center p-6 md:p-8">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-icon name="sparkles" :size="12" :strokeWidth="2.2" />
                    <span x-text="$t('home.latest.badge')"></span>
                </span>
                <template x-if="{{ $c }}.series">
                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        x-text="{{ $c }}.series"></span>
                </template>
            </div>
            <h3 class="mt-4 text-2xl font-bold text-heading" x-text="{{ $c }}.title"></h3>
            <p class="mt-3 text-sm leading-relaxed text-muted" x-text="window.nlHelpers.excerptFromBlocks({{ $c }}.blocks, 220)"></p>
            <div class="mt-5 flex flex-wrap items-center gap-4 text-xs text-muted">
                <span class="inline-flex items-center gap-1.5">
                    <x-icon name="calendar" :size="14" />
                    <span x-text="{{ $c }}.sentAt ? $date({{ $c }}.sentAt) : ''"></span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <x-icon name="clock" :size="14" />
                    <span x-text="$t('common.readingMinutes', { count: window.nlHelpers.readingMinutes({{ $c }}.blocks) })"></span>
                </span>
            </div>
            <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-medium text-brand-500">
                <span x-text="$t('home.latest.read')"></span>
                <x-icon name="arrow-right" :size="16" />
            </span>
        </div>
    </a>
@else
    <a :href="'{{ url('/edicao') }}/' + {{ $c }}.slug"
        class="surface-card group flex flex-col overflow-hidden rounded-2xl border shadow-theme-sm transition hover:shadow-theme-lg">
        <img :src="window.nlHelpers.nlImage('capa-' + {{ $c }}.slug, 720, 420)" alt="" loading="lazy" class="h-40 w-full object-cover" />
        <div class="flex min-w-0 flex-1 flex-col p-5">
            <div class="flex flex-wrap items-center gap-2">
                <template x-if="{{ $c }}.series">
                    <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                        x-text="{{ $c }}.series"></span>
                </template>
                <span class="text-xs text-muted" x-text="{{ $c }}.sentAt ? $date({{ $c }}.sentAt) : ''"></span>
            </div>
            <h3 class="mt-2.5 text-base font-semibold text-heading" x-text="{{ $c }}.title"></h3>
            <p class="mt-2 line-clamp-3 flex-1 text-sm text-muted" x-text="window.nlHelpers.excerptFromBlocks({{ $c }}.blocks, 160)"></p>
            <span class="mt-4 inline-flex items-center gap-1.5 text-xs text-muted">
                <x-icon name="clock" :size="13" />
                <span x-text="$t('common.readingMinutes', { count: window.nlHelpers.readingMinutes({{ $c }}.blocks) })"></span>
            </span>
        </div>
    </a>
@endif
