{{-- Local and testing only. --}}
<x-layouts.public title="Design system">
    <div class="mx-auto max-w-4xl space-y-8 px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-bold text-navy-800">Design system</h1>

        <x-card title="Colours">
            <div class="flex flex-wrap gap-3 text-sm font-semibold">
                <span class="rounded-lg bg-navy-800 px-4 py-3 text-white">navy-800, main</span>
                <span class="rounded-lg bg-leaf-600 px-4 py-3 text-white">leaf-600, actions</span>
                <span class="rounded-lg bg-navy-100 px-4 py-3 text-navy-800">navy-100, highlights</span>
                <span class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-slate-800">slate-50, page</span>
                <span class="rounded-lg bg-red-700 px-4 py-3 text-white">red-700, danger</span>
            </div>
        </x-card>

        <x-card title="Buttons">
            <div class="flex flex-wrap gap-3">
                <x-button type="button">Primary</x-button>
                <x-button type="button" variant="secondary">Secondary</x-button>
                <x-button type="button" variant="danger">Danger</x-button>
                <x-button type="button" aria-busy="true">Loading</x-button>
            </div>
        </x-card>

        <x-card title="Form">
            @php($errors->put('sample', new Illuminate\Support\MessageBag(['sample_error' => 'Enter a valid email address.'])))
            <div class="max-w-md space-y-5">
                <x-field name="sample_text" label="Text" hint="A short hint." />
                <x-field name="sample_error" label="With an error" value="not-an-email" bag="sample" />
                <x-field name="sample_select" label="Choice" type="select"><option>First</option><option>Second</option></x-field>
                <x-checkbox name="sample_check">Checkbox</x-checkbox>
            </div>
        </x-card>

        <x-card title="Messages">
            <div class="space-y-3">
                <x-alert>Success: your changes are saved.</x-alert>
                <x-alert type="info">Information: something to know.</x-alert>
                <x-alert type="error">Error: what went wrong and what to do.</x-alert>
            </div>
        </x-card>

        <x-empty-state title="Nothing here yet"><p>An empty state says what will appear here and how to start.</p></x-empty-state>

        <x-card title="Table" flush>
            <table class="table-stack">
                <thead><tr><th scope="col">Name</th><th scope="col">Role</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    <tr><td class="font-semibold">Example person</td><td data-label="Role">Manager</td><td data-label="Status"><x-badge>Active</x-badge></td></tr>
                    <tr><td class="font-semibold">Another example</td><td data-label="Role">Staff</td><td data-label="Status"><x-badge>Invited</x-badge></td></tr>
                </tbody>
            </table>
        </x-card>
    </div>
</x-layouts.public>
