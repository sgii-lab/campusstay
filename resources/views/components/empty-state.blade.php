@props(['title'])

<div {{ $attributes->class('rounded-xl border border-dashed border-navy-300 bg-white px-6 py-10 text-center') }}>
    <p class="text-lg font-bold text-navy-800">{{ $title }}</p>
    <div class="mx-auto mt-2 max-w-md space-y-4 text-slate-600">{{ $slot }}</div>
</div>
