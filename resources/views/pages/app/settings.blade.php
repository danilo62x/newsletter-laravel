@php($tabs = [
    ['key' => 'profile', 'icon' => 'user'],
    ['key' => 'publication', 'icon' => 'globe'],
    ['key' => 'plans', 'icon' => 'crown'],
    ['key' => 'appearance', 'icon' => 'brush'],
])
@php($control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted')
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <div class="no-scrollbar mb-6 flex gap-1 overflow-x-auto border-b border-themed" role="tablist">
            @foreach ($tabs as $tb)
                <button type="button" role="tab" :aria-selected="tab === '{{ $tb['key'] }}'" @click="tab = '{{ $tb['key'] }}'"
                    class="-mb-px inline-flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium whitespace-nowrap transition"
                    :class="tab === '{{ $tb['key'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:border-gray-300 hover:text-body dark:hover:border-gray-700'">
                    <x-icon name="{{ $tb['icon'] }}" :size="16" />
                    <span x-text="$t('settings.tabs.{{ $tb['key'] }}')"></span>
                </button>
            @endforeach
        </div>

        {{-- Perfil --}}
        <div x-show="tab === 'profile'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <div class="flex items-center gap-4">
                <x-ui.avatar src="author.avatar" name="name" size="xl" />
                <div class="min-w-0">
                    <p class="text-base font-semibold text-heading" x-text="name || $t('common.guest')"></p>
                    <p class="truncate text-sm text-muted" x-text="email"></p>
                </div>
            </div>

            <div class="mt-6 space-y-4">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auth.name')"></span>
                    <input x-model="name" class="{{ $control }}" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auth.email')"></span>
                    <input type="email" x-model="email" class="{{ $control }}" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.role')"></span>
                    <input x-model="role" class="{{ $control }}" />
                </label>
            </div>

            <button type="button" @click="saveProfile()"
                class="mt-6 inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="check" :size="16" />
                <span x-text="$t('common.save')"></span>
            </button>
        </div>

        {{-- Publicação --}}
        <div x-show="tab === 'publication'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <h2 class="text-base font-semibold text-heading" x-text="$t('settings.publicationTitle')"></h2>
            <p class="mt-0.5 text-sm text-muted" x-text="$t('settings.publicationDesc')"></p>

            <div class="mt-6 space-y-4">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.pubName')"></span>
                    <input x-model="pub.name" class="{{ $control }}" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.domain')"></span>
                    <input x-model="pub.domain" class="{{ $control }}" />
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.senderName')"></span>
                        <input x-model="pub.senderName" class="{{ $control }}" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.senderEmail')"></span>
                        <input type="email" x-model="pub.senderEmail" class="{{ $control }}" />
                    </label>
                </div>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.replyTo')"></span>
                    <input type="email" x-model="pub.replyTo" class="{{ $control }}" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.address')"></span>
                    <input x-model="pub.address" class="{{ $control }}" />
                    <span class="mt-1 block text-xs text-muted" x-text="$t('settings.addressHint')"></span>
                </label>

                <div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.doubleOptIn')"></p>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.doubleOptInHint')"></p>
                    </div>
                    <x-ui.switch-toggle checked="doubleOptIn" toggle="doubleOptIn = !doubleOptIn" />
                </div>
                <div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.publicArchive')"></p>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.publicArchiveHint')"></p>
                    </div>
                    <x-ui.switch-toggle checked="showArchive" toggle="showArchive = !showArchive" />
                </div>
            </div>

            <button type="button" @click="savePublication()"
                class="mt-6 inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="check" :size="16" />
                <span x-text="$t('common.save')"></span>
            </button>
        </div>

        {{-- Planos pagos --}}
        <div x-show="tab === 'plans'" x-cloak class="max-w-4xl">
            <div class="grid gap-6 lg:grid-cols-3">
                <template x-for="p in plans" :key="p.id">
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('plans.' + p.id + '.name')"></h2>
                            <template x-if="p.featured">
                                <span class="rounded-full bg-brand-500 px-2.5 py-0.5 text-[11px] font-semibold text-white"
                                    x-text="$t('subscribePage.popular')"></span>
                            </template>
                        </div>
                        <p class="mt-3 text-title-sm font-bold text-heading"
                            x-text="p.price === 0 ? $t('subscribePage.free') : $currency(p.price)"></p>
                        <p class="text-xs text-muted"
                            x-text="p.period ? $t('subscribePage.period.' + p.period) : $t('settings.noCharge')"></p>
                        <div class="mt-5 border-t border-themed pt-4">
                            <p class="text-sm text-muted" x-text="$t('settings.currentSubscribers')"></p>
                            <p class="mt-1 text-lg font-bold text-heading"
                                x-text="window.nlHelpers.countByPlan($store.nl.subscribers, p.id)"></p>
                        </div>
                    </div>
                </template>
            </div>

            <div class="surface-card mt-6 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('settings.payoutTitle')"></h2>
                <p class="mt-0.5 text-sm text-muted" x-text="$t('settings.payoutDesc')"></p>
                <div class="mt-4 flex flex-wrap items-center gap-3 rounded-xl border border-themed p-4">
                    <x-icon name="credit-card" :size="20" class="text-brand-500" />
                    <span class="min-w-0 flex-1 text-sm text-body" x-text="$t('settings.payoutAccount')"></span>
                    <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500"
                        x-text="$t('settings.payoutConnected')"></span>
                </div>
            </div>
        </div>

        {{-- Aparência --}}
        <div x-show="tab === 'appearance'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-5 shadow-theme-sm md:p-6">
            <h2 class="text-base font-semibold text-heading" x-text="$t('settings.appearanceTitle')"></h2>

            <div class="mt-5 flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-heading" x-text="$t('settings.darkMode')"></p>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.darkModeHint')"></p>
                </div>
                <x-ui.switch-toggle checked="$store.ui.darkMode" toggle="$store.ui.toggleDarkMode()" />
            </div>

            <div class="mt-4">
                <span class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.language')"></span>
                <div class="flex flex-wrap gap-2">
                    <template x-for="lang in $store.ui.languages" :key="lang.code">
                        <button type="button" @click="$store.ui.setLang(lang.code)"
                            class="inline-flex h-10 items-center gap-2 rounded-lg px-4 text-sm font-medium transition"
                            :class="$store.ui.lang === lang.code ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                            <span aria-hidden x-text="lang.flag"></span>
                            <span x-text="lang.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="mt-6 space-y-3 border-t border-themed pt-5">
                <button type="button" @click="$store.ui.openCookieBanner()"
                    class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="cookie" :size="16" />
                    <span x-text="$t('settings.cookiePrefs')"></span>
                </button>
                <div>
                    <button type="button" @click="resetData()"
                        class="inline-flex h-10 items-center gap-2 rounded-lg border border-error-200 px-4 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/40 dark:hover:bg-error-500/10">
                        <x-icon name="refresh-cw" :size="16" />
                        <span x-text="$t('settings.resetData')"></span>
                    </button>
                    <p class="mt-1.5 text-xs text-muted" x-text="$t('settings.resetDataHint')"></p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 'profile',
                    name: '',
                    email: '',
                    role: '',
                    pub: {},
                    doubleOptIn: true,
                    showArchive: true,

                    init() {
                        const user = this.$store.auth.user;
                        this.name = user?.name ?? '';
                        this.email = user?.email ?? '';
                        this.role = user?.role ?? '';
                        this.pub = { ...this.$store.nl.publication };
                    },
                    get author() {
                        return window.NL.author || {};
                    },
                    get plans() {
                        return window.NL.plans || [];
                    },
                    saveProfile() {
                        this.$store.auth.updateProfile({ name: this.name, email: this.email, role: this.role });
                        this.$store.ui.notifySuccess(this.$t('settings.profileSaved'));
                    },
                    savePublication() {
                        this.$store.nl.updatePublication(this.pub);
                        this.$store.ui.notifySuccess(this.$t('settings.publicationSaved'));
                    },
                    resetData() {
                        this.$store.nl.reset();
                        this.pub = { ...this.$store.nl.publication };
                        this.$store.ui.notifySuccess(this.$t('settings.dataReset'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
