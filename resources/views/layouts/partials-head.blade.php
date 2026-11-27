{{-- Conteúdo compartilhado do <head> + bootstrap de window.NL para todos os layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' · ' : '' }}Boletim — Newsletter & E-mail marketing</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Dados fictícios canônicos compartilhados com as stores do Alpine
    // (espelham newsletter/react src/data + stores).
    window.NL = {
        campaigns: @json(\App\Support\NlData::campaigns()),
        subscribers: @json(\App\Support\NlData::subscribers()),
        segments: @json(\App\Support\NlData::segments()),
        automations: @json(\App\Support\NlData::automations()),
        publication: @json(\App\Support\NlData::publication()),
        plans: @json(\App\Support\NlData::plans()),
        author: @json(\App\Support\NlData::author()),
        testimonials: @json(\App\Support\NlData::testimonials()),
        timeline: @json(\App\Support\NlData::timeline()),
        user: @json(session('user')),
    };
</script>
@stack('head')
