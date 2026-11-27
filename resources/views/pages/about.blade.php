@php($faq = ['frequency', 'price', 'cancel', 'privacy', 'archive'])
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8" x-data="{
            open: 'frequency',
            get author() { return window.NL.author || {} },
            get timeline() { return window.NL.timeline || [] },
            get issues() { return window.nlHelpers.publishedCampaigns(this.$store.nl.campaigns).length },
            get readers() { return window.nlHelpers.activeSubscribers(this.$store.nl.subscribers).length },
        }">
        <header class="max-w-2xl">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('about.title')">Sobre o Boletim</h1>
            <p class="mt-3 text-base text-muted" x-text="$t('about.subtitle')"></p>
        </header>

        {{-- Quem escreve --}}
        <section class="surface-card mt-10 rounded-2xl border p-6 shadow-theme-sm md:p-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-start">
                <x-ui.avatar src="author.avatar" name="author.name" size="xl" />
                <div class="min-w-0">
                    <h2 class="text-xl font-bold text-heading" x-text="author.name"></h2>
                    <p class="mt-1 text-sm text-brand-500" x-text="$t('about.role')"></p>
                    <p class="mt-4 text-sm leading-relaxed text-body" x-text="$t('about.bio1')"></p>
                    <p class="mt-3 text-sm leading-relaxed text-body" x-text="$t('about.bio2')"></p>
                    <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-xs text-muted">
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="send" :size="14" />
                            <span x-text="$t('about.issuesCount', { count: issues })"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="users" :size="14" />
                            <span x-text="$t('about.readersCount', { count: $number(readers) })"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="at-sign" :size="14" />
                            <span x-text="$store.nl.publication.replyTo"></span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Linha do tempo --}}
        <section class="mt-12">
            <h2 class="text-lg font-bold text-heading" x-text="$t('about.timeline')"></h2>
            <ol class="mt-6 space-y-6 border-l border-themed pl-6">
                <template x-for="item in timeline" :key="item.key">
                    <li class="relative">
                        <span class="absolute top-1.5 -left-[31px] flex h-3 w-3 items-center justify-center rounded-full border-2 border-brand-500 bg-[color:var(--tx-body-bg)]"></span>
                        <p class="text-xs font-semibold text-brand-500" x-text="item.year"></p>
                        <h3 class="mt-1 text-base font-semibold text-heading" x-text="$t('about.milestones.' + item.key + '.title')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('about.milestones.' + item.key + '.desc')"></p>
                    </li>
                </template>
            </ol>
        </section>

        {{-- FAQ --}}
        <section class="mt-12">
            <h2 class="text-lg font-bold text-heading" x-text="$t('about.faqTitle')"></h2>
            <div class="mt-5 divide-y divide-[color:var(--tx-border)] overflow-hidden rounded-2xl border border-themed">
                @foreach ($faq as $key)
                    <div>
                        <button type="button" @click="open = open === '{{ $key }}' ? null : '{{ $key }}'"
                            :aria-expanded="open === '{{ $key }}'"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left transition hover:bg-gray-50 dark:hover:bg-white/5">
                            <span class="min-w-0 text-sm font-medium text-heading" x-text="$t('about.faq.{{ $key }}.q')"></span>
                            <x-icon name="chevron-down" :size="18" class="shrink-0 text-muted transition-transform"
                                ::class="open === '{{ $key }}' ? 'rotate-180' : ''" />
                        </button>
                        <p x-show="open === '{{ $key }}'" x-collapse class="px-5 pb-5 text-sm leading-relaxed text-muted"
                            x-text="$t('about.faq.{{ $key }}.a')"></p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mt-12 rounded-2xl border border-themed bg-brand-50/60 p-6 dark:bg-brand-500/10">
            <h2 class="text-lg font-bold text-heading" x-text="$t('about.ctaTitle')"></h2>
            <p class="mt-1.5 text-sm text-muted" x-text="$t('about.ctaDesc')"></p>
            <div class="mt-5"><x-nl.subscribe-box /></div>
        </section>
    </div>
</x-layout.public>
