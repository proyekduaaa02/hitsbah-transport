@props(['status' => null, 'type' => 'order'])
@php
    $tone = \App\Support\Status::tone($status);
    $peta = [
        'amber' => ['bg-amber-50 text-amber-800 ring-amber-600/20', 'bg-amber-500'],
        'blue' => ['bg-blue-50 text-blue-700 ring-blue-600/20', 'bg-blue-500'],
        'indigo' => ['bg-indigo-50 text-indigo-700 ring-indigo-600/20', 'bg-indigo-500'],
        'teal' => ['bg-teal-50 text-teal-700 ring-teal-600/20', 'bg-teal-500'],
        'ink' => ['bg-white text-fg ring-line', 'bg-fg'],
        'green' => ['bg-emerald-50 text-emerald-700 ring-emerald-600/15', 'bg-emerald-500'],
        'red' => ['bg-accent-soft text-accent ring-accent/20', 'bg-accent'],
        'rose' => ['bg-rose-50 text-rose-700 ring-rose-600/20', 'bg-rose-500'],
        'gray' => ['bg-surface-alt text-muted ring-line', 'bg-slate-400'],
    ][$tone] ?? ['bg-surface-alt text-muted ring-line', 'bg-slate-400'];
    $berdenyut = in_array($status, ['diproses', 'pending', 'menunggu'], true) && $tone !== 'green';
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold leading-none ring-1 ring-inset transition-colors duration-300', $peta[0]]) }}>
    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $peta[1] }} {{ $berdenyut ? 'pulse-dot' : '' }}"></span>{{ \App\Support\Status::label($type, $status) }}
</span>
