<a href="{{ route('home') }}" {{ $attributes->class('inline-flex min-h-11 items-center rounded') }}>
    <picture>
        <source srcset="{{ asset('images/logo.webp') }}" type="image/webp">
        <img src="{{ asset('images/logo.png') }}" alt="CampusStay ZW home" width="215" height="32" class="h-6 w-auto sm:h-8">
    </picture>
</a>
