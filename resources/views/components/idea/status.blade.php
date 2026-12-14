@props(['status' => 'pending'])

@php
    $classes = 'border-border bg-background text-muted-foreground';

    if ($status === 'pending') {
        $classes = 'border-amber-400/20 bg-amber-400/10 text-amber-300';
    } elseif ($status === 'in_progress') {
        $classes = 'border-primary/20 bg-primary/10 text-primary';
    } elseif ($status === 'completed') {
        $classes = 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300';
    }
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium leading-none', $classes]) }}>
    {{ $slot }}
</span>
