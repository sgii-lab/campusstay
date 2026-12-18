<x-layouts.portal title="Signed-in devices">
    @if (session('status'))
        <x-alert>{{ session('status') }}</x-alert>
    @endif

    <x-card>
        <ul class="divide-y divide-slate-200">
            @foreach ($devices as $device)
                <li class="flex flex-wrap items-center justify-between gap-2 py-3 first:pt-0 last:pb-0">
                    <div>
                        <p class="font-semibold text-navy-900">{{ $device['name'] }}</p>
                        <p class="text-sm text-slate-600">{{ $device['ip_address'] }}, active {{ $device['last_active'] }}</p>
                    </div>
                    @if ($device['is_current'])
                        <x-badge>This device</x-badge>
                    @endif
                </li>
            @endforeach
        </ul>
    </x-card>

    <x-card title="Sign out other devices">
        <p class="mb-5 max-w-xl">If you do not recognise a device, sign out the others and then change your password.</p>
        <form method="POST" action="{{ route('devices.destroy-others') }}" class="max-w-md space-y-5">
            @csrf
            @method('DELETE')
            <x-field name="password" label="Your password" type="password" required autocomplete="current-password" />
            <x-button>Sign out other devices</x-button>
        </form>
    </x-card>
</x-layouts.portal>
