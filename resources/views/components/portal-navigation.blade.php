@props(['navigation'])

<nav aria-label="Portal" class="space-y-5">
    @foreach ($navigation as $group => $links)
        <div>
            <p class="break-words px-3 pb-1 text-sm font-semibold text-slate-600">{{ $group }}</p>
            <ul class="space-y-1">
                @foreach ($links as $link)
                    <li><x-nav-item :route="$link['route']" :parameters="$link['parameters']">{{ $link['label'] }}</x-nav-item></li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>
