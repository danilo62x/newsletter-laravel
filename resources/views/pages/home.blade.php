@php($benefits = [
    ['key' => 'weekly', 'icon' => 'calendar'],
    ['key' => 'depth', 'icon' => 'file-text'],
    ['key' => 'numbers', 'icon' => 'bar-chart'],
    ['key' => 'noise', 'icon' => 'shield-check'],
])
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="{
            get issues() { return window.nlHelpers.publishedCampaigns(this.$store.nl.campaigns) },
            get latest() { return this.issues[0] },
            get recent() { return this.issues.slice(1, 7) },
            get active() { return window.nlHelpers.activeSubscribers(this.$store.nl.subscribers).length },
            get openRate() { return window.nlHelpers.averageOpenRate(this.$store.nl.campaigns) },
            get years() { return new Date().getFullYear() - (window.NL.author?.since ?? 2021) },
            get testimonials() { return window.NL.testimonials || [] },
        }">

        {{-- Hero com a caixa de assinatura --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-brand-700">
            <div class="absolute inset-0 -z-0 opacity-30">
                <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-white/20 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-brand-900/40 blur-3xl"></div>
            </div>
            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 md:py-28 lg:px-8">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white">
                        <x-icon name="send" :size="14" />
                        <span x-text="$t('home.hero.badge', { count: issues.length })"></span>
                    </span>
                    <h1 class="mt-5 text-3xl leading-tight font-bold text-white sm:text-title-md lg:text-title-lg"
                        x-text="$t('home.hero.title')"></h1>
                    <p class="mt-5 max-w-xl text-base text-white/85 sm:text-lg" x-text="$t('home.hero.subtitle')"></p>

                    <div class="mt-8 max-w-xl">
                        <x-nl.subscribe-box variant="hero" />
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm text-white/85">
                        <span class="inline-flex items-center gap-2">
                            <x-icon name="users" :size="16" />
                            <span x-text="$t('home.hero.readers', { count: active })"></span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <x-icon name="mail-open" :size="16" />
                            <span x-text="$t('home.hero.openRate', { rate: $rate(openRate, 0) })"></span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <x-icon name="x-circle" :size="16" />
                            <span x-text="$t('home.hero.noSpam')"></span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Última edição --}}
        <template x-if="latest">
            <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.latest.eyebrow')"></p>
                        <h2 class="mt-1 text-2xl font-bold text-heading" x-text="$t('home.latest.title')"></h2>
                    </div>
                    <a href="{{ route('archive') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-500">
                        <span x-text="$t('home.latest.all')"></span>
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>
                <x-nl.issue-card campaign="latest" variant="feature" />
            </section>
        </template>

        {{-- O que você recebe --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.benefits.eyebrow')"></p>
                    <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.benefits.title')"></h2>
                    <p class="mt-3 text-sm text-muted" x-text="$t('home.benefits.subtitle')"></p>
                </div>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($benefits as $b)
                        <div class="rounded-2xl border border-themed p-5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="{{ $b['icon'] }}" :size="20" />
                            </span>
                            <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('home.benefits.{{ $b['key'] }}.title')"></h3>
                            <p class="mt-1.5 text-sm text-muted" x-text="$t('home.benefits.{{ $b['key'] }}.desc')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Edições recentes --}}
        <template x-if="recent.length > 0">
            <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.recent.eyebrow')"></p>
                        <h2 class="mt-1 text-2xl font-bold text-heading" x-text="$t('home.recent.title')"></h2>
                    </div>
                    <a href="{{ route('archive') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-500">
                        <span x-text="$t('home.recent.all')"></span>
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="c in recent" :key="c.id">
                        <div class="min-w-0"><x-nl.issue-card campaign="c" /></div>
                    </template>
                </div>
            </section>
        </template>

        {{-- Números da lista --}}
        <section class="surface-card border-y border-themed">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="text-center">
                        <p class="text-title-sm font-bold text-brand-500" x-text="$number(active)"></p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.readers')"></p>
                    </div>
                    <div class="text-center">
                        <p class="text-title-sm font-bold text-brand-500" x-text="String(issues.length)"></p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.issues')"></p>
                    </div>
                    <div class="text-center">
                        <p class="text-title-sm font-bold text-brand-500" x-text="$rate(openRate, 0)"></p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.openRate')"></p>
                    </div>
                    <div class="text-center">
                        <p class="text-title-sm font-bold text-brand-500" x-text="String(years)"></p>
                        <p class="mt-1 text-sm text-muted" x-text="$t('home.numbers.years')"></p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Depoimentos --}}
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase" x-text="$t('home.testimonials.eyebrow')"></p>
                <h2 class="mt-1 text-2xl font-bold text-heading sm:text-title-sm" x-text="$t('home.testimonials.title')"></h2>
            </div>
            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                <template x-for="item in testimonials" :key="item.id">
                    <figure class="surface-card rounded-2xl border p-6 shadow-theme-sm">
                        <x-icon name="quote" :size="22" class="text-brand-300" />
                        <blockquote class="mt-3 text-sm leading-relaxed text-body"
                            x-text="$t('home.testimonials.' + item.key + '.text')"></blockquote>
                        <figcaption class="mt-5 flex items-center gap-3">
                            <x-ui.avatar src="item.avatar" name="item.name" size="sm" />
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold text-heading" x-text="item.name"></span>
                                <span class="block truncate text-xs text-muted" x-text="$t('home.testimonials.' + item.key + '.role')"></span>
                            </span>
                        </figcaption>
                    </figure>
                </template>
            </div>
        </section>

        {{-- Chamada final --}}
        <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-brand-600 to-brand-800 px-6 py-12 text-center md:px-12">
                <h2 class="text-2xl font-bold text-white sm:text-title-sm" x-text="$t('home.cta.title')"></h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-white/85" x-text="$t('home.cta.subtitle')"></p>
                <div class="mx-auto mt-8 max-w-lg">
                    <x-nl.subscribe-box variant="hero" />
                </div>
                <a href="{{ route('subscribe') }}" class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-white underline">
                    <span x-text="$t('home.cta.plans')"></span>
                    <x-icon name="arrow-right" :size="16" />
                </a>
            </div>
        </section>
    </div>
</x-layout.public>
