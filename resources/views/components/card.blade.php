@props(['title' => null, 'flush' => false])

<section {{ $attributes->class(['rounded-xl border border-slate-200 bg-white', 'p-5 sm:p-6' => ! $flush]) }}>
    @if ($title)
        <h2 @class(['text-lg font-bold text-navy-800', 'mb-4' => ! $flush, 'px-5 pb-1 pt-5' => $flush])>{{ $title }}</h2>
    @endif
    {{ $slot }}
</section>
