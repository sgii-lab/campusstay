{{-- A menu that works without JavaScript. --}}
@props(['label'])

<details data-menu {{ $attributes->class('relative') }}>
    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-lg border border-navy-500 px-3 font-semibold text-navy-800 hover:bg-navy-50 [&::-webkit-details-marker]:hidden">
        <span class="max-w-[10rem] truncate">{{ $label }}</span>
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m5 8 5 5 5-5" /></svg>
    </summary>
    <div class="absolute right-0 z-40 mt-2 w-64 max-w-[calc(100vw-2rem)] rounded-lg border border-slate-200 bg-white p-2 shadow-lg">
        {{ $slot }}
    </div>
</details>
