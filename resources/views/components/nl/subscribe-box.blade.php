@props([
    'variant' => 'card',
    'plan' => 'gratis',
])
{{-- Caixa de assinatura pública de verdade (espelha SubscribeBox.tsx): valida o
     e-mail, grava no store e avisa quando o endereço já está na lista. --}}
@php($hero = $variant === 'hero')
<div x-data="{
        email: '',
        state: 'idle',
        submit() {
            const result = this.$store.nl.subscribe(this.email, undefined, '{{ $plan }}');
            if (result === 'ok') {
                this.state = 'ok';
                this.$store.ui.notifySuccess(this.$t('subscribe.success', { email: this.email }));
                this.email = '';
                return;
            }
            this.state = result;
        },
    }" class="w-full">

    <template x-if="state === 'ok'">
        <div class="flex items-start gap-3 rounded-xl border p-4 {{ $hero ? 'border-white/30 bg-white/10 text-white' : 'border-success-200 bg-success-50 dark:border-success-500/30 dark:bg-success-500/10' }}">
            <x-icon name="check-circle" :size="20" class="mt-0.5 {{ $hero ? 'text-white' : 'text-success-600' }}" />
            <div class="min-w-0">
                <p class="text-sm font-semibold {{ $hero ? 'text-white' : 'text-heading' }}" x-text="$t('subscribe.doneTitle')"></p>
                <p class="mt-0.5 text-xs {{ $hero ? 'text-white/80' : 'text-muted' }}" x-text="$t('subscribe.doneDesc')"></p>
                <button type="button" @click="state = 'idle'"
                    class="mt-2 text-xs font-medium underline {{ $hero ? 'text-white' : 'text-brand-500' }}"
                    x-text="$t('subscribe.another')"></button>
            </div>
        </div>
    </template>

    <template x-if="state !== 'ok'">
        <form @submit.prevent="submit()" novalidate class="w-full">
            <div class="flex w-full flex-col gap-2 sm:flex-row">
                <label for="subscribe-email-{{ $variant }}-{{ $plan }}" class="sr-only" x-text="$t('subscribe.emailLabel')"></label>
                <input id="subscribe-email-{{ $variant }}-{{ $plan }}" type="email" x-model="email"
                    @input="if (state !== 'idle') state = 'idle'"
                    :placeholder="$t('subscribe.placeholder')"
                    class="min-w-0 flex-1 {{ $hero
                        ? 'h-12 w-full rounded-lg border border-white/30 bg-white/15 px-4 text-sm text-white placeholder:text-white/70 focus:outline-none'
                        : 'h-12 w-full rounded-lg border border-themed bg-transparent px-4 text-sm text-body placeholder:text-muted focus-ring' }}" />
                <button type="submit"
                    class="{{ $hero
                        ? 'flex h-12 shrink-0 items-center justify-center gap-2 rounded-lg bg-white px-5 text-sm font-semibold text-brand-600 transition hover:bg-brand-50'
                        : 'flex h-12 shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-semibold text-white transition hover:bg-brand-600' }}">
                    <x-icon name="send" :size="16" />
                    <span x-text="$t('subscribe.cta')">Assinar</span>
                </button>
            </div>

            <template x-if="state === 'invalido'">
                <p class="mt-2 flex items-center gap-1.5 text-xs {{ $hero ? 'text-white' : 'text-error-500' }}">
                    <x-icon name="alert-circle" :size="14" />
                    <span x-text="$t('subscribe.invalid')"></span>
                </p>
            </template>
            <template x-if="state === 'duplicado'">
                <p class="mt-2 flex items-center gap-1.5 text-xs {{ $hero ? 'text-white' : 'text-warning-600' }}">
                    <x-icon name="info" :size="14" />
                    <span x-text="$t('subscribe.duplicate')"></span>
                </p>
            </template>
            <template x-if="state === 'idle'">
                <p class="mt-2 text-xs {{ $hero ? 'text-white/70' : 'text-muted' }}" x-text="$t('subscribe.hint')"></p>
            </template>
        </form>
    </template>
</div>
