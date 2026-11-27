@props(['pageTitle' => null])
<!DOCTYPE html>
<html lang="pt-BR" :class="{ 'dark': $store.ui.darkMode }" x-data>
<head>
    @include('layouts.partials-head')
</head>
<body>
    <div class="overflow-x-hidden">{{ $slot }}</div>
    <x-ui.toast-stack />
    @stack('scripts')
</body>
</html>
