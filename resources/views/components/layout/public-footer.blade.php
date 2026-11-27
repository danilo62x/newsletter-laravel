<footer class="surface-card border-t border-themed"
    x-data="{ get issues() { return window.nlHelpers.publishedCampaigns(this.$store.nl.campaigns).length } }">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 lg:flex-row">
            <div class="max-w-sm min-w-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="send" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')">Boletim</span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('footer.tagline', { count: issues })"></p>
                <p class="mt-3 text-xs text-muted" x-text="$store.nl.publication.address"></p>
            </div>
            <div class="flex flex-wrap gap-x-10 gap-y-2 text-sm">
                <a href="{{ route('home') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.home" x-text="$t('nav.home')"></a>
                <a href="{{ route('archive') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.archive" x-text="$t('nav.archive')"></a>
                <a href="{{ route('subscribe') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.subscribe" x-text="$t('nav.subscribe')"></a>
                <a href="{{ route('about') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.about" x-text="$t('nav.about')"></a>
                <a href="{{ route('login') }}" class="text-muted transition hover:text-brand-600" data-i18n="nav.login" x-text="$t('nav.login')"></a>
            </div>
        </div>
        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted">© {{ date('Y') }} <span x-text="$t('brand')">Boletim</span>. <span data-i18n="footer.rights" x-text="$t('footer.rights')"></span></p>
            <div class="flex items-center gap-3">
                @foreach (['twitter', 'linkedin', 'at-sign'] as $icon)
                    <a href="#" aria-label="{{ $icon }}"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                        <x-icon name="{{ $icon }}" :size="16" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
