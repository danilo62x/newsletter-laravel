@props([
    'options' => '({})',
    'height' => 300,
])
{{-- Embrulho do ApexCharts com os tokens do tema (espelha ui/ApexChart.tsx).
     `$options` é uma expressão Alpine que devolve { series, ...opções }.
     O gráfico é refeito quando o tema ou o idioma mudam. --}}
<div x-data="{
        chart: null,
        base() {
            const dark = this.$store.ui.darkMode;
            const fg = dark ? '#98a2b3' : '#667085';
            const grid = dark ? '#1f2937' : '#e4e7ec';
            return {
                chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false }, height: {{ $height }} },
                colors: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec'],
                grid: { borderColor: grid, strokeDashArray: 4 },
                tooltip: { theme: dark ? 'dark' : 'light' },
                legend: { labels: { colors: fg } },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
            };
        },
        build() {
            if (typeof ApexCharts === 'undefined') return;
            const base = this.base();
            const opts = {{ $options }};
            const merged = {
                ...base,
                ...opts,
                chart: { ...base.chart, ...(opts.chart || {}) },
                grid: { ...base.grid, ...(opts.grid || {}) },
                tooltip: { ...base.tooltip, ...(opts.tooltip || {}) },
                legend: { ...base.legend, ...(opts.legend || {}) },
            };
            if (this.chart) {
                this.chart.destroy();
                this.chart = null;
            }
            this.chart = new ApexCharts(this.$refs.host, merged);
            this.chart.render();
        },
        init() {
            this.$nextTick(() => this.build());
            this.$watch('$store.ui.darkMode', () => this.build());
            this.$watch('$store.ui.lang', () => this.build());
        },
        destroy() { if (this.chart) this.chart.destroy(); },
    }" {{ $attributes->merge(['class' => 'min-w-0']) }}>
    <div x-ref="host"></div>
</div>
