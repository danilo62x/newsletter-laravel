@php($tabs = [
    ['key' => 'content', 'icon' => 'file-text'],
    ['key' => 'recipients', 'icon' => 'users'],
    ['key' => 'subject', 'icon' => 'type'],
    ['key' => 'schedule', 'icon' => 'calendar'],
])
@php($modes = [
    ['key' => 'agora', 'icon' => 'send'],
    ['key' => 'agendar', 'icon' => 'clock'],
    ['key' => 'recorrente', 'icon' => 'repeat'],
])
@php($recurrences = ['semanal', 'quinzenal', 'mensal'])
@php($control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted')
@php($crumbs = [
    ['labelKey' => 'appNav.campaigns', 'href' => route('app.campaigns'), 'icon' => 'send'],
    ['labelExpr' => '$store.editor.draft.title || $t(' . "'editor.newTitle'" . ')'],
])
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="campaignEditorPage(@js($campaignId), @js($isNew))">
        <x-app.page-header titleText="$store.editor.draft.title || $t('editor.newTitle')" subtitle="editor.subtitle"
            :crumbs="$crumbs">
            <x-slot:action>
                <div class="flex flex-wrap items-center gap-2">
                    <template x-if="existing">
                        <span><x-nl.campaign-pill campaign="existing" /></span>
                    </template>
                    <button type="button" @click="handleSave()"
                        class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="check" :size="16" />
                        <span x-text="$t('common.save')"></span>
                    </button>
                    <button type="button" @click="handleSend()"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="send" :size="16" />
                        <span x-text="$t('editor.sendNow')"></span>
                    </button>
                </div>
            </x-slot:action>
        </x-app.page-header>

        <template x-if="$store.editor.dirty">
            <p class="mb-4 flex items-center gap-2 rounded-lg bg-warning-50 px-4 py-2.5 text-xs text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">
                <x-icon name="alert-circle" :size="14" />
                <span x-text="$t('editor.unsaved')"></span>
            </p>
        </template>

        {{-- Abas --}}
        <div class="no-scrollbar mb-6 flex gap-1 overflow-x-auto border-b border-themed" role="tablist">
            @foreach ($tabs as $tb)
                <button type="button" role="tab" :aria-selected="tab === '{{ $tb['key'] }}'" @click="tab = '{{ $tb['key'] }}'"
                    class="-mb-px inline-flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium whitespace-nowrap transition"
                    :class="tab === '{{ $tb['key'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:border-gray-300 hover:text-body dark:hover:border-gray-700'">
                    <x-icon name="{{ $tb['icon'] }}" :size="16" />
                    <span x-text="$t('editor.tabs.{{ $tb['key'] }}')"></span>
                </button>
            @endforeach
        </div>

        {{-- Conteúdo --}}
        <div x-show="tab === 'content'" x-cloak class="grid gap-6 xl:grid-cols-2">
            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <div class="space-y-4">
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('editor.titleLabel')"></span>
                        <input :value="$store.editor.draft.title" @input="$store.editor.patch({ title: $event.target.value })"
                            :placeholder="$t('editor.titlePlaceholder')" class="{{ $control }}" />
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('editor.series')"></span>
                            <select :value="$store.editor.draft.series ?? ''"
                                @change="$store.editor.patch({ series: $event.target.value || null })" class="{{ $control }}">
                                <option value="" x-text="$t('editor.noSeries')"></option>
                                <template x-for="s in seriesList" :key="s">
                                    <option :value="s" x-text="s"></option>
                                </template>
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('editor.tags')"></span>
                            <input :value="$store.editor.draft.tags.join(', ')"
                                @input="$store.editor.patch({ tags: $event.target.value.split(',').map((s) => s.trim()).filter(Boolean) })"
                                :placeholder="$t('editor.tagsPlaceholder')" class="{{ $control }}" />
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-themed py-3 text-xs text-muted">
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="clock" :size="13" />
                        <span x-text="$t('common.readingMinutes', { count: minutes })"></span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="type" :size="13" />
                        <span x-text="$t('editor.words', { count: words })"></span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="layers" :size="13" />
                        <span x-text="$t('editor.blockCount', { count: $store.editor.draft.blocks.length })"></span>
                    </span>
                </div>

                <div class="mt-6"><x-nl.block-editor /></div>
            </div>

            <div class="min-w-0">
                <div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6">
                    <h2 class="mb-4 text-base font-semibold text-heading" x-text="$t('editor.preview.title')"></h2>
                    <x-nl.device-preview
                        subject="$store.editor.draft.subject || $store.editor.draft.title"
                        preheader="$store.editor.draft.preheader"
                        senderName="$store.nl.publication.senderName"
                        senderEmail="$store.nl.publication.senderEmail">
                        <x-nl.campaign-body blocks="$store.editor.draft.blocks" :compact="true" />
                    </x-nl.device-preview>
                </div>
            </div>
        </div>

        {{-- Destinatários --}}
        <div x-show="tab === 'recipients'" x-cloak class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6 lg:col-span-2">
                <h2 class="text-base font-semibold text-heading" x-text="$t('editor.recipients.title')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('editor.recipients.desc')"></p>

                <div class="mt-5 space-y-3">
                    <button type="button" @click="$store.editor.patch({ segmentId: null })"
                        class="flex w-full items-center gap-3 rounded-xl border p-4 text-left transition"
                        :class="$store.editor.draft.segmentId === null ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-500/10' : 'border-themed'">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="users" :size="18" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-medium text-heading" x-text="$t('campaigns.allSubscribers')"></span>
                            <span class="block text-xs text-muted" x-text="$t('editor.recipients.allDesc')"></span>
                        </span>
                        <span class="shrink-0 text-sm font-semibold text-heading" x-text="$number(activeCount)"></span>
                    </button>

                    <template x-for="segment in $store.nl.segments" :key="segment.id">
                        <button type="button" @click="$store.editor.patch({ segmentId: segment.id })"
                            class="flex w-full items-center gap-3 rounded-xl border p-4 text-left transition"
                            :class="$store.editor.draft.segmentId === segment.id ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-500/10' : 'border-themed'">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-white"
                                :style="`background-color: ${segment.color}`">
                                <x-icon name="filter" :size="18" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-medium text-heading" x-text="segment.name"></span>
                                <span class="block text-xs text-muted"
                                    x-text="$t('segments.conditionCount', { count: segment.conditions.length })"></span>
                            </span>
                            <span class="shrink-0 text-sm font-semibold text-heading" x-text="$number(countOf(segment))"></span>
                        </button>
                    </template>
                </div>

                <a href="{{ route('app.segments') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-brand-500">
                    <x-icon name="plus" :size="15" />
                    <span x-text="$t('editor.recipients.manage')"></span>
                </a>
            </div>

            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('editor.recipients.estimate')"></h2>
                <p class="mt-4 text-title-md font-bold text-brand-500" x-text="$number(recipients.length)"></p>
                <p class="text-sm text-muted" x-text="$t('editor.recipients.people')"></p>

                <div class="mt-5 flex flex-wrap gap-1.5">
                    <template x-for="s in recipients.slice(0, 10)" :key="s.id">
                        <span><x-ui.avatar src="s.avatar" name="s.name" size="xs" /></span>
                    </template>
                    <template x-if="recipients.length > 10">
                        <span class="flex h-7 items-center rounded-full bg-gray-100 px-2 text-[10px] font-semibold text-gray-600 dark:bg-gray-800 dark:text-gray-300"
                            x-text="'+' + (recipients.length - 10)"></span>
                    </template>
                </div>

                <template x-if="recipients.length === 0">
                    <p class="mt-5 rounded-lg bg-warning-50 px-3 py-2 text-xs text-warning-700 dark:bg-warning-500/15 dark:text-warning-500"
                        x-text="$t('editor.recipients.empty')"></p>
                </template>
            </div>
        </div>

        {{-- Assunto e teste A/B --}}
        <div x-show="tab === 'subject'" x-cloak class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card min-w-0 space-y-5 rounded-2xl border p-5 shadow-theme-sm md:p-6 lg:col-span-2">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('editor.subject.label')"></span>
                    <input :value="$store.editor.draft.subject" @input="$store.editor.patch({ subject: $event.target.value })"
                        :placeholder="$t('editor.subject.placeholder')" maxlength="120" class="{{ $control }}" />
                    <span class="mt-1 block text-xs text-muted"
                        x-text="$t('editor.subject.counter', { count: $store.editor.draft.subject.length })"></span>
                </label>

                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('editor.preheader.label')"></span>
                    <input :value="$store.editor.draft.preheader" @input="$store.editor.patch({ preheader: $event.target.value })"
                        :placeholder="$t('editor.preheader.placeholder')" maxlength="160" class="{{ $control }}" />
                    <span class="mt-1 block text-xs text-muted" x-text="$t('editor.preheader.hint')"></span>
                </label>

                <div class="rounded-xl border border-themed p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="flex items-center gap-2 text-sm font-medium text-heading">
                                <x-icon name="split" :size="16" class="text-brand-500" />
                                <span x-text="$t('editor.ab.title')"></span>
                            </p>
                            <p class="mt-0.5 text-xs text-muted" x-text="$t('editor.ab.desc')"></p>
                        </div>
                        <x-ui.switch-toggle checked="$store.editor.draft.abEnabled"
                            toggle="$store.editor.toggleAb(!$store.editor.draft.abEnabled)" />
                    </div>

                    <template x-if="$store.editor.draft.abEnabled">
                        <div class="mt-4 space-y-3">
                            <div class="rounded-lg border border-themed p-3">
                                <span class="text-[11px] font-bold text-muted">A</span>
                                <p class="mt-1 text-sm text-body"
                                    x-text="$store.editor.draft.subject || $t('editor.preview.noSubject')"></p>
                            </div>
                            <label class="block">
                                <span class="mb-1.5 block text-[11px] font-bold text-muted">B</span>
                                <input :value="$store.editor.draft.subjectB"
                                    @input="$store.editor.patch({ subjectB: $event.target.value })"
                                    :placeholder="$t('editor.ab.placeholder')" maxlength="120" class="{{ $control }}" />
                            </label>
                            <p class="text-xs text-muted" x-text="$t('editor.ab.hint')"></p>
                        </div>
                    </template>
                </div>

                <template x-if="existing && existing.subjectB && existing.status === 'enviada'">
                    <div>
                        <h3 class="mb-3 text-sm font-semibold text-heading" x-text="$t('editor.ab.results')"></h3>
                        <x-nl.ab-test-compare campaign="existing" />
                    </div>
                </template>
            </div>

            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('editor.subject.inbox')"></h2>
                <p class="mt-1 text-xs text-muted" x-text="$t('editor.subject.inboxHint')"></p>
                <div class="mt-4 space-y-3">
                    <template x-for="(sj, i) in inboxSubjects" :key="i">
                        <div class="rounded-xl border border-themed p-3">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-500 text-[11px] font-bold text-white"
                                    x-text="($store.nl.publication.senderName || '?').charAt(0)"></span>
                                <span class="min-w-0 flex-1 truncate text-xs font-medium text-heading"
                                    x-text="$store.nl.publication.senderName"></span>
                                <template x-if="$store.editor.draft.abEnabled">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                        x-text="i === 0 ? 'A' : 'B'"></span>
                                </template>
                            </div>
                            <p class="mt-2 truncate text-sm font-semibold text-heading"
                                x-text="sj || $t('editor.preview.noSubject')"></p>
                            <p class="truncate text-xs text-muted" x-text="$store.editor.draft.preheader"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Agendar --}}
        <div x-show="tab === 'schedule'" x-cloak class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6 lg:col-span-2">
                <h2 class="text-base font-semibold text-heading" x-text="$t('editor.schedule.title')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('editor.schedule.desc')"></p>

                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                    @foreach ($modes as $mode)
                        <button type="button" @click="$store.editor.patch({ scheduleMode: '{{ $mode['key'] }}' })"
                            class="rounded-xl border p-4 text-left transition"
                            :class="$store.editor.draft.scheduleMode === '{{ $mode['key'] }}' ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-500/10' : 'border-themed hover:border-brand-300'">
                            <x-icon name="{{ $mode['icon'] }}" :size="18" class="text-brand-500" />
                            <p class="mt-2 text-sm font-medium text-heading" x-text="$t('editor.schedule.modes.{{ $mode['key'] }}')"></p>
                            <p class="mt-0.5 text-xs text-muted" x-text="$t('editor.schedule.modeHints.{{ $mode['key'] }}')"></p>
                        </button>
                    @endforeach
                </div>

                <template x-if="$store.editor.draft.scheduleMode !== 'agora'">
                    <label class="mt-5 block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('editor.schedule.when')"></span>
                        <input type="datetime-local" :value="$store.editor.draft.scheduledAt"
                            @input="$store.editor.patch({ scheduledAt: $event.target.value })" class="{{ $control }}" />
                    </label>
                </template>

                <template x-if="$store.editor.draft.scheduleMode === 'recorrente'">
                    <div class="mt-4">
                        <span class="mb-2 block text-sm font-medium text-heading" x-text="$t('editor.schedule.repeat')"></span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($recurrences as $r)
                                <button type="button" @click="$store.editor.patch({ recurrence: '{{ $r }}' })"
                                    class="inline-flex h-10 items-center rounded-lg px-4 text-sm font-medium transition"
                                    :class="$store.editor.draft.recurrence === '{{ $r }}' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                                    x-text="$t('editor.schedule.recurrences.{{ $r }}')"></button>
                            @endforeach
                        </div>
                    </div>
                </template>

                <div class="mt-6 flex flex-wrap gap-3 border-t border-themed pt-5">
                    <template x-if="$store.editor.draft.scheduleMode === 'agora'">
                        <button type="button" @click="handleSend()"
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="send" :size="16" />
                            <span x-text="$t('editor.sendTo', { count: recipients.length })"></span>
                        </button>
                    </template>
                    <template x-if="$store.editor.draft.scheduleMode !== 'agora'">
                        <button type="button" @click="handleSchedule()"
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="clock" :size="16" />
                            <span x-text="$t('editor.scheduleCta')"></span>
                        </button>
                    </template>
                    <button type="button" @click="handleSave()"
                        class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('editor.saveDraft')"></button>
                </div>
            </div>

            <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('editor.checklist.title')"></h2>
                <ul class="mt-4 space-y-3">
                    <template x-for="item in checklist" :key="item.key">
                        <li class="flex items-start gap-2.5">
                            <template x-if="item.ok"><x-icon name="check-circle" :size="16" class="mt-0.5 shrink-0 text-success-500" /></template>
                            <template x-if="!item.ok"><x-icon name="alert-circle" :size="16" class="mt-0.5 shrink-0 text-warning-500" /></template>
                            <span class="text-sm" :class="item.ok ? 'text-body' : 'text-muted'"
                                x-text="$t('editor.checklist.' + item.key)"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function campaignEditorPage(campaignId, isNew) {
                return {
                    tab: 'content',
                    campaignId,
                    isNew,

                    init() {
                        // Recarregar a cada troca de rota é o que mantém o rascunho colado
                        // na campanha (mesma regra do useEffect do gêmeo React).
                        if (this.isNew) {
                            this.$store.editor.startNew();
                            return;
                        }
                        const campaign = this.$store.nl.campaignById(this.campaignId);
                        if (campaign) this.$store.editor.loadFrom(campaign);
                    },
                    get existing() {
                        return this.campaignId === null ? null : this.$store.nl.campaignById(this.campaignId) ?? null;
                    },
                    get seriesList() {
                        return window.nlHelpers.allSeries(this.$store.nl.campaigns);
                    },
                    get activeCount() {
                        return window.nlHelpers.activeSubscribers(this.$store.nl.subscribers).length;
                    },
                    countOf(segment) {
                        return window.nlHelpers.segmentMembers(
                            window.nlHelpers.activeSubscribers(this.$store.nl.subscribers),
                            segment.conditions
                        ).length;
                    },
                    /** Contagem de destinatários: filtro de verdade sobre a lista ativa. */
                    get recipients() {
                        const active = window.nlHelpers.activeSubscribers(this.$store.nl.subscribers);
                        const segment = this.$store.nl.segments.find((s) => s.id === this.$store.editor.draft.segmentId);
                        return segment ? window.nlHelpers.segmentMembers(active, segment.conditions) : active;
                    },
                    get minutes() {
                        return window.nlHelpers.readingMinutes(this.$store.editor.draft.blocks);
                    },
                    get words() {
                        return window.nlHelpers.blockWords(this.$store.editor.draft.blocks);
                    },
                    get inboxSubjects() {
                        const draft = this.$store.editor.draft;
                        return draft.abEnabled && draft.subjectB ? [draft.subject, draft.subjectB] : [draft.subject];
                    },
                    get checklist() {
                        const draft = this.$store.editor.draft;
                        return [
                            { key: 'subject', ok: draft.subject.trim().length > 0 },
                            { key: 'preheader', ok: draft.preheader.trim().length > 0 },
                            { key: 'body', ok: window.nlHelpers.blockWords(draft.blocks) > 20 },
                            { key: 'recipients', ok: this.recipients.length > 0 },
                        ];
                    },

                    persist(status) {
                        const draft = this.$store.editor.draft;
                        const payload = {
                            title: draft.title.trim() || this.$t('editor.untitled'),
                            subject: draft.subject.trim() || draft.title.trim() || this.$t('editor.untitled'),
                            preheader: draft.preheader,
                            subjectB: draft.abEnabled && draft.subjectB.trim() ? draft.subjectB.trim() : null,
                            blocks: JSON.parse(JSON.stringify(draft.blocks)),
                            segmentId: draft.segmentId,
                            series: draft.series,
                            tags: [...draft.tags],
                            status: status ?? draft.status,
                            scheduledAt: status === 'agendada' ? window.nlHelpers.fromLocalInput(draft.scheduledAt) : null,
                        };

                        if (draft.id === null) {
                            const created = this.$store.nl.addCampaign(payload);
                            this.$store.editor.patch({ id: created.id, slug: created.slug });
                            this.$store.editor.markClean();
                            this.campaignId = created.id;
                            window.history.replaceState({}, '', '/app/campanhas/' + created.id);
                            return created.id;
                        }
                        this.$store.nl.updateCampaign(draft.id, payload);
                        this.$store.editor.markClean();
                        return draft.id;
                    },
                    handleSave() {
                        this.persist();
                        this.$store.ui.notifySuccess(this.$t('editor.saved'));
                    },
                    handleSchedule() {
                        const id = this.persist('agendada');
                        this.$store.nl.scheduleCampaign(id, window.nlHelpers.fromLocalInput(this.$store.editor.draft.scheduledAt));
                        this.$store.ui.notifySuccess(this.$t('editor.scheduled'));
                    },
                    handleSend() {
                        if (this.recipients.length === 0) {
                            this.$store.ui.notifyError(this.$t('editor.noRecipients'));
                            return;
                        }
                        const id = this.persist();
                        const total = this.$store.nl.sendCampaign(id);
                        this.$store.ui.notifySuccess(this.$t('editor.sent', { count: total }));
                        window.location.href = '{{ route('app.campaigns') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
