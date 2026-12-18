<x-layouts.portal title="Staff" :workspace="$workspace" :intro="'Choose who can work in '.$workspace->workspaceName().' and what they may do.'">
    @if (session('status'))
        <x-alert>{{ session('status') }}</x-alert>
    @endif
    @foreach (['staff', 'new_role'] as $key)
        @error($key)
            <x-alert type="error">{{ $message }}</x-alert>
        @enderror
    @endforeach

    <x-card flush>
        <table class="table-stack">
            <caption class="sr-only">People with access</caption>
            <thead>
                <tr><th scope="col">Name</th><th scope="col">Role</th><th scope="col"><span class="sr-only">Remove</span></th></tr>
            </thead>
            <tbody>
                @foreach ($staff as $member)
                    <tr>
                        <td>
                            <p class="break-words font-semibold text-navy-900">{{ $member->user->name }}@if ($member->user->is(Auth::user())) (you)@endif</p>
                            <p class="[overflow-wrap:anywhere] text-sm text-slate-600">{{ $member->user->email }}</p>
                        </td>
                        <td data-label="Role">
                            <form method="POST" action="{{ route('workspaces.staff.change-role', [...$routeKey, $member->id]) }}" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="new_role" aria-label="Role for {{ $member->user->name }}" class="control min-w-0">
                                    @foreach ($roles as $value => $label)
                                        <option value="{{ $value }}" @selected($member->role->value === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-button variant="secondary" aria-label="Save role for {{ $member->user->name }}">Save</x-button>
                            </form>
                        </td>
                        <td class="md:text-right">
                            <form method="POST" action="{{ route('workspaces.staff.remove', [...$routeKey, $member->id]) }}">
                                @csrf
                                @method('DELETE')
                                <x-button variant="danger" aria-label="Remove {{ $member->user->name }}">Remove</x-button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-card>

    <x-card title="Invite someone">
        <form method="POST" action="{{ route('workspaces.staff.invite', $routeKey) }}" class="max-w-md space-y-5">
            @csrf
            <x-field name="email" label="Email" type="email" hint="They will get a link that works for 7 days." required />
            <x-field name="role" label="Role" type="select" required>
                <option value="">Choose a role</option>
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                @endforeach
            </x-field>
            <x-button>Send invitation</x-button>
        </form>
    </x-card>

    @if ($invitations->isNotEmpty())
        <x-card title="Waiting for a reply">
            <ul class="divide-y divide-slate-200">
                @foreach ($invitations as $invitation)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <p class="[overflow-wrap:anywhere] font-semibold text-navy-900">{{ $invitation->email }}</p>
                            <p class="text-sm text-slate-600">{{ $invitation->role->label() }}, expires {{ $invitation->expires_at->timezone(config('campusstay.timezone'))->format('j F Y') }}</p>
                        </div>
                        <form method="POST" action="{{ route('workspaces.staff.invitations.cancel', [...$routeKey, $invitation->id]) }}">
                            @csrf
                            @method('DELETE')
                            <x-button variant="danger" aria-label="Cancel invitation to {{ $invitation->email }}">Cancel</x-button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif
</x-layouts.portal>
