@props(['active' => false, 'icon' => ''])

@php
$classes = ($active ?? false)
            ? 'group flex items-center px-3 py-2 bg-slate-800 text-white rounded-lg border-l-4 border-theme-primary shadow-xs transition duration-150 text-xs font-bold'
            : 'group flex items-center px-3 py-2 text-slate-300 hover:text-white hover:bg-slate-800/60 rounded-lg transition duration-150 text-xs font-medium';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <i class="{{ $icon }} mr-2.5 w-4 text-center text-xs {{ ($active ?? false) ? 'text-theme-primary' : 'text-slate-400 group-hover:text-slate-200' }}"></i>
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
