{{-- Long text pages: about, privacy, terms. --}}
@props(['title', 'note' => null])

<x-layouts.public :title="$title">
    <article class="prose-page mx-auto max-w-3xl px-4 py-10 leading-relaxed sm:px-6 sm:py-14">
        <h1 class="text-3xl font-bold text-navy-800 sm:text-4xl">{{ $title }}</h1>
        @if ($note)
            <p class="mt-2 text-slate-600">{{ $note }}</p>
        @endif
        <div class="mt-6">{{ $slot }}</div>
    </article>
</x-layouts.public>
