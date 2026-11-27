@props([
    'subscriber' => 'openSub',
    'close' => 'openSub = null',
])
{{-- Ficha do assinante com o histórico montado a partir das datas dele.
     Espelha newsletter/react components/nl/SubscriberDrawer.tsx. --}}
<div x-data="{
        tag: '',
        get sub() { return this.{{ $subscriber }} },
        get events() { return this.sub ? window.nlHelpers.subscriberTimeline(this.sub, this.$store.nl.campaigns) : [] },
        addTag() {
            if (!this.sub) return;
            const clean = this.tag.trim();
            if (!clean || this.sub.tags.includes(clean)) return;
            this.$store.nl.updateSubscriber(this.sub.id, { tags: [...this.sub.tags, clean] });
            this.$store.ui.notifySuccess(this.$t('subscribers.tagAdded', { tag: clean }));
            this.tag = '';
        },
        cancelSub() {
            this.$store.nl.setSubscriberStatus(this.sub.id, 'cancelado');
            this.$store.ui.notifySuccess(this.$t('subscribers.canceledToast', { name: this.sub.name }));
        },
        reactivate() {
            this.$store.nl.setSubscriberStatus(this.sub.id, 'ativo');
            this.$store.ui.notifySuccess(this.$t('subscribers.reactivatedToast', { name: this.sub.name }));
        },
    }">
    <x-ui.drawer open="sub !== null" close="{{ $close }}" title="sub?.name ?? ''" subtitle="sub?.email ?? ''" width="max-w-lg">
        <template x-if="sub">
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <x-ui.avatar src="sub.avatar" name="sub.name" size="xl" />
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-nl.sub-status-pill status="sub.status" />
                            <x-nl.plan-pill plan="sub.plan" />
                        </div>
                        <p class="mt-2 truncate text-sm text-muted" x-text="sub.email"></p>
                        <div class="mt-1"><x-nl.source-pill source="sub.source" /></div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-themed p-3 text-center">
                        <p class="text-lg font-bold text-heading" x-text="$number(sub.opens)"></p>
                        <p class="text-xs text-muted" x-text="$t('subscribers.opens')"></p>
                    </div>
                    <div class="rounded-xl border border-themed p-3 text-center">
                        <p class="text-lg font-bold text-heading" x-text="$number(sub.clicks)"></p>
                        <p class="text-xs text-muted" x-text="$t('subscribers.clicks')"></p>
                    </div>
                    <div class="rounded-xl border border-themed p-3 text-center">
                        <p class="text-lg font-bold text-heading" x-text="sub.lastOpenAt ? $date(sub.lastOpenAt) : '—'"></p>
                        <p class="text-xs text-muted" x-text="$t('subscribers.lastOpen')"></p>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-heading" x-text="$t('subscribers.tags')"></h4>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <template x-if="sub.tags.length === 0">
                            <span class="text-sm text-muted" x-text="$t('subscribers.noTags')"></span>
                        </template>
                        <template x-for="tg in sub.tags" :key="tg">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                <x-icon name="tag" :size="12" :strokeWidth="2.2" />
                                <span x-text="tg"></span>
                            </span>
                        </template>
                    </div>
                    <div class="mt-3 flex gap-2">
                        <input x-model="tag" @keydown.enter.prevent="addTag()" :placeholder="$t('subscribers.newTag')"
                            class="focus-ring min-w-0 flex-1 rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body placeholder:text-muted" />
                        <button type="button" @click="addTag()"
                            class="shrink-0 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                            x-text="$t('common.add')"></button>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-heading" x-text="$t('subscribers.history')"></h4>
                    <ol class="mt-3 space-y-3">
                        <template x-for="(ev, i) in events" :key="i">
                            <li class="flex items-start gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                                    <template x-if="ev.key === 'joined'"><x-icon name="user-plus" :size="14" /></template>
                                    <template x-if="ev.key === 'opened'"><x-icon name="mail-open" :size="14" /></template>
                                    <template x-if="ev.key === 'clicked'"><x-icon name="mouse-pointer" :size="14" /></template>
                                    <template x-if="ev.key === 'canceled'"><x-icon name="user-minus" :size="14" /></template>
                                    <template x-if="ev.key === 'campaign'"><x-icon name="send" :size="14" /></template>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm text-body"
                                        x-text="ev.label ? $t('subscribers.events.campaign', { title: ev.label }) : $t('subscribers.events.' + ev.key)"></p>
                                    <p class="text-xs text-muted" x-text="$datetime(ev.at)"></p>
                                </div>
                            </li>
                        </template>
                    </ol>
                </div>
            </div>
        </template>

        <x-slot:footer>
            <template x-if="sub">
                <div class="flex flex-wrap gap-2">
                    <template x-if="sub.status === 'ativo'">
                        <button type="button" @click="cancelSub()"
                            class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                            <x-icon name="user-minus" :size="16" />
                            <span x-text="$t('subscribers.cancel')"></span>
                        </button>
                    </template>
                    <template x-if="sub.status !== 'ativo'">
                        <button type="button" @click="reactivate()"
                            class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="user-check" :size="16" />
                            <span x-text="$t('subscribers.reactivate')"></span>
                        </button>
                    </template>
                    <button type="button" @click="{{ $close }}"
                        class="inline-flex h-10 items-center rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('common.close')"></button>
                </div>
            </template>
        </x-slot:footer>
    </x-ui.drawer>
</div>
