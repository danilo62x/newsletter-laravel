@props([
    'points' => 'growth',
    'mode' => 'total',
    'height' => 300,
])
{{-- Série de crescimento da lista — derivada das datas dos assinantes, nunca de
     um total gravado. Espelha newsletter/react components/nl/GrowthChart.tsx. --}}
<x-nl.apex-chart :height="$height" options="window.nlHelpers.growthChartOptions(this.{{ $points }}, '{{ $mode }}')" />
