@props(['type' => 'info'])
@php($styles = ['success' => 'border-green-200 bg-green-50 text-green-800', 'error' => 'border-red-200 bg-red-50 text-red-800', 'info' => 'border-blue-200 bg-blue-50 text-blue-800'])
<div {{ $attributes->merge(['class' => 'rounded-lg border px-4 py-3 text-sm '.($styles[$type] ?? $styles['info'])]) }} role="status">
    {{ $slot }}
</div>
