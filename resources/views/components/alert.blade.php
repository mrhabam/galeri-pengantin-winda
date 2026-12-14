@props(['type' => 'success', 'message'])

@php
    $styles = $type === 'error'
        ? 'bg-red-50 border-red-200 text-red-800'
        : 'bg-emerald-50 border-emerald-200 text-emerald-800';
@endphp

<div class="border px-4 py-3 rounded-lg text-sm {{ $styles }}">
    {{ $message }}
</div>