@php($features = [
    'gratis' => ['weekly', 'archive', 'reply'],
    'mensal' => ['everything', 'extra', 'earlyAccess', 'community'],
    'anual' => ['everything', 'extra', 'earlyAccess', 'community', 'discount'],
])
@php($topics = ['escrita', 'metricas', 'dinheiro', 'tecnico', 'bastidores'])
@php($frequencies = ['toda', 'resumo', 'mensal'])
@php($control = 'focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body placeholder:text-muted')
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8" x-data="{
            plan: 'mensal',
            email: '',
            name: '',
            frequency: 'toda',
            topics: ['escrita', 'metricas'],
            digest: true,
            state: 'idle',
            get plans() { return window.NL.plans || [] },
            toggleTopic(topic) {
                this.topics = this.topics.includes(topic)
                    ? this.topics.filter((x) => x !== topic)
                    : [...this.topics, topic];
            },
            submit() {
                const result = this.$store.nl.subscribe(this.email, this.name, this.plan);
                this.state = result;
                if (result === 'ok') {
                    this.$store.ui.notifySuccess(this.$t('subscribe.success', { email: this.email }));
                    this.email = '';
                    this.name = '';
                }
            },
        }">
        <header class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('subscribePage.title')">Assinar o Boletim</h1>
            <p class="mt-3 text-sm text-muted" x-text="$t('subscribePage.subtitle')"></p>
        </header>

        {{-- Planos --}}
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <template x-for="p in plans" :key="p.id">
                <button type="button" @click="plan = p.id" :aria-pressed="plan === p.id"
                    class="surface-card relative flex flex-col rounded-2xl border p-6 text-left transition"
                    :class="plan === p.id ? 'border-brand-500 shadow-theme-lg' : 'shadow-theme-sm hover:border-brand-300'">
                    <template x-if="p.featured">
                        <span class="absolute -top-3 right-5 rounded-full bg-brand-500 px-3 py-1 text-[11px] font-semibold text-white"
                            x-text="$t('subscribePage.popular')"></span>
                    </template>
                    <span class="flex items-center justify-between gap-3">
                        <span class="text-lg font-bold text-heading" x-text="$t('plans.' + p.id + '.name')"></span>
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border"
                            :class="plan === p.id ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed'">
                            <template x-if="plan === p.id"><x-icon name="check" :size="12" :strokeWidth="3" /></template>
                        </span>
                    </span>
                    <span class="mt-2 block text-sm text-muted" x-text="$t('plans.' + p.id + '.desc')"></span>
                    <span class="mt-5 block text-title-sm font-bold text-heading">
                        <template x-if="p.price === 0"><span x-text="$t('subscribePage.free')"></span></template>
                        <template x-if="p.price !== 0">
                            <span>
                                <span x-text="$currency(p.price)"></span>
                                <span class="text-sm font-normal text-muted" x-text="' /' + $t('subscribePage.period.' + p.period)"></span>
                            </span>
                        </template>
                    </span>
                    <span class="mt-5 block space-y-2">
                        @foreach ($features as $planId => $list)
                            @foreach ($list as $f)
                                <span class="flex items-start gap-2 text-sm text-body" x-show="p.id === '{{ $planId }}'">
                                    <x-icon name="check" :size="16" class="mt-0.5 shrink-0 text-success-500" />
                                    <span x-text="$t('subscribePage.features.{{ $f }}')"></span>
                                </span>
                            @endforeach
                        @endforeach
                    </span>
                </button>
            </template>
        </div>

        {{-- Preferências --}}
        <form @submit.prevent="submit()" novalidate class="surface-card mt-10 rounded-2xl border p-6 shadow-theme-sm md:p-8">
            <div class="grid gap-8 lg:grid-cols-2">
                <div class="min-w-0 space-y-5">
                    <h2 class="text-lg font-bold text-heading" x-text="$t('subscribePage.yourData')"></h2>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('subscribe.nameLabel')"></span>
                        <input x-model="name" :placeholder="$t('subscribe.namePlaceholder')" class="{{ $control }}" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('subscribe.emailLabel')"></span>
                        <input type="email" x-model="email" @input="if (state !== 'idle') state = 'idle'"
                            :placeholder="$t('subscribe.placeholder')" class="{{ $control }}" />
                    </label>

                    <div>
                        <span class="mb-2 block text-sm font-medium text-heading" x-text="$t('subscribePage.frequency')"></span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($frequencies as $f)
                                <button type="button" @click="frequency = '{{ $f }}'"
                                    class="inline-flex h-10 items-center rounded-lg px-4 text-sm font-medium transition"
                                    :class="frequency === '{{ $f }}' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                                    x-text="$t('subscribePage.frequencies.{{ $f }}')"></button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="min-w-0 space-y-5">
                    <h2 class="text-lg font-bold text-heading" x-text="$t('subscribePage.topics')"></h2>
                    <p class="text-sm text-muted" x-text="$t('subscribePage.topicsHint')"></p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($topics as $topic)
                            <button type="button" @click="toggleTopic('{{ $topic }}')"
                                class="inline-flex h-9 items-center gap-1.5 rounded-full px-3.5 text-sm font-medium transition"
                                :class="topics.includes('{{ $topic }}') ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'border border-themed text-muted hover:text-body'">
                                <template x-if="topics.includes('{{ $topic }}')"><x-icon name="check" :size="13" /></template>
                                <span x-text="$t('topics.{{ $topic }}')"></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-heading" x-text="$t('subscribePage.digestTitle')"></p>
                            <p class="mt-0.5 text-xs text-muted" x-text="$t('subscribePage.digestDesc')"></p>
                        </div>
                        <x-ui.switch-toggle checked="digest" toggle="digest = !digest" />
                    </div>
                </div>
            </div>

            <template x-if="state === 'invalido'">
                <p class="mt-6 flex items-center gap-2 rounded-lg bg-error-50 px-4 py-3 text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">
                    <x-icon name="alert-circle" :size="16" />
                    <span x-text="$t('subscribe.invalid')"></span>
                </p>
            </template>
            <template x-if="state === 'duplicado'">
                <p class="mt-6 flex items-center gap-2 rounded-lg bg-warning-50 px-4 py-3 text-sm text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">
                    <x-icon name="info" :size="16" />
                    <span x-text="$t('subscribe.duplicate')"></span>
                </p>
            </template>
            <template x-if="state === 'ok'">
                <p class="mt-6 flex items-center gap-2 rounded-lg bg-success-50 px-4 py-3 text-sm text-success-700 dark:bg-success-500/15 dark:text-success-500">
                    <x-icon name="check-circle" :size="16" />
                    <span x-text="$t('subscribePage.confirmed', { plan: $t('plans.' + plan + '.name') })"></span>
                </p>
            </template>

            <div class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
                <p class="text-xs text-muted" x-text="$t('subscribePage.legal')"></p>
                <button type="submit"
                    class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 px-8 text-sm font-semibold text-white transition hover:bg-brand-600 sm:w-auto">
                    <x-icon name="send" :size="16" />
                    <span x-text="plan === 'gratis' ? $t('subscribePage.submitFree') : $t('subscribePage.submitPaid')"></span>
                </button>
            </div>
        </form>
    </div>
</x-layout.public>
