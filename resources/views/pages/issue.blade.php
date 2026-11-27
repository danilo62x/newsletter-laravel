<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="{
            slug: @js($slug),
            get campaign() {
                const c = this.$store.nl.campaignBySlug(this.slug);
                return c && c.status === 'enviada' ? c : null;
            },
            get related() { return this.campaign ? window.nlHelpers.relatedCampaigns(this.$store.nl.campaigns, this.campaign, 3) : [] },
            get minutes() { return this.campaign ? window.nlHelpers.readingMinutes(this.campaign.blocks) : 0 },
            get author() { return window.NL.author || {} },
            share() {
                const url = `${window.location.origin}/edicao/${this.campaign.slug}`;
                if (navigator.clipboard?.writeText) navigator.clipboard.writeText(url).catch(() => undefined);
                this.$store.ui.notifySuccess(this.$t('issue.linkCopied'));
            },
        }">

        <template x-if="!campaign">
            <div class="mx-auto max-w-3xl px-4 py-20 sm:px-6 lg:px-8">
                <x-ui.empty-state icon="inbox" titleKey="issue.notFoundTitle" descKey="issue.notFoundDesc">
                    <x-slot:action>
                        <a href="{{ route('archive') }}"
                            class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="arrow-left" :size="16" />
                            <span x-text="$t('issue.backToArchive')"></span>
                        </a>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="campaign">
            <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
                <a href="{{ route('archive') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-500">
                    <x-icon name="arrow-left" :size="16" />
                    <span x-text="$t('issue.backToArchive')"></span>
                </a>

                <header class="mt-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <template x-if="campaign.series">
                            <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                                x-text="campaign.series"></span>
                        </template>
                        <template x-for="tg in campaign.tags" :key="tg">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                <x-icon name="tag" :size="12" :strokeWidth="2.2" />
                                <span x-text="tg"></span>
                            </span>
                        </template>
                    </div>
                    <h1 class="mt-4 text-3xl leading-tight font-bold text-heading sm:text-title-md" x-text="campaign.title"></h1>
                    <p class="mt-3 text-base text-muted" x-text="campaign.preheader"></p>

                    <div class="mt-6 flex flex-wrap items-center gap-4 border-y border-themed py-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <x-ui.avatar src="author.avatar" name="author.name" size="md" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-heading" x-text="author.name"></p>
                                <p class="truncate text-xs text-muted"
                                    x-text="(campaign.sentAt ? $date(campaign.sentAt) : '') + ' · ' + $t('common.readingMinutes', { count: minutes })"></p>
                            </div>
                        </div>
                        <button type="button" @click="share()"
                            class="ml-auto inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="share" :size="16" />
                            <span x-text="$t('issue.share')"></span>
                        </button>
                    </div>
                </header>

                <img :src="window.nlHelpers.nlImage('capa-' + campaign.slug, 1200, 700)" alt=""
                    class="mt-8 aspect-[12/7] w-full rounded-2xl object-cover" />

                <div class="mt-10">
                    <x-nl.campaign-body blocks="campaign.blocks" />
                </div>

                <div class="mt-12 rounded-2xl border border-themed bg-brand-50/60 p-6 dark:bg-brand-500/10">
                    <h2 class="text-lg font-bold text-heading" x-text="$t('issue.subscribeTitle')"></h2>
                    <p class="mt-1.5 text-sm text-muted" x-text="$t('issue.subscribeDesc')"></p>
                    <div class="mt-5"><x-nl.subscribe-box /></div>
                </div>

                <template x-if="related.length > 0">
                    <section class="mt-14">
                        <h2 class="text-lg font-bold text-heading" x-text="$t('issue.related')"></h2>
                        <div class="mt-5 grid gap-6 sm:grid-cols-3">
                            <template x-for="c in related" :key="c.id">
                                <div class="min-w-0"><x-nl.issue-card campaign="c" /></div>
                            </template>
                        </div>
                    </section>
                </template>
            </article>
        </template>
    </div>
</x-layout.public>
