@props(['variant' => 'primary', 'type' => 'button'])
@php($styles = ['primary' => 'bg-slate-900 text-white hover:bg-orange-600', 'secondary' => 'border border-slate-300 bg-white text-slate-800 hover:border-orange-500'])
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition '.($styles[$variant] ?? $styles['primary'])]) }}>
    {{ $slot }}
</button>
