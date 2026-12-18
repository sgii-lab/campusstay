<nav aria-label="Account" {{ $attributes->class('flex flex-wrap gap-x-6 gap-y-2') }}>
    @foreach (['profile.edit' => 'Edit profile', 'password.edit' => 'Change password', 'devices.index' => 'Signed-in devices'] as $route => $label)
        <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
           style="color: #1d4ed8" class="underline">{{ $label }}</a>
    @endforeach
</nav>
