<x-layouts.portal title="Workspaces" intro="The organisations and institutions you work with.">
    @if (session('status'))
        <x-alert>{{ session('status') }}</x-alert>
    @endif

    @if ($workspaces->isEmpty())
        <x-empty-state title="You are not part of a workspace">
            <p>Ask the owner or administrator for an invitation. Open the link in their email to join.</p>
        </x-empty-state>
    @else
        <x-card flush>
            <ul class="divide-y divide-slate-200">
                @foreach ($workspaces as ['workspace' => $workspace, 'role' => $role])
                    <li class="flex flex-wrap items-center justify-between gap-3 p-5">
                        <div class="min-w-0">
                            <p class="break-words font-semibold text-navy-900">{{ $workspace->workspaceName() }}</p>
                            <p class="text-sm text-slate-600">{{ $role->label() }}</p>
                        </div>
                        <x-button variant="secondary" :href="route('workspaces.show', [$workspace->workspaceType()->value, $workspace->workspacePublicId()])" aria-label="Open {{ $workspace->workspaceName() }}">Open</x-button>
                    </li>
                @endforeach
            </ul>
        </x-card>
    @endif
</x-layouts.portal>
