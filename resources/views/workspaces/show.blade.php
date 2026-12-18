<x-layouts.portal :title="$workspace->workspaceName()" :workspace="$workspace" :intro="'Your role: '.$role->label()">
    <x-card title="Staff">
        <p>{{ trans_choice('{1} You are the only person here.|[2,*] :count people have access.', $staffCount) }}</p>
        @if ($managesStaff)
            <x-button variant="secondary" :href="route('workspaces.staff.index', $routeKey)" class="mt-4">Manage staff</x-button>
        @endif
    </x-card>

    @if ($workspace->workspaceType()->value === 'organisation')
        <x-empty-state title="Properties cannot be added yet">
            <p>Your properties and rooms will appear here once this part of CampusStay opens.</p>
        </x-empty-state>
    @endif
</x-layouts.portal>
